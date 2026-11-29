<?php

use App\Models\User;
use App\Support\StaffAccess;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Http;

function navKeysFor(User $user): array
{
    test()->actingAs($user);
    $panel = Filament::getPanel('admin');
    Filament::setCurrentPanel($panel);
    app()->forgetScopedInstances();

    return collect($panel->getNavigation())
        ->flatMap(fn ($group) => collect($group->getItems())->map(fn ($item) => $item->getKey()))
        ->filter()
        ->values()
        ->all();
}

beforeEach(fn () => Http::fake());

it('shows staff only the allowed menus', function () {
    $staff = User::factory()->create(['role' => 'admin', 'pos_role' => 'admin']);
    $keys = navKeysFor($staff);

    expect($keys)
        ->toContain(\App\Filament\Pages\InventoriStok::class)
        ->toContain(\App\Filament\Resources\StockDocuments\StokMasukResource::class)
        ->toContain(\App\Filament\Resources\EquipmentProducts\EquipmentProductResource::class)
        ->toContain(\App\Filament\Pages\LaporanOmsetKeseluruhan::class)
        ->not->toContain(\App\Filament\Resources\Staff\StaffResource::class)
        ->not->toContain(\App\Filament\Pages\LaporanLabaRugiWebsite::class)
        ->not->toContain(\App\Filament\Resources\Posts\PostResource::class);

    foreach ($keys as $key) {
        expect(StaffAccess::allows($key, $staff))->toBeTrue();
    }
});

it('keeps the full menu for the owner', function () {
    $owner = User::factory()->create(['role' => 'owner', 'pos_role' => 'owner']);

    expect(navKeysFor($owner))
        ->toContain(\App\Filament\Resources\Staff\StaffResource::class)
        ->toContain(\App\Filament\Resources\Posts\PostResource::class);
});

it('redirects staff away from owner-only pages opened by URL', function () {
    $staff = User::factory()->create(['role' => 'admin', 'pos_role' => 'admin']);

    $this->actingAs($staff)
        ->get(\App\Filament\Resources\Posts\PostResource::getUrl())
        ->assertRedirect(Filament::getPanel('admin')->getUrl());
});

it('lets staff open every menu in their list', function (string $class) {
    $staff = User::factory()->create(['role' => 'admin', 'pos_role' => 'admin']);

    $this->actingAs($staff)->get($class::getUrl())->assertOk();
})->with(fn () => array_values(array_filter(
    StaffAccess::allowedClasses(),
    fn ($c) => $c !== \Filament\Pages\Dashboard::class,
)));

it('shows the staff dashboard widgets only to staff', function () {
    $staff = User::factory()->create(['role' => 'admin', 'pos_role' => 'admin']);
    $owner = User::factory()->create(['role' => 'owner', 'pos_role' => 'owner']);

    $this->actingAs($staff);
    expect(\App\Filament\Widgets\StaffOperationalOverview::canView())->toBeTrue()
        ->and(\App\Filament\Widgets\StaffQuickLinks::canView())->toBeTrue()
        ->and(\App\Filament\Widgets\RealtimeVisitorOverview::canView())->toBeFalse();
    $this->get('/admin')->assertOk()->assertSee('Akses Cepat');

    $this->actingAs($owner);
    expect(\App\Filament\Widgets\StaffOperationalOverview::canView())->toBeFalse()
        ->and(\App\Filament\Widgets\RealtimeVisitorOverview::canView())->toBeTrue();
});
