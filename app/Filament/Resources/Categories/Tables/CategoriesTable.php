<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name.id')
                    ->label('Nama Kategori')
                    ->searchable()
                    ->sortable()
                    ->html()
                    ->formatStateUsing(function ($state, Category $record) {
                        $name = is_array($record->name)
                            ? ($record->name['id'] ?? $record->name['en'] ?? $state)
                            : ($state ?? $record->name);

                        // Hitung kedalaman hirarki kategori
                        $depth = 0;
                        $cursor = $record;
                        while ($cursor->parent_id && $cursor->relationLoaded('parent') && $cursor->parent) {
                            $depth++;
                            $cursor = $cursor->parent;
                        }
                        if ($depth === 0 && $record->parent_id) {
                            $depth = 1;
                        }

                        if ($depth > 0) {
                            $paddingRem = number_format($depth * 1.75, 2, '.', '');

                            return '<div style="padding-left: ' . $paddingRem . 'rem;" class="inline-flex items-center gap-2 py-0.5">
                                <span class="text-gray-400 dark:text-gray-500 font-mono text-sm select-none">↳</span>
                                <span class="font-normal text-sm text-gray-700 dark:text-gray-200">' . e($name) . '</span>
                            </div>';
                        }

                        return '<div class="inline-flex items-center gap-1.5 py-0.5 font-bold text-gray-950 dark:text-white text-sm">
                            <span>' . e($name) . '</span>
                        </div>';
                    }),
                TextColumn::make('slug')
                    ->searchable()
                    ->sortable()
                    ->visibleFrom('md'),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable()
                    ->visibleFrom('md'),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->button()
                    ->color('primary')
                    ->size('xs'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultPaginationPageOption(50)
            ->paginationPageOptions([25, 50, 100, 'all']);
    }
}
