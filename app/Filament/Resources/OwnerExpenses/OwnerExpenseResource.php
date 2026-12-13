<?php

namespace App\Filament\Resources\OwnerExpenses;

use App\Filament\Resources\OwnerExpenses\Pages\CreateOwnerExpense;
use App\Filament\Resources\OwnerExpenses\Pages\EditOwnerExpense;
use App\Filament\Resources\OwnerExpenses\Pages\ListOwnerExpenses;
use App\Models\PosCashFlow;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class OwnerExpenseResource extends Resource
{
    protected static ?string $model = PosCashFlow::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptRefund;

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?string $navigationLabel = 'Transaksi Pengeluaran';

    protected static ?string $modelLabel = 'Transaksi Pengeluaran';

    protected static ?string $pluralModelLabel = 'Transaksi Pengeluaran';

    protected static ?string $slug = 'transaksi-pengeluaran';

    protected static ?int $navigationSort = 6;

    public static function canAccess(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        return (bool) ($user && $user->isOwner());
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function canCreate(): bool
    {
        return static::canAccess();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canAccess();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canAccess();
    }

    public static function canDeleteAny(): bool
    {
        return static::canAccess();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', 'out')
            ->where('source', PosCashFlow::SOURCE_OWNER_ADMIN);
    }

    public static function routineCategories(): array
    {
        return [
            'listrik_air' => 'Listrik, Air & Utilitas',
            'sewa' => 'Sewa Tempat / Ruko',
            'internet' => 'Internet & Telepon',
            'gaji' => 'Upah & Gaji Karyawan',
            'operasional' => 'Operasional Toko',
            'bahan_baku' => 'Bahan Baku / Perlengkapan',
            'kebersihan' => 'Kebersihan & Perawatan',
            'transport' => 'Transport / Logistik / Bensin',
            'iklan_marketing' => 'Iklan & Marketing',
            'pajak_perizinan' => 'Pajak, Iuran & Perizinan',
            'lainnya' => 'Pengeluaran Rutin Lainnya',
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pengeluaran Rutin Owner')
                    ->description('Catat pengeluaran rutin operasional toko. Data otomatis masuk ke Laporan Keuangan (Kas Rekening & Tunai).')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('category')
                                    ->label('Kategori Pengeluaran')
                                    ->options(self::routineCategories())
                                    ->required()
                                    ->searchable()
                                    ->default('operasional'),

                                Radio::make('payment_method')
                                    ->label('Sumber / Metode Pembayaran')
                                    ->options([
                                        PosCashFlow::PAYMENT_REKENING => 'Rekening (Transfer / Bank)',
                                        PosCashFlow::PAYMENT_TUNAI => 'Tunai (Kas Cash)',
                                    ])
                                    ->default(PosCashFlow::PAYMENT_REKENING)
                                    ->inline()
                                    ->required(),

                                TextInput::make('amount')
                                    ->label('Nominal Pengeluaran')
                                    ->numeric()
                                    ->minValue(1)
                                    ->prefix('Rp')
                                    ->required()
                                    ->placeholder('150000'),

                                DateTimePicker::make('recorded_at')
                                    ->label('Tanggal & Waktu Transaksi')
                                    ->default(fn () => now())
                                    ->seconds(false)
                                    ->required(),
                            ]),

                        Textarea::make('description')
                            ->label('Keterangan / Rincian Pengeluaran')
                            ->rows(3)
                            ->required()
                            ->placeholder('Contoh: Bayar listrik PLN bulan Desember 2026 / Beli perlengkapan toko...')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('recorded_at', 'desc')
            ->columns([
                TextColumn::make('recorded_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->formatStateUsing(fn (PosCashFlow $record): string => $record->category_label)
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('payment_method')
                    ->label('Pembayaran')
                    ->formatStateUsing(fn (?string $state): string => PosCashFlow::PAYMENT_LABELS[$state ?? PosCashFlow::PAYMENT_TUNAI] ?? 'Tunai')
                    ->badge()
                    ->color(fn (?string $state): string => $state === PosCashFlow::PAYMENT_REKENING ? 'info' : 'success')
                    ->sortable(),

                TextColumn::make('amount')
                    ->label('Nominal')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->weight('bold')
                    ->color('danger')
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Keterangan')
                    ->searchable()
                    ->wrap()
                    ->limit(60),

                TextColumn::make('user.name')
                    ->label('Dicatat Oleh')
                    ->placeholder('Owner')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        PosCashFlow::PAYMENT_REKENING => 'Rekening',
                        PosCashFlow::PAYMENT_TUNAI => 'Tunai',
                    ]),
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(self::routineCategories()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOwnerExpenses::route('/'),
            'create' => CreateOwnerExpense::route('/create'),
            'edit' => EditOwnerExpense::route('/{record}/edit'),
        ];
    }
}
