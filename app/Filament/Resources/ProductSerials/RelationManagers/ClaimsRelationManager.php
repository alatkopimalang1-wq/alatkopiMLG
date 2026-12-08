<?php

namespace App\Filament\Resources\ProductSerials\RelationManagers;

use App\Models\WarrantyClaim;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClaimsRelationManager extends RelationManager
{
    protected static string $relationship = 'claims';

    protected static ?string $title = 'Riwayat Klaim & Servis Garansi';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(2)->schema([
                    TextInput::make('claim_number')
                        ->label('Nomor Klaim')
                        ->default(fn () => WarrantyClaim::generateClaimNumber())
                        ->required()
                        ->unique(ignoreRecord: true),
                    Select::make('status')
                        ->label('Status Servis')
                        ->options(WarrantyClaim::STATUSES)
                        ->default('received')
                        ->required()
                        ->native(false),
                ]),
                Grid::make(2)->schema([
                    TextInput::make('customer_name')
                        ->label('Nama Pelanggan')
                        ->default(fn () => $this->getOwnerRecord()->customer_name),
                    TextInput::make('customer_phone')
                        ->label('No. HP / WhatsApp')
                        ->default(fn () => $this->getOwnerRecord()->customer_phone),
                ]),
                Grid::make(2)->schema([
                    DateTimePicker::make('reported_at')
                        ->label('Tanggal Masuk')
                        ->default(now())
                        ->required(),
                    DateTimePicker::make('completed_at')
                        ->label('Tanggal Selesai'),
                ]),
                Textarea::make('issue_description')
                    ->label('Keluhan / Kerusakan')
                    ->required()
                    ->rows(2),
                Textarea::make('diagnosis')
                    ->label('Hasil Pengecekan Teknisi')
                    ->rows(2),
                Textarea::make('resolution')
                    ->label('Tindakan / Solusi')
                    ->rows(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('claim_number')
                    ->label('No. Klaim')
                    ->fontFamily('mono')
                    ->weight('bold'),
                TextColumn::make('reported_at')
                    ->label('Tgl Masuk')
                    ->date('d M Y'),
                TextColumn::make('issue_description')
                    ->label('Keluhan')
                    ->limit(40),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => WarrantyClaim::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'received' => 'info',
                        'diagnosing', 'repairing' => 'warning',
                        'completed' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('completed_at')
                    ->label('Selesai')
                    ->date('d M Y')
                    ->placeholder('-'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Klaim Servis')
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['handled_by'] = auth()->id();

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
