<?php

namespace App\Filament\Resources\EquipmentBundles\Tables;

use App\Filament\Resources\EquipmentBundles\EquipmentBundleResource;
use App\Models\Category;
use App\Models\EquipmentBundle;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EquipmentBundlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                ImageColumn::make('banner_image')
                    ->label('Banner')
                    ->disk('public')
                    ->checkFileExistence(false)
                    ->defaultImageUrl(fn () => asset('brand/logo-circle.png')),

                TextColumn::make('name')
                    ->label('Nama Paket Bundling')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->url(fn (EquipmentBundle $record): string => EquipmentBundleResource::getUrl('edit', ['record' => $record])),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->formatStateUsing(function ($state): string {
                        if (is_array($state)) {
                            return (string) ($state[app()->getLocale()] ?? $state['id'] ?? $state['en'] ?? reset($state) ?? '-');
                        }

                        return (string) ($state ?: '-');
                    })
                    ->badge()
                    ->color('primary')
                    ->placeholder('-'),

                TextColumn::make('slots_count')
                    ->counts('slots')
                    ->label('Jumlah Slot')
                    ->badge()
                    ->color('info'),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->options(fn (): array => Category::query()
                        ->orderBy('sort_order')
                        ->get()
                        ->mapWithKeys(function (Category $c) {
                            $name = $c->name;
                            if (is_array($name)) {
                                $name = $name[app()->getLocale()] ?? $name['id'] ?? $name['en'] ?? reset($name) ?? '';
                            }

                            return [$c->id => (string) $name];
                        })
                        ->all()),
            ])
            ->recordActions([
                Action::make('lihat_web')
                    ->label('Lihat di Web')
                    ->icon(Heroicon::ArrowTopRightOnSquare)
                    ->url(fn (EquipmentBundle $record): string => route('bundles.show', $record->slug), shouldOpenInNewTab: true),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
