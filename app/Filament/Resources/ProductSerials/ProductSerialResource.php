<?php

namespace App\Filament\Resources\ProductSerials;

use App\Filament\Resources\ProductSerials\Pages\CreateProductSerial;
use App\Filament\Resources\ProductSerials\Pages\EditProductSerial;
use App\Filament\Resources\ProductSerials\Pages\ListProductSerials;
use App\Filament\Resources\ProductSerials\RelationManagers\ClaimsRelationManager;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\ProductVariant;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Illuminate\Database\Eloquent\Collection;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductSerialResource extends Resource
{
    protected static ?string $model = ProductSerial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShieldCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'Garansi & Servis';

    protected static ?string $navigationLabel = 'Serial & Garansi';

    protected static ?string $modelLabel = 'Serial Garansi';

    protected static ?string $pluralModelLabel = 'Serial & Garansi';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Identitas Serial & Produk')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('serial_number')
                                ->label('Nomor Seri (S/N)')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(100)
                                ->placeholder('Scan atau klik Auto S/N')
                                ->suffixAction(
                                    Action::make('generateSerial')
                                        ->label('Auto')
                                        ->icon(Heroicon::Sparkles)
                                        ->action(function (Set $set) {
                                            $set('serial_number', ProductSerial::generateUniqueSerial());
                                        })
                                ),
                            Select::make('status')
                                ->label('Status Unit')
                                ->options(ProductSerial::STATUSES)
                                ->default('sold')
                                ->required()
                                ->native(false),
                            Select::make('source')
                                ->label('Sumber Transaksi')
                                ->options(ProductSerial::SOURCES)
                                ->default('manual')
                                ->required()
                                ->native(false),
                        ]),
                        Grid::make(2)->schema([
                            Select::make('product_id')
                                ->label('Produk')
                                ->relationship('product', 'name')
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                    $product = $state ? Product::find($state) : null;
                                    if ($product) {
                                        $set('product_name', $product->name);
                                        $set('warranty_label', $product->warranty ?: 'Tidak ada');
                                        $start = $get('warranty_started_at') ?: now();
                                        $set('warranty_started_at', $start);
                                        $expiry = ProductSerial::resolveWarrantyExpiry(
                                            $product->warranty,
                                            \Carbon\Carbon::parse($start)
                                        );
                                        $set('warranty_expires_at', $expiry?->toDateTimeString());
                                    }
                                    $set('product_variant_id', null);
                                }),
                            Select::make('product_variant_id')
                                ->label('Varian Produk')
                                ->options(function (Get $get) {
                                    $productId = $get('product_id');
                                    if (! $productId) {
                                        return [];
                                    }

                                    return ProductVariant::where('product_id', $productId)
                                        ->pluck('label', 'id')
                                        ->all();
                                })
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    $variant = $state ? ProductVariant::find($state) : null;
                                    if ($variant) {
                                        $set('variant_label', $variant->label);
                                    }
                                }),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('product_name')
                                ->label('Nama Produk (Snapshot)')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('variant_label')
                                ->label('Label Varian')
                                ->maxLength(150),
                        ]),
                    ]),

                Section::make('Pembeli & Masa Berlaku Garansi')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('order_id')
                                ->label('Nomor Pesanan (Opsional)')
                                ->relationship('order', 'order_number')
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    $order = $state ? Order::find($state) : null;
                                    if ($order) {
                                        $set('customer_name', $order->customer_name);
                                        $set('customer_phone', $order->customer_phone);
                                    }
                                }),
                            TextInput::make('customer_name')
                                ->label('Nama Pembeli')
                                ->maxLength(150),
                            TextInput::make('customer_phone')
                                ->label('No. HP / WhatsApp')
                                ->maxLength(40),
                        ]),
                        Grid::make(3)->schema([
                            Select::make('warranty_label')
                                ->label('Durasi Garansi')
                                ->options([
                                    'Tidak ada' => 'Tidak ada',
                                    '1 minggu' => '1 minggu',
                                    '6 Bulan' => '6 Bulan',
                                    '1 Tahun' => '1 Tahun',
                                ])
                                ->default('1 Tahun')
                                ->live()
                                ->native(false)
                                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                    $start = $get('warranty_started_at') ?: now();
                                    $expiry = ProductSerial::resolveWarrantyExpiry(
                                        $state,
                                        \Carbon\Carbon::parse($start)
                                    );
                                    $set('warranty_expires_at', $expiry?->toDateTimeString());
                                }),
                            DateTimePicker::make('warranty_started_at')
                                ->label('Mulai Garansi')
                                ->default(now())
                                ->live()
                                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                    if (! $state) {
                                        return;
                                    }
                                    $expiry = ProductSerial::resolveWarrantyExpiry(
                                        $get('warranty_label'),
                                        \Carbon\Carbon::parse($state)
                                    );
                                    $set('warranty_expires_at', $expiry?->toDateTimeString());
                                }),
                            DateTimePicker::make('warranty_expires_at')
                                ->label('Garansi Berakhir'),
                        ]),
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('serial_number')
                    ->label('Nomor Seri (S/N)')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->fontFamily('mono'),
                TextColumn::make('product_name')
                    ->label('Produk')
                    ->searchable()
                    ->limit(35)
                    ->description(fn (ProductSerial $record): ?string => $record->variant_label),
                TextColumn::make('customer_name')
                    ->label('Pembeli')
                    ->searchable()
                    ->placeholder('-')
                    ->description(fn (ProductSerial $record): ?string => $record->customer_phone),
                TextColumn::make('order.order_number')
                    ->label('No. Order')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('warranty_label')
                    ->label('Garansi')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('warranty_expires_at')
                    ->label('Berakhir')
                    ->date('d M Y')
                    ->sortable()
                    ->badge()
                    ->color(fn (ProductSerial $record): string => match ($record->warranty_status) {
                        'active' => 'success',
                        'expired' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ProductSerial::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'sold' => 'success',
                        'in_stock' => 'info',
                        'in_service' => 'warning',
                        'void' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('claims_count')
                    ->label('Klaim')
                    ->counts('claims')
                    ->badge()
                    ->color('warning'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Unit')
                    ->options(ProductSerial::STATUSES),
                SelectFilter::make('source')
                    ->label('Sumber')
                    ->options(ProductSerial::SOURCES),
                SelectFilter::make('warranty_state')
                    ->label('Status Garansi')
                    ->options([
                        'active' => 'Garansi Aktif',
                        'expired' => 'Sudah Berakhir',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'active' => $query->where('status', '!=', 'void')->where('warranty_expires_at', '>', now()),
                            'expired' => $query->where('warranty_expires_at', '<=', now()),
                            default => $query,
                        };
                    }),
            ])
            ->recordActions([
                Action::make('printLabel')
                    ->label('Label 50x30')
                    ->icon(Heroicon::Printer)
                    ->color('gray')
                    ->url(fn (ProductSerial $record): string => route('admin.serials.print-label', ['ids' => $record->id]))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('printSelectedLabels')
                        ->label('Cetak Label Terpilih (50x30mm)')
                        ->icon(Heroicon::Printer)
                        ->color('success')
                        ->action(function (Collection $records) {
                            $ids = $records->pluck('id')->implode(',');

                            return redirect()->away(route('admin.serials.print-label', ['ids' => $ids]));
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ClaimsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductSerials::route('/'),
            'create' => CreateProductSerial::route('/create'),
            'edit' => EditProductSerial::route('/{record}/edit'),
        ];
    }
}
