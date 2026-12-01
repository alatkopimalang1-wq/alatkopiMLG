<?php

use App\Models\Category;
use App\Models\Product;
use Inertia\Testing\AssertableInertia as Assert;

test('halaman shop hanya menampilkan parent kategori di filter pill', function () {
    $parent = Category::create([
        'name' => ['id' => 'Mesin Espresso', 'en' => 'Espresso Machines'],
        'slug' => 'mesin-espresso-test',
        'sort_order' => 1,
    ]);

    $child = Category::create([
        'name' => ['id' => 'Espresso Rumahan', 'en' => 'Home Espresso'],
        'slug' => 'espresso-rumahan-test',
        'parent_id' => $parent->id,
        'sort_order' => 2,
    ]);

    $product = Product::create([
        'name' => 'Mesin Rumahan Mini',
        'slug' => 'mesin-rumahan-mini',
        'price' => 2500000,
        'stock' => 5,
        'is_active' => true,
    ]);
    $product->categories()->attach($child->id);

    $this->get('/shop')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('shop/index')
            ->where('categories', function ($categories) {
                $slugs = collect($categories)->pluck('slug')->all();
                $allParents = collect($categories)->every(fn ($c) => $c['parent_id'] === null);

                return $allParents
                    && in_array('mesin-espresso-test', $slugs, true)
                    && ! in_array('espresso-rumahan-test', $slugs, true);
            })
        );

    // Filter langsung via URL subkategori tetap berfungsi
    $this->get('/shop?category=espresso-rumahan-test')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('shop/index')
            ->where('filters.category', 'espresso-rumahan-test')
            ->has('products.data', 1)
        );
});
