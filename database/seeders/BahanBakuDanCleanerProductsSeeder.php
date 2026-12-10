<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Consignor;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BahanBakuDanCleanerProductsSeeder extends Seeder
{
    public function run(): void
    {
        $labore = Consignor::where('name', 'like', '%labore%')->first()
            ?? Consignor::create([
                'name' => 'LABORE',
                'code' => 'LBR01',
                'default_commission_type' => 'percentage',
                'default_commission_rate' => 15.00,
                'is_active' => true,
            ]);

        $bahanBaku = Category::where('slug', 'bahan-baku')->first()
            ?? Category::create(['name' => ['id' => 'Bahan Baku', 'en' => 'Bahan Baku'], 'slug' => 'bahan-baku', 'parent_id' => null]);

        $sirup = Category::where('slug', 'sirup')->first()
            ?? Category::create(['name' => ['id' => 'Sirup', 'en' => 'Sirup'], 'slug' => 'sirup', 'parent_id' => null]);

        $powder = Category::where('slug', 'powder')->first()
            ?? Category::create(['name' => ['id' => 'Powder', 'en' => 'Powder'], 'slug' => 'powder', 'parent_id' => null]);

        $milkDairy = Category::whereIn('slug', ['milk-diary', 'milk-dairy'])->first()
            ?? Category::create(['name' => ['id' => 'Milk & Dairy', 'en' => 'Milk & Dairy'], 'slug' => 'milk-diary', 'parent_id' => $bahanBaku->id]);

        $aksesorisBar = Category::where('slug', 'aksesoris-bar')->first()
            ?? Category::create(['name' => ['id' => 'Aksesoris Bar', 'en' => 'Aksesoris Bar'], 'slug' => 'aksesoris-bar', 'parent_id' => null]);

        $creamSodaMaker = Category::where('slug', 'cream-soda-maker')->first()
            ?? Category::create(['name' => ['id' => 'Cream & Soda Maker', 'en' => 'Cream & Soda Maker'], 'slug' => 'cream-soda-maker', 'parent_id' => $aksesorisBar->id]);

        $coffeeTools = Category::where('slug', 'coffee-tools')->first()
            ?? Category::create(['name' => ['id' => 'Coffee Tools', 'en' => 'Coffee Tools'], 'slug' => 'coffee-tools', 'parent_id' => null]);

        $coffeeCleaner = Category::where('slug', 'coffee-cleaner')->first()
            ?? Category::create(['name' => ['id' => 'Coffee Cleaner', 'en' => 'Coffee Cleaner'], 'slug' => 'coffee-cleaner', 'parent_id' => $coffeeTools->id]);

        $catMap = [
            'sirup' => [$bahanBaku->id, $sirup->id],
            'powder' => [$bahanBaku->id, $powder->id],
            'milk_dairy' => [$bahanBaku->id, $milkDairy->id],
            'cream_soda' => [$aksesorisBar->id, $creamSodaMaker->id],
            'cleaner' => [$coffeeTools->id, $coffeeCleaner->id],
        ];

        $products = [
            [
                'name' => 'Sirup Palm Sugar Delifru Gula Aren',
                'brand' => 'Delifru',
                'cat' => 'sirup',
                'consignment' => false,
                'description' => "Gula aren tradisional Indonesia yang diolah dengan sentuhan cita rasa modern menghasilkan Sirup Palm Sugar Delifru dengan rasa manis khas, ideal untuk kopi susu, boba, maupun minuman kekinian.\n\nKeunggulan:\n- Menggunakan 100% gula murni & ekstrak alami.\n- Bersertifikat Halal, BPOM, dan PIRT.\n- Tersedia kemasan 500 ml dan 1000 ml.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b1a42112a992.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b1a421388b2d.jpeg',
                ],
                'variants' => [
                    ['label' => '500 ml', 'sku' => '3245234', 'weight_grams' => 700, 'buy_price' => 31000, 'sell_price' => 38000, 'stock_qty' => 10],
                    ['label' => '1000 ml', 'sku' => 'DLF-PS-1000', 'weight_grams' => 1200, 'buy_price' => 59000, 'sell_price' => 72000, 'stock_qty' => 10],
                ],
            ],
            [
                'name' => 'Labr Syrup Sample Pistachio',
                'brand' => 'Labore',
                'cat' => 'sirup',
                'consignment' => true,
                'description' => "Labore Syrup Sample rasa Pistachio untuk uji coba racikan menu kopi susu dan minuman kafe sebelum membeli kemasan botol penuh.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b1a3c2e3a3f1.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => 'SMAPLELABRPSTC', 'weight_grams' => 1000, 'buy_price' => 6000, 'sell_price' => 10000, 'stock_qty' => 15]],
            ],
            [
                'name' => 'Labr Syrup Sample Reguler',
                'brand' => 'Labore',
                'cat' => 'sirup',
                'consignment' => true,
                'description' => "Labore Syrup Sample Reguler untuk uji coba karakter rasa sirup Labore dalam berbagai kreasi minuman kopi maupun non-kopi.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6b1a3b9ee05bf.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => 'SMPLELBR', 'weight_grams' => 1000, 'buy_price' => 4000, 'sell_price' => 8000, 'stock_qty' => 50]],
            ],
            [
                'name' => 'Multibev Creamer 1 Kg',
                'brand' => 'Multibev',
                'cat' => 'powder',
                'consignment' => false,
                'description' => "Multibev Creamer Powder 1 Kg — bubuk krimer serbaguna dengan rasa lembut yang memperkaya cita rasa kopi susu, teh, frappe, maupun minuman blended.\n\nSpesifikasi:\n- Brand: MultiBev | Flavor: Creamer (Natural Creamer)\n- Berat Bersih: 1000 gr\n- Saran Penyimpanan: Simpan di tempat tertutup, bersih, dan bersuhu ruangan",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a46399eda2dd.webp',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a856c1d5010e.png',
                ],
                'variants' => [['label' => 'Standard', 'sku' => 'MLTCRM1KG', 'weight_grams' => 1000, 'buy_price' => 58200, 'sell_price' => 70000, 'stock_qty' => 4]],
            ],
            [
                'name' => 'GREENFIELDS FRESHMILK 1LITER',
                'brand' => 'Greenfield',
                'cat' => 'milk_dairy',
                'consignment' => false,
                'description' => "Greenfields Fresh Milk 1 Liter — susu segar pilihan barista untuk menghasilkan microfoam creamy dan rasa seimbang pada latte, cappuccino, dan minuman susu lainnya.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a27d296d5045.jpg'],
                'variants' => [['label' => 'Standard', 'sku' => 'GF1LT', 'weight_grams' => 1000, 'buy_price' => 19750, 'sell_price' => 22000, 'stock_qty' => 14]],
            ],
            [
                'name' => 'Mosa Soda Charger',
                'brand' => 'Mosa',
                'cat' => 'cream_soda',
                'consignment' => false,
                'description' => "Mosa Soda Charger (1 Box isi 10 pcs) berisi gas CO2 murni Food Grade untuk Soda Maker.\n\nSpesifikasi:\n- Isi: 1 Box = 10 buah cartridge (masing-masing 8 gr Food Grade CO2 murni)\n- Material: Besi baja daur ulang (sekali pakai, tidak dapat diisi ulang)\n- Sertifikasi: Halal & TUV",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30fc262780.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => 'BERTERTER', 'weight_grams' => 600, 'buy_price' => 64500, 'sell_price' => 75000, 'stock_qty' => 32]],
            ],
            [
                'name' => 'Mosa Cream Charger',
                'brand' => 'Mosa',
                'cat' => 'cream_soda',
                'consignment' => false,
                'description' => "Mosa Cream Charger (1 Box isi 10 pcs) original produksi Mosa Industrial Corporation (Made in Taiwan) untuk Whipped Cream Dispenser.",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e30ff199e61.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '343FSDGS', 'weight_grams' => 600, 'buy_price' => 66909, 'sell_price' => 75000, 'stock_qty' => 44]],
            ],
            [
                'name' => 'Coffee Clean Capsul 10 Pcs',
                'brand' => 'No Brand',
                'cat' => 'cleaner',
                'consignment' => false,
                'description' => "Coffee Clean Capsul isi 10 pcs berbahan Asam Sitrat dan Enzim Surfaktan untuk membersihkan sisa minyak kopi dan kerak di mesin kopi.\n\nSpesifikasi:\n- Material: Asam Sitrat & Enzim Surfaktan\n- Dimensi Kapsul: Diameter 15 mm, Tebal 7 mm | Isi: 10 Pcs",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5c190cc112.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5c1995a988.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5c19938ea0.jpg',
                ],
                'variants' => [['label' => 'Standard', 'sku' => '7CHKJMWH', 'weight_grams' => 200, 'buy_price' => 6600, 'sell_price' => 10000, 'stock_qty' => 22]],
            ],
            [
                'name' => 'Coffee Clean 500 gr',
                'brand' => 'No Brand',
                'cat' => 'cleaner',
                'consignment' => false,
                'description' => "Coffee Clean 500 gr — espresso detergent cleaner / descaler biodegradable (Made in Italy) untuk backflush dan pembersihan group head mesin espresso.\n\nSpesifikasi:\n- Dosis: ±2 sendok teh dalam 1 Liter air\n- Ramah Lingkungan: Biodegradable",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fae2686cd.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '4354353', 'weight_grams' => 600, 'buy_price' => 80000, 'sell_price' => 150000, 'stock_qty' => 18]],
            ],
            [
                'name' => 'Coffee Clean 165 gr',
                'brand' => 'No Brand',
                'cat' => 'cleaner',
                'consignment' => false,
                'description' => "Ferratti Ferro Descaling Powder (M11) kemasan botol untuk membersihkan kerak boiler, mesin espresso, dan hot water system.\n\nSpesifikasi:\n- Bentuk: Powder (botol plastik ABS putih)\n- Ramah Lingkungan (Environment Friendly)\n- Ketahanan: >1 tahun setelah dibuka",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fd275f594.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => 'HORECA125587869', 'weight_grams' => 200, 'buy_price' => 0, 'sell_price' => 50000, 'stock_qty' => 1]],
            ],
            [
                'name' => 'Coffee Clean 1 Kg',
                'brand' => 'No Brand',
                'cat' => 'cleaner',
                'consignment' => false,
                'description' => "Coffee Clean 1 Kg — espresso detergent cleaner / descaler biodegradable (Made in Italy) kemasan ekonomis untuk pembersihan rutin mesin espresso kafe.\n\nSpesifikasi:\n- Netto: ±900 gr + Extra 10% (1 Kg) | Dosis: ±2 sendok teh per 1 Liter air\n- Ramah Lingkungan: Biodegradable",
                'photos' => ['https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5fb0993952.jpeg'],
                'variants' => [['label' => 'Standard', 'sku' => '343232', 'weight_grams' => 1200, 'buy_price' => 153636, 'sell_price' => 250000, 'stock_qty' => 13]],
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($products as $item) {
            $slug = Str::slug($item['name']);
            $totalStock = array_sum(array_column($item['variants'], 'stock_qty'));
            $prices = array_column($item['variants'], 'sell_price');
            $productStockStatus = $totalStock > 0 ? 'in_stock' : 'out_of_stock';
            $isConsignment = (bool) $item['consignment'];

            $productData = [
                'name' => $item['name'],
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
                'is_consignment' => $isConsignment,
                'consignor_id' => $isConsignment ? $labore->id : null,
                'consignment_commission_type' => $isConsignment ? 'fixed_cost' : null,
                'consignment_commission_rate' => null,
                'consignment_payout_price' => $isConsignment ? $item['variants'][0]['buy_price'] : null,
                'released_at' => now(),
            ];

            $product = Product::updateOrCreate(['slug' => $slug], $productData);
            $product->categories()->sync($catMap[$item['cat']]);

            foreach ($item['variants'] as $v) {
                ProductVariant::updateOrCreate(
                    ['sku' => $v['sku']],
                    [
                        'product_id' => $product->id,
                        'label' => $v['label'],
                        'weight_grams' => $v['weight_grams'],
                        'price' => $v['sell_price'],
                        'cost_price' => $v['buy_price'],
                        'consignment_payout_price' => $isConsignment ? $v['buy_price'] : null,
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
                            'alt' => $item['name'],
                            'is_primary' => $index === 0,
                        ]
                    );
                }
            }

            $product->syncPricesFromVariants();
        }
    }
}
