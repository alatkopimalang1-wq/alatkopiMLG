<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\VideoReelController;
use App\Http\Controllers\Api\ShopeeController;
use App\Http\Controllers\Api\TikTokShopController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\BackInStockController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\WarrantyCheckController;
use App\Http\Controllers\FlashSaleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewReleaseController;
use App\Http\Controllers\PosAuthController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\EnsurePosRole;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

// Public Indonesian Routes (Default)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/new-release', [NewReleaseController::class, 'index'])->name('new-release.index');
Route::get('/new-releases', fn () => redirect()->route('new-release.index'));
Route::get('/back-in-stock', [BackInStockController::class, 'index'])->name('back-in-stock.index');
Route::get('/flash-sale', [FlashSaleController::class, 'index'])->name('flash-sale.index');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/kategori', [ShopController::class, 'categories'])->name('categories.index');
Route::get('/categories', [ShopController::class, 'categories'])->name('categories.alias');
Route::get('/api/search', [ShopController::class, 'liveSearch'])->name('api.search');
Route::get('/shop/{slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/tentang', [ContentController::class, 'about'])->name('about');
Route::get('/wholesale', [ContentController::class, 'wholesale'])->name('wholesale');
Route::get('/jasa-roasting', [ContentController::class, 'roasting'])->name('roasting');
Route::get('/roasting', [ContentController::class, 'roasting'])->name('roasting.alias');
Route::get('/jasa-servis', [ContentController::class, 'machineService'])->name('machine-service');
Route::get('/servis-mesin', [ContentController::class, 'machineService'])->name('machine-service.alias');
Route::get('/jasa-servis-mesin-grinder', [ContentController::class, 'machineService'])->name('machine-service.long');
Route::get('/training-barista', [ContentController::class, 'baristaTraining'])->name('barista-training');
Route::get('/kursus-barista', [ContentController::class, 'baristaTraining'])->name('barista-training.kursus');
Route::get('/barista-training', [ContentController::class, 'baristaTraining'])->name('barista-training.alias');
Route::get('/kunjungi', [ContentController::class, 'visit'])->name('visit');
Route::get('/kunjungi/{slug}', [ContentController::class, 'customVisit'])->name('visit.custom');
Route::get('/halaman/{slug}', [ContentController::class, 'customVisit'])->name('visit.halaman');
Route::get('/blog', [ContentController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [ContentController::class, 'blogDetail'])->name('blog.show');
Route::get('/acara', [ContentController::class, 'events'])->name('events.index');
Route::get('/video', [ContentController::class, 'reels'])->name('reels.index');
Route::get('/reels', [ContentController::class, 'reels'])->name('reels.alias');
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::get('/paket-bundling', [\App\Http\Controllers\EquipmentBundleController::class, 'index'])->name('bundles.index');
Route::get('/paket-bundling/{slug}', [\App\Http\Controllers\EquipmentBundleController::class, 'show'])->name('bundles.show');
Route::get('/produk-bundling/{slug}', [\App\Http\Controllers\FixedBundleController::class, 'show'])->name('fixed-bundles.show');
Route::post('/cart/quote', [CartController::class, 'quote'])->name('cart.quote');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/pesanan/{orderNumber}', [CheckoutController::class, 'show'])->name('orders.show');
Route::get('/pesanan/{orderNumber}/invoice', [CheckoutController::class, 'invoice'])->name('orders.invoice');
Route::get('/pos/invoice/{token}', [PosController::class, 'showInvoice'])->name('pos.invoice');
Route::get('/pesanan/{orderNumber}/shipping-label', [CheckoutController::class, 'shippingLabel'])->name('orders.shipping-label');
Route::post('/pesanan/{orderNumber}/upload-bukti', [CheckoutController::class, 'uploadProof'])->name('orders.upload-proof');
Route::post('/pesanan/{orderNumber}/batalkan', [CheckoutController::class, 'cancel'])->name('orders.cancel');
Route::get('/lacak-pesanan', [CheckoutController::class, 'track'])->name('orders.track');
Route::get('/cek-garansi', [WarrantyCheckController::class, 'index'])->name('warranty.check');
Route::post('/api/warranty-check', [WarrantyCheckController::class, 'lookup'])->name('api.warranty.check');

// Indonesian Courier & Instant Delivery Shipping API
Route::get('/api/shipping/provinces', [ShippingController::class, 'provinces'])->name('api.shipping.provinces');
Route::get('/api/shipping/cities', [ShippingController::class, 'cities'])->name('api.shipping.cities');
Route::get('/api/shipping/subdistricts', [ShippingController::class, 'subdistricts'])->name('api.shipping.subdistricts');
Route::get('/api/shipping/areas', [ShippingController::class, 'areas'])->name('api.shipping.areas');
Route::get('/api/shipping/places/search', [ShippingController::class, 'searchPlaces'])->name('api.shipping.places.search');
Route::get('/api/shipping/places/reverse', [ShippingController::class, 'reverseGeocode'])->name('api.shipping.places.reverse');
Route::post('/api/shipping/calculate', [ShippingController::class, 'calculate'])->name('api.shipping.calculate');
Route::post('/api/shipping/track', [ShippingController::class, 'track'])->name('api.shipping.track');
Route::post('/api/shipping/pickup', [ShippingController::class, 'requestPickup'])->name('api.shipping.pickup');
Route::post('/api/webhooks/biteship', [ShippingController::class, 'webhook'])->name('api.shipping.webhook.biteship');

Route::get('/legal/{type?}', [ContentController::class, 'legal'])->name('legal');
Route::get('/syarat-ketentuan-preorder', [ContentController::class, 'preorderTerms'])->name('preorder-terms');

// Public English Routes (Prefix: /en)
Route::prefix('en')->as('en.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/new-release', [NewReleaseController::class, 'index'])->name('new-release.index');
    Route::get('/new-releases', fn () => redirect()->route('en.new-release.index'));
    Route::get('/back-in-stock', [BackInStockController::class, 'index'])->name('back-in-stock.index');
    Route::get('/flash-sale', [FlashSaleController::class, 'index'])->name('flash-sale.index');
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/kategori', [ShopController::class, 'categories'])->name('categories.index');
    Route::get('/categories', [ShopController::class, 'categories'])->name('categories.alias');
    Route::get('/api/search', [ShopController::class, 'liveSearch'])->name('api.search');
    Route::get('/shop/{slug}', [ShopController::class, 'show'])->name('shop.show');
    Route::get('/about', [ContentController::class, 'about'])->name('about');
    Route::get('/wholesale', [ContentController::class, 'wholesale'])->name('wholesale');
    Route::get('/roasting', [ContentController::class, 'roasting'])->name('roasting');
    Route::get('/jasa-roasting', [ContentController::class, 'roasting'])->name('roasting.alias');
    Route::get('/machine-service', [ContentController::class, 'machineService'])->name('machine-service');
    Route::get('/jasa-servis', [ContentController::class, 'machineService'])->name('machine-service.alias');
    Route::get('/barista-training', [ContentController::class, 'baristaTraining'])->name('barista-training');
    Route::get('/training-barista', [ContentController::class, 'baristaTraining'])->name('barista-training.alias');
    Route::get('/visit', [ContentController::class, 'visit'])->name('visit');
    Route::get('/visit/{slug}', [ContentController::class, 'customVisit'])->name('visit.custom');
    Route::get('/blog', [ContentController::class, 'blog'])->name('blog.index');
    Route::get('/blog/{slug}', [ContentController::class, 'blogDetail'])->name('blog.show');
    Route::get('/events', [ContentController::class, 'events'])->name('events.index');
    Route::get('/videos', [ContentController::class, 'reels'])->name('reels.index');
    Route::get('/reels', [ContentController::class, 'reels'])->name('reels.alias');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/order/{orderNumber}', [CheckoutController::class, 'show'])->name('orders.show');
    Route::get('/order/{orderNumber}/invoice', [CheckoutController::class, 'invoice'])->name('orders.invoice.en');
    Route::post('/order/{orderNumber}/cancel', [CheckoutController::class, 'cancel'])->name('orders.cancel.en');
    Route::get('/track-order', [CheckoutController::class, 'track'])->name('orders.track');
    Route::get('/warranty-check', [WarrantyCheckController::class, 'index'])->name('warranty.check.en');
    Route::get('/legal/{type?}', [ContentController::class, 'legal'])->name('legal');
    Route::get('/preorder-terms', [ContentController::class, 'preorderTerms'])->name('preorder-terms.en');
});

