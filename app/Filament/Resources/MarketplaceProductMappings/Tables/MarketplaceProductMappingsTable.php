<?php

namespace App\Filament\Resources\MarketplaceProductMappings\Tables;

use App\Filament\Support\ProductSelectOptions;
use App\Models\FixedBundle;
use App\Models\MarketplaceProductMapping;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\MarketplaceSuggestionService;
use App\Services\TikTokShopService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MarketplaceProductMappingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. FOTO PRODUK MARKETPLACE
                ImageColumn::make('marketplace_image_url')
                    ->label('')
                    ->square()
                    ->imageSize(44)
                    ->extraImgAttributes([
                        'class' => 'rounded-md object-cover aspect-square',
                    ])
                    ->grow(false)
                    ->defaultImageUrl(asset('brand/logo-circle.png')),

                // 2. PLATFORM MARKETPLACE
                TextColumn::make('platform')
                    ->label('Marketplace')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'shopee' => 'Shopee',
                        'tiktok' => 'TikTok Shop',
                        default => ucfirst((string) $state),
                    })
                    ->color(fn (?string $state) => match ($state) {
                        'shopee' => 'warning',
                        'tiktok' => 'info',
                        default => 'gray',
                    })
                    ->sortable()
                    ->grow(false),

                // 3. PRODUK MARKETPLACE (Nama + Varian + SKU)
                TextColumn::make('marketplace_product_name')
                    ->label('Produk Marketplace')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(function (MarketplaceProductMapping $record) {
                        $parts = [];
                        if ($record->marketplace_sku_name && ! (is_numeric($record->marketplace_sku_name) && strlen((string) $record->marketplace_sku_name) > 10)) {
                            $parts[] = "Varian: {$record->marketplace_sku_name}";
                        }
                        if ($record->seller_sku) {
                            $parts[] = "SKU: {$record->seller_sku}";
                        }
                        return ! empty($parts) ? implode(' • ', $parts) : null;
                    })
                    ->wrap(),

                // 4. STOK MARKETPLACE
                TextColumn::make('marketplace_stock')
                    ->label('Stok MP')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->alignCenter()
                    ->grow(false),

                // 5. FOTO PRODUK WEBSITE
                ImageColumn::make('website_image_url')
                    ->label('')
                    ->square()
                    ->imageSize(44)
                    ->extraImgAttributes([
                        'class' => 'rounded-md object-cover aspect-square',
                    ])
                    ->grow(false)
                    ->defaultImageUrl(fn (MarketplaceProductMapping $record) => $record->is_connected ? asset('brand/logo-circle.png') : null)
                    ->visibleFrom('md'),

                // 5b. FOTO PRODUK WEBSITE
                ImageColumn::make('website_image_url')
                    ->label('')
                    ->square()
                    ->imageSize(44)
                    ->extraImgAttributes([
                        'class' => 'rounded-md object-cover aspect-square',
                    ])
                    ->grow(false)
                    ->checkFileExistence(false)
                    ->getStateUsing(function (MarketplaceProductMapping $record): ?string {
                        if ($record->is_bundle) {
                            $banner = $record->fixedBundle?->banner_image;
                            if ($banner) {
                                return str_starts_with($banner, 'http') ? $banner : asset('storage/' . ltrim($banner, '/'));
                            }

                            return asset('brand/logo-circle.png');
                        }

                        $prod = $record->is_connected ? $record->product : $record->suggestedProduct;

                        return $prod ? ProductSelectOptions::imageUrl($prod) : null;
                    })
                    ->visibleFrom('md'),

                // 6. PRODUK WEBSITE ALAT KOPI MALANG (Nama + Varian + SKU)
                TextColumn::make('product.name')
                    ->label('Produk Website Alat Kopi Malang')
                    ->getStateUsing(function (MarketplaceProductMapping $record) {
                        if ($record->is_bundle) {
                            return '📦 ' . ($record->fixedBundle?->name ?? 'Paket Bundling');
                        }
                        if ($record->is_connected) {
                            return $record->product?->name;
                        }
                        if ($record->suggestedProduct) {
                            $pct = $record->suggested_score ? round($record->suggested_score * 100) . '%' : '';
                            return "💡 Saran ({$pct}): {$record->suggestedProduct->name}";
                        }
                        return null;
                    })
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color(fn (MarketplaceProductMapping $record) => (! $record->is_connected && $record->suggestedProduct) ? 'info' : 'warning')
                    ->description(function (MarketplaceProductMapping $record) {
                        if (! $record->is_connected) {
                            if ($record->suggestedProduct) {
                                $parts = [];
                                $suggestedVar = \App\Support\VariantHelper::formatLabel($record->suggestedVariant?->label);
                                if ($suggestedVar !== '') {
                                    $parts[] = "Varian Web: {$suggestedVar}";
                                }
                                if ($record->suggestedVariant?->sku) {
                                    $parts[] = "SKU: {$record->suggestedVariant->sku}";
                                }
                                if (! empty($record->sync_message)) {
                                    $parts[] = "[{$record->sync_message}]";
                                } else {
                                    $parts[] = 'Preview (Menunggu Persetujuan)';
                                }
                                return implode(' • ', $parts);
                            }
                            return 'Belum dipasangkan';
                        }
                        if ($record->is_bundle) {
                            $bundle = $record->fixedBundle;
                            if (! $bundle) {
                                return 'Paket tidak ditemukan';
                            }
                            return 'Paket Bundling • ' . $bundle->items->map(fn ($i) => max(1, (int) $i->quantity) . 'x ' . ($i->product?->name ?? 'Produk'))->implode(', ');
                        }
                        $parts = [];
                        $varLabel = \App\Support\VariantHelper::formatLabel($record->variant?->label);
                        if ($varLabel !== '') {
                            $parts[] = "Varian: {$varLabel}";
                        }
                        if ($record->variant?->sku) {
                            $parts[] = "SKU: {$record->variant->sku}";
                        }
                        return ! empty($parts) ? implode(' • ', $parts) : 'Produk Utama';
                    })
                    ->placeholder('Belum Dipasangkan')
                    ->wrap()
                    ->visibleFrom('md'),

                // 6. STOK WEBSITE REAL
                TextColumn::make('website_stock')
                    ->label('Stok Web')
                    ->badge()
                    ->getStateUsing(function (MarketplaceProductMapping $record) {
                        if (! $record->is_connected && $record->suggestedVariant) {
                            return (string) ((int) ($record->suggestedVariant->stock ?? 0));
                        }
                        return $record->website_stock_label;
                    })
                    ->color(function (MarketplaceProductMapping $record) {
                        if (! $record->is_connected) {
                            return $record->suggestedVariant ? 'info' : 'gray';
                        }
                        $webStock = (int) $record->website_stock;
                        if ($webStock <= 0) {
                            return 'danger';
                        }
                        if ((int) $record->marketplace_stock !== $webStock) {
                            return 'warning';
                        }
                        return 'success';
                    })
                    ->tooltip(function (MarketplaceProductMapping $record) {
                        if (! $record->is_connected) {
                            if ($record->suggestedVariant) {
                                return 'Stok website produk saran: ' . (int) ($record->suggestedVariant->stock ?? 0) . ' pcs';
                            }
                            return 'Belum terhubung ke website';
                        }
                        if ((int) $record->marketplace_stock !== (int) $record->website_stock) {
                            return "Stok MP: {$record->marketplace_stock} | Stok Web: {$record->website_stock}. Klik Atur untuk menyamakan.";
                        }
                        return "Stok sama ({$record->website_stock} pcs)";
                    })
                    ->alignCenter()
                    ->grow(false)
                    ->visibleFrom('md'),

                // 7. STATUS
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(function (MarketplaceProductMapping $record) {
                        if ($record->is_connected) {
                            return 'Terhubung';
                        }
                        return $record->suggested_product_id ? 'Menunggu ACC' : 'Belum';
                    })
                    ->color(function (MarketplaceProductMapping $record) {
                        if ($record->is_connected) {
                            return 'success';
                        }
                        return $record->suggested_product_id ? 'info' : 'gray';
                    })
                    ->alignCenter()
                    ->grow(false),
            ])
            ->modifyQueryUsing(fn ($query) => $query
                ->with([
                    'product.primaryImage',
                    'product.images',
                    'variant',
                    'suggestedProduct.primaryImage',
                    'suggestedProduct.images',
                    'suggestedVariant',
                ])
                ->orderByRaw('CASE WHEN product_id IS NULL AND fixed_bundle_id IS NULL AND suggested_product_id IS NOT NULL THEN 0 WHEN product_id IS NULL AND fixed_bundle_id IS NULL THEN 1 ELSE 2 END ASC')
                ->orderByRaw('CASE WHEN product_id IS NULL AND fixed_bundle_id IS NULL THEN -id ELSE 0 END ASC')
                ->orderBy('updated_at', 'asc')
                ->orderBy('id', 'asc'))
            ->filters([
                SelectFilter::make('platform')
                    ->label('Marketplace')
                    ->options([
                        'shopee' => 'Shopee',
                        'tiktok' => 'TikTok Shop',
                    ]),

                SelectFilter::make('sync_status')
                    ->label('Status Sinkronisasi')
                    ->options([
                        'synced' => 'Tersinkron',
                        'pending' => 'Belum Terhubung',
                        'error' => 'Gagal / Error',
                    ]),
            ])
            ->actions([
                Action::make('approveSuggestion')
                    ->label('Terima')
                    ->icon(Heroicon::Check)
                    ->color('success')
                    ->size('xs')
                    ->button()
                    ->visible(fn (MarketplaceProductMapping $record) => ! $record->is_connected && ! empty($record->suggested_product_id))
                    ->action(function (MarketplaceProductMapping $record): void {
                        MarketplaceSuggestionService::approveMapping($record);

                        Notification::make()
                            ->title('Saran Diterima & Terhubung!')
                            ->success()
                            ->send();
                    }),

                Action::make('rejectSuggestion')
                    ->label('Tolak')
                    ->icon(Heroicon::XMark)
                    ->color('danger')
                    ->size('xs')
                    ->button()
                    ->visible(fn (MarketplaceProductMapping $record) => ! $record->is_connected && ! empty($record->suggested_product_id))
                    ->action(function (MarketplaceProductMapping $record): void {
                        MarketplaceSuggestionService::rejectMapping($record);

                        Notification::make()
                            ->title('Saran Ditolak')
                            ->info()
                            ->send();
                    }),

                // Tombol langsung jika belum terhubung
                Action::make('pairQuick')
                    ->label('Hubungkan')
                    ->icon(Heroicon::Link)
                    ->color('warning')
                    ->size('xs')
                    ->button()
                    ->visible(fn (MarketplaceProductMapping $record) => ! $record->is_connected)
                    ->modalHeading("Pasangkan Produk TikTok ke Website")
                    ->modalDescription(function (MarketplaceProductMapping $record) {
                        $variantInfo = $record->marketplace_sku_name ? " (Varian Kemasan: {$record->marketplace_sku_name})" : '';
                        return "Produk TikTok: {$record->marketplace_product_name}{$variantInfo}\nStok di TikTok saat ini: {$record->marketplace_stock}";
                    })
                    ->form(fn (): array => static::getMappingFormSchema())
                    ->action(function (MarketplaceProductMapping $record, array $data): void {
                        $record->update(static::mappingDataFromForm($data));

                        Notification::make()
                            ->title('Produk Berhasil Terhubung!')
                            ->body("Produk TikTok telah dipasangkan ke produk website.")
                            ->success()
                            ->send();
                    }),

                // Group aksi untuk produk yang sudah terhubung
                ActionGroup::make([
                    Action::make('editMapping')
                        ->label('Ubah Hubungan')
                        ->icon(Heroicon::ArrowsRightLeft)
                        ->color('primary')
                        ->modalHeading("Ubah Pasangan Produk TikTok ke Website")
                        ->modalDescription(function (MarketplaceProductMapping $record) {
                            $variantInfo = $record->marketplace_sku_name ? " (Varian: {$record->marketplace_sku_name})" : '';
                            return "Produk TikTok: {$record->marketplace_product_name}{$variantInfo}";
                        })
                        ->form(fn (): array => static::getMappingFormSchema())
                        ->fillForm(fn (MarketplaceProductMapping $record) => [
                            'link_type' => $record->is_bundle ? 'bundle' : 'product',
                            'fixed_bundle_id' => $record->fixed_bundle_id,
                            'product_id' => $record->product_id,
                            'product_variant_id' => $record->product_variant_id,
                            'seller_sku' => $record->seller_sku,
                        ])
                        ->action(function (MarketplaceProductMapping $record, array $data): void {
                            $record->update(static::mappingDataFromForm($data));

                            Notification::make()
                                ->title('Produk Berhasil Diperbarui!')
                                ->body("Pasangan produk TikTok telah diperbarui.")
                                ->success()
                                ->send();
                        }),

                    Action::make('pushStockSingle')
                        ->label(fn (MarketplaceProductMapping $record) => "Kirim Stok Web ({$record->website_stock}) ke {$record->platform_label}")
                        ->icon(Heroicon::ArrowUpTray)
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading(fn (MarketplaceProductMapping $record) => "Kirim Stok Web ke {$record->platform_label}?")
                        ->modalDescription(fn (MarketplaceProductMapping $record) => "Stok di {$record->platform_label} akan diubah menjadi {$record->website_stock} pcs mengikuti stok real website.")
                        ->action(function (MarketplaceProductMapping $record): void {
                            try {
                                $stock = (int) $record->website_stock;
                                if ($record->platform === 'shopee') {
                                    $service = new \App\Services\ShopeeService();
                                    $service->updateSingleSkuInventory(
                                        $record->marketplace_product_id,
                                        $record->marketplace_sku_id,
                                        $stock
                                    );
                                } else {
                                    $service = new TikTokShopService();
                                    $service->updateSingleSkuInventory(
                                        $record->marketplace_product_id,
                                        $record->marketplace_sku_id,
                                        $stock
                                    );
                                }

                                $record->update([
                                    'marketplace_stock' => $stock,
                                    'last_synced_stock' => $stock,
                                    'last_synced_at' => now(),
                                    'sync_status' => 'synced',
                                    'sync_message' => "Stok di {$record->platform_label} berhasil disamakan menjadi {$stock}.",
                                ]);

                                Notification::make()
                                    ->title("Stok {$record->platform_label} Disamakan!")
                                    ->body("Stok sebanyak {$stock} pcs telah berhasil dikirim ke {$record->platform_label}.")
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Gagal Kirim Stok')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('unpair')
                        ->label('Putus Hubungan')
                        ->icon(Heroicon::XMark)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Putuskan Hubungan Produk?')
                        ->modalDescription('Produk TikTok ini akan dilepas dari produk website dan statusnya menjadi Belum Terhubung.')
                        ->action(function (MarketplaceProductMapping $record): void {
                            $record->update([
                                'fixed_bundle_id' => null,
                                'product_id' => null,
                                'product_variant_id' => null,
                                'sync_status' => 'pending',
                                'sync_message' => 'Hubungan produk telah diputus.',
                            ]);

                            Notification::make()
                                ->title('Hubungan Produk Diputus')
                                ->body('Produk kini berstatus Belum Terhubung.')
                                ->info()
                                ->send();
                        }),

                    DeleteAction::make()
                        ->label('Hapus Baris'),
                ])
                ->label('Atur')
                ->icon(Heroicon::EllipsisVertical)
                ->button()
                ->size('xs')
                ->color('gray')
                ->visible(fn (MarketplaceProductMapping $record) => $record->is_connected),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approveSelected')
                        ->label('Terima Saran Terpilih')
                        ->icon(Heroicon::Check)
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records): void {
                            $approved = 0;
                            foreach ($records as $record) {
                                if (! $record->is_connected && MarketplaceSuggestionService::approveMapping($record)) {
                                    $approved++;
                                }
                            }

                            Notification::make()
                                ->title("{$approved} Saran Diterima & Terhubung!")
                                ->success()
                                ->send();
                        }),
                    BulkAction::make('rejectSelected')
                        ->label('Tolak Saran Terpilih')
                        ->icon(Heroicon::XMark)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records): void {
                            $rejected = 0;
                            foreach ($records as $record) {
                                if (! $record->is_connected && $record->suggested_product_id) {
                                    MarketplaceSuggestionService::rejectMapping($record);
                                    $rejected++;
                                }
                            }

                            Notification::make()
                                ->title("{$rejected} Saran Ditolak")
                                ->info()
                                ->send();
                        }),
                ]),
            ]);
    }

    /**
     * Shared form schema for pairing / editing a marketplace-to-website product mapping.
     *
     * @return array<int, \Filament\Schemas\Components\Component>
     */
    protected static function getMappingFormSchema(): array
    {
        return [
            ToggleButtons::make('link_type')
                ->label('Hubungkan ke')
                ->options([
                    'product' => 'Produk Satuan',
                    'bundle' => 'Paket Bundling',
                ])
                ->icons([
                    'product' => Heroicon::Cube,
                    'bundle' => Heroicon::ArchiveBox,
                ])
                ->default('product')
                ->inline()
                ->live()
                ->required(),

            Select::make('fixed_bundle_id')
                ->label('Pilih Paket Bundling')
                ->options(fn (): array => static::getBundleSelectOptions())
                ->allowHtml()
                ->searchable()
                ->visible(fn ($get) => $get('link_type') === 'bundle')
                ->required(fn ($get) => $get('link_type') === 'bundle')
                ->helperText('Stok di marketplace = jumlah paket utuh yang bisa dirakit dari stok komponen. Saat paket terjual, stok setiap produk komponen ikut berkurang.'),

            Select::make('product_id')
                ->label('Pilih Produk di Website Alat Kopi Malang')
                ->options(static::getWebsiteProductSelectOptions())
                ->allowHtml()
                ->searchable()
                ->reactive()
                ->visible(fn ($get) => $get('link_type') !== 'bundle')
                ->required(fn ($get) => $get('link_type') !== 'bundle')
                ->afterStateUpdated(fn ($set) => $set('product_variant_id', null)),

            Select::make('product_variant_id')
                ->label('Pilih Varian Kemasan Website')
                ->options(function ($get) {
                    $productId = $get('product_id');
                    if (! $productId) {
                        return [];
                    }

                    return ProductVariant::where('product_id', $productId)
                        ->pluck('label', 'id')
                        ->toArray();
                })
                ->searchable()
                ->visible(fn ($get) => $get('link_type') !== 'bundle')
                ->placeholder('Pilih Varian (200g Biji, 1kg Bubuk, dll.)'),

            TextInput::make('seller_sku')
                ->label('SKU Penjual (Opsional)')
                ->helperText('Kode unik SKU penjual untuk otomatisasi pesanan masuk.'),
        ];
    }

    /**
     * Ubah data form pemetaan menjadi atribut mapping (produk satuan atau paket bundling).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected static function mappingDataFromForm(array $data): array
    {
        $isBundle = ($data['link_type'] ?? 'product') === 'bundle';

        return [
            'fixed_bundle_id' => $isBundle ? ($data['fixed_bundle_id'] ?? null) : null,
            'product_id' => $isBundle ? null : ($data['product_id'] ?? null),
            'product_variant_id' => $isBundle ? null : (($data['product_variant_id'] ?? null) ?: null),
            'seller_sku' => $data['seller_sku'] ?? null,
            'sync_status' => 'synced',
            'sync_message' => $isBundle ? 'Listing berhasil dipasangkan ke paket bundling.' : 'Produk berhasil dipasangkan.',
        ];
    }

    /**
     * Opsi dropdown paket bundling (gambar + nama + isi + stok paket).
     *
     * @return array<int, string>
     */
    protected static function getBundleSelectOptions(): array
    {
        return FixedBundle::query()
            ->with(['items.product.primaryImage', 'items.product.images', 'items.product.variants', 'items.variant'])
            ->orderBy('name')
            ->get()
            ->mapWithKeys(function (FixedBundle $bundle): array {
                $first = $bundle->items->first();
                $raw = $bundle->banner_image ?: $first?->variant?->image;
                if ($raw) {
                    $img = (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://'))
                        ? $raw
                        : asset('storage/' . ltrim(preg_replace('#^/?(?:(?:storage|public)/)+#', '', trim($raw)), '/'));
                } elseif ($first?->product) {
                    $img = ProductSelectOptions::imageUrl($first->product);
                } else {
                    $img = asset('brand/logo-circle.png');
                }

                $isi = $bundle->items->map(fn ($i) => max(1, (int) $i->quantity) . 'x ' . ($i->product?->name ?? 'Produk'))->implode(', ');
                $status = $bundle->is_active ? '' : ' • Nonaktif';
                $meta = e("Stok paket: {$bundle->availableStock()}{$status} • {$isi}");

                $html = '<div style="display:flex;align-items:center;gap:10px;">'
                    . '<img src="' . e($img) . '" alt="" loading="lazy" style="width:32px;height:32px;border-radius:6px;object-fit:cover;flex-shrink:0;border:1px solid rgba(0,0,0,0.08);" />'
                    . '<span style="font-weight:500;">' . e($bundle->name)
                    . '<span style="display:block;font-size:11px;opacity:.6;">' . $meta . '</span></span>'
                    . '</div>';

                return [$bundle->id => $html];
            })
            ->all();
    }
    /**
     * Build HTML select options (thumbnail + product name) for website products.
     *
     * @return array<int, string>
     */
    protected static function getWebsiteProductSelectOptions(): array
    {
        return Product::query()
            ->with(['primaryImage', 'images', 'variants'])
            ->orderBy('name')
            ->get()
            ->mapWithKeys(function (Product $product): array {
                $raw = $product->primaryImage?->path
                    ?? $product->images?->first(fn ($img) => ! empty($img->path))?->path
                    ?? $product->variants?->first(fn ($v) => ! empty($v->image))?->image;

                if ($raw) {
                    $imgUrl = (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://'))
                        ? $raw
                        : asset('storage/' . ltrim(preg_replace('#^/?(?:(?:storage|public)/)+#', '', trim($raw)), '/'));
                } else {
                    $imgUrl = asset('brand/logo-circle.png');
                }

                $safeName = e($product->name);
                $safeImg = e($imgUrl);

                $html = "<div style=\"display:flex;align-items:center;gap:10px;\">"
                    . "<img src=\"{$safeImg}\" alt=\"\" style=\"width:32px;height:32px;border-radius:6px;object-fit:cover;flex-shrink:0;border:1px solid rgba(0,0,0,0.08);\" />"
                    . "<span style=\"font-weight:500;\">{$safeName}</span>"
                    . "</div>";

                return [$product->id => $html];
            })
            ->all();
    }
}
