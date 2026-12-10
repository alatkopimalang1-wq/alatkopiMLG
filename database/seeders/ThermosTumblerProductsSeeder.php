<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ThermosTumblerProductsSeeder extends Seeder
{
    public function run(): void
    {
        $otherEquipments = Category::where('slug', 'other-equipments')->first()
            ?? Category::create(['name' => ['id' => 'Other Equipments', 'en' => 'Other Equipments'], 'slug' => 'other-equipments', 'parent_id' => null]);

        $thermosTumbler = Category::where('slug', 'thermos-tumbler')->first()
            ?? Category::create(['name' => ['id' => 'Thermos & Tumbler', 'en' => 'Thermos & Tumbler'], 'slug' => 'thermos-tumbler', 'parent_id' => $otherEquipments->id]);

        $categoryIds = [$otherEquipments->id, $thermosTumbler->id];

        $products = [
            [
                'name' => 'Tumbler Thermos 320 ml Plus Sedotan',
                'brand' => 'No Brand',
                'description' => "Tumbler Thermos 320 ml lengkap dengan sedotan yang praktis untuk membawa minuman kopi, teh, atau air dingin saat beraktivitas.\n\nSpesifikasi:\n- Kapasitas: 320 ml\n- Dimensi: Diameter 8.3 cm, Tinggi 10.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e8444a123.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e848710b9.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '34654365346', 'weight_grams' => 600, 'buy_price' => 39000, 'sell_price' => 60000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Tumbler Termos Vacum 600 ml Plus Sedotan',
                'brand' => 'No Brand',
                'description' => "Tumbler Termos Vacuum 600 ml lengkap dengan sedotan untuk menjaga suhu minuman panas maupun dingin lebih lama.\n\nSpesifikasi:\n- Kapasitas: 600 ml\n- Dimensi: Diameter 8.8 cm, Tinggi 16.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e863094f0.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e8671dc7f.jpeg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '4364363463', 'weight_grams' => 600, 'buy_price' => 49000, 'sell_price' => 70000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Tumbler Botol Minum Vacum Thermos Prisma 750 ml',
                'brand' => 'No Brand',
                'description' => "Botol Minum Vacuum Thermos Prisma kapasitas 750 ml berbahan Stainless Steel 304 dengan insulasi vakum untuk menjaga suhu minuman lebih lama.\n\nSpesifikasi:\n- Material: Stainless Steel 304 | Kapasitas: 750 ml | Berat: 380 gr\n- Dimensi: Diameter 7.5 cm, Tinggi 28.5 cm (Packaging 9 x 9 x 29.5 cm)\n- Fitur: Insulasi Vakum",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e7ebddcd8.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e7f05cb51.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => 'VACUMTERMOS750ML-0', 'weight_grams' => 600, 'buy_price' => 65000, 'sell_price' => 70000, 'stock_qty' => 7],
                    ['label' => 'Putih', 'sku' => 'VACUMTERMOS750ML-1', 'weight_grams' => 600, 'buy_price' => 65000, 'sell_price' => 70000, 'stock_qty' => 0],
                    ['label' => 'Hijau', 'sku' => 'VACUMTERMOS750ML-2', 'weight_grams' => 600, 'buy_price' => 65000, 'sell_price' => 70000, 'stock_qty' => 0],
                    ['label' => 'Navy', 'sku' => 'VACUMTERMOS750ML-3', 'weight_grams' => 600, 'buy_price' => 65000, 'sell_price' => 70000, 'stock_qty' => 0],
                    ['label' => 'Abu', 'sku' => 'VACUMTERMOS750ML-4', 'weight_grams' => 600, 'buy_price' => 65000, 'sell_price' => 70000, 'stock_qty' => 0],
                    ['label' => 'Merah', 'sku' => 'VACUMTERMOS750ML-5', 'weight_grams' => 600, 'buy_price' => 65000, 'sell_price' => 70000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Tumbler Botol Minum Vacum Thermos Canteen Prisma 500 ml',
                'brand' => 'No Brand',
                'description' => "Tumbler Botol Minum Vacuum Thermos Canteen Prisma 500 ml berbahan Stainless Steel Food Grade Non-Toxic, dilengkapi sedotan untuk menjaga suhu minuman.\n\nSpesifikasi:\n- Material: Stainless Steel Food Grade | Kapasitas: 500 ml\n- Kelengkapan: 1 x Botol Minum 500 ml, 1 x Sedotan",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e8981e612.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e89da7b5b.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '352523-0', 'weight_grams' => 600, 'buy_price' => 45000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Putih', 'sku' => '352523-1', 'weight_grams' => 600, 'buy_price' => 45000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Abu', 'sku' => '352523-2', 'weight_grams' => 600, 'buy_price' => 45000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Merah', 'sku' => '352523-3', 'weight_grams' => 600, 'buy_price' => 45000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Navy', 'sku' => '352523-4', 'weight_grams' => 600, 'buy_price' => 45000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Hijau', 'sku' => '352523-5', 'weight_grams' => 600, 'buy_price' => 45000, 'sell_price' => 65000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Travel Tumbler Thermos 500 ml',
                'brand' => 'No Brand',
                'description' => "Travel Tumbler Thermos 500 ml berbahan Stainless Steel yang mampu menahan suhu minuman panas maupun dingin hingga 8 jam, praktis dibawa bepergian.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e98a4b4db.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e98e32e74.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '4353453432-0', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 2],
                    ['label' => 'Biru', 'sku' => '4353453432-1', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                    ['label' => 'Merah', 'sku' => '4353453432-2', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                    ['label' => 'Hijau', 'sku' => '4353453432-3', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                    ['label' => 'Abu', 'sku' => '4353453432-4', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                    ['label' => 'Putih', 'sku' => '4353453432-5', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 2],
                ],
            ],
            [
                'name' => 'Travel Mug Termos 500 ml Coffee',
                'brand' => 'No Brand',
                'description' => "Travel Mug Termos Kopi 500 ml berbahan Stainless Steel SUS 304 dengan tutup plastik PP Food Grade dan insulasi yang menjaga suhu minuman 4 - 8 jam.\n\nSpesifikasi:\n- Material: Stainless Steel SUS 304 & Tutup Food Grade PP\n- Kapasitas: 500 ml | Dimensi: Tinggi 16.5 cm, Lebar 7 cm, Diameter 8.8 cm\n- Ketahanan Suhu: 4 - 8 jam",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e9c95c4f1.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e1e9cc6177c.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '352345234-0', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                    ['label' => 'Hijau', 'sku' => '352345234-1', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                    ['label' => 'Biru', 'sku' => '352345234-2', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                    ['label' => 'Putih', 'sku' => '352345234-3', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                    ['label' => 'Pink', 'sku' => '352345234-4', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 55000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Thermos Vacum 500 ml Dengan Handle Atas',
                'brand' => 'No Brand',
                'description' => "Thermos Vacuum 500 ml berbahan Stainless Steel dengan handle praktis di bagian atas tutup, mampu menjaga suhu minuman hingga 8 jam.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21261d8d29.jpeg'],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '346346346-0', 'weight_grams' => 600, 'buy_price' => 32500, 'sell_price' => 60000, 'stock_qty' => 0],
                    ['label' => 'Putih', 'sku' => '346346346-1', 'weight_grams' => 600, 'buy_price' => 32500, 'sell_price' => 60000, 'stock_qty' => 0],
                    ['label' => 'Hijau', 'sku' => '346346346-2', 'weight_grams' => 600, 'buy_price' => 32500, 'sell_price' => 60000, 'stock_qty' => 0],
                    ['label' => 'Merah', 'sku' => '346346346-3', 'weight_grams' => 600, 'buy_price' => 32500, 'sell_price' => 60000, 'stock_qty' => 0],
                    ['label' => 'Biru', 'sku' => '346346346-4', 'weight_grams' => 600, 'buy_price' => 32500, 'sell_price' => 60000, 'stock_qty' => 0],
                ],
            ],
            [
                'name' => 'Thermos Tumbler  LED Model Fashion 500 ml',
                'brand' => 'No Brand',
                'description' => "Thermos Tumbler LED Model Fashion kapasitas 500 ml dengan tampilan suhu digital pada tutup botol untuk memantau suhu minuman secara praktis.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e213ffe7dff.webp'],
                'variants' => [['label' => 'Standard', 'sku' => 'BDSWE4332', 'weight_grams' => 600, 'buy_price' => 35000, 'sell_price' => 50000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'Thermos Stainless Tumbler with LED  Suhu 500 ml',
                'brand' => 'No Brand',
                'description' => "Thermos Stainless Tumbler kapasitas 500 ml dilengkapi layar LED indikator suhu pada tutupnya untuk menjaga minuman panas atau dingin.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e21497dd118.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '65765', 'weight_grams' => 600, 'buy_price' => 20000, 'sell_price' => 25000, 'stock_qty' => 0]],
            ],
            [
                'name' => 'One Two Cups Thermos  Vacum 1000 ml',
                'brand' => 'One Two Cups',
                'description' => "One Two Cups Teko Termos Vacuum 1 Liter dengan bagian dalam Kaca Borosilikat dua lapis dan gagang kayu elegan.\n\nSpesifikasi:\n- Isi: 1 Liter | Sistem Insulasi: Vacuum Dua Lapis\n- Material: Isi Kaca Borosilikat, Bodi Luar Plastik, Gagang Kayu\n- Dimensi: Diameter Alas 13 cm, Tinggi 24.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30d815dddd.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30d85105ce.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXTSBK', 'weight_grams' => 1000, 'buy_price' => 88000, 'sell_price' => 170000, 'stock_qty' => 8]],
            ],
            [
                'name' => 'Mug Tumbler Thermos Coffee Stainless Steel 350ml',
                'brand' => 'One Two Cups',
                'description' => "Mug Tumbler Thermos Coffee berbahan Stainless Steel 304 kapasitas 350 ml lengkap dengan gagang dan tutup rapat.\n\nSpesifikasi:\n- Isi: 350 ml | Material: Stainless Steel 304\n- Dimensi: Alas 9.3 cm, Mulut 8.6 cm, Tinggi dengan Tutup 11.8 cm, Lebar dengan Gagang 12.3 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30f8869e74.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30f8bf011b.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7RHXFUBK', 'weight_grams' => 600, 'buy_price' => 59000, 'sell_price' => 75000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'K600 Termos Tumbler 500 ML With Leather Strap',
                'brand' => 'No Brand',
                'description' => "Termos Tumbler K600 kapasitas 500 ml berbahan Stainless Steel SUS304 Double Wall Vacuum Insulated dengan karet anti bocor dan tali kulit (dapat dilepas).\n\nSpesifikasi:\n- Material: Stainless Steel SUS304 (Double Wall Vacuum Insulated)\n- Dimensi: Diameter 6.5 cm, Tinggi 20 cm | Kapasitas: 500 ml\n- Ketahanan Panas: Dari 100 °C bertahan ±40 °C hingga 18 jam",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45d75b5a09.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e45d796a903.jpeg',
                ],
                'variants' => [
                    ['label' => 'Hitam', 'sku' => '43543534435-0', 'weight_grams' => 600, 'buy_price' => 50000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Silver', 'sku' => '43543534435-1', 'weight_grams' => 600, 'buy_price' => 50000, 'sell_price' => 65000, 'stock_qty' => 6],
                    ['label' => 'Putih', 'sku' => '43543534435-2', 'weight_grams' => 600, 'buy_price' => 50000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Merah', 'sku' => '43543534435-3', 'weight_grams' => 600, 'buy_price' => 50000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Navy', 'sku' => '43543534435-4', 'weight_grams' => 600, 'buy_price' => 50000, 'sell_price' => 65000, 'stock_qty' => 0],
                    ['label' => 'Hijau', 'sku' => '43543534435-5', 'weight_grams' => 600, 'buy_price' => 50000, 'sell_price' => 65000, 'stock_qty' => 0],
                ],
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($products as $item) {
            $slug = Str::slug($item['name']);
            $totalStock = array_sum(array_column($item['variants'], 'stock_qty'));
            $prices = array_column($item['variants'], 'sell_price');
            $productStockStatus = $totalStock > 0 ? 'in_stock' : 'out_of_stock';

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => trim(preg_replace('/\s+/', ' ', $item['name'])),
                    'series' => 'alat-kopi',
                    'origin' => $item['brand'],
                    'warranty' => 'Tidak Ada',
                    'description' => ['id' => $item['description'], 'en' => $item['description']],
                    'short_description' => Str::limit(str_replace("\n", ' ', $item['description']), 155),
                    'freshness_days' => 365,
                    'min_price' => min($prices),
                    'max_price' => max($prices),
                    'show_marketplace_links' => true,
                    'is_preorder' => false,
                    'preorder_dp_percent' => 100,
                    'status' => 'active',
                    'stock' => $totalStock,
                    'stock_status' => $productStockStatus,
                    'channel' => 'all',
                    'released_at' => now(),
                ]
            );

            $product->categories()->sync($categoryIds);

            foreach ($item['variants'] as $v) {
                ProductVariant::updateOrCreate(
                    ['sku' => $v['sku']],
                    [
                        'product_id' => $product->id,
                        'label' => $v['label'],
                        'weight_grams' => $v['weight_grams'],
                        'price' => $v['sell_price'],
                        'cost_price' => $v['buy_price'],
                        'stock' => $v['stock_qty'],
                        'stock_status' => $v['stock_qty'] > 0 ? 'in_stock' : 'out_of_stock',
                    ]
                );
            }

            foreach ($item['photos'] as $index => $photoUrl) {
                $ext = pathinfo(parse_url($photoUrl, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION) ?: 'jpg';
                $imagePath = "products/{$slug}-" . ($index + 1) . ".{$ext}";

                if (! $disk->exists($imagePath)) {
                    $response = Http::timeout(20)->get($photoUrl);
                    if ($response->successful()) {
                        $disk->put($imagePath, $response->body());
                    }
                }

                if ($disk->exists($imagePath)) {
                    ProductImage::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'sort_order' => $index,
                        ],
                        [
                            'path' => $imagePath,
                            'alt' => $product->name,
                            'is_primary' => $index === 0,
                        ]
                    );
                }
            }

            $product->syncPricesFromVariants();
        }
    }
}
