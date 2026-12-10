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

class AksesorisEspressoProductsSeeder extends Seeder
{
    public function run(): void
    {
        $toolkitEspresso = Category::where('slug', 'toolkit-espresso')->first()
            ?? Category::create([
                'name' => ['id' => 'Toolkit Espresso', 'en' => 'Toolkit Espresso'],
                'slug' => 'toolkit-espresso',
                'parent_id' => null,
            ]);

        $aksesorisEspresso = Category::where('slug', 'aksesoris-espresso')->first()
            ?? Category::create([
                'name' => ['id' => 'Aksesoris Espresso', 'en' => 'Aksesoris Espresso'],
                'slug' => 'aksesoris-espresso',
                'parent_id' => $toolkitEspresso->id,
            ]);

        $categoryIds = [$toolkitEspresso->id, $aksesorisEspresso->id];

        $items = [
            [
                'name' => 'Filter Basket Single-Layer 58mm 2 Cup 58x22mm - FM-58M',
                'brand' => 'One Two Cups',
                'weight_grams' => 100,
                'sku' => '7ROR2RSV',
                'buy_price' => 23000,
                'sell_price' => 50000,
                'stock_qty' => 19,
                'description' => "Filter Basket Single-Layer 58mm 2 Cup (FM-58M) berbahan Stainless Steel untuk ekstraksi espresso yang lebih bersih dan konsisten.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Dimensi: 58 x 22 mm (2 Cup)\n- Kompatibilitas: Portafilter 58 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad62f92e471d.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad62f9917d20.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad62f991daa2.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6ad62f9919b0d.jpg',
                ],
            ],
            [
                'name' => 'Portafilter Single Naked 58mm Handle Abs RJ8',
                'brand' => 'One Two Cups',
                'weight_grams' => 600,
                'sku' => '7RHT2OBK',
                'buy_price' => 183333,
                'sell_price' => 250000,
                'stock_qty' => 6,
                'description' => "Portafilter Single Naked (Bottomless) 58mm dengan handle ABS ergonomis (RJ8) untuk memantau ekstraksi espresso secara langsung.\n\nSpesifikasi:\n- Material: Stainless Steel 304 dan Plastik ABS\n- Diameter: 58 mm\n- Panjang: 22 cm\n- Kompatibilitas: Expobar seri E61",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0747bcce2fc.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0747bcafd2a.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_6a0747be566de.jpg',
                ],
            ],
            [
                'name' => 'Ring Dosing Portafilter 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHXTABK',
                'buy_price' => 16000,
                'sell_price' => 60000,
                'stock_qty' => 24,
                'description' => "Ring Dosing Portafilter 58mm bermagnet untuk menjaga bubuk kopi tidak berceceran saat proses dosing dan WDT.\n\nSpesifikasi:\n- Material: Aluminium dan Magnet\n- Diameter: 70 mm\n- Tinggi: 20 mm\n- Kecocokan Portafilter: 58 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e264c24a941.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e264c9c5553.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e264cd71492.jpg',
                ],
            ],
            [
                'name' => 'Ring Dosing Portafilter 51 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHXT8BK',
                'buy_price' => 16313,
                'sell_price' => 60000,
                'stock_qty' => 27,
                'description' => "Ring Dosing Portafilter 51mm bermagnet untuk menjaga area kerja tetap bersih dan mencegah bubuk kopi tumpah saat dosing.\n\nSpesifikasi:\n- Material: Aluminium dan Magnet\n- Diameter: 63 mm\n- Tinggi: 20 mm\n- Kecocokan Portafilter: 51 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26505a8b32.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26508ed656.jpg',
                ],
            ],
            [
                'name' => 'Ring Dosing Portafilter 49 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '3253252322',
                'buy_price' => 60000,
                'sell_price' => 100000,
                'stock_qty' => 0,
                'description' => "Ring Dosing Portafilter 49mm berbahan Stainless Steel berkualitas tinggi yang cocok untuk portafilter 49mm termasuk Rok Presso.\n\nFitur Utama:\n- Ukuran 49 mm: Cocok untuk portafilter 49 mm (termasuk Rok Presso).\n- Bahan Stainless Steel: Kuat, kokoh, dan tahan lama.\n- Praktis & Ergonomis: Mencegah tumpahan kopi dan membantu distribusi bubuk lebih merata.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26577901bb.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2657baa41c.jpeg',
                ],
            ],
            [
                'name' => 'Portafilter Single Naked 58mm Handle Kayu',
                'brand' => 'One Two Cups',
                'weight_grams' => 600,
                'sku' => '7RHXF0BR',
                'buy_price' => 180000,
                'sell_price' => 250000,
                'stock_qty' => 5,
                'description' => "Portafilter Single Naked (Bottomless) 58mm dengan handle kayu natural yang nyaman digenggam dan kokoh.\n\nSpesifikasi:\n- Material Filter: Stainless Steel 304\n- Material Handle: Kayu\n- Lebar Luar Kepala: 82.5 mm\n- Diameter Dalam: 58 mm\n- Panjang Total: 23.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2681ec70e3.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26821f0c94.jpg',
                ],
            ],
            [
                'name' => 'Portafilter Rok Preso 49 mm Handle Kayu',
                'brand' => 'Rok',
                'weight_grams' => 600,
                'sku' => 'BDFGER998',
                'buy_price' => 500000,
                'sell_price' => 700000,
                'stock_qty' => 0,
                'description' => "Naked Portafilter khusus Rok Presso 49mm dengan handle kayu natural dan kepala Stainless Steel yang lebih kokoh serta awet.\n\nFitur & Spesifikasi:\n- Ukuran: 49 mm (khusus Rok Presso, dapat menggunakan filter basket bawaan Rok Presso)\n- Material: Stainless Steel Polished & Handle Kayu Natural\n- Sudah dilengkapi spring lock basket (kawat pengunci filter basket)\n- Catatan: Tidak termasuk filter basket",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e26885d4d03.jpeg',
                ],
            ],
            [
                'name' => 'Portafilter Rok Preso 49 mm',
                'brand' => 'Rok',
                'weight_grams' => 600,
                'sku' => '9345341',
                'buy_price' => 520000,
                'sell_price' => 625000,
                'stock_qty' => 0,
                'description' => "Portafilter ROK Presso 49mm berbahan Zinc original, kompatibel untuk semua versi ROK Presso GC / SS series.\n\nSpesifikasi:\n- Produk: Portafilter\n- Brand: Rokpresso\n- Material: Zinc\n- Ukuran: 49 mm\n- Kompatibilitas: ROK Presso GC / SS series",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e268bed3aad.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e268c1cc498.jpeg',
                ],
            ],
            [
                'name' => 'Portafilter Combo Stainless 58 MM',
                'brand' => 'One Two Cups',
                'weight_grams' => 600,
                'sku' => '7CHW1FBK',
                'buy_price' => 386666,
                'sell_price' => 700000,
                'stock_qty' => 6,
                'description' => "Portafilter Combo Stainless 58mm dengan spout yang dapat dilepas-pasang (Single Spout, Double Spout, dan Bottomless) serta handle kayu.\n\nSpesifikasi:\n- Material Kepala: Stainless Steel 304 | Handle: Kayu\n- Panjang Keseluruhan: 230 mm\n- Diameter Dalam: 58 mm | Diameter Luar: 69 mm\n- Diameter Filter Basket & Blind Filter: 58 mm\n- Diameter Mouth Spout: 63 mm\n- Jenis: Non-Pressurized with Single Layer Filter\n- Kompatibilitas Group Head: E61\n- Kapasitas Basket: 1 Cup & 2 Cup (Detachable)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fc6fbc947.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e2fc777fab7.png',
                ],
            ],
            [
                'name' => 'Dosing Cup Funnel 58mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7CHT99BK',
                'buy_price' => 70000,
                'sell_price' => 120000,
                'stock_qty' => 18,
                'description' => "Dosing Cup Funnel 58mm berbahan aluminium ringan untuk menampung dan menuangkan bubuk kopi hasil gilingan ke portafilter dengan rapi.\n\nSpesifikasi:\n- Material: Aluminium\n- Dimensi Cup: Diameter Atas 77 mm, Diameter Alas 65 mm, Tinggi 66 mm\n- Kompatibilitas: Portafilter 58 mm (Dosing Ring 51 mm / dapat digunakan untuk 58 mm)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a85220ec4.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a85cdd088.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a85ce36bc.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a85d0839e.jpg',
                ],
            ],
            [
                'name' => 'Dosing Cup Espresso 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHK3WBK',
                'buy_price' => 32500,
                'sell_price' => 70000,
                'stock_qty' => 50,
                'description' => "Dosing Cup Espresso 58mm berbahan Stainless Steel 304 untuk menimbang dan memindahkan bubuk kopi ke portafilter 58mm tanpa berantakan.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Diameter Mulut: ±58 mm\n- Diameter Bawah: ±45 mm\n- Diameter Total: ±67 mm\n- Tinggi: ±71 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a89870e79.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a89e74de2.png',
                ],
            ],
            [
                'name' => 'Dosing Cup Espresso 51 MM',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHK3XBK',
                'buy_price' => 32285,
                'sell_price' => 70000,
                'stock_qty' => 23,
                'description' => "Dosing Cup Espresso 51mm berbahan Stainless Steel 304 untuk menimbang dan memindahkan bubuk kopi ke portafilter 51mm dengan mudah.\n\nSpesifikasi:\n- Material: Stainless Steel 304\n- Diameter Mulut: ±51 mm\n- Diameter Bawah: ±40 mm\n- Diameter Total: ±62 mm\n- Tinggi: ±65 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a8cf48353.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a8d51045f.png',
                ],
            ],
            [
                'name' => 'Dosing Cup Espresso 49 MM',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '2343243232',
                'buy_price' => 70000,
                'sell_price' => 120000,
                'stock_qty' => 0,
                'description' => "Dosing Cup Espresso 49mm warna hitam berbahan Aluminium Food Grade yang cocok untuk portafilter 49mm seperti Rok Presso.\n\nSpesifikasi:\n- Ukuran: 49 mm\n- Warna: Hitam\n- Material: Aluminium Food Grade\n- Diameter Atas: 5 cm | Diameter Alas: 3.8 cm | Tinggi: 6.5 cm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a97e97e03.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5a9834c6b1.jpeg',
                ],
            ],
            [
                'name' => 'Basket Single Portafilter 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHK4ISV',
                'buy_price' => 16153,
                'sell_price' => 40000,
                'stock_qty' => 23,
                'description' => "Basket Single Portafilter 58mm berbahan Stainless Steel untuk ekstraksi single shot espresso.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Diameter Dalam: 58 mm\n- Diameter Luar: 70 mm\n- Tinggi: 22.5 mm\n- Diameter Area Bawah Net Filter (1 Cup): 35 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e29a6b1fe.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e29fc44a6.jpg',
                ],
            ],
            [
                'name' => 'Basket Single Portafilter 51 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHZL6SV',
                'buy_price' => 14000,
                'sell_price' => 40000,
                'stock_qty' => 23,
                'description' => "Basket Portafilter 51mm Single Wall berbahan Stainless Steel yang kompatibel dengan mesin espresso Breville, Delonghi, dan Krups.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Saringan: Single Wall\n- Diameter Alas: 50 mm | Diameter Atas: 59 mm | Diameter Dalam: 51 mm | Tinggi: 25 mm\n- Kapasitas: ±16 g Bubuk Kopi\n- Kompatibilitas: Breville, Delonghi, dan Krups",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e2d18586c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e2d635b3c.jpg',
                ],
            ],
            [
                'name' => 'Basket Double Portafilter 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHK4HSV',
                'buy_price' => 15000,
                'sell_price' => 40000,
                'stock_qty' => 13,
                'description' => "Basket Double Portafilter 58mm berbahan Stainless Steel untuk ekstraksi double shot espresso.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Diameter Dalam: 58 mm\n- Diameter Luar: 70 mm\n- Tinggi: 22.5 mm\n- Diameter Area Bawah Net Filter (2 Cup): 50 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e33349c73.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e366abd7f.jpg',
                ],
            ],
            [
                'name' => 'Basket Blind Portafilter 58 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHK4JSV',
                'buy_price' => 15000,
                'sell_price' => 40000,
                'stock_qty' => 24,
                'description' => "Basket Blind Portafilter 58mm berbahan Stainless Steel untuk proses backflush pembersihan group head mesin espresso.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Ukuran: 58 mm\n- Tinggi: 16.5 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e397e66ca.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e39bf3a60.jpg',
                ],
            ],
            [
                'name' => 'Basket Blind Portafilter 51 mm',
                'brand' => 'One Two Cups',
                'weight_grams' => 200,
                'sku' => '7RHK4KSV',
                'buy_price' => 8000,
                'sell_price' => 40000,
                'stock_qty' => 23,
                'description' => "Basket Blind Portafilter 51mm berbahan Stainless Steel untuk proses backflush pembersihan group head mesin espresso 51mm.\n\nSpesifikasi:\n- Material: Stainless Steel\n- Ukuran: 51 mm\n- Tinggi: 12 mm",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e4d0e5bd1.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5e4d4ed62b.jpg',
                ],
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($items as $item) {
            $slug = Str::slug($item['name']);
            $stockStatus = $item['stock_qty'] > 0 ? 'in_stock' : 'out_of_stock';

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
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
