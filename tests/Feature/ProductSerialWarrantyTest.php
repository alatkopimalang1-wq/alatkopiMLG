<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\WarrantyClaim;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('resolves warranty expiration dates from product warranty labels', function () {
    $start = now()->startOfSecond();

    expect(ProductSerial::resolveWarrantyExpiry('1 minggu', $start)->equalTo($start->copy()->addWeek()))->toBeTrue()
        ->and(ProductSerial::resolveWarrantyExpiry('6 Bulan', $start)->equalTo($start->copy()->addMonthsNoOverflow(6)))->toBeTrue()
        ->and(ProductSerial::resolveWarrantyExpiry('1 Tahun', $start)->equalTo($start->copy()->addYear()))->toBeTrue()
        ->and(ProductSerial::resolveWarrantyExpiry('Tidak ada', $start))->toBeNull();
});

test('pos checkout records product serials and rejects duplicate sold serials', function () {
    $cashier = User::factory()->create(['role' => 'owner']);
    $product = Product::create([
        'name' => 'Espresso Machine Test',
        'slug' => 'espresso-machine-test',
        'type' => 'equipment',
        'warranty' => '1 Tahun',
        'status' => 'active',
        'channel' => 'all',
        'min_price' => 5000000,
        'max_price' => 5000000,
        'stock' => 5,
        'stock_status' => 'in_stock',
    ]);
    $variant = ProductVariant::create([
        'product_id' => $product->id,
        'label' => 'Black',
        'sku' => 'TEST-ESP-BLK',
        'price' => 5000000,
        'stock' => 5,
        'stock_status' => 'in_stock',
    ]);

    $payload = [
        'items' => [[
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => 1,
            'price' => 5000000,
            'serial_numbers' => ['SN-ESP-2026-001'],
        ]],
        'payment_method' => 'qris',
        'customer_name' => 'Budi Santoso',
        'customer_phone' => '08123456789',
    ];

    $res = $this->actingAs($cashier)->postJson('/pos/checkout', $payload);
    $res->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('order.items.0.serial_numbers.0', 'SN-ESP-2026-001');

    $serial = ProductSerial::where('serial_number', 'SN-ESP-2026-001')->first();
    expect($serial)->not->toBeNull()
        ->and($serial->status)->toBe('sold')
        ->and($serial->warranty_label)->toBe('1 Tahun')
        ->and($serial->is_warranty_active)->toBeTrue();

    // Duplicate serial must be rejected
    $dupRes = $this->actingAs($cashier)->postJson('/pos/checkout', $payload);
    $dupRes->assertStatus(422)
        ->assertJsonPath('success', false);
});

test('public warranty check lookup returns masked warranty info and claim history', function () {
    $serial = ProductSerial::create([
        'serial_number' => 'AKM-261208-TEST1',
        'product_name' => 'Grinder Test Pro',
        'variant_label' => 'Silver',
        'customer_name' => 'Andi Wijaya',
        'source' => 'pos',
        'status' => 'sold',
        'warranty_label' => '6 Bulan',
        'warranty_started_at' => now(),
        'warranty_expires_at' => now()->addMonths(6),
    ]);

    WarrantyClaim::create([
        'product_serial_id' => $serial->id,
        'issue_description' => 'Burr bergetar',
        'resolution' => 'Kalibrasi dan ganti baut',
        'status' => 'completed',
        'completed_at' => now(),
    ]);

    $this->get('/cek-garansi')->assertOk();

    $lookup = $this->postJson('/api/warranty-check', [
        'serial_number' => 'akm-261208-test1',
    ]);

    $lookup->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.serial_number', 'AKM-261208-TEST1')
        ->assertJsonPath('data.warranty_status', 'active')
        ->assertJsonPath('data.customer_name_masked', 'A*** W****')
        ->assertJsonCount(1, 'data.claims');

    $this->postJson('/api/warranty-check', [
        'serial_number' => 'NOT-FOUND-999',
    ])->assertStatus(404);
});

test('order show and invoice pages include recorded serial numbers on order items', function () {
    $order = Order::create([
        'order_number' => 'AKM-TEST-SN01',
        'customer_name' => 'Rina Kartika',
        'customer_phone' => '081299988877',
        'customer_address' => 'Malang',
        'payment_method' => 'qris',
        'payment_status' => 'paid',
        'status' => 'shipped',
        'subtotal' => 2500000,
        'total_amount' => 2500000,
        'paid_at' => now(),
    ]);

    $item = $order->items()->create([
        'product_name' => 'Grinder Test Serial',
        'variant_label' => 'Black',
        'price' => 2500000,
        'quantity' => 1,
        'subtotal' => 2500000,
    ]);

    ProductSerial::create([
        'serial_number' => 'SN-WEB-2026-888',
        'order_id' => $order->id,
        'order_item_id' => $item->id,
        'product_name' => $item->product_name,
        'variant_label' => $item->variant_label,
        'customer_name' => $order->customer_name,
        'source' => 'web',
        'status' => 'sold',
        'warranty_label' => '1 Tahun',
        'warranty_started_at' => now(),
        'warranty_expires_at' => now()->addYear(),
    ]);

    $this->get("/pesanan/{$order->order_number}")
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('order/show')
            ->where('order.items.0.serials.0.serial_number', 'SN-WEB-2026-888')
        );

    $this->get("/pesanan/{$order->order_number}/invoice")
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('order/invoice')
            ->where('order.items.0.serials.0.serial_number', 'SN-WEB-2026-888')
        );
});

