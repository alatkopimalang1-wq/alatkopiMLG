<?php

use App\Filament\Pages\LaporanOmsetKeseluruhan;
use App\Models\User;
use App\Support\StaffAccess;

test('laporan omset keseluruhan tidak ditampilkan dan tidak dapat diakses oleh staf kasir dan editor', function () {
    $owner = User::factory()->create([
        'name' => 'Owner',
        'email' => 'owner-omset@akm.co.id',
        'role' => 'owner',
        'pos_role' => 'owner',
    ]);

    $admin = User::factory()->create([
        'name' => 'Admin',
        'email' => 'admin-omset@akm.co.id',
        'role' => 'admin',
        'pos_role' => 'admin',
    ]);

    $editorKasir = User::factory()->create([
        'name' => 'Staf Kasir Editor',
        'email' => 'kasir-editor@akm.co.id',
        'role' => 'editor',
        'pos_role' => 'kasir',
    ]);

    $editorOnly = User::factory()->create([
        'name' => 'Staf Editor',
        'email' => 'editor-only@akm.co.id',
        'role' => 'editor',
        'pos_role' => 'none',
    ]);

    expect(StaffAccess::allows(LaporanOmsetKeseluruhan::class, $owner))->toBeTrue()
        ->and(StaffAccess::allows(LaporanOmsetKeseluruhan::class, $admin))->toBeTrue()
        ->and(StaffAccess::allows(LaporanOmsetKeseluruhan::class, $editorKasir))->toBeFalse()
        ->and(StaffAccess::allows(LaporanOmsetKeseluruhan::class, $editorOnly))->toBeFalse();

    $this->actingAs($owner)
        ->get('/admin/laporan-omset-keseluruhan')
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get('/admin/laporan-omset-keseluruhan')
        ->assertSuccessful();

    $this->actingAs($editorKasir)
        ->get('/admin/laporan-omset-keseluruhan')
        ->assertRedirect('/admin');

    $this->actingAs($editorOnly)
        ->get('/admin/laporan-omset-keseluruhan')
        ->assertRedirect('/admin');
});
