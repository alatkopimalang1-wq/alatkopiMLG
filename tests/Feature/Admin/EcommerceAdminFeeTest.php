<?php

use App\Models\User;
use App\Services\EcommerceProfitLossService;

it('uses a 10 percent ecommerce admin fee', function () {
    expect(EcommerceProfitLossService::ECOMMERCE_ADMIN_FEE_PCT)->toBe(10.0);

    $report = EcommerceProfitLossService::getReport(\Carbon\Carbon::now()->startOfMonth(), \Carbon\Carbon::now()->endOfMonth());
    expect(json_encode($report))->toContain('"admin_fee_pct":10');
});

it('shows 10% on the ecommerce profit and loss report page', function () {
    $owner = User::factory()->create(['role' => 'owner']);

    $this->actingAs($owner)
        ->get(\App\Filament\Pages\LaporanLabaRugiEcommerce::getUrl())
        ->assertOk()
        ->assertSee('Admin Ecommerce (10%)')
        ->assertSee('Potongan otomatis 10% biaya marketplace.')
        ->assertDontSee('(15%)');
});
