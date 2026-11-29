<?php

use App\Models\FixedBundle;
use App\Models\FixedBundleItem;
use App\Models\MarketplaceProductMapping;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use App\Services\MarketplaceBundleOrderItems;
use App\Services\MarketplaceStockSyncService;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Http::fake();

    $this->grinder = Product::create(['name' => 'Grinder Uji', 'slug' => 'grinder-uji', 'series' => 'alat-kopi', 'stock' => 10, 'stock_status' => 'in_stock']);
    $this->grinderVar = ProductVariant::create(['product_id' => $this->grinder->id, 'label' => 'Standard', 'sku' => 'GR-1', 'price' => 300000, 'cost_price' => 200000, 'stock' => 10, 'stock_status' => 'in_stock']);

    $this->filter = Product::create(['name' => 'Kertas Filter Uji', 'slug' => 'filter-uji', 'series' => 'alat-kopi', 'stock' => 9, 'stock_status' => 'in_stock']);
    $this->filterVar = ProductVariant::create(['product_id' => $this->filter->id, 'label' => '100 pcs', 'sku' => 'FL-1', 'price' => 50000, 'cost_price' => 30000, 'stock' => 9, 'stock_status' => 'in_stock']);

    $this->bundle = FixedBundle::create(['name' => 'Paket Seduh Uji', 'slug' => 'paket-seduh-uji', 'discount_percent' => 0, 'is_active' => true]);
    FixedBundleItem::create(['fixed_bundle_id' => $this->bundle->id, 'product_id' => $this->grinder->id, 'product_variant_id' => $this->grinderVar->id, 'quantity' => 1]);
    FixedBundleItem::create(['fixed_bundle_id' => $this->bundle->id, 'product_id' => $this->filter->id, 'product_variant_id' => $this->filterVar->id, 'quantity' => 3]);
});

it('computes bundle stock from its components', function () {
    // grinder 10/1 = 10, filter 9/3 = 3 -> 3 paket
    expect($this->bundle->availableStock())->toBe(3);
});

it('exposes bundle stock as the website stock of a bundle mapping', function () {
    $mapping = MarketplaceProductMapping::create([
        'platform' => 'tiktok', 'marketplace_product_id' => 'P1', 'marketplace_sku_id' => 'S1',
        'marketplace_product_name' => 'Paket Seduh TikTok', 'marketplace_status' => 'ACTIVATE',
        'fixed_bundle_id' => $this->bundle->id, 'marketplace_stock' => 3, 'last_synced_stock' => 3,
    ]);

    expect($mapping->is_connected)->toBeTrue()
        ->and($mapping->is_bundle)->toBeTrue()
        ->and($mapping->website_stock)->toBe(3)
        ->and(MarketplaceProductMapping::connected()->pluck('id')->all())->toContain($mapping->id);
});

it('deducts every component when a bundle sells on the marketplace', function () {
    Setting::set('marketplace_auto_sync_stock', true);
    Setting::set('auto_sync_mp_to_website', true);

    $mapping = MarketplaceProductMapping::create([
        'platform' => 'tiktok', 'marketplace_product_id' => 'P1', 'marketplace_sku_id' => 'S1',
        'marketplace_product_name' => 'Paket Seduh TikTok', 'marketplace_status' => 'ACTIVATE',
        'fixed_bundle_id' => $this->bundle->id,
        // marketplace menunjukkan 1, sebelumnya 3 -> terjual 2 paket
        'marketplace_stock' => 1, 'last_synced_stock' => 3,
    ]);

    MarketplaceStockSyncService::syncMarketplaceStockToWebsite('tiktok');

    expect($this->grinderVar->fresh()->stock)->toBe(8)   // 10 - 2x1
        ->and($this->filterVar->fresh()->stock)->toBe(3) // 9 - 2x3
        ->and($mapping->fresh()->last_synced_stock)->not->toBe(3);

    // dijalankan lagi tidak memotong dua kali
    MarketplaceStockSyncService::syncMarketplaceStockToWebsite('tiktok');
    expect($this->grinderVar->fresh()->stock)->toBe(8);
});

it('splits a marketplace bundle order line into component order items', function () {
    $order = Order::create([
        'order_number' => 'TTS-UJI-1', 'customer_name' => 'Pembeli', 'customer_phone' => '-', 'customer_address' => '-',
        'payment_method' => 'tiktok_shop', 'payment_status' => 'paid', 'status' => 'processing',
        'subtotal' => 900000, 'shipping_cost' => 0, 'total_amount' => 900000,
        'payment_details' => ['source' => 'tiktok'],
    ]);

    $saved = MarketplaceBundleOrderItems::sync($order, $this->bundle, 'Paket Seduh TikTok', 'Default', 450000, 2);

    $items = $order->items()->get();
    expect($saved)->toBe(2)
        ->and($items)->toHaveCount(2)
        ->and((float) $items->sum('subtotal'))->toBe(900000.0)
        ->and($items->firstWhere('product_variant_id', $this->grinderVar->id)->quantity)->toBe(2)
        ->and($items->firstWhere('product_variant_id', $this->filterVar->id)->quantity)->toBe(6);
});

it('renders the marketplace mapping page with a bundle mapping', function () {
    MarketplaceProductMapping::create([
        'platform' => 'tiktok', 'marketplace_product_id' => 'P1', 'marketplace_sku_id' => 'S1',
        'marketplace_product_name' => 'Paket Seduh TikTok', 'marketplace_status' => 'ACTIVATE',
        'fixed_bundle_id' => $this->bundle->id, 'marketplace_stock' => 3, 'last_synced_stock' => 3,
    ]);

    $this->actingAs(User::factory()->create(['role' => 'owner']))
        ->get(\App\Filament\Resources\MarketplaceProductMappings\MarketplaceProductMappingResource::getUrl())
        ->assertOk()
        ->assertSee('Paket Seduh Uji');
});

it('can pair a marketplace listing to a bundle from the mapping table', function () {
    $mapping = MarketplaceProductMapping::create([
        'platform' => 'shopee', 'marketplace_product_id' => 'P2', 'marketplace_sku_id' => 'S2',
        'marketplace_product_name' => 'Paket Seduh Shopee', 'marketplace_status' => 'ACTIVATE',
        'marketplace_stock' => 0, 'last_synced_stock' => 0,
    ]);

    $this->actingAs(User::factory()->create(['role' => 'owner']));

    \Livewire\Livewire::test(\App\Filament\Resources\MarketplaceProductMappings\Pages\ListMarketplaceProductMappings::class)
        ->callTableAction('pairQuick', $mapping, data: [
            'link_type' => 'bundle',
            'fixed_bundle_id' => $this->bundle->id,
            'seller_sku' => 'PKT-1',
        ])
        ->assertHasNoTableActionErrors();

    $mapping->refresh();
    expect($mapping->fixed_bundle_id)->toBe($this->bundle->id)
        ->and($mapping->product_id)->toBeNull()
        ->and($mapping->is_connected)->toBeTrue();
});
