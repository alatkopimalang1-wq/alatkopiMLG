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

class CoffeeRoasterProductsSeeder extends Seeder
{
    public function run(): void
    {
        $otherEquipments = Category::where('slug', 'other-equipments')->first()
            ?? Category::create([
                'name' => ['id' => 'Other Equipments', 'en' => 'Other Equipments'],
                'slug' => 'other-equipments',
                'parent_id' => null,
            ]);

        $coffeeRoaster = Category::where('slug', 'coffee-roaster')->first()
            ?? Category::create([
                'name' => ['id' => 'Coffee Roaster', 'en' => 'Coffee Roaster'],
                'slug' => 'coffee-roaster',
                'parent_id' => $otherEquipments->id,
            ]);

        $categoryIds = [$otherEquipments->id, $coffeeRoaster->id];

        $items = [
            [
                'name' => 'PRATTER COFFEE ROASTER MACHINE 5.0 Kg/batch',
                'brand' => 'Pratter',
                'weight_grams' => 1000,
                'is_preorder' => true,
                'warranty' => '1 Tahun',
                'sku' => 'PRT-5000G',
                'buy_price' => 0,
                'sell_price' => 255000000,
                'stock_qty' => 0,
                'description' => "PRATTER 5.0 Coffee Roaster Machine (Kapasitas 5.0 Kg/Batch) dengan produktivitas 2.100 - 2.500 Kg/Bulan. Tersedia opsi seri PLC untuk kontrol roasting yang lebih presisi.\n\nDetail & Parameter Mesin (V. 2025):\n- Class & Capacity: 5.0 Kg/Batch (2.100 - 2.500 Kg/Bulan)\n- Machine Dimension & Weight\n- Heating Source, Burner & Burner Control\n- Electrical Power Source\n- Temperature Display & Control\n- Drum Control, Drum Type & Drum Drive\n- Air Flow Control\n- Data Logging (Optional PLC Series)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99c76884a5.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99c7cd4240.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99c7cd8d3c.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99c7ccd7a9.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99c7cd1825.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99c7ccd1bd.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99c7d02cca.png',
                ],
            ],
            [
                'name' => 'PRATTER COFFEE ROASTER MACHINE 3.0 Kg/batch',
                'brand' => 'Pratter',
                'weight_grams' => 1000,
                'is_preorder' => true,
                'warranty' => '1 Tahun',
                'sku' => 'PRT-3000G',
                'buy_price' => 0,
                'sell_price' => 167000000,
                'stock_qty' => 0,
                'description' => "PRATTER 3.0 Coffee Roaster Machine (3.000 gr/batch) dengan produktivitas 1.200 - 1.500 Kg/Bulan, dilengkapi opsi seri PLC dengan Touch Screen 7\" dan dukungan software data logging.\n\nSpesifikasi Mesin (V. 2025):\n- Class: Shop Series\n- Capacity: 3.000 Gram/Batch\n- Machine Dimension: 1.800 x 1.000 x 1.600 mm\n- Weight: 250 Kg\n- Heating Source: LPG\n- Burner: Atmospheric Burner Polidoro - 16.0 kW\n- Burner Control: 0 - 100% by 0 - 10 Mbar with Dial Pressure Gauge\n- Electrical Power Source: 810 Watt / 220 Volt\n- Temperature Display: Beans & Environment Temperature (BT & ET)\n- Drum Type: Cast Iron Solid Drum with Special Surface Treatment\n- Drum Drive & Control: Direct Drive - Variable Speed\n- Air Flow Control: Variable Speed Control\n- Data Logging: RS485 / Modbus RTU\n\nFitur Optional PLC Series:\n- Display: Touch Screen 7\"\n- PC Communication: Ethernet\n- Control & Playback: Roast Data Log Software (Artisan, Cropster, dll.)\n- Burner Control: Looping System Burner Out of Pressure TM",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99bb301884.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99bb8ef667.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99bb8f05e5.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99bb94b558.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99bb92ed5f.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99bb90b704.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99bb939374.png',
                ],
            ],
            [
                'name' => 'PRATTER 1.5 COFFEE ROASTER MACHINE 1.5 Kg/batch',
                'brand' => 'Pratter',
                'weight_grams' => 1000,
                'is_preorder' => true,
                'warranty' => '1 Tahun',
                'sku' => 'PRT-1500G',
                'buy_price' => 0,
                'sell_price' => 92000000,
                'stock_qty' => 0,
                'description' => "PRATTER 1.5 Coffee Roaster Machine (Kapasitas 500 gr - 1.500 gr/batch) kelas Shop Series dengan drum cast iron dan kontrol airflow inverter.\n\nSpesifikasi Teknis:\n- Class: Shop Series\n- Minimum Batch Capacity: 500 gr\n- Maximum Batch Capacity: 1.500 gr\n- Heating Source: LPG\n- Burner: Atmospheric Burner - Polidoro\n- Burner Control: 0 - 100% by 0 - 10 Mbar with Dial Pressure Gauge\n- Drum: Cast Iron with Special Treatment\n- Temperature Display Control: Beans Temperature (BT) & Environment Temperature (ET)\n- Airflow: Variable Speed by Inverter Speed Control\n- Machine Dimension: 1.000 x 800 x 1.100 mm\n- Weight: 120 Kg\n- Power Source: 500 Watt / 220 Volt\n- Data Logging: RS485 / Modbus RTU",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99ae337ffa.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99aebadff9.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99aebba774.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99aebc268c.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99aebb420f.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99aebb848a.png',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99aebaeaac.png',
                ],
            ],
            [
                'name' => 'Musang Coffee Roaster - Mesin Roasting Kopi Kapasitas 6kg',
                'brand' => 'Musang',
                'weight_grams' => 1000,
                'is_preorder' => true,
                'warranty' => '1 Tahun',
                'sku' => 'MSG-6000G',
                'buy_price' => 0,
                'sell_price' => 164000000,
                'stock_qty' => 0,
                'description' => "Musang Coffee Roaster kapasitas 6 kg (Made in Indonesia) dengan double layer drum, built-in PC & Touch Screen serta integrasi Artisan.\n\nSpesifikasi:\n- Capacity: 6 kg\n- Heat Resource: Gas (LPG), Atmospheric Burner\n- Electricity: Drum 380W/AC, Airflow 560W/AC, Blower Cooling 750W/AC, Agitator 60W/AC (220V)\n- Warming Time: 15 Menit | Roasting Time: 8 - 15 Menit\n- Cooling Type & Time: Turbo Fan (3 - 4 Menit)\n- Temperature Display: Drum & Bean Temperature Digital\n- Dimension (L x W x H): 200 x 120 x 200 cm\n- Drum: Double Layer (Stainless Steel 304 bagian dalam, Steel bagian luar, tebal ±7.5 mm)\n- Drum Rotate & Airflow Speed: Adjustable\n- Body Construction: Double Jacket with Heat Resistance Layer\n- Fitur Lain: Independent Chaff Collector, Alarm, Gas Pressure Gauge (Manometer), Built-in PC & Touch Screen (Artisan)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99a812996b.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99a851f85d.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99a853ce2a.jpeg',
                ],
            ],
            [
                'name' => 'Musang Coffee Roaster - Mesin Roasting Kopi Kapasitas 3kg',
                'brand' => 'Musang',
                'weight_grams' => 1000,
                'is_preorder' => true,
                'warranty' => '1 Tahun',
                'sku' => 'MSG-3000G',
                'buy_price' => 0,
                'sell_price' => 92600000,
                'stock_qty' => 0,
                'description' => "Musang Coffee Roaster kapasitas 3 kg dengan konstruksi double jacket tahan panas, double layer drum Stainless Steel 304, dan dukungan Artisan via USB.\n\nSpesifikasi Mesin:\n- Capacity: 3 kg\n- Heat Resource: Gas (LPG), Atmospheric Burner\n- Electricity: Drum 180W/AC, Airflow 180W/AC, Blower Cooling 120W/AC, Agitator 25W/AC\n- Warming Time: 15 Menit | Roasting Time: 8 - 15 Menit\n- Cooling Type & Time: Turbo Fan (3 - 4 Menit)\n- Temperature Display: Drum & Bean Temperature Digital\n- Dimension (L x W x H): 143 x 90 x 132 cm | Berat: ±270 kg\n- Drum: Double Layer (Stainless Steel 304 dalam & Steel luar, tebal ±8 mm)\n- Drum Rotate & Airflow Speed: Adjustable\n- Fitur Lain: Independent Chaff Collector, Double Jacket, Alarm, Manometer, Artisan (via USB Cable)\n\nCatatan Pengiriman: Pengiriman mesin menggunakan ekspedisi khusus sesuai kesepakatan.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99a2638503.jpeg',
                ],
            ],
            [
                'name' => 'Musang Coffee Roaster - Mesin Roasting Kopi Kapasitas 1 Kg',
                'brand' => 'Musang',
                'weight_grams' => 1000,
                'is_preorder' => true,
                'warranty' => '1 Tahun',
                'sku' => 'MSG-1000G',
                'buy_price' => 0,
                'sell_price' => 58000000,
                'stock_qty' => 0,
                'description' => "Musang Coffee Roaster kapasitas 300 gram - 1.5 kg dengan drum solid double layer Stainless Steel 304 dan dukungan Artisan via USB.\n\nSpesifikasi Mesin:\n- Capacity: 300 gram (min) - 1.5 kg (max)\n- Heat Resource: Gas (LPG), Atmospheric Burner\n- Electricity: Drum 25W/DC 24V, Airflow 25W/DC 24V, Blower Cooling 85W/AC, Agitator 25W/AC\n- Warming Time: 15 Menit | Roasting Time: 10 - 15 Menit\n- Cooling Type & Time: Turbo Fan (3 - 4 Menit)\n- Temperature Display: Drum & Bean Temperature Digital\n- Dimension (L x W x H): 111 x 69 x 100 cm | Berat: 80 kg\n- Drum: Solid Double Layer Stainless Steel 304 (tebal ±6.5 mm)\n- Drum Rotate & Airflow Speed: Adjustable\n- Fitur Lain: Independent Chaff Collector, Double Jacket, Alarm, Manometer, Artisan (via USB Cable)\n\nCatatan Pengiriman: Pengiriman mesin menggunakan ekspedisi khusus sesuai kesepakatan.",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e999d140fa0.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e999d5705bd.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e999d572358.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e999d60034c.jpeg',
                ],
            ],
            [
                'name' => 'Musang Coffee Roaster - M500G Mesin Sample Roaster Kapasitas 500 gram',
                'brand' => 'Musang',
                'weight_grams' => 1000,
                'is_preorder' => true,
                'warranty' => '1 Tahun',
                'sku' => 'MSG-500G',
                'buy_price' => 0,
                'sell_price' => 23500000,
                'stock_qty' => 0,
                'description' => "Musang Coffee Roaster M500G Mesin Sample Roaster kapasitas 500 gram yang sudah memiliki sertifikasi TKDN, ideal untuk sample roasting maupun roastery skala kecil.\n\nSpesifikasi:\n- Kapasitas: 500 gram\n- Heat Resource: Gas (LPG), Atmospheric Burner\n- Electricity: Drum 15W/DC, Airflow 36W/DC, Blower Cooling 35W/AC\n- Warming Time: 15 Menit | Roasting Time: 8 - 15 Menit\n- Cooling Type & Time: Turbo Fan (3 - 4 Menit)\n- Temperature Display: Drum & Bean Temperature Digital\n- Dimension (L x W x H): 69 x 54 x 67 cm | Berat: ±40 kg\n- Drum: Double Layer Steel & Stainless Steel 304 (tebal ±3 mm)\n- Drum Rotate Speed: Fix (±70 rpm) | Airflow Speed: Adjustable\n- Fitur Lain: Independent Chaff Collector, Double Jacket, Alarm, Manometer, Artisan (via USB Cable)",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e99827ee8ec.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e9982c776ea.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e9982c6be84.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e9982c99419.jpeg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e9982c8044b.jpeg',
                ],
            ],
            [
                'name' => 'Coffee Bean Roaster Mini LAZRU 300gr',
                'brand' => 'One Two Cups',
                'weight_grams' => 8000,
                'is_preorder' => false,
                'warranty' => '1 Tahun',
                'sku' => '7CHWBHBK',
                'buy_price' => 1400000,
                'sell_price' => 2300000,
                'stock_qty' => 1,
                'description' => "Coffee Bean Roaster Mini LAZRU 300gr yang ringkas dan praktis untuk menyangrai biji kopi di rumah atau kedai kopi skala kecil dengan pengaturan suhu dan waktu digital.\n\nSpesifikasi:\n- Kapasitas Isi: 300 g\n- Voltase: 220 - 240 V, 50 / 60 Hz\n- Daya: Heating 2200 W, Motor 80 W, Standby < 0.5 W / 230 V\n- Material: Plastik, Kaca, dan Karet\n- Dimensi Keseluruhan: 37.5 x 17.5 x 15 cm\n- Panjang Kabel Daya: ±90 cm | Kuas: 13 x 2 cm\n- Rentang Suhu: 150 - 240 °C\n- Pengaturan Waktu: 1 - 20 Menit",
                'photos' => [
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5c1f95c98c.jpg',
                    'https://d1d8o7q9jg8pjk.cloudfront.net/p/lg_69e5c20098d13.png',
                ],
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($items as $item) {
            $slug = Str::slug($item['name']);
            $isPreorder = (bool) $item['is_preorder'];

            if ($isPreorder) {
                $dpPercent = $item['sell_price'] > 50000000 ? 70 : ($item['sell_price'] > 30000000 ? 50 : 30);
                $stockStatus = 'pre_order';
                $channel = 'web';
            } else {
                $dpPercent = 100;
                $stockStatus = $item['stock_qty'] > 0 ? 'in_stock' : 'out_of_stock';
                $channel = 'all';
            }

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
                    'is_preorder' => $isPreorder,
                    'preorder_dp_percent' => $dpPercent,
                    'status' => 'active',
                    'stock' => $item['stock_qty'],
                    'stock_status' => $stockStatus,
                    'channel' => $channel,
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
