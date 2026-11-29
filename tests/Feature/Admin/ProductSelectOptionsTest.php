<?php

use App\Filament\Support\ProductSelectOptions;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;

it('builds product select options with thumbnail and name', function () {
    $p = Product::create(['name' => 'Grinder <Test>', 'slug' => 'grinder-test', 'series' => 'alat-kopi', 'stock' => 1, 'stock_status' => 'in_stock']);
    ProductVariant::create(['product_id' => $p->id, 'label' => 'Std', 'sku' => 'GRD-01', 'price' => 1000, 'stock' => 1, 'stock_status' => 'in_stock']);

    $opts = ProductSelectOptions::make(Product::query(), withSku: true);

    expect($opts)->toHaveKey($p->id)
        ->and($opts[$p->id])->toContain('<img')
        ->and($opts[$p->id])->toContain('Grinder &lt;Test&gt;')
        ->and($opts[$p->id])->toContain('GRD-01');

    expect(ProductSelectOptions::make(Product::query(), keyBy: 'slug'))->toHaveKey('grinder-test');
});

it('renders admin forms that use the image product picker', function (string $url) {
    $owner = User::factory()->create(['role' => 'owner']);
    Product::create(['name' => 'Tamper Uji', 'slug' => 'tamper-uji', 'series' => 'alat-kopi', 'stock' => 1, 'stock_status' => 'in_stock', 'is_active' => true]);

    $this->actingAs($owner)->get($url)->assertOk();
})->with([
    '/admin/product-purchases/create',
    '/admin/stok-masuk/create',
    '/admin/stok-keluar/create',
    '/admin/fixed-bundles/create',
    '/admin/equipment-bundles/create',
    '/admin/manage-back-in-stock',
    '/admin/manage-flash-sale',
    '/admin/manage-hero-slider',
    '/admin/manage-new-release',
    '/admin/manage-recommended-products',
    '/admin/cetak-barcode-produk',
]);

it('shows product thumbnails in the barcode print product search', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $p = Product::create(['name' => 'Milk Jug Uji', 'slug' => 'milk-jug-uji', 'series' => 'alat-kopi', 'stock' => 1, 'stock_status' => 'in_stock']);
    ProductVariant::create(['product_id' => $p->id, 'label' => 'Standard', 'sku' => 'MJ-UJI', 'price' => 50000, 'stock' => 1, 'stock_status' => 'in_stock']);

    $this->actingAs($owner);
    \Livewire\Livewire::test(\App\Filament\Pages\CetakBarcodeProduk::class)
        ->set('search', 'Milk Jug')
        ->assertSee('Milk Jug Uji')
        ->assertSeeHtml('brand/logo-circle.png');
});
