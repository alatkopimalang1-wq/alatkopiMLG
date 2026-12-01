<?php

use App\Filament\Pages\LaporanKomisiNofan;
use App\Models\Order;
use App\Models\User;
use App\Support\StaffAccess;

test('laporan komisi staf nofan hanya dapat diakses oleh akun staf nofan dan owner', function () {
    $owner = User::factory()->create([
        'name' => 'Owner Toko',
        'email' => 'owner-test@akm.co.id',
        'role' => 'owner',
        'pos_role' => 'owner',
    ]);

    $nofan = User::factory()->create([
        'name' => 'Noafan',
        'email' => 'nofan@akm.co.id',
        'role' => 'admin',
        'pos_role' => 'admin',
    ]);

    $otherAdmin = User::factory()->create([
        'name' => 'Staf Admin Lain',
        'email' => 'admin-lain@akm.co.id',
        'role' => 'admin',
        'pos_role' => 'admin',
    ]);

    $otherEditor = User::factory()->create([
        'name' => 'Staf Editor',
        'email' => 'editor-lain@akm.co.id',
        'role' => 'editor',
        'pos_role' => 'kasir',
    ]);

    expect(StaffAccess::allows(LaporanKomisiNofan::class, $owner))->toBeTrue()
        ->and(StaffAccess::allows(LaporanKomisiNofan::class, $nofan))->toBeTrue()
        ->and(StaffAccess::allows(LaporanKomisiNofan::class, $otherAdmin))->toBeFalse()
        ->and(StaffAccess::allows(LaporanKomisiNofan::class, $otherEditor))->toBeFalse();

    $this->actingAs($owner)
        ->get('/admin/laporan-komisi-nofan')
        ->assertSuccessful()
        ->assertSee('Laporan Komisi Staf Nofan');

    $this->actingAs($nofan)
        ->get('/admin/laporan-komisi-nofan')
        ->assertSuccessful()
        ->assertSee('Komisi Saya')
        ->assertDontSee('Komisi Staf Nofan');

    $this->actingAs($otherAdmin)
        ->get('/admin/laporan-komisi-nofan')
        ->assertRedirect('/admin');

    $this->actingAs($otherEditor)
        ->get('/admin/laporan-komisi-nofan')
        ->assertRedirect('/admin');
});

test('komisi staf nofan dihitung 1 persen dari total omset penjualan pos dan website lunas saja', function () {
    $nofan = User::factory()->create([
        'name' => 'Noafan',
        'email' => 'nofan@akm.co.id',
        'role' => 'admin',
        'pos_role' => 'admin',
    ]);

    Order::create([
        'order_number' => 'POS-KOMISI-1',
        'user_id' => $nofan->id,
        'customer_name' => 'Pelanggan POS',
        'customer_phone' => '-',
        'customer_address' => 'Toko',
        'payment_method' => 'cash',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 1000000,
        'shipping_cost' => 0,
        'total_amount' => 1000000,
        'payment_details' => ['source' => 'pos'],
    ]);

    Order::create([
        'order_number' => 'WEB-KOMISI-1',
        'user_id' => $nofan->id,
        'customer_name' => 'Pelanggan Web',
        'customer_phone' => '08123456789',
        'customer_address' => 'Malang',
        'payment_method' => 'qris',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 500000,
        'shipping_cost' => 0,
        'total_amount' => 500000,
        'payment_details' => ['source' => 'website'],
    ]);

    // Marketplace tidak dihitung
    Order::create([
        'order_number' => 'TTS-KOMISI-1',
        'user_id' => $nofan->id,
        'customer_name' => 'Pelanggan TikTok',
        'customer_phone' => '-',
        'customer_address' => 'Surabaya',
        'payment_method' => 'tiktok',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 2000000,
        'shipping_cost' => 0,
        'total_amount' => 2000000,
        'payment_details' => ['source' => 'tiktok'],
    ]);

    // Belum lunas tidak dihitung
    Order::create([
        'order_number' => 'WEB-UNPAID-1',
        'user_id' => $nofan->id,
        'customer_name' => 'Pelanggan Belum Bayar',
        'customer_phone' => '08123456789',
        'customer_address' => 'Malang',
        'payment_method' => 'transfer',
        'payment_status' => 'pending',
        'status' => 'pending',
        'subtotal' => 300000,
        'shipping_cost' => 0,
        'total_amount' => 300000,
        'payment_details' => ['source' => 'website'],
    ]);

    $this->actingAs($nofan);

    $page = new LaporanKomisiNofan();
    $page->mount();
    $report = $page->reportData;

    expect((float) $report['pos_total'])->toBe(1000000.0)
        ->and((float) $report['website_total'])->toBe(500000.0)
        ->and((float) $report['combined_total'])->toBe(1500000.0)
        ->and((float) $report['commission_total'])->toBe(15000.0)
        ->and($report['total_count'])->toBe(2);
});