// Dynamic Custom Pages (Format /kunjungi) via Direct Slug
Route::get('/{slug}', [ContentController::class, 'customVisit'])
    ->where('slug', '^(?!admin|pos|api|auth|akun|account|dashboard|settings|storage|build|en|shop|cybr|byob|kategori|categories|tentang|wholesale|jasa-roasting|roasting|jasa-servis|servis-mesin|jasa-servis-mesin-grinder|training-barista|kursus-barista|barista-training|kunjungi|halaman|blog|acara|video|reels|keranjang|checkout|pesanan|lacak-pesanan|legal|syarat-ketentuan-preorder|sitemap\.xml)[a-zA-Z0-9\-_]+$')
    ->name('visit.direct');

// XML Sitemap
Route::get('/sitemap.xml', function () {
    $products = Product::active()->get();
    $categories = Category::all();
    $posts = Post::published()->get();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    $staticRoutes = [
        '/', '/flash-sale', '/shop', '/tentang', '/wholesale', '/jasa-roasting', '/roasting', '/jasa-servis', '/training-barista', '/kunjungi', '/blog', '/acara', '/video', '/reels', '/keranjang',
        '/en', '/en/flash-sale', '/en/shop', '/en/about', '/en/wholesale', '/en/roasting', '/en/machine-service', '/en/barista-training', '/en/visit', '/en/blog', '/en/events', '/en/videos', '/en/reels', '/en/cart',
    ];

    foreach ($staticRoutes as $r) {
        $xml .= '<url><loc>'.url($r).'</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    }

    $customPages = Setting::get('custom_visit_pages', []);
    if (is_array($customPages)) {
        foreach ($customPages as $cp) {
            if (! empty($cp['slug']) && ($cp['is_active'] ?? true)) {
                $xml .= '<url><loc>'.url('/'.ltrim($cp['slug'], '/')).'</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
            }
        }
    }

    foreach ($products as $p) {
        $xml .= '<url><loc>'.url('/shop/'.$p->slug).'</loc><lastmod>'.$p->updated_at->toAtomString().'</lastmod><priority>0.9</priority></url>';
        $xml .= '<url><loc>'.url('/en/shop/'.$p->slug).'</loc><lastmod>'.$p->updated_at->toAtomString().'</lastmod><priority>0.9</priority></url>';
    }

    foreach ($posts as $post) {
        $xml .= '<url><loc>'.url('/blog/'.$post->slug).'</loc><lastmod>'.$post->updated_at->toAtomString().'</lastmod><priority>0.7</priority></url>';
        $xml .= '<url><loc>'.url('/en/blog/'.$post->slug).'</loc><lastmod>'.$post->updated_at->toAtomString().'</lastmod><priority>0.7</priority></url>';
    }

    $xml .= '</urlset>';

    return Response::make($xml, 200, ['Content-Type' => 'application/xml']);
});

// Customer Authentication Routes (Google OAuth)
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// POS Dedicated Authentication Routes (Khusus Tim Sanubari)
Route::get('/pos/login', [PosAuthController::class, 'showLogin'])->name('pos.login');
Route::post('/pos/login', [PosAuthController::class, 'login'])->name('pos.login.store');
Route::post('/pos/logout', [PosAuthController::class, 'logout'])->name('pos.logout');
Route::get('/pos/download-apk', [PosAuthController::class, 'downloadApk'])->name('pos.download-apk');
Route::get('/downloads/Sanubari-POS.apk', [PosAuthController::class, 'downloadApk'])->name('pos.download-apk.direct');
Route::get('/pos/download-pc', [PosAuthController::class, 'downloadPc'])->name('pos.download-pc');
Route::get('/downloads/POS-AKM-Setup.exe', [PosAuthController::class, 'downloadPc'])->name('pos.download-pc.akm');
Route::get('/downloads/Sanubari-POS-Setup.exe', [PosAuthController::class, 'downloadPc'])->name('pos.download-pc.direct');
Route::get('/pos/display', [PosController::class, 'customerDisplay'])->name('pos.display');
Route::get('/pos/display-state', [PosController::class, 'getDisplayState'])->name('pos.display-state');

// Customer Account Portal (Akun Saya, Riwayat Pesanan, Alamat, Profil)
Route::middleware(['auth'])->group(function () {
    Route::get('/akun', [AccountController::class, 'index'])->name('account.index');
    Route::get('/account', [AccountController::class, 'index'])->name('account.alias');
    Route::post('/akun/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::post('/akun/address', [AccountController::class, 'updateAddress'])->name('account.address');
    Route::post('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password');

    // POS (Point of Sale / Kasir) Routes — Hanya untuk peran Admin, Owner, dan Kasir
    Route::middleware([EnsurePosRole::class])->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos/display-state', [PosController::class, 'updateDisplayState'])->name('pos.display-state.update');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
        Route::get('/pos/orders', [PosController::class, 'orders'])->name('pos.orders');
        Route::post('/pos/orders/{id}/refund', [PosController::class, 'refundOrder'])->name('pos.orders.refund');
        Route::get('/pos/reports', [PosController::class, 'reports'])->name('pos.reports');
        Route::get('/pos/profit-loss', [PosController::class, 'profitLossReport'])->name('pos.profit-loss');
        Route::get('/pos/profit-loss/export-excel', [PosController::class, 'exportProfitLossExcel'])->name('pos.profit-loss.export-excel');
        Route::get('/pos/cash-flows', [PosController::class, 'getCashFlows'])->name('pos.cash-flows.index');
        Route::post('/pos/cash-flows', [PosController::class, 'storeCashFlow'])->name('pos.cash-flows.store');
        Route::delete('/pos/cash-flows/{id}', [PosController::class, 'destroyCashFlow'])->name('pos.cash-flows.destroy');
        Route::get('/pos/money-exchanges', [PosController::class, 'getMoneyExchanges'])->name('pos.money-exchanges.index');
        Route::post('/pos/money-exchanges', [PosController::class, 'storeMoneyExchange'])->name('pos.money-exchanges.store');
        Route::delete('/pos/money-exchanges/{id}', [PosController::class, 'destroyMoneyExchange'])->name('pos.money-exchanges.destroy');
        Route::get('/pos/store-closing', [PosController::class, 'getStoreClosingSummary'])->name('pos.store-closing.index');
        Route::post('/pos/store-closing', [PosController::class, 'storeStoreClosing'])->name('pos.store-closing.store');
        Route::delete('/pos/store-closing/{id}', [PosController::class, 'destroyStoreClosing'])->name('pos.store-closing.destroy');
        Route::post('/pos/settings', [PosController::class, 'saveSettings'])->name('pos.settings.save');
        Route::get('/pos/queue', [PosController::class, 'getQueue'])->name('pos.queue.index');
        Route::post('/pos/queue', [PosController::class, 'storeQueue'])->name('pos.queue.store');
        Route::delete('/pos/queue/{id}', [PosController::class, 'destroyQueue'])->name('pos.queue.destroy');
        Route::post('/pos/prebill', [PosController::class, 'createPreBill'])->name('pos.prebill');
        Route::get('/pos/catalog', [PosController::class, 'catalog'])->name('pos.catalog');
        Route::post('/pos/sync-offline-orders', [PosController::class, 'syncOfflineOrders'])->name('pos.sync-offline-orders');
        Route::post('/pos/import-orders', [PosController::class, 'importOrders'])->name('pos.import-orders');
        Route::get('/pos/staff', [PosController::class, 'listStaff'])->name('pos.staff.index');
        Route::post('/pos/staff', [PosController::class, 'storeStaff'])->name('pos.staff.store');
        Route::delete('/pos/staff/{id}', [PosController::class, 'destroyStaff'])->name('pos.staff.destroy');
        Route::get('/pos/warranties', [PosController::class, 'warranties'])->name('pos.warranties.index');
        Route::post('/pos/warranties/{serial}/claims', [PosController::class, 'storeWarrantyClaim'])->name('pos.warranties.claims.store');
        Route::patch('/pos/warranties/claims/{claim}', [PosController::class, 'updateWarrantyClaim'])->name('pos.warranties.claims.update');
        Route::get('/pos/customers', [PosController::class, 'customers'])->name('pos.customers.index');
        Route::post('/pos/customers', [PosController::class, 'storeCustomer'])->name('pos.customers.store');
        Route::put('/pos/customers/{customer}', [PosController::class, 'updateCustomer'])->name('pos.customers.update');
        Route::delete('/pos/customers/{customer}', [PosController::class, 'destroyCustomer'])->name('pos.customers.destroy');
        Route::get('/pos/suppliers', [PosController::class, 'suppliers'])->name('pos.suppliers.index');
        Route::post('/pos/suppliers', [PosController::class, 'storeSupplier'])->name('pos.suppliers.store');
        Route::put('/pos/suppliers/{supplier}', [PosController::class, 'updateSupplier'])->name('pos.suppliers.update');
        Route::delete('/pos/suppliers/{supplier}', [PosController::class, 'destroySupplier'])->name('pos.suppliers.destroy');
    });
});

