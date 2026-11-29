<?php

namespace App\Domain;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class Administration
{
    private const TRANSITIONS = [
        'service_bookings' => [
            'pending' => ['confirmed', 'cancelled'], 'confirmed' => ['in_progress', 'cancelled'],
            'in_progress' => ['completed', 'cancelled'], 'completed' => [], 'cancelled' => [],
        ],
        'quotation_requests' => ['pending' => ['reviewing', 'closed'], 'reviewing' => ['quoted', 'closed'], 'quoted' => ['closed'], 'closed' => []],
        'orders' => [
            'pending' => ['confirmed', 'cancelled'], 'confirmed' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'], 'shipped' => ['delivered'], 'delivered' => [], 'cancelled' => [],
        ],
        'payments' => ['pending' => ['collected', 'void'], 'collected' => ['refunded'], 'void' => [], 'refunded' => []],
        'contact_messages' => ['new' => ['reviewed'], 'reviewed' => ['closed'], 'closed' => []],
    ];

    public static function statusOptions(Model $record): array
    {
        $options = [$record->status, ...(self::TRANSITIONS[$record->getTable()][$record->status] ?? [])];

        return array_combine($options, array_map(fn ($status) => ucfirst(str_replace('_', ' ', $status)), $options));
    }

    public function create(string $class, array $data): Model
    {
        return DB::transaction(function () use ($class, $data) {
            $model = new $class;
            $this->validate($model, $data);
            $categories = Arr::pull($data, 'categories');
            $model->fill($data)->save();
            if (is_array($categories)) {
                $this->syncCategories($model, $categories);
            }
            $fields = array_keys(Arr::except($data, 'password'));
            if ($categories !== null) {
                $fields[] = 'categories';
            }
            $this->audit('create', $model, $fields);
            $this->refreshPublicSettings($model);

            return $model;
        }, 3);
    }

    public function edit(Model $model, array $data): Model
    {
        return DB::transaction(function () use ($model, $data) {
            $record = $model->newQuery()->lockForUpdate()->findOrFail($model->getKey());
            $this->validate($record, $data);
            if (array_key_exists('status', $data) && isset(self::TRANSITIONS[$record->getTable()])) {
                $this->transition($record, $data['status']);
            }
            if (array_key_exists('role', $data) && $record->getTable() === 'users' && $record->id === auth()->id() && $record->role !== $data['role']) {
                $this->fail('role', 'Use another administrator to change your own access.');
            }
            $categories = Arr::pull($data, 'categories');
            $record->forceFill(Arr::except($data, ['password']))->save();
            if (is_array($categories)) {
                $this->syncCategories($record, $categories);
            }
            $fields = array_keys(Arr::except($data, 'password'));
            if ($categories !== null) {
                $fields[] = 'categories';
            }
            $this->audit('edit', $record, $fields);
            $this->refreshPublicSettings($record);

            return $record;
        }, 3);
    }

