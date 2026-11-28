<?php

namespace App\Filament\Resources;

use App\Domain\Administration;
use App\Domain\Catalogue;
use App\Domain\Commerce;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use UnitEnum;

abstract class ManagedResource extends Resource
{
    protected static string $entity;

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return match (static::definition()['group']) {
            'Workshop' => Heroicon::OutlinedWrenchScrewdriver,
            'Sales' => Heroicon::OutlinedShoppingBag,
            'Catalogue' => Heroicon::OutlinedArchiveBox,
            'Vehicles' => Heroicon::OutlinedTruck,
            default => Heroicon::OutlinedCog6Tooth,
        };
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return static::definition()['group'];
    }

    public static function getModelLabel(): string
    {
        return static::definition()['label'];
    }

    public static function getPluralModelLabel(): string
    {
        return static::definition()['plural'];
    }

    public static function canViewAny(): bool
    {
        $role = auth()->user()?->role;

        return $role === 'admin' || ($role === 'workshop' && static::definition()['group'] === 'Workshop');
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return static::canViewAny() && static::definition()['create'];
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny() && static::definition()['fields'] !== [];
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        $definition = static::definition();
        $actions = [
            ViewAction::make()->schema(fn () => static::components(true))->mutateRecordDataUsing(
                fn (array $data, Model $record): array => static::fillExtras($data, $record),
            ),
        ];

        if ($definition['fields'] !== []) {
            $actions[] = EditAction::make()
                ->schema(fn () => static::components())
                ->mutateRecordDataUsing(fn (array $data, Model $record): array => static::fillExtras($data, $record))
                ->using(fn (Model $record, array $data): Model => app(Administration::class)->edit($record, static::allowedData($data)));
        }
        if (static::$entity === 'products') {
            $actions[] = Action::make('stock')->label('Adjust stock')->icon(Heroicon::OutlinedArrowsUpDown)
                ->authorize(fn (Model $record) => static::canEdit($record))
                ->schema([
                    TextInput::make('delta')->label('Stock change (+/−)')->integer()->minValue(-1000000)->maxValue(1000000)->required(),
                    TextInput::make('reason')->required()->maxLength(100),
                ])->action(fn (Model $record, array $data) => app(Administration::class)->adjustStock($record, (int) $data['delta'], $data['reason']))
                ->successNotificationTitle('Stock adjusted');
        }
        if (static::$entity === 'quotation_requests') {
            $actions[] = Action::make('photos')->label('Photos')->icon(Heroicon::OutlinedPhoto)
                ->authorize(fn (Model $record) => static::canView($record))
                ->modalHeading('Private quotation attachments')->modalSubmitAction(false)
                ->modalContent(fn (Model $record) => view('admin.attachments', ['files' => DB::table('quotation_attachments')->where('quotation_request_id', $record->id)->get()]));
        }

        return $table->columns(array_map(static::column(...), $definition['columns']))
            ->defaultSort('id', 'desc')->recordActions($actions)
            ->emptyStateHeading('No '.$definition['plural'].' yet')
            ->paginated([10, 25, 50]);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components(static::components());
    }

    public static function createAction(): CreateAction
    {
        return CreateAction::make()
            ->authorize(fn () => static::canCreate())
            ->schema(fn () => static::components())
            ->using(fn (array $data): Model => app(Administration::class)->create(static::getModel(), static::allowedData($data)));
    }

    private static function fillExtras(array $data, Model $record): array
    {
        if (static::$entity === 'products') {
            $data['categories'] = DB::table('product_categories')->where('product_id', $record->id)->pluck('category_id')->all();
        }
        if (static::$entity === 'orders') {
            $data['items_summary'] = DB::table('order_items')->where('order_id', $record->id)->get()
                ->map(fn ($item) => $item->quantity.' × '.$item->name.' ['.$item->sku.']  ৳'.Commerce::money($item->unit_price_minor))
                ->implode("\n");
        }

        return $data;
    }

    private static function column(string $field): TextColumn
    {
        $column = TextColumn::make($field)->sortable()->limit(62);
        if (in_array($field, ['name', 'reference', 'slug', 'sku', 'email', 'key', 'phone', 'number', 'action'], true)) {
            $column->searchable();
        }
        if ($field === 'status' || $field === 'role') {
            $column->badge()->formatStateUsing(fn ($state) => ucfirst(str_replace('_', ' ', $state)));
        }
        if (in_array($field, ['price_minor', 'total_minor', 'amount_minor'], true)) {
            $column->formatStateUsing(fn ($state) => '৳'.Commerce::money((int) $state));
        }
        if (in_array($field, ['created_at', 'published_at'], true)) {
            $column->dateTime('d M Y H:i');
        }

        return $column;
    }

    private static function allowedData(array $data): array
    {
        return array_intersect_key($data, static::definition()['fields']);
    }

    private static function components(bool $view = false): array
    {
        $definition = static::definition();
        $fields = $view ? ($definition['view'] ?? $definition['fields']) : $definition['fields'];
        $inputs = [];
        foreach ($fields as $field => $type) {
            $input = match (true) {
                $type === 'role' => Select::make($field)->options(['customer' => 'Customer', 'workshop' => 'Workshop staff', 'admin' => 'Administrator'])->required(),
                $type === 'status' && isset($definition['statuses']) => Select::make($field)->options($definition['statuses'])->required(),
                $type === 'status' => Select::make($field)->options(fn (?Model $record) => $record ? Administration::statusOptions($record) : [])->required(),
                $type === 'condition' => Select::make($field)->options(Catalogue::CONDITIONS)->default('new')->required(),
                $type === 'authenticity' => Select::make($field)->options(Catalogue::AUTHENTICITY)->default('unverified')->required(),
                $type === 'fitment' => Select::make($field)->options(['compatible' => 'Compatible', 'incompatible' => 'Incompatible'])->required(),
                $type === 'number_type' => Select::make($field)->options(['oem' => 'OEM', 'mpn' => 'MPN'])->required(),
                $type === 'stage' => Select::make($field)->options(['gallery' => 'Gallery', 'before' => 'Before', 'after' => 'After'])->default('gallery')->required(),
                $type === 'setting' => Select::make($field)->options([
                    'phone' => 'Primary phone', 'secondary_phone' => 'Secondary phone', 'address' => 'Workshop address',
                    'privacy_policy' => 'Privacy policy', 'terms_policy' => 'Terms of service', 'returns_policy' => 'Return policy', 'shipping_policy' => 'Shipping policy',
                    'search_console' => 'Search Console verification', 'analytics' => 'Google Analytics ID', 'pixel' => 'Meta Pixel ID',
                    'workshop_email' => 'Workshop notification recipient',
                ])->unique(ignoreRecord: true)->required(),
                $type === 'icon' => Select::make($field)->options(array_combine(
                    ['package', 'engine', 'disc', 'suspension', 'zap', 'wheel', 'oil', 'settings', 'car', 'wrench', 'sparkles', 'droplets'],
                    ['Package', 'Engine', 'Brake disc', 'Suspension', 'Lighting', 'Wheel', 'Oil', 'Settings', 'Car', 'Repair', 'Detailing', 'Wash'],
                ))->default('package')->required(),
                $type === 'image' => FileUpload::make($field)->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->disk('public')->directory(static::$entity === 'product_images' ? 'products' : 'projects')->visibility('public')->maxSize(4096)->preventFilePathTampering()->required(),
                $type === 'categories' => Select::make($field)->multiple()->searchable()->options(fn () => DB::table('categories')->orderBy('name')->pluck('name', 'id'))->columnSpanFull(),
                str_starts_with($type, 'relation:') => static::relation($field, $type),
                $type === 'date' => DateTimePicker::make($field)->seconds(false),
                $type === 'toggle' => Toggle::make($field),
                str_starts_with($type, 'textarea') => Textarea::make($field)->rows(4)->maxLength(16000)->required($type === 'textarea')->columnSpanFull(),
                $type === 'slug' || $type === 'unique_slug' => TextInput::make($field)->required()->maxLength(120)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')
                    ->when($type === 'unique_slug', fn (TextInput $input) => $input->unique(ignoreRecord: true)),
                $type === 'email' => TextInput::make($field)->email()->maxLength(254),
                $type === 'amount' => TextInput::make($field)->label(ucfirst(str_replace('_', ' ', $field)).' (poisha)')->integer()->minValue(0)->maxValue(9999999900)->required(),
                $type === 'year' || $type === 'year_optional' => TextInput::make($field)->integer()->minValue(1886)->maxValue(2100)->required($type === 'year'),
                $type === 'position' => TextInput::make($field)->integer()->minValue(0)->maxValue(65535)->default(0)->required(),
                default => TextInput::make($field)->maxLength($field === 'sku' ? 80 : ($field === 'number' ? 100 : 120))
                    ->required($type === 'text' || $type === 'unique')->when($type === 'unique', fn (TextInput $input) => $input->unique(ignoreRecord: true)),
            };
            $inputs[] = $input;
        }

        return $inputs;
    }

    private static function relation(string $field, string $type): Select
    {
        [, $table, $order, $optional] = array_pad(explode(':', $type, 4), 4, null);

        return Select::make($field)->label(ucwords(str_replace('_', ' ', preg_replace('/_id$/', '', $field))))
            ->searchable()
            ->getSearchResultsUsing(fn (string $search) => DB::table($table)->where($order, 'like', '%'.$search.'%')->orderBy($order)->limit(50)
                ->get(['id', $order])->mapWithKeys(fn ($item) => [$item->id => $item->{$order}.' #'.$item->id]))
            ->getOptionLabelUsing(function ($id) use ($table, $order) {
                $label = DB::table($table)->where('id', $id)->value($order);

                return $label ? $label.' #'.$id : null;
            })
            ->exists($table, 'id')
            ->required($optional !== 'optional');
    }

    private static function definition(): array
    {
        return config('administration.'.static::$entity);
    }
}
