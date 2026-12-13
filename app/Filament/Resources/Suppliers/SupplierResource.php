<?php

namespace App\Filament\Resources\Suppliers;

use App\Filament\Resources\Suppliers\Pages\CreateSupplier;
use App\Filament\Resources\Suppliers\Pages\EditSupplier;
use App\Filament\Resources\Suppliers\Pages\ListSuppliers;
use App\Models\Supplier;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

use Illuminate\Database\Eloquent\Model;

class SupplierResource extends Resource
{
    protected static ?string $model = Supplier::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Truck;

    protected static string|\UnitEnum|null $navigationGroup = 'Katalog & Toko';

    protected static ?string $navigationLabel = 'Daftar Suplier';

    protected static ?string $modelLabel = 'Suplier';

    protected static ?string $pluralModelLabel = 'Daftar Suplier';

    protected static ?string $slug = 'suplier';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canAccess(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return $user->id === 1
            || $user->isOwner()
            || $user->isAdmin()
            || $user->isEditor()
            || $user->isKasir();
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

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Suplier / Vendor')
                    ->description('Data kontak dan alamat suplier untuk pembelian stok dan pengadaan barang.')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Suplier / Perusahaan')
                                ->placeholder('Contoh: PT Kopi Nusantara / Distributor Mesin')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('contact_person')
                                ->label('Nama PIC / Sales')
                                ->placeholder('Contoh: Bapak Andi')
                                ->maxLength(120),
                            TextInput::make('phone')
                                ->label('No. Telepon / WhatsApp')
                                ->placeholder('0812xxxxxxxx')
                                ->tel()
                                ->maxLength(50),
                            TextInput::make('email')
                                ->label('Email')
                                ->email()
                                ->placeholder('sales@suplier.com')
                                ->maxLength(255),
                            TextInput::make('city')
                                ->label('Kota / Kabupaten')
                                ->placeholder('Contoh: Surabaya')
                                ->maxLength(120),
                        ]),
                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->rows(2)
                            ->placeholder('Alamat kantor atau gudang suplier...'),
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(2)
                            ->placeholder('Informasi rekening, syarat pembayaran (TOP), atau catatan lain...'),
                        Toggle::make('is_active')
                            ->label('Suplier Aktif')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Suplier')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('contact_person')
                    ->label('PIC / Sales')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('phone')
                    ->label('No. HP / WA')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('city')
                    ->label('Kota')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(40)
                    ->placeholder('-')
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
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
            'index' => ListSuppliers::route('/'),
            'create' => CreateSupplier::route('/create'),
            'edit' => EditSupplier::route('/{record}/edit'),
        ];
    }
}
