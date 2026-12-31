<?php

namespace App\Filament\Resources\EquipmentProducts\Tables;

use App\Filament\Resources\EquipmentProducts\EquipmentProductResource;
use App\Models\Category;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class EquipmentProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->defaultPaginationPageOption(15)
            ->paginationPageOptions([10, 15, 25, 50])
            ->searchPlaceholder('Cari Produk / SKU...')
            ->columns([
                ImageColumn::make('primaryImage.path')
                    ->label('Foto')
                    ->disk('public')
                    ->square()
                    ->imageSize(44)
                    ->extraImgAttributes([
                        'class' => 'rounded-md object-cover aspect-square',
                        'loading' => 'lazy',
                    ])
                    ->checkFileExistence(false)
                    ->state(function (Product $record): ?string {
                        $raw = $record->primaryImage?->path
                            ?? $record->images->first(fn ($img) => ! empty($img->path))?->path
                            ?? $record->variants->first(fn ($v) => ! empty($v->image))?->image;

                        if (empty($raw)) {
                            return null;
                        }

                        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
                            return $raw;
                        }

                        $clean = ltrim(preg_replace('#^/?(?:(?:storage|public)/)+#', '', trim($raw)), '/');
                        $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $clean);
                        if ($webp !== $clean && file_exists(public_path('storage/' . $webp))) {
                            return $webp;
                        }

                        return $clean;
                    })
                    ->defaultImageUrl(fn () => asset('brand/logo-circle.png'))
                    ->url(fn (Product $record): string => EquipmentProductResource::getUrl('edit', ['record' => $record])),

                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->url(fn (Product $record): string => EquipmentProductResource::getUrl('edit', ['record' => $record]))
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function (Builder $q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('origin', 'like', "%{$search}%")
                                ->orWhere('process', 'like', "%{$search}%")
                                ->orWhereHas('variants', fn (Builder $vq) => $vq->where('sku', 'like', "%{$search}%"));
                        });
                    })
                    ->sortable()
                    ->weight('semibold')
                    ->color('info')
                    ->wrap()
                    ->description(function (Product $record): string {
                        $specificCat = $record->categories
                            ->first(fn ($c) => $c->parent_id !== null && ! in_array($c->slug, ['alat-kopi', 'semua-alat-kopi'], true))
                            ?? $record->categories->first(fn ($c) => ! in_array($c->slug, ['alat-kopi', 'semua-alat-kopi'], true));

                        $catName = $specificCat?->name;
                        if (is_array($catName)) {
                            $catName = $catName[app()->getLocale()] ?? $catName['id'] ?? $catName['en'] ?? reset($catName) ?? '';
                        }
                        $label = $catName ?: ($record->process ?: ($record->origin ?: 'ALAT KOPI'));
                        $labelStr = strtoupper((string) $label);

                        if ($record->is_consignment) {
                            $vendorName = $record->consignor?->name ?: 'Mitra';

                            return "[TITIP JUAL: {$vendorName}] • {$labelStr}";
                        }

                        return $labelStr;
                    }),

                TextColumn::make('variants_label')
                    ->label('Variant')
                    ->html()
                    ->state(function (Product $record): HtmlString {
                        $variants = $record->variants;
                        if ($variants->isEmpty()) {
                            return new HtmlString('');
                        }
                        if ($variants->count() === 1 && strcasecmp((string) $variants->first()->label, 'Standard') === 0) {
                            return new HtmlString('<div class="h-7 leading-7 text-sm text-gray-400">—</div>');
                        }

                        $lines = $variants->map(function ($v) {
                            $label = e((string) $v->label);

                            return "<div class=\"h-7 leading-7 text-sm text-gray-700 dark:text-gray-200 whitespace-nowrap\">{$label}</div>";
                        })->implode('');

                        return new HtmlString("<div class=\"space-y-1\">{$lines}</div>");
                    }),

                TextColumn::make('variants_sku')
                    ->label('SKU')
                    ->html()
                    ->state(function (Product $record): HtmlString {
                        $variants = $record->variants;
                        if ($variants->isEmpty()) {
                            return new HtmlString('<div class="h-7 leading-7 text-sm text-gray-400">—</div>');
                        }

                        $lines = $variants->map(function ($v) {
                            $sku = ! empty($v->sku) ? e((string) $v->sku) : '—';

                            return "<div class=\"h-7 leading-7 font-mono text-sm text-gray-600 dark:text-gray-300 whitespace-nowrap\">{$sku}</div>";
                        })->implode('');

                        return new HtmlString("<div class=\"space-y-1\">{$lines}</div>");
                    }),

                TextColumn::make('stock')
                    ->label('Qty Stok')
                    ->html()
                    ->sortable()
                    ->tooltip(fn (): ?string => (auth()->user()?->isOwner() ?? false) ? 'Klik untuk ubah stok (Khusus Owner)' : null)
                    ->extraCellAttributes(fn (): array => (auth()->user()?->isOwner() ?? false) ? ['class' => 'cursor-pointer'] : [])
                    ->action(static::makeStockEditAction())
                    ->state(function (Product $record): HtmlString {
                        $variants = $record->variants;

                        if ($record->is_preorder) {
                            if ($variants->isEmpty()) {
                                $isOut = $record->is_out_of_stock;
                                $badge = $isOut
                                    ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-rose-600 text-white">Kosong (PO)</span>'
                                    : '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-600 text-white">Tersedia (PO)</span>';

                                return new HtmlString("<div class=\"h-7 flex items-center\">{$badge}</div>");
                            }

                            $lines = $variants->map(function ($v) use ($record) {
                                $isOut = $record->stock_status === 'out_of_stock';

                                return $isOut
                                    ? '<div class="h-7 flex items-center"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-rose-600 text-white">Kosong (PO)</span></div>'
                                    : '<div class="h-7 flex items-center"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-600 text-white">Tersedia (PO)</span></div>';
                            })->implode('');

                            return new HtmlString("<div class=\"space-y-1\">{$lines}</div>");
                        }

                        if ($variants->isEmpty()) {
                            $qty = (int) ($record->stock ?? 0);
                            if ($qty <= 1) {
                                return new HtmlString("<div class=\"h-7 flex items-center\"><span class=\"inline-flex items-center justify-center min-w-[24px] px-2 py-0.5 rounded text-sm font-bold bg-amber-500 text-white\">{$qty}</span></div>");
                            }

                            return new HtmlString("<div class=\"h-7 leading-7 text-sm font-semibold text-gray-800 dark:text-gray-200\">{$qty}</div>");
                        }

                        $lines = $variants->map(function ($v) {
                            $qty = (int) ($v->stock ?? 0);
                            if ($qty <= 1) {
                                return "<div class=\"h-7 flex items-center\"><span class=\"inline-flex items-center justify-center min-w-[24px] px-2 py-0.5 rounded text-sm font-bold bg-amber-500 text-white\">{$qty}</span></div>";
                            }

                            return "<div class=\"h-7 leading-7 text-sm font-semibold text-gray-800 dark:text-gray-200\">{$qty}</div>";
                        })->implode('');

                        return new HtmlString("<div class=\"space-y-1\">{$lines}</div>");
                    }),

                TextColumn::make('variants_cost_price')
                    ->label('Harga Beli')
                    ->html()
                    ->tooltip('Klik untuk edit harga beli')
                    ->extraCellAttributes(['class' => 'cursor-pointer'])
                    ->action(static::makeVariantPriceEditAction(
                        name: 'editCostPrice',
                        heading: 'Edit Harga Beli',
                        field: 'cost_price',
                        syncProductMinMax: false,
                    ))
                    ->state(function (Product $record): HtmlString {
                        $variants = $record->variants;
                        if ($variants->isEmpty()) {
                            return new HtmlString('<div class="h-7 leading-7 text-sm text-gray-400 hover:text-primary-600"><span class="border-b border-dashed border-gray-400/60 pb-0.5">0,00</span></div>');
                        }

                        $lines = $variants->map(function ($v) {
                            $cost = number_format((float) ($v->cost_price ?? 0), 2, ',', '.');

                            return "<div class=\"h-7 leading-7 text-sm text-gray-700 dark:text-gray-200 hover:text-primary-600 whitespace-nowrap\"><span class=\"border-b border-dashed border-gray-400/60 pb-0.5\">{$cost}</span></div>";
                        })->implode('');

                        return new HtmlString("<div class=\"space-y-1\">{$lines}</div>");
                    }),

                TextColumn::make('min_price')
                    ->label('Harga Jual di Toko')
                    ->html()
                    ->sortable()
                    ->tooltip('Klik untuk edit harga jual')
                    ->extraCellAttributes(['class' => 'cursor-pointer'])
                    ->action(static::makeVariantPriceEditAction(
                        name: 'editSellingPrice',
                        heading: 'Edit Harga Jual di Toko',
                        field: 'price',
                        syncProductMinMax: true,
                    ))
                    ->state(function (Product $record): HtmlString {
                        $variants = $record->variants;
                        if ($variants->isEmpty()) {
                            $price = number_format((float) ($record->min_price ?? 0), 2, ',', '.');

                            return new HtmlString("<div class=\"h-7 leading-7 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-primary-600 whitespace-nowrap\"><span class=\"border-b border-dashed border-gray-400/60 pb-0.5\">{$price}</span></div>");
                        }

                        $lines = $variants->map(function ($v) {
                            $price = number_format((float) ($v->price ?? 0), 2, ',', '.');

                            return "<div class=\"h-7 leading-7 text-sm font-semibold text-gray-800 dark:text-gray-200 hover:text-primary-600 whitespace-nowrap\"><span class=\"border-b border-dashed border-gray-400/60 pb-0.5\">{$price}</span></div>";
                        })->implode('');

                        return new HtmlString("<div class=\"space-y-1\">{$lines}</div>");
                    }),

                TextColumn::make('variants_weight')
                    ->label('Berat')
                    ->visibleFrom('md')
                    ->html()
                    ->tooltip('Klik untuk edit berat')
                    ->extraCellAttributes(['class' => 'cursor-pointer'])
                    ->action(static::makeVariantPriceEditAction(
                        name: 'editWeight',
                        heading: 'Edit Berat Produk',
                        field: 'weight_grams',
                        syncProductMinMax: false,
                        unit: 'gr',
                        isSuffix: true,
                        successMessage: 'Berat produk berhasil diperbarui',
                    ))
                    ->state(function (Product $record): HtmlString {
                        $variants = $record->variants;
                        if ($variants->isEmpty()) {
                            return new HtmlString('<div class="h-7 leading-7 text-sm text-gray-400">—</div>');
                        }

                        $lines = $variants->map(function ($v) {
                            $w = (int) ($v->weight_grams ?? 0);
                            $formatted = $w > 0 ? number_format($w, 0, ',', '.') . ' gr' : '—';

                            return "<div class=\"h-7 leading-7 text-sm text-gray-600 dark:text-gray-300 hover:text-primary-600 whitespace-nowrap\"><span class=\"border-b border-dashed border-gray-400/60 pb-0.5\">{$formatted}</span></div>";
                        })->implode('');

                        return new HtmlString("<div class=\"space-y-1\">{$lines}</div>");
                    }),
            ])
            ->filters([
                Filter::make('categories')
                    ->schema(function (): array {
                        $options = Cache::remember('equipment_filter_categories', 300, fn (): array => Category::query()
                            ->get(['id', 'name', 'slug'])
                            ->mapWithKeys(function (Category $cat): array {
                                $label = is_array($cat->name)
                                    ? (string) ($cat->name['id'] ?? $cat->name['en'] ?? (reset($cat->name) ?: $cat->slug ?: 'Kategori'))
                                    : (string) ($cat->name ?: $cat->slug ?: 'Kategori');

                                return [$cat->id => $label];
                            })
                            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                            ->all());

                        return [
                            Select::make('value')
                                ->label('Kategori')
                                ->placeholder('Semua')
                                ->options($options)
                                ->searchable(),
                        ];
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if (! $value) {
                            return $query;
                        }

                        return $query->whereHas('categories', fn (Builder $cq) => $cq->where('categories.id', (int) $value));
                    })
                    ->indicateUsing(function (array $data): array {
                        $value = $data['value'] ?? null;
                        if (! $value) {
                            return [];
                        }

                        $options = Cache::get('equipment_filter_categories', []);
                        $label = $options[$value] ?? $value;

                        return ["Kategori: {$label}"];
                    }),

                Filter::make('origin')
                    ->schema(function (): array {
                        $options = Cache::remember('equipment_filter_origins', 300, fn (): array => Product::query()
                            ->where('series', 'alat-kopi')
                            ->whereNotNull('origin')
                            ->where('origin', '!=', '')
                            ->distinct()
                            ->orderBy('origin')
                            ->pluck('origin', 'origin')
                            ->all());

                        return [
                            Select::make('value')
                                ->label('Brand')
                                ->placeholder('Semua')
                                ->options($options)
                                ->searchable(),
                        ];
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if (! $value) {
                            return $query;
                        }

                        return $query->where('origin', $value);
                    })
                    ->indicateUsing(function (array $data): array {
                        $value = $data['value'] ?? null;
                        if (! $value) {
                            return [];
                        }

                        return ["Brand: {$value}"];
                    }),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'archived' => 'Arsip',
                        'preorder' => 'Pre-Order',
                        'non_preorder' => 'Non Pre-Order',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if ($value === 'preorder') {
                            return $query->where(function (Builder $q): Builder {
                                return $q->where('is_preorder', true)
                                    ->orWhere('stock_status', 'pre_order');
                            });
                        }

                        if ($value === 'non_preorder') {
                            return $query->where(function (Builder $q): Builder {
                                return $q->where(function (Builder $sub): Builder {
                                    return $sub->where('is_preorder', false)
                                        ->orWhereNull('is_preorder');
                                })->where(function (Builder $sub): Builder {
                                    return $sub->where('stock_status', '!=', 'pre_order')
                                        ->orWhereNull('stock_status');
                                });
                            });
                        }

                        if (in_array($value, ['active', 'archived'], true)) {
                            return $query->where('status', $value);
                        }

                        return $query;
                    }),

                SelectFilter::make('consignment')
                    ->label('Kepemilikan')
                    ->options([
                        'owned' => 'Milik Toko (Stok Sendiri)',
                        'consignment' => 'Konsinyasi (Titip Jual)',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if ($value === 'consignment') {
                            return $query->where('is_consignment', true);
                        }
                        if ($value === 'owned') {
                            return $query->where(fn (Builder $q) => $q->where('is_consignment', false)->orWhereNull('is_consignment'));
                        }

                        return $query;
                    }),
            ])
            ->filtersLayout(\Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->recordUrl(null)
            ->recordActions([
                ActionGroup::make([
                    Action::make('salin')
                        ->label('Salin')
                        ->icon(Heroicon::DocumentDuplicate)
                        ->requiresConfirmation()
                        ->modalHeading('Salin Produk?')
                        ->modalDescription('Produk beserta varian, kategori, dan foto akan disalin sebagai produk baru.')
                        ->action(function (Product $record) {
                            $copy = DB::transaction(function () use ($record) {
                                $record->load(['variants', 'categories', 'images']);

                                $baseName = $record->name.' (Salinan)';
                                $baseSlug = Str::slug($baseName);
                                $slug = $baseSlug;
                                $i = 1;
                                while (Product::where('slug', $slug)->exists()) {
                                    $slug = "{$baseSlug}-{$i}";
                                    $i++;
                                }

                                $copy = $record->replicate(['slug']);
                                $copy->name = $baseName;
                                $copy->slug = $slug;
                                $copy->stock = 0;
                                $copy->stock_status = $copy->is_preorder ? 'pre_order' : 'out_of_stock';
                                $copy->save();

                                $copy->categories()->sync($record->categories->pluck('id')->all());

                                foreach ($record->variants as $v) {
                                    $vCopy = $v->replicate();
                                    $vCopy->product_id = $copy->id;
                                    $vCopy->stock = 0;
                                    $vCopy->stock_status = $copy->is_preorder ? $v->stock_status : 'out_of_stock';
                                    if (! empty($v->sku)) {
                                        $vCopy->sku = $v->sku.'-COPY';
                                    }
                                    $vCopy->save();
                                }

                                foreach ($record->images as $img) {
                                    $imgCopy = $img->replicate();
                                    $imgCopy->product_id = $copy->id;
                                    $imgCopy->save();
                                }

                                return $copy;
                            });

                            Notification::make()
                                ->title('Produk Berhasil Disalin')
                                ->success()
                                ->send();

                            return redirect(EquipmentProductResource::getUrl('edit', ['record' => $copy]));
                        }),

                    Action::make('cek_web')
                        ->label('Cek produk di web')
                        ->icon(Heroicon::ArrowTopRightOnSquare)
                        ->url(fn (Product $record): string => route('shop.show', $record->slug), shouldOpenInNewTab: true),

                    EditAction::make()
                        ->label('Edit'),

                    DeleteAction::make()
                        ->label('Hapus'),
                ])
                    ->label('Kelola')
                    ->icon(Heroicon::ChevronDown)
                    ->button()
                    ->size('sm')
                    ->color('gray'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function makeVariantPriceEditAction(
        string $name,
        string $heading,
        string $field,
        bool $syncProductMinMax,
        string $unit = 'Rp',
        bool $isSuffix = false,
        ?string $successMessage = null,
    ): Action {
        return Action::make($name)
            ->modalHeading(fn (Product $record): string => "{$heading} — {$record->name}")
            ->modalSubmitActionLabel('Simpan')
            ->modalWidth('md')
            ->schema(function (Product $record) use ($field, $syncProductMinMax, $unit, $isSuffix): array {
                $variants = $record->variants;
                if ($variants->isEmpty()) {
                    if (! $syncProductMinMax) {
                        return [];
                    }

                    return [
                        TextInput::make('min_price')
                            ->label('Harga Jual di Toko (Rp)')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->default((int) round((float) ($record->min_price ?? 0)))
                            ->required(),
                    ];
                }

                $singleStandard = $variants->count() === 1 && ($variants->first()->label === 'Standard' || empty($variants->first()->label));

                return $variants->map(function ($variant) use ($field, $singleStandard, $unit, $isSuffix): TextInput {
                    $baseLabel = $singleStandard ? ($field === 'weight_grams' ? 'Berat' : 'Nominal') : $variant->label;
                    $input = TextInput::make("variant_{$variant->id}")
                        ->label("{$baseLabel} ({$unit})")
                        ->numeric()
                        ->minValue(0)
                        ->default((int) round((float) ($variant->{$field} ?? 0)))
                        ->required();

                    return $isSuffix ? $input->suffix($unit) : $input->prefix($unit);
                })->all();
            })
            ->action(function (Product $record, array $data) use ($field, $syncProductMinMax, $successMessage): void {
                $variants = $record->variants;

                if ($variants->isEmpty()) {
                    if ($syncProductMinMax && isset($data['min_price'])) {
                        $val = (float) $data['min_price'];
                        $record->min_price = $val;
                        $record->max_price = $val;
                        $record->save();
                    }
                } else {
                    $castVal = $field === 'weight_grams'
                        ? fn ($v) => (int) round((float) $v)
                        : fn ($v) => (float) $v;

                    foreach ($variants as $variant) {
                        $key = "variant_{$variant->id}";
                        if (array_key_exists($key, $data)) {
                            $variant->update([$field => $castVal($data[$key])]);
                        }
                    }

                    if ($syncProductMinMax) {
                        $prices = $record->variants()->pluck('price')->map(fn ($p) => (float) $p)->all();
                        if (! empty($prices)) {
                            $record->min_price = min($prices);
                            $record->max_price = max($prices);
                            $record->save();
                        }
                    }
                }

                Notification::make()
                    ->title($successMessage ?? ($syncProductMinMax ? 'Harga jual berhasil diperbarui' : 'Harga beli berhasil diperbarui'))
                    ->success()
                    ->send();
            });
    }

    private static function makeStockEditAction(): Action
    {
        return Action::make('editStock')
            ->disabled(fn (): bool => ! (auth()->user()?->isOwner() ?? false))
            ->modalHeading(fn (Product $record): string => "Ubah Stok — {$record->name}")
            ->modalSubmitActionLabel('Simpan')
            ->modalWidth('md')
            ->schema(function (Product $record): array {
                if ($record->is_preorder) {
                    return [
                        Select::make('stock_status')
                            ->label('Status Stok (Pre-Order)')
                            ->options([
                                'pre_order' => 'Tersedia (Pre-Order)',
                                'out_of_stock' => 'Kosong / Habis',
                            ])
                            ->default($record->stock_status === 'out_of_stock' ? 'out_of_stock' : 'pre_order')
                            ->required(),
                    ];
                }

                $variants = $record->variants;
                if ($variants->isEmpty()) {
                    return [
                        TextInput::make('stock')
                            ->label('Qty Stok (Pcs)')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->suffix('Pcs')
                            ->default((int) ($record->stock ?? 0))
                            ->required(),
                    ];
                }

                $singleStandard = $variants->count() === 1 && ($variants->first()->label === 'Standard' || empty($variants->first()->label));

                return $variants->map(function ($variant) use ($singleStandard): TextInput {
                    $label = $singleStandard
                        ? 'Qty Stok'
                        : $variant->label.(! empty($variant->sku) ? " ({$variant->sku})" : '');

                    return TextInput::make("variant_{$variant->id}")
                        ->label($label)
                        ->numeric()
                        ->integer()
                        ->minValue(0)
                        ->suffix('Pcs')
                        ->default((int) ($variant->stock ?? 0))
                        ->required();
                })->all();
            })
            ->action(function (Product $record, array $data): void {
                if (! (auth()->user()?->isOwner() ?? false)) {
                    Notification::make()
                        ->title('Akses ditolak')
                        ->body('Hanya Owner yang dapat mengubah stok.')
                        ->danger()
                        ->send();

                    return;
                }

                if ($record->is_preorder) {
                    $status = ($data['stock_status'] ?? 'pre_order') === 'out_of_stock' ? 'out_of_stock' : 'pre_order';
                    $record->stock_status = $status;
                    $record->save();

                    foreach ($record->variants as $variant) {
                        $variant->stock_status = $status;
                        $variant->save();
                    }
                } else {
                    $variants = $record->variants;
                    if ($variants->isEmpty()) {
                        $qty = max(0, (int) ($data['stock'] ?? 0));
                        $record->stock = $qty;
                        $record->stock_status = $qty > 0 ? 'in_stock' : 'out_of_stock';
                        $record->save();
                    } else {
                        foreach ($variants as $variant) {
                            $key = "variant_{$variant->id}";
                            if (array_key_exists($key, $data)) {
                                $variant->stock = max(0, (int) $data[$key]);
                                $variant->save();
                            }
                        }
                    }
                }

                Cache::forget('pos_products_catalog_v1');
                Cache::forget('facebook_catalog_feed_xml');
                Cache::forget('facebook_catalog_feed_csv');

                Notification::make()
                    ->title('Stok berhasil diperbarui')
                    ->success()
                    ->send();
            });
    }
}