// Authenticated Starter-kit & Admin routes (tanpa harus verifikasi email)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('account.index');
    })->name('dashboard');
    Route::get('/dashboard/reels', [VideoReelController::class, 'index'])->name('dashboard.reels.index');
    Route::post('/dashboard/reels', [VideoReelController::class, 'store'])->name('dashboard.reels.store');
    Route::put('/dashboard/reels/{reel}', [VideoReelController::class, 'update'])->name('dashboard.reels.update');
    Route::delete('/dashboard/reels/{reel}', [VideoReelController::class, 'destroy'])->name('dashboard.reels.destroy');

    // Quick stock edit per variant for Admin Dashboard
    Route::post('/admin/products/variants/{variant}/quick-stock', [\App\Http\Controllers\Admin\ProductVariantStockController::class, 'update'])
        ->name('admin.products.variants.quick-stock');

    // Printable Purchase Order (PO) view
    Route::get('/admin/product-purchases/{productPurchase}/print', function (\App\Models\ProductPurchase $productPurchase) {
        $productPurchase->load(['items.product', 'items.variant', 'user']);

        return view('admin.product-purchases.print', ['po' => $productPurchase]);
    })->name('admin.product-purchases.print');

    // Printable Stock Document (Stok Masuk / Stok Keluar / Konsinyasi) view
    Route::get('/admin/stock-documents/{stockDocument}/print', function (\App\Models\StockDocument $stockDocument) {
        $stockDocument->load(['items.product', 'items.variant', 'user']);

        return view('admin.stock-documents.print', ['doc' => $stockDocument]);
    })->name('admin.stock-documents.print');

    // Printable 50mm x 30mm Warranty Serial Labels
    Route::get('/admin/serial-garansi/cetak-label', [WarrantyCheckController::class, 'printLabel'])
        ->name('admin.serials.print-label');

    // Printable Consignment Settlement Note view
    Route::get('/admin/consignment-settlements/{settlement}/print', function (\App\Models\ConsignmentSettlement $settlement) {
        $settlement->load(['consignor', 'items', 'user']);

        return view('filament.consignment.settlement-print', compact('settlement'));
    })->name('admin.consignment-settlements.print');
});

