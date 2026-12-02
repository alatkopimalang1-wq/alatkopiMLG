<?php

use App\Filament\Pages\ManageContentPages;
use App\Models\Setting;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('halaman jasa servis mesin dan grinder dapat diakses di route indonesia dan inggris', function () {
    Setting::set('page_machine_service', [
        'hero_badge' => 'Teknisi Resmi',
        'hero_title' => 'Jasa Servis Mesin & Grinder Malang',
        'hero_description' => 'Perawatan rutin dan kalibrasi mesin kopi.',
    ]);

    $this->get('/jasa-servis')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('machine-service')
            ->where('page.hero_title', 'Jasa Servis Mesin & Grinder Malang')
        );

    $this->get('/servis-mesin')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page->component('machine-service'));

    $this->get('/en/machine-service')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page->component('machine-service'));
});

test('pengaturan halaman jasa servis mesin dan grinder dapat dibuka di dashboard admin kelola halaman', function () {
    $owner = User::factory()->create([
        'role' => 'owner',
        'pos_role' => 'owner',
    ]);

    $this->actingAs($owner)
        ->get('/admin/manage-content-pages')
        ->assertSuccessful()
        ->assertSee('Halaman Jasa Servis Mesin &amp; Grinder (/jasa-servis)', false);

    expect(ManageContentPages::getSlug())->toBe('manage-content-pages');
});