test('authenticated admin can render 50mm x 30mm warranty serial label print view', function () {
    $admin = User::factory()->create(['role' => 'owner']);
    $serial = ProductSerial::create([
        'serial_number' => 'AKM-261208-LBL50',
        'product_name' => 'Electric Grinder Gustino Bravio 64 mm',
        'variant_label' => 'Standard',
        'customer_name' => 'Pelanggan Kasir',
        'source' => 'pos',
        'status' => 'sold',
        'warranty_label' => '6 Bulan',
        'warranty_started_at' => now(),
        'warranty_expires_at' => now()->addMonths(6),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.serials.print-label', ['ids' => $serial->id, 'type' => 'code128']))
        ->assertOk()
        ->assertSee('50mm 30mm')
        ->assertSee('AKM-261208-LBL50')
        ->assertSee('GARANSI 6 BULAN');

    $this->actingAs($admin)
        ->get(route('admin.serials.print-label', ['ids' => $serial->id, 'type' => 'qrcode']))
        ->assertOk()
        ->assertSee('<svg', false)
        ->assertSee('AKM-261208-LBL50');
});

test('creating serial via order_item_id auto-populates warranty fields and updates customer account history', function () {
    $customer = User::factory()->create(['role' => 'customer']);
    $product = Product::create([
        'name' => 'Ferrati Ferro FCM 3601',
        'slug' => 'ferrati-ferro-fcm-3601-test',
        'type' => 'equipment',
        'warranty' => '1 Tahun',
        'status' => 'active',
        'channel' => 'all',
        'min_price' => 2500000,
        'max_price' => 2500000,
        'stock' => 2,
        'stock_status' => 'in_stock',
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'order_number' => 'AKM-WEB-AUTO01',
        'customer_name' => $customer->name,
        'customer_phone' => '08123456000',
        'customer_address' => 'Malang',
        'payment_method' => 'qris',
        'payment_status' => 'paid',
        'status' => 'processing',
        'subtotal' => 2500000,
        'total_amount' => 2500000,
        'paid_at' => now(),
    ]);

    $item = $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'variant_label' => 'Standard',
        'price' => 2500000,
        'quantity' => 1,
        'subtotal' => 2500000,
    ]);

    $serial = ProductSerial::create([
        'order_item_id' => $item->id,
        'serial_number' => 'SN-AUTO-FILL-01',
    ]);

    expect($serial->order_id)->toBe($order->id)
        ->and($serial->product_id)->toBe($product->id)
        ->and($serial->product_name)->toBe('Ferrati Ferro FCM 3601')
        ->and($serial->warranty_label)->toBe('1 Tahun')
        ->and($serial->warranty_expires_at)->not->toBeNull()
        ->and($serial->is_warranty_active)->toBeTrue();

    $this->actingAs($customer)
        ->get('/akun')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('account/index')
            ->where('orders.0.items.0.serials.0.serial_number', 'SN-AUTO-FILL-01')
        );
});

test('staff admin, cashier, and editor can access ProductSerialResource menu', function () {
    foreach (['admin', 'staff', 'cashier', 'kasir', 'editor'] as $role) {
        $user = User::factory()->make(['role' => $role]);
        expect(\App\Support\StaffAccess::allows(\App\Filament\Resources\ProductSerials\ProductSerialResource::class, $user))
            ->toBeTrue();
    }
});

test('pos warranties endpoint lists serials and allows creating and updating service claims', function () {
    $cashier = User::factory()->create(['role' => 'kasir']);
    $serial = ProductSerial::create([
        'serial_number' => 'AKM-POS-CLAIM-01',
        'product_name' => 'Espresso Machine POS Test',
        'variant_label' => 'Black',
        'customer_name' => 'Dika Pratama',
        'customer_phone' => '081233344455',
        'source' => 'pos',
        'status' => 'sold',
        'warranty_label' => '1 Tahun',
        'warranty_started_at' => now(),
        'warranty_expires_at' => now()->addYear(),
    ]);

    $this->actingAs($cashier)
        ->getJson('/pos/warranties?search=AKM-POS-CLAIM-01')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('serials.0.serial_number', 'AKM-POS-CLAIM-01');

    $createRes = $this->actingAs($cashier)
        ->postJson("/pos/warranties/{$serial->id}/claims", [
            'issue_description' => 'Pompa tidak menyedot air',
            'diagnosis' => 'Periksa solenoid valve',
        ])
        ->assertOk()
        ->assertJsonPath('success', true);

    $claimId = $createRes->json('claim.id');
    expect($serial->fresh()->status)->toBe('in_service');

    $this->actingAs($cashier)
        ->patchJson("/pos/warranties/claims/{$claimId}", [
            'status' => 'completed',
            'resolution' => 'Ganti seal & bersihkan valve',
        ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('claim.status', 'completed');

    expect($serial->fresh()->status)->toBe('sold');
});