    public function adjustStock(Model $model, int $delta, string $reason): void
    {
        DB::transaction(function () use ($model, $delta, $reason) {
            $product = $model->newQuery()->lockForUpdate()->findOrFail($model->getKey());
            if (! $delta || $product->stock + $delta < 0 || $product->stock + $delta > 1000000) {
                $this->fail('delta', 'The adjustment must leave stock between zero and one million.');
            }
            $product->increment('stock', $delta);
            DB::table('inventory_movements')->insert([
                'product_id' => $product->id, 'delta' => $delta, 'reason' => $reason,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->audit('adjust_stock', $product, ['stock']);
        }, 3);
    }

    private function validate(Model $model, array $data): void
    {
        $id = $model->getKey() ?? 0;
        if ($model->getTable() === 'categories' && ! empty($data['parent_id'])) {
            $parent = (int) $data['parent_id'];
            $seen = [];
            while ($parent) {
                if ($parent === $id || isset($seen[$parent])) {
                    $this->fail('parent_id', 'Choose a parent outside this category tree.');
                }
                $seen[$parent] = true;
                $parent = (int) DB::table('categories')->where('id', $parent)->value('parent_id');
            }
        }
        if ($model->getTable() === 'site_settings' && ! empty($data['value'])) {
            $value = trim($data['value']);
            $settingKey = $data['key'] ?? $model->getAttribute('key');
            $valid = match ($settingKey) {
                'phone', 'secondary_phone' => preg_match('/^01[3-9][0-9]{8}$/D', $value),
                'workshop_email' => filter_var($value, FILTER_VALIDATE_EMAIL),
                'analytics' => preg_match('/^G-[A-Z0-9]+$/D', $value),
                'pixel' => preg_match('/^[0-9]+$/D', $value),
                default => true,
            };
            if (! $valid) {
                $this->fail('value', 'Enter a valid value for this setting.');
            }
        }
        $yearFrom = $data['year_from'] ?? $model->getAttribute('year_from');
        if ($model->getTable() === 'vehicle_generations' && ! empty($data['year_to']) && $yearFrom !== null && $data['year_to'] < $yearFrom) {
            $this->fail('year_to', 'End year must be on or after the start year.');
        }
        foreach ([
            'vehicle_models' => ['vehicle_make_id', 'slug'], 'product_fitments' => ['product_id', 'vehicle_variant_id'],
            'product_part_numbers' => ['product_id', 'number', 'type'], 'product_attribute_values' => ['product_id', 'product_attribute_id'],
        ] as $table => $key) {
            if ($model->getTable() !== $table) {
                continue;
            }
            $lookup = [];
            foreach ($key as $column) {
                $lookup[$column] = array_key_exists($column, $data) ? $data[$column] : $model->getAttribute($column);
            }
            if (DB::table($table)->where($lookup)->where('id', '<>', $id)->exists()) {
                $this->fail($key[1], 'This combination is already in use.');
            }
        }
    }

    private function transition(Model $record, string $next): void
    {
        $table = $record->getTable();
        if ($next === $record->status) {
            return;
        }
        if (! in_array($next, self::TRANSITIONS[$table][$record->status] ?? [], true)) {
            $this->fail('status', 'This status change is no longer available. Refresh the page.');
        }
        if ($table === 'payments' && $next === 'collected' && DB::table('orders')->where('id', $record->order_id)->where('status', 'cancelled')->exists()) {
            $this->fail('status', 'A cancelled order cannot have its payment marked collected.');
        }
        if ($table === 'orders' && $next === 'cancelled') {
            if (DB::table('payments')->where('order_id', $record->id)->where('status', 'collected')->lockForUpdate()->exists()) {
                $this->fail('status', 'Refund the collected payment before cancelling this order.');
            }
            $items = DB::table('order_items')->where('order_id', $record->id)->whereNotNull('product_id')->orderBy('product_id')->get();
            foreach ($items as $item) {
                DB::table('products')->where('id', $item->product_id)->increment('stock', $item->quantity);
                DB::table('inventory_movements')->insert([
                    'product_id' => $item->product_id, 'order_id' => $record->id, 'delta' => $item->quantity,
                    'reason' => 'order cancellation', 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            DB::table('payments')->where('order_id', $record->id)->where('status', 'pending')->update(['status' => 'void', 'updated_at' => now()]);
        }
        if (in_array($table, ['orders', 'service_bookings'], true)) {
            $history = $table === 'orders' ? 'order_status_histories' : 'booking_status_histories';
            $foreign = $table === 'orders' ? 'order_id' : 'service_booking_id';
            DB::table($history)->insert([$foreign => $record->id, 'user_id' => auth()->id(), 'status' => $next, 'created_at' => now()]);
        }
    }

    private function syncCategories(Model $product, array $categories): void
    {
        DB::table('product_categories')->where('product_id', $product->id)->delete();
        $rows = array_map(fn ($category) => ['product_id' => $product->id, 'category_id' => $category], array_unique($categories));
        if ($rows) {
            DB::table('product_categories')->insert($rows);
        }
    }

    private function refreshPublicSettings(Model $model): void
    {
        if ($model->getTable() === 'site_settings') {
            DB::afterCommit(StoreSettings::invalidate(...));
        }
    }

    private function audit(string $action, Model $model, array $fields): void
    {
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(), 'action' => $action, 'entity' => $model->getTable(),
            'entity_id' => $model->getKey(), 'changes' => json_encode($fields, JSON_THROW_ON_ERROR), 'created_at' => now(),
        ]);
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