// TikTok Shop & Tokopedia Marketplace Omnichannel Routes
Route::get('/api/marketplace/tiktok/callback', [TikTokShopController::class, 'callback'])->name('api.marketplace.tiktok.callback');
Route::post('/api/marketplace/tiktok/webhook', [TikTokShopController::class, 'webhook'])->name('api.marketplace.tiktok.webhook');

// Shopee Marketplace Omnichannel Routes
Route::get('/api/marketplace/shopee/callback', [ShopeeController::class, 'callback'])->name('api.marketplace.shopee.callback');
Route::post('/api/marketplace/shopee/webhook', [ShopeeController::class, 'webhook'])->name('api.marketplace.shopee.webhook');

// Meta Commerce / Facebook & Instagram Shop Catalog Feeds
Route::get('/feeds/facebook-catalog.xml', [\App\Http\Controllers\FacebookCatalogFeedController::class, 'xml'])->name('feeds.facebook-catalog.xml');
Route::get('/feeds/facebook-catalog.csv', [\App\Http\Controllers\FacebookCatalogFeedController::class, 'csv'])->name('feeds.facebook-catalog.csv');

// Alias redirect untuk pesanan ecommerce
Route::redirect('/admin/ecommerce-orders', '/admin/pesanan-ecommerce');

require __DIR__.'/settings.php';
