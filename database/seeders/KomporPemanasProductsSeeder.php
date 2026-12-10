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

class KomporPemanasProductsSeeder extends Seeder
{
    public function run(): void
    {
        $otherEquipments = Category::where('slug', 'other-equipments')->first()
            ?? Category::create([
                'name' => ['id' => 'Other Equipments', 'en' => 'Other Equipments'],
                'slug' => 'other-equipments',
                'parent_id' => null,
            ]);

        $komporPemanas = Category::where('slug', 'kompor-pemanas')->first()
            ?? Category::create([
                'name' => ['id' => 'Kompor & Pemanas', 'en' => 'Kompor & Pemanas'],
                'slug' => 'kompor-pemanas',
                'parent_id' => $otherEquipments->id,
            ]);

        $categoryIds = [$otherEquipments->id, $komporPemanas->id];

        $items = [
            [
                'name' => 'Kompor Gas Portable Lipat Outdoor Ultralight',
                'brand' => 'One Two Cups',
                'weight_grams' => 400,
                'sku' => 'SQSE01XX',
                'buy_price' => 102800,
                'sell_price' => 180000,
                'stock_qty' => 5,
                'description' => "Kompor Gas Portable Lipat Outdoor Ultralight yang ringkas dan mudah dibawa untuk menyeduh kopi di alam terbuka maupun kebutuhan camping.\n\nSpesifikasi:\n- Material Permukaan Kompor: Stainless Steel\n- Material Katup Gas & Knob: Aluminium dan Tembaga\n- Dimensi Kompor Terbuka: 15 x 15 x 7 cm\n- Dimensi Kompor Terlipat: 8 x 8 x 5.7 cm\n- Dimensi Kotak Plastik: 9 x 7.5 x 12 cm\n- Panjang Selang: ±35 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e457d2e043e.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e457d65d796.jpg',
                ],
            ],
            [
                'name' => 'Kompor Listrik Mini 500 Watt',
                'brand' => 'One Two Cups',
                'weight_grams' => 500,
                'sku' => 'OMHZWABK',
                'buy_price' => 77772,
                'sell_price' => 120000,
                'stock_qty' => 17,
                'description' => "Kompor Listrik Mini 500 Watt praktis untuk memanaskan air, moka pot, atau teko kopi dengan ukuran ringkas.\n\nSpesifikasi:\n- Tegangan: AC 220 - 240 V, 50 - 60 Hz\n- Daya: 500 W\n- Material: ABS dan Metal\n- Dimensi Bodi Kompor: ±15.4 x 15.4 x 6 cm\n- Diameter Tungku: ±10.9 cm\n- Panjang Kabel: ±90 cm\n- Plug: EU",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4582b50c54.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e458313e85a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e458314fbed.jpg',
                ],
            ],
            [
                'name' => 'Kompor Listrik Mayaka 916SS',
                'brand' => 'Mayaka',
                'weight_grams' => 3000,
                'sku' => 'MYKKOM',
                'buy_price' => 450000,
                'sell_price' => 550000,
                'stock_qty' => 1,
                'description' => "Kompor Listrik Induksi Mayaka 916SS dengan permukaan kristal poles premium, kontrol sentuh digital, dan 8 tingkat penyesuaian daya.\n\nFitur & Spesifikasi:\n- Fungsi: Hot pot, fry, bbq, water steam, bubur, susu, dan memanaskan air\n- Daya: 200 W hingga maksimal 1350 W (8 tingkat daya)\n- Tegangan: 220 - 240 V, 50 / 60 Hz\n- Kontrol: Kontrol sentuh + tombol dengan tampilan LED digital 4 digit\n- Keamanan: Sistem perlindungan panas berlebih, tegangan tinggi/rendah, dan mati otomatis\n- Material Permukaan: Premium Grade Polished Crystal (280 x 350 mm)\n- Ukuran Produk: 280 x 350 x 65 mm\n- Diameter Hot Plate: 120 - 270 mm (gunakan panci/ketel yang kompatibel)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e4587a1239a.jpeg',
                ],
            ],
            [
                'name' => 'Kompor Listrik Besar 1000 Watt',
                'brand' => 'One Two Cups',
                'weight_grams' => 800,
                'sku' => '7CHTF9BK',
                'buy_price' => 90000,
                'sell_price' => 150000,
                'stock_qty' => 14,
                'description' => "Kompor Listrik Besar 1000 Watt dengan tungku lebar 15.5 cm untuk pemanasan lebih cepat dan stabil.\n\nSpesifikasi:\n- Tegangan: AC 220 - 240 V, 50 - 60 Hz\n- Daya: 1000 W\n- Material: ABS dan Metal\n- Dimensi Bodi Kompor: 21 x 21 x 6 cm\n- Diameter Tungku: 15.5 cm\n- Panjang Kabel: ±50 cm\n- Plug: EU",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e458bbde814.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e458bf6f389.png',
                ],
            ],
            [
                'name' => 'Kompor  listrik Idealife',
                'brand' => 'No Brand',
                'weight_grams' => 3000,
                'sku' => '86786797',
                'buy_price' => 490166,
                'sell_price' => 600000,
                'stock_qty' => 0,
                'description' => "Kompor Listrik Tunggal Idealife berlapis kaca premium dengan 4 tampilan digital dan 8 mode memasak praktis.\n\nFitur & Spesifikasi:\n- Permukaan: Dilapisi kaca premium\n- Tampilan: 4 tampilan digital dengan lampu indikator on/off\n- Keamanan: Perlindungan overheating\n- Diameter Hot Plate: 12 - 26 cm\n- Mode Masak (8 Mode): Sup, rebus, air, goreng, hotpot, bubur, aduk, susu\n- Daya Listrik: 200 - 1300 Watt",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e459100fc69.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e459153849e.jpeg',
                ],
            ],
            [
                'name' => 'Coffee Gas Burner',
                'brand' => 'No Brand',
                'weight_grams' => 400,
                'sku' => '76687587',
                'buy_price' => 260000,
                'sell_price' => 350000,
                'stock_qty' => 5,
                'description' => "Coffee Gas Burner / Mini Gas Burner yang ideal digunakan sebagai pemanas Moka Pot, Syphon Coffee Maker, maupun kebutuhan camping.\n\nSpesifikasi:\n- Material: Stainless Steel dan Plastik\n- Ukuran: 13 x 7.5 x 8 cm\n- Berat: 435 gr\n- Kapasitas Gas: 30 ml",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5bf6570883.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5bf71cd056.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5bf71bf67a.jpeg',
                ],
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($items as $item) {
            $cleanName = trim(preg_replace('/\s+/', ' ', $item['name']));
            $slug = Str::slug($item['name']);
            $stockStatus = $item['stock_qty'] > 0 ? 'in_stock' : 'out_of_stock';

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $cleanName,
                    'series' => 'alat-kopi',
                    'origin' => $item['brand'],
                    'warranty' => 'Tidak Ada',
                    'description' => ['id' => $item['description'], 'en' => $item['description']],
                    'short_description' => Str::limit(str_replace("\n", ' ', $item['description']), 155),
                    'freshness_days' => 365,
                    'min_price' => $item['sell_price'],
                    'max_price' => $item['sell_price'],
                    'show_marketplace_links' => true,
                    'is_preorder' => false,
                    'preorder_dp_percent' => 100,
                    'status' => 'active',
                    'stock' => $item['stock_qty'],
                    'stock_status' => $stockStatus,
                    'channel' => 'all',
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
                    'stock' => $item['stock_qty'],
                    'stock_status' => $stockStatus,
                ]
            );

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
                            'alt' => $cleanName,
                            'is_primary' => $index === 0,
                        ]
                    );
                }
            }

            $product->syncPricesFromVariants();
        }
    }
}
