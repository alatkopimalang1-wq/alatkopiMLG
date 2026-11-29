<?php

use App\Models\MarketplaceProductMapping;
use App\Models\Product;
use App\Models\ProductVariant;

beforeEach(function () {
    $p = Product::create(['name' => 'Gelas Ukur Kaca', 'slug' => 'gelas-ukur-kaca', 'series' => 'alat-kopi', 'stock' => 5, 'stock_status' => 'in_stock']);
    $this->v250 = ProductVariant::create(['product_id' => $p->id, 'label' => '250 ml', 'sku' => '7RHZW5TP', 'price' => 32000, 'stock' => 5, 'stock_status' => 'in_stock']);

    // Varian 250 ml sudah terhubung
    $this->m250 = MarketplaceProductMapping::create([
        'platform' => 'tiktok', 'marketplace_product_id' => 'PROD-1', 'marketplace_sku_id' => 'SKU-250',
        'marketplace_product_name' => 'Gelas Ukur KACA', 'marketplace_sku_name' => '250 ml', 'seller_sku' => '7RHZW5TP',
        'marketplace_status' => 'ACTIVATE', 'product_id' => $p->id, 'product_variant_id' => $this->v250->id,
    ]);
    // Varian 100 ml BELUM terhubung
    $this->m100 = MarketplaceProductMapping::create([
        'platform' => 'tiktok', 'marketplace_product_id' => 'PROD-1', 'marketplace_sku_id' => 'SKU-100',
        'marketplace_product_name' => 'Gelas Ukur KACA', 'marketplace_sku_name' => '100 ml', 'seller_sku' => '7RHZW4TP',
        'marketplace_status' => 'ACTIVATE',
    ]);
});

it('matches each order line to its own variant listing', function () {
    $all = MarketplaceProductMapping::all();

    $line100 = MarketplaceProductMapping::matchOrderLine($all, 'PROD-1', 'SKU-100', '7RHZW4TP');
    $line250 = MarketplaceProductMapping::matchOrderLine($all, 'PROD-1', 'SKU-250', '7RHZW5TP');

    expect($line100->id)->toBe($this->m100->id)
        ->and($line100->is_connected)->toBeFalse()
        ->and($line250->id)->toBe($this->m250->id)
        ->and($line250->is_connected)->toBeTrue();
});

it('does not borrow a sibling variant connection when only connected mappings are searched', function () {
    $connected = MarketplaceProductMapping::connected()->get();

    // Dulu: cocok lewat ID produk ke varian 250 ml -> salah tampil "Terhubung"
    expect(MarketplaceProductMapping::matchOrderLine($connected, 'PROD-1', 'SKU-100', '7RHZW4TP'))->toBeNull();
});

it('builds a website product preview only for connected listings', function () {
    $preview = $this->m250->fresh()->websitePreview();

    expect($preview['type'])->toBe('product')
        ->and($preview['name'])->toBe('Gelas Ukur Kaca')
        ->and($preview['variant'])->toBe('250 ml')
        ->and($preview['sku'])->toBe('7RHZW5TP')
        ->and($preview['stock'])->toBe(5)
        ->and($this->m100->fresh()->websitePreview())->toBeNull();
});

it('still matches a listing without variants by product id', function () {
    $single = MarketplaceProductMapping::create([
        'platform' => 'shopee', 'marketplace_product_id' => 'ITEM-9', 'marketplace_sku_id' => 'ITEM-9',
        'marketplace_product_name' => 'Tamper', 'marketplace_status' => 'ACTIVATE',
    ]);

    expect(MarketplaceProductMapping::matchOrderLine(MarketplaceProductMapping::all(), 'ITEM-9', '0', '')?->id)->toBe($single->id);
});
