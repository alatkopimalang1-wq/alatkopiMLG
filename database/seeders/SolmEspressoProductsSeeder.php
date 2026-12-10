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

class SolmEspressoProductsSeeder extends Seeder
{
    public function run(): void
    {
        $mesinEspresso = Category::where('slug', 'mesin-espresso')->first()
            ?? Category::create(['name' => ['id' => 'Mesin Espresso', 'en' => 'Mesin Espresso'], 'slug' => 'mesin-espresso', 'parent_id' => null]);

        $semiKomersil = Category::where('slug', 'espresso-semi-komersil')->first()
            ?? Category::create(['name' => ['id' => 'Espresso Semi Komersil', 'en' => 'Espresso Semi Komersil'], 'slug' => 'espresso-semi-komersil', 'parent_id' => $mesinEspresso->id]);

        $categoryIds = [$mesinEspresso->id, $semiKomersil->id];

        $items = [
            [
                'name' => 'ESPRESSO MACHINE SOLM VELLORA',
                'brand' => 'SOLM',
                'weight_grams' => 1000,
                'warranty' => '1 Tahun',
                'sku' => 'SOLMVLRA',
                'buy_price' => 9879000,
                'sell_price' => 11500000,
                'description' => "Mesin Espresso Semi Komersil SOLM Vellora dengan sistem Thermoblock 1.6 Liter dan 4 tombol dosing terprogram untuk kebutuhan kedai maupun home barista.\n\nSpesifikasi:\n- Brand: SOLM | Tipe: Vellora\n- Kapasitas Boiler: 1.6 Liter (Thermoblock)\n- Tekanan Pompa: 9 Bar (Vibrant Pump)\n- Daya Listrik: 2850 - 3400 Watt\n- Dimensi (P x L x T): 43.2 x 41.8 x 22 cm | Berat: 19.5 Kg\n- Steam Wand: 1\n- Antarmuka Tombol: 4 Programmable Dosing Button",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a390ac5cd45f.png',
            ],
            [
                'name' => 'ESPRESSO MACHINE SOLM TORINO ( Built in Grinder )',
                'brand' => 'SOLM',
                'weight_grams' => 1000,
                'warranty' => '2 Tahun',
                'sku' => 'SOLMTRNO',
                'buy_price' => 0,
                'sell_price' => 5000000,
                'description' => "Mesin Espresso SOLM Torino dengan Built-in Conical Burr Grinder dan sistem PID Thermoblock untuk kemudahan penyeduhan all-in-one.\n\nSpesifikasi:\n- Brand: SOLM | Tipe: Torino\n- Kapasitas Tangki Air: 2.8 Liter\n- Sistem Boiler: Thermoblock System + PID\n- Tekanan Pompa: 9 Bar (Vibrant Pump)\n- Daya Listrik: Heating 2100 Watt / Grinder 110 Watt\n- Grinder: Conical Burr (Kapasitas Hopper 250 gr)\n- Dimensi (P x L x T): 40.7 x 31.3 x 33.8 cm | Berat: 12.5 Kg\n- Steam Wand: 1\n- Antarmuka Tombol: 1 Programmable Dosing Button",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a3908e0e072f.png',
            ],
            [
                'name' => 'ESPRESSO MACHINE SOLM FORTE ( Dual Boiler )',
                'brand' => 'SOLM',
                'weight_grams' => 1000,
                'warranty' => '3 Tahun',
                'sku' => 'SOLMFRTE',
                'buy_price' => 18870000,
                'sell_price' => 21000000,
                'description' => "Mesin Espresso Semi Komersil SOLM Forte dengan Dual Boiler PID dan Rotary Pump untuk kestabilan suhu dan tekanan profesional.\n\nSpesifikasi:\n- Brand: SOLM | Tipe: Forte\n- Kapasitas Boiler: 1.8 Liter (Dual Boiler, PID)\n- Tekanan Pompa: 9 Bar (Rotary Pump)\n- Daya Listrik: 2650 - 3150 Watt\n- Dimensi (P x L x T): 48.8 x 54.1 x 31 cm | Berat: 25 Kg\n- Steam Wand: 1\n- Antarmuka Tombol: 4 Programmable Dosing Button / Group",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a3906dfc4628.png',
            ],
            [
                'name' => 'ESPRESSO MACHINE SOLM Velluto ( Double Boiler )',
                'brand' => 'SOLM',
                'weight_grams' => 1000,
                'warranty' => '4 Tahun',
                'sku' => 'SOLMVLTO',
                'buy_price' => 9700000,
                'sell_price' => 12000000,
                'description' => "Mesin Espresso Semi Komersil SOLM Velluto dengan Double Boiler 1.6 Liter dan 4 tombol dosing terprogram untuk workflow ekstraksi dan steaming bersamaan.\n\nSpesifikasi:\n- Brand: SOLM | Tipe: Velluto\n- Kapasitas Boiler: 1.6 Liter (Double Boiler, Heating Element)\n- Tekanan Pompa: 9 Bar (Vibrant Pump)\n- Daya Listrik: 2650 - 3150 Watt\n- Dimensi (P x L x T): 43 x 41.8 x 31.2 cm | Berat: 19.5 Kg\n- Steam Wand: 1\n- Antarmuka Tombol: 4 Programmable Dosing Button",
                'photo' => 'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a390681b9d07.jpeg',
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($items as $item) {
            $slug = Str::slug($item['name']);
            $dpPercent = $item['sell_price'] > 50000000 ? 70 : ($item['sell_price'] > 30000000 ? 50 : 30);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'series' => 'alat-kopi',
                    'origin' => $item['brand'],
                    'warranty' => $item['warranty'],
                    'description' => ['id' => $item['description'], 'en' => $item['description']],
                    'short_description' => Str::limit(str_replace("\n", ' ', $item['description']), 155),
                    'freshness_days' => 365,
                    'min_price' => $item['sell_price'],
                    'max_price' => $item['sell_price'],
                    'show_marketplace_links' => true,
                    'is_preorder' => true,
                    'preorder_dp_percent' => $dpPercent,
                    'status' => 'active',
                    'stock' => 0,
                    'stock_status' => 'pre_order',
                    'channel' => 'web',
                    'released_at' => now(),
                ]
            );

            $product->categories()->sync($categoryIds);

            ProductVariant::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'sku' => $item['sku'],
                ],
                [
                    'label' => 'Standard',
                    'weight_grams' => $item['weight_grams'],
                    'price' => $item['sell_price'],
                    'cost_price' => $item['buy_price'],
                    'stock' => 0,
                    'stock_status' => 'pre_order',
                ]
            );

            $ext = pathinfo(parse_url($item['photo'], PHP_URL_PATH) ?: '', PATHINFO_EXTENSION) ?: 'jpg';
            $imagePath = "products/{$slug}-1.{$ext}";

            if (! $disk->exists($imagePath)) {
                $response = Http::timeout(20)->get($item['photo']);
                if ($response->successful()) {
                    $disk->put($imagePath, $response->body());
                }
            }

            if ($disk->exists($imagePath)) {
                ProductImage::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'sort_order' => 0,
                    ],
                    [
                        'path' => $imagePath,
                        'alt' => $item['name'],
                        'is_primary' => true,
                    ]
                );
            }

            $product->syncPricesFromVariants();
        }
    }
}
