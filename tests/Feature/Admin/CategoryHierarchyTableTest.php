<?php

use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Models\Category;
use App\Models\User;
use Livewire\Livewire;

test('category table orders children under their parent with indentation', function () {
    $user = User::factory()->create([
        'role' => 'admin',
        'pos_role' => 'admin',
        'email' => 'admin-cat-test@example.com',
    ]);

    // Parent
    $parent = Category::create([
        'name' => ['id' => 'Parent Kategori Test', 'en' => 'Parent Category Test'],
        'slug' => 'parent-kategori-test',
        'sort_order' => 1,
    ]);

    // Child
    $child = Category::create([
        'name' => ['id' => 'Anak Kategori Test', 'en' => 'Child Category Test'],
        'slug' => 'anak-kategori-test',
        'parent_id' => $parent->id,
        'sort_order' => 1,
    ]);

    $this->actingAs($user);

    $records = CategoryResource::getEloquentQuery()->get();
    $parentIndex = $records->search(fn ($item) => $item->id === $parent->id);
    $childIndex = $records->search(fn ($item) => $item->id === $child->id);

    expect($parentIndex)->not->toBeFalse();
    expect($childIndex)->not->toBeFalse();
    expect($childIndex)->toBe($parentIndex + 1);

    Livewire::test(ListCategories::class)
        ->assertSuccessful()
        ->assertSeeHtml('↳')
        ->assertSeeHtml('padding-left: 1.75rem;')
        ->assertSee('Anak Kategori Test');
});
