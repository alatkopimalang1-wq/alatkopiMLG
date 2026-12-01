<?php

use App\Filament\Pages\LaporanKeuangan;
use App\Models\Order;
use App\Models\PosMoneyExchange;
use App\Models\User;

test('tukar uang tunai ke qris dan sebaliknya mengubah rincian metode pembayaran harian dan saldo kas real', function () {
    $owner = User::factory()->create(['role' => 'owner']);
    $kasir = User::factory()->create(['role' => 'kasir']);

    Order::create([
        'order_number' => 'POS-EX-1',
        'user_id' => $kasir->id,
        'customer_name' => 'Pelanggan Tunai',
        'customer_phone' => '-',
        'customer_address' => 'Toko',
        'payment_method' => 'cash',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 140000,
        'shipping_cost' => 0,
        'total_amount' => 140000,
        'payment_details' => ['source' => 'pos', 'cashier_id' => $kasir->id],
    ]);

    // Kasir mencatat tukar uang: Tunai (-) -> QRIS (+) Rp 40.000
    $this->actingAs($kasir)
        ->postJson('/pos/money-exchanges', [
            'direction' => 'tunai_to_qris',
            'amount' => 40000,
            'notes' => 'Pelanggan scan QRIS ambil tunai',
        ])
        ->assertSuccessful()
        ->assertJsonPath('exchange.direction', 'tunai_to_qris');

    // Kasir mencatat pengeluaran Rp 30.000
    \App\Models\PosCashFlow::create([
        'user_id' => $kasir->id,
        'type' => 'out',
        'payment_method' => 'tunai',
        'category' => 'operasional',
        'amount' => 30000,
        'description' => 'Beli es batu kristal',
        'recorded_at' => now(),
    ]);

    $report = $this->actingAs($kasir)
        ->getJson('/pos/reports?period=daily&date=' . now()->format('Y-m-d'))
        ->assertSuccessful()
        ->json('report');

    $cashRow = collect($report['payment_breakdown'])->firstWhere('method', 'cash');
    $qrisRow = collect($report['payment_breakdown'])->firstWhere('method', 'qris');

    // Tunai: 140.000 - 40.000 = 100.000; QRIS: 0 + 40.000 = 40.000; Kas di laci: 140.000 - 40.000 - 30.000 = 70.000
    expect((float) $cashRow['total'])->toBe(100000.0)
        ->and((float) $cashRow['exchange_net'])->toBe(-40000.0)
        ->and((float) $qrisRow['total'])->toBe(40000.0)
        ->and((float) $qrisRow['exchange_net'])->toBe(40000.0)
        ->and((float) $report['cash_drawer']['net_cash'])->toBe(70000.0)
        ->and($report['cash_expenses'])->toHaveCount(1)
        ->and($report['cash_expenses'][0]['description'])->toBe('Beli es batu kristal');

    // Non-owner tidak bisa menghapus
    $exId = PosMoneyExchange::first()->id;
    $this->actingAs($kasir)
        ->deleteJson("/pos/money-exchanges/{$exId}")
        ->assertForbidden();

    // Laporan Keuangan Admin juga otomatis menyesuaikan Kas Tunai & Kas Rekening
    $this->actingAs($owner);
    $keuangan = new LaporanKeuangan();
    $keuangan->period = 'all';
    $data = $keuangan->reportData;

    expect($data['tunai_exchange_net'])->toBe(-40000.0)
        ->and($data['rekening_exchange_net'])->toBe(40000.0)
        ->and($data['tunai_total'])->toBe(70000.0)
        ->and($data['rekening_total'])->toBe(40000.0)
        ->and($data['grand_total'])->toBe(110000.0);
});

test('tukar uang tunai ke qris ditolak jika estimasi kas di laci kurang dari nominal', function () {
    $kasir = User::factory()->create(['role' => 'kasir']);

    Order::create([
        'order_number' => 'POS-EX-LIMIT-1',
        'user_id' => $kasir->id,
        'customer_name' => 'Pelanggan',
        'customer_phone' => '-',
        'customer_address' => 'Toko',
        'payment_method' => 'cash',
        'payment_status' => 'paid',
        'status' => 'completed',
        'subtotal' => 100000,
        'shipping_cost' => 0,
        'total_amount' => 100000,
        'payment_details' => ['source' => 'pos', 'cashier_id' => $kasir->id],
    ]);

    // Kas di laci = 100.000, coba tukar tunai -> QRIS Rp 150.000 harus ditolak (422)
    $this->actingAs($kasir)
        ->postJson('/pos/money-exchanges', [
            'direction' => 'tunai_to_qris',
            'amount' => 150000,
        ])
        ->assertStatus(422)
        ->assertJsonPath('success', false);

    expect(PosMoneyExchange::count())->toBe(0);

    // QRIS -> Tunai tetap diperbolehkan karena menambah uang tunai di laci
    $this->actingAs($kasir)
        ->postJson('/pos/money-exchanges', [
            'direction' => 'qris_to_tunai',
            'amount' => 150000,
        ])
        ->assertSuccessful();
});
