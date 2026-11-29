<?php

namespace App\Domain;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class Commerce
{
    public function __construct(private Catalogue $catalogue) {}

    public static function money(int $minor, bool $group = true): string
    {
        $sign = $minor < 0 ? '-' : '';
        $absolute = abs($minor);
        $major = (string) intdiv($absolute, 100);
        $major = $group ? preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $major) : $major;

        return $sign.$major.'.'.str_pad((string) ($absolute % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function productEvent(string $name, object $product, int $quantity = 1): array
    {
        return ['name' => $name, 'params' => [
            'content_ids' => [$product->sku], 'content_type' => 'product', 'currency' => 'BDT',
            'value' => $product->price_minor * $quantity / 100,
            'items' => [['item_id' => $product->sku, 'price' => $product->price_minor / 100, 'quantity' => $quantity]],
        ]];
    }

    public function items(Request $request): Collection
    {
        $cart = $this->cartId($request);

        return $cart ? $this->cartItems($cart) : collect();
    }

    public function cartId(Request $request, bool $create = false): ?int
    {
        if ($request->user()) {
            $owner = ['user_id' => $request->user()->getAuthIdentifier()];
        } else {
            $token = $request->session()->get('guest_cart');
            if (! $token && ! $create) {
                return null;
            }
            if (! $token) {
                $token = Str::random(64);
                $request->session()->put('guest_cart', $token);
            }
            $owner = ['guest_key' => hash('sha256', $token)];
        }

        if ($create) {
            DB::table('carts')->insertOrIgnore($owner + ['created_at' => now(), 'updated_at' => now()]);
        }

        return DB::table('carts')->where($owner)->value('id');
    }

    public function change(Request $request, int $productId, int $quantity, string $operation): ?object
    {
        $cart = $this->cartId($request, $operation === 'add');
        if (! $cart) {
            if ($operation === 'remove') {
                return null;
            }
            $this->invalid('Your cart is empty.');
        }

        $product = DB::transaction(function () use ($cart, $productId, $quantity, $operation) {
            $this->lockCart($cart);
            $row = DB::table('cart_items')->where('cart_id', $cart)->where('product_id', $productId);
            $current = $row->first();
            if ($operation === 'remove') {
                $row->delete();

                return null;
            }
            if ($operation === 'update' && ! $current) {
                $this->invalid('This item is no longer in your cart.');
            }

            $product = $this->catalogue->published()->where('p.id', $productId)->first();
            $total = $quantity + ($operation === 'add' ? ($current->quantity ?? 0) : 0);
            if (! $product || $total > min($product->stock, 99)) {
                $this->invalid('The requested quantity is unavailable. Check the product or adjust your cart.');
            }
            DB::table('cart_items')->updateOrInsert(['cart_id' => $cart, 'product_id' => $productId], ['quantity' => $total]);

            return $product;
        }, 3);
        $this->refreshCount($request);

        return $product;
    }

    public function mergeGuest(Request $request): void
    {
        if (! $request->user()) {
            $this->refreshCount($request);

            return;
        }
        $token = $request->session()->get('guest_cart');
        if (! $token) {
            $this->refreshCount($request);

            return;
        }

        $guest = DB::table('carts')->where('guest_key', hash('sha256', $token))->value('id');
        if ($guest) {
            $customer = $this->cartId($request, true);
            if ($guest === $customer) {
                return;
            }
            DB::transaction(function () use ($guest, $customer) {
                $ids = [$guest, $customer];
                sort($ids);
                $locked = DB::table('carts')->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->pluck('id');
                if (! $locked->contains($guest)) {
                    return;
                }
                foreach ($this->cartItems($guest) as $item) {
                    if (! $item->published_at || $item->published_at > now()->toDateTimeString() || ! $item->stock) {
                        continue;
                    }
                    $match = ['cart_id' => $customer, 'product_id' => $item->product_id];
                    $existing = (int) DB::table('cart_items')->where($match)->value('quantity');
                    $quantity = min($existing + $item->quantity, $item->stock, 99);
                    DB::table('cart_items')->updateOrInsert($match, ['quantity' => $quantity]);
                }
                DB::table('carts')->where('id', $guest)->delete();
            }, 3);
        }

        $request->session()->forget('guest_cart');
        $this->refreshCount($request);
    }

    public function shipping(): int
    {
        return max(0, (int) config('autocare.shipping_minor'));
    }

    public function subtotal(Collection $items): int
    {
        return $items->sum(fn ($item) => $item->price_minor * $item->quantity);
    }

    public function quote(Collection $items): string
    {
        $lines = $items->sortBy('product_id')->map(fn ($item) => [(int) $item->product_id, (int) $item->quantity, (int) $item->price_minor])->values();

        return hash_hmac('sha256', json_encode([$lines, $this->shipping()], JSON_THROW_ON_ERROR), config('app.key'));
    }

    public function checkout(Request $request, string $key, string $quote, array $customer): array
    {
        $existing = DB::table('orders')->where('checkout_key', $key)->first();
        if ($existing) {
            return [$existing, false];
        }
        if (! config('autocare.cod')) {
            $this->invalid('Cash on delivery is currently unavailable.');
        }

        $cart = $this->cartId($request);
        if (! $cart) {
            $this->invalid('Add an item to your cart before checking out.');
        }

        $result = DB::transaction(function () use ($request, $key, $quote, $customer, $cart) {
            $this->lockCart($cart);
            $retry = DB::table('orders')->where('checkout_key', $key)->lockForUpdate()->first();
            if ($retry) {
                return [$retry, false];
            }
            $lines = DB::table('cart_items')->where('cart_id', $cart)->orderBy('product_id')->get();
            if ($lines->isEmpty()) {
                $this->invalid('Your cart is empty.');
            }
            $parts = $this->catalogue->published()->whereIn('p.id', $lines->pluck('product_id'))->orderBy('p.id')
                ->lockForUpdate()->get()->keyBy('id');
            $items = $lines->map(function ($line) use ($parts) {
                $part = $parts->get($line->product_id);
                if (! $part || $part->stock < $line->quantity) {
                    $this->invalid('Stock has changed. Review your cart and try again.');
                }

                return (object) ['product_id' => $part->id, 'sku' => $part->sku, 'name' => $part->name,
                    'price_minor' => $part->price_minor, 'quantity' => $line->quantity];
            });
            if (! hash_equals($this->quote($items), $quote)) {
                $this->invalid('Your cart or prices have changed. Review the current total before placing your order.');
            }

            $subtotal = $this->subtotal($items);
            $shipping = $this->shipping();
            $reference = 'AC-O-'.Str::upper(Str::random(20));
            $now = now();
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $request->user()?->getAuthIdentifier(), 'reference' => $reference,
                'checkout_key' => $key, 'subtotal_minor' => $subtotal, 'shipping_minor' => $shipping,
                'total_minor' => $subtotal + $shipping, 'created_at' => $now, 'updated_at' => $now,
            ] + $customer);

            foreach ($items as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId, 'product_id' => $item->product_id, 'name' => $item->name,
                    'sku' => $item->sku, 'unit_price_minor' => $item->price_minor, 'quantity' => $item->quantity,
                ]);
                DB::table('products')->where('id', $item->product_id)->decrement('stock', $item->quantity);
                DB::table('inventory_movements')->insert([
                    'product_id' => $item->product_id, 'order_id' => $orderId, 'delta' => -$item->quantity,
                    'reason' => 'checkout', 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            DB::table('order_status_histories')->insert(['order_id' => $orderId, 'status' => 'pending', 'created_at' => $now]);
            app(CashOnDelivery::class)->initialize($orderId, $subtotal + $shipping);
            DB::table('cart_items')->where('cart_id', $cart)->delete();

            return [DB::table('orders')->find($orderId), true];
        }, 4);

        $this->refreshCount($request);

        return $result;
    }

    private function cartItems(int $cart): Collection
    {
        return DB::table('cart_items as i')->join('products as p', 'p.id', '=', 'i.product_id')
            ->where('i.cart_id', $cart)->orderBy('i.id')->get([
                'i.product_id', 'i.quantity', 'p.name', 'p.slug', 'p.sku', 'p.price_minor', 'p.stock', 'p.published_at',
            ])->each(fn ($item) => $item->available = $item->published_at && $item->published_at <= now()->toDateTimeString() && $item->stock >= $item->quantity);
    }

    private function refreshCount(Request $request): void
    {
        $cart = $this->cartId($request);
        $request->session()->put('cart_count', $cart ? (int) DB::table('cart_items')->where('cart_id', $cart)->sum('quantity') : 0);
    }

    private function lockCart(int $id): void
    {
        if (! DB::table('carts')->where('id', $id)->lockForUpdate()->first()) {
            $this->invalid('Your cart changed. Reload and try again.');
        }
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['form' => $message]);
    }
}
