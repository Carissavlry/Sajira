<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\MerchantProfile;
use App\Models\Category;
use App\Models\Product;

class JatimMerchantSeeder extends Seeder
{
    public function run(): void
    {
        // ── Kategori ──────────────────────────────────────────────
        $categoryNames = [
            'Makanan Berat', 'Minuman', 'Snack & Kue',
            'Roti & Bakery', 'Buah & Sayur', 'Frozen Food',
        ];
        $cats = [];
        foreach ($categoryNames as $name) {
            $cats[$name] = Category::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }

        $merchants = [

            // ═══════════════════════════════════════════════════════
            // SURABAYA (6 merchant)
            // ═══════════════════════════════════════════════════════

            // 1. Makan Kitchen Surabaya
            [
                'user' => [
                    'name'     => 'Makan Kitchen Surabaya',
                    'email'    => 'makankitchen.surabaya@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Makan Kitchen Surabaya',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran modern di Jl. Tunjungan No.12 Surabaya. Rating 4.7 ⭐ dari 151 ulasan. Harga Rp 250.000+. Sajira tersedia tiap pagi sebelum tutup.',
                    'address'           => 'Jl. Tunjungan No.12, Genteng, Surabaya, Jawa Timur',
                    'address_detail'    => 'Jalan Tunjungan, area pusat kota Surabaya',
                    'latitude'          => -7.2575,
                    'longitude'         => 112.7378,
                    'maps_url'          => 'https://maps.app.goo.gl/Lo6EEUjo7bXJMNmJ6',
                    'open_time'         => '06:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Paket Nasi Ayam Bakar Makan Kitchen',
                        'description' => 'Ayam bakar premium dengan nasi putih hangat dan lalapan segar. Sisa stok malam hari.',
                        'ori_price'   => 75000,
                        'disc_price'  => 45000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Steak Wagyu Sajira',
                        'description' => 'Steak wagyu pilihan dengan saus mushroom, disajikan dengan kentang panggang.',
                        'ori_price'   => 180000,
                        'disc_price'  => 110000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mocktail Segar Makan Kitchen',
                        'description' => 'Minuman mocktail buah segar pilihan chef, menyegarkan.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 2. Arumanis Restaurant
            [
                'user' => [
                    'name'     => 'Arumanis Restaurant Surabaya',
                    'email'    => 'arumanis.surabaya@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Arumanis Restaurant',
                    'business_category' => 'fnb',
                    'description'       => 'Buffet restoran di Bumi Surabaya City Resort, Jl. Basuki Rahmat. Rating 4.7 ⭐ dari 2.403 ulasan. Sajira tersedia tiap pagi.',
                    'address'           => 'Jl. Jend. Basuki Rakhmat No.106-128, Embong Kaliasin, Surabaya, Jawa Timur',
                    'address_detail'    => 'Bumi Surabaya City Resort, Jalan Basuki Rahmat',
                    'latitude'          => -7.2618,
                    'longitude'         => 112.7489,
                    'maps_url'          => 'https://maps.app.goo.gl/moMJHYutTqRokvqE7',
                    'open_time'         => '06:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 8,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Paket Buffet All You Can Eat',
                        'description' => 'Buffet lengkap dengan berbagai pilihan masakan Indonesia dan internasional.',
                        'ori_price'   => 150000,
                        'disc_price'  => 90000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Goreng Spesial Arumanis',
                        'description' => 'Nasi goreng signature dengan topping ayam, udang, dan telur.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Jus Buah Segar',
                        'description' => 'Jus buah segar pilihan: mangga, jambu, atau jeruk. Tanpa pemanis buatan.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 3. Sky 36 Restaurant
            [
                'user' => [
                    'name'     => 'Sky 36 Restaurant Surabaya',
                    'email'    => 'sky36.surabaya@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Sky 36 Restaurant',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di deck floor apartemen, Jl. Sumatera No.36 Surabaya. Rating 4.6 ⭐ dari 727 ulasan. Buka mulai jam 4 sore.',
                    'address'           => 'Jl. Sumatera No.36, Surabaya, Jawa Timur',
                    'address_detail'    => 'Di lantai deck apartemen, Jalan Sumatera',
                    'latitude'          => -7.2700,
                    'longitude'         => 112.7420,
                    'maps_url'          => 'https://maps.app.goo.gl/UGKmnHh4oWz52FrG7',
                    'open_time'         => '16:00',
                    'close_time'        => '23:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Paket Dinner Rooftop Sky 36',
                        'description' => 'Set dinner premium dengan pemandangan kota Surabaya dari rooftop.',
                        'ori_price'   => 200000,
                        'disc_price'  => 120000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Grilled Chicken Sky 36',
                        'description' => 'Ayam panggang dengan bumbu herbs spesial, disajikan dengan salad.',
                        'ori_price'   => 95000,
                        'disc_price'  => 58000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sunset Mocktail',
                        'description' => 'Mocktail spesial dengan gradasi warna cantik, cocok untuk foto.',
                        'ori_price'   => 55000,
                        'disc_price'  => 35000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 4. Domicile Kitchen Lounge
            [
                'user' => [
                    'name'     => 'Domicile Kitchen Lounge',
                    'email'    => 'domicile.surabaya@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Domicile Kitchen Lounge',
                    'business_category' => 'fnb',
                    'description'       => 'Western-Asian fusion di Jl. Sumatera No.35 Surabaya. Rating 4.6 ⭐ dari 3.861 ulasan. Sajira tersedia siang hari.',
                    'address'           => 'Jl. Sumatera No.35, Surabaya, Jawa Timur',
                    'address_detail'    => 'Jalan Sumatera, pusat kota Surabaya',
                    'latitude'          => -7.2695,
                    'longitude'         => 112.7415,
                    'maps_url'          => 'https://maps.app.goo.gl/EMrgZ5aeJZWurPZy9',
                    'open_time'         => '11:00',
                    'close_time'        => '23:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Fusion Nasi Domicile',
                        'description' => 'Nasi dengan lauk fusion Western-Asian: ayam teriyaki dan salad caeser.',
                        'ori_price'   => 85000,
                        'disc_price'  => 52000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Pasta Carbonara Domicile',
                        'description' => 'Pasta carbonara creamy dengan daging asap dan parmesan.',
                        'ori_price'   => 78000,
                        'disc_price'  => 48000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Cold Brew Domicile',
                        'description' => 'Cold brew kopi premium dengan susu oat, tidak terlalu manis.',
                        'ori_price'   => 42000,
                        'disc_price'  => 26000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 5. Gubug Makan Mang Engking Yani Golf Surabaya
            [
                'user' => [
                    'name'     => 'Gubug Makan Mang Engking Surabaya',
                    'email'    => 'gubugmakan.surabaya@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Gubug Makan Mang Engking Yani Golf Surabaya',
                    'business_category' => 'fnb',
                    'description'       => 'Family-friendly restaurant di Jl. Golf 1 Surabaya. Rating 4.6 ⭐ dari 956 ulasan. Sajira tersedia sore hari.',
                    'address'           => 'Jl. Golf 1, Yani Golf, Surabaya, Jawa Timur',
                    'address_detail'    => 'Kawasan Yani Golf Surabaya',
                    'latitude'          => -7.3088,
                    'longitude'         => 112.7264,
                    'maps_url'          => 'https://maps.app.goo.gl/fmYhYgYnK6nBDwBdA',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 8,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ikan Bakar Gubug Mang Engking',
                        'description' => 'Ikan bakar segar dengan bumbu kecombrang khas Mang Engking.',
                        'ori_price'   => 95000,
                        'disc_price'  => 58000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Paket Nasi Pecel Lele Spesial',
                        'description' => 'Lele goreng renyah dengan nasi, lalapan segar, dan sambal.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Kelapa Muda Segar',
                        'description' => 'Kelapa muda segar langsung dari buah, menyegarkan.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 6. Kayanna Restaurant
            [
                'user' => [
                    'name'     => 'Kayanna Restaurant Surabaya',
                    'email'    => 'kayanna.surabaya@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Kayanna Restaurant',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran premium di Surabaya. Rating 4.4 ⭐ dari 3.420 ulasan. Harga Rp 50-75K. Sajira tersedia tiap hari.',
                    'address'           => 'Surabaya, Jawa Timur',
                    'address_detail'    => 'Pusat kota Surabaya',
                    'latitude'          => -7.2650,
                    'longitude'         => 112.7500,
                    'maps_url'          => 'https://maps.app.goo.gl/RrLTurV2ZsCYGdhy7',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Soto Ayam Kayanna',
                        'description' => 'Soto ayam bening khas Jawa dengan bumbu rempah lengkap.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Rawon Kayanna',
                        'description' => 'Rawon daging sapi dengan kuah hitam pekat, khas Jawa Timur.',
                        'ori_price'   => 60000,
                        'disc_price'  => 37000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Campur Kayanna',
                        'description' => 'Es campur dengan berbagai isian: cincau, kolang-kaling, dan sirup.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // MALANG (5 merchant)
            // ═══════════════════════════════════════════════════════

            // 7. Javanine Resto
            [
                'user' => [
                    'name'     => 'Javanine Resto Malang',
                    'email'    => 'javanine.malang@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Javanine Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Jawa premium di Jl. Pahlawan Trip No.5 Blok A Malang. Rating 4.6 ⭐ dari 5.090 ulasan. Sajira tersedia tiap pagi.',
                    'address'           => 'Jl. Pahlawan Trip No.5 Blok A, Malang, Jawa Timur',
                    'address_detail'    => 'Jalan Pahlawan Trip, pusat kota Malang',
                    'latitude'          => -7.9784,
                    'longitude'         => 112.6313,
                    'maps_url'          => 'https://maps.app.goo.gl/8EVwaqvUnx8ELLCY7',
                    'open_time'         => '07:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Rawon Javanine',
                        'description' => 'Rawon daging sapi pilihan dengan kuah hitam rempah khas Malang.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Soto Malang Javanine',
                        'description' => 'Soto Malang dengan kuah bening gurih, isi daging sapi suwir.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Sereh Javanine',
                        'description' => 'Teh sereh segar dengan aroma khas, tersedia hot dan iced.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 8. Madame Wang Secret Garden
            [
                'user' => [
                    'name'     => 'Madame Wang Secret Garden Malang',
                    'email'    => 'madamewang.malang@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Madame Wang Secret Garden',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran vegetarian di taman yang tenang, Jl. Telomoyo No.12 Malang. Rating 4.5 ⭐ dari 3.692 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Telomoyo No.12, Malang, Jawa Timur',
                    'address_detail'    => 'Jalan Telomoyo, area taman kota Malang',
                    'latitude'          => -7.9796,
                    'longitude'         => 112.6334,
                    'maps_url'          => 'https://maps.app.goo.gl/4CfwPNibPeqzYqUk6',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Vegetarian Madame Wang',
                        'description' => 'Nasi goreng tanpa daging dengan sayuran organik segar pilihan.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Gado-Gado Madame Wang',
                        'description' => 'Gado-gado dengan saus kacang homemade, sayuran segar rebus.',
                        'ori_price'   => 32000,
                        'disc_price'  => 20000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Jamu Kunyit Asem',
                        'description' => 'Jamu tradisional kunyit asem menyegarkan, baik untuk kesehatan.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 9. Melati Restaurant (Imperial Indonesian Cuisine)
            [
                'user' => [
                    'name'     => 'Melati Restaurant Malang',
                    'email'    => 'melati.malang@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Melati Restaurant (Imperial Indonesian Cuisine)',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Indonesia kelas atas di Hotel Tugu Malang, Jl. Tugu No.3. Rating 4.7 ⭐ dari 1.247 ulasan. Buka 24 jam.',
                    'address'           => 'Jl. Kahuripan No.3, Hotel Tugu Malang, Malang, Jawa Timur',
                    'address_detail'    => 'Hotel Tugu Malang, Jalan Kahuripan',
                    'latitude'          => -7.9812,
                    'longitude'         => 112.6267,
                    'maps_url'          => 'https://maps.app.goo.gl/794CT73sSiutAVwf8',
                    'open_time'         => '00:00',
                    'close_time'        => '23:59',
                    'delivery_radius'   => 8,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Rijsttafel Imperial Melati',
                        'description' => 'Set makan kerajaan dengan 7 lauk pilihan khas nusantara.',
                        'ori_price'   => 185000,
                        'disc_price'  => 115000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sate Lilit Melati',
                        'description' => 'Sate lilit ikan bumbu Bali dengan lalapan dan sambal matah.',
                        'ori_price'   => 75000,
                        'disc_price'  => 46000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Cincau Herbal Melati',
                        'description' => 'Cincau hitam herbal dengan santan dan sirup gula aren.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 10. Harmoni Cafe and Resto
            [
                'user' => [
                    'name'     => 'Harmoni Cafe and Resto Malang',
                    'email'    => 'harmoni.malang@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Harmoni Cafe and Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Cafe lokal favorit warga Malang di Jl. Bromo No.44. Rating 4.4 ⭐ dari 5.366 ulasan. Buka mulai jam 6 pagi.',
                    'address'           => 'Jl. Bromo No.44, Malang, Jawa Timur',
                    'address_detail'    => 'Jalan Bromo, dekat pusat kota Malang',
                    'latitude'          => -7.9800,
                    'longitude'         => 112.6300,
                    'maps_url'          => 'https://maps.app.goo.gl/2WwWXPgmNbT49w4x9',
                    'open_time'         => '06:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Sarapan Set Harmoni',
                        'description' => 'Paket sarapan: nasi goreng, telur mata sapi, dan kopi hangat.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Roti Bakar Harmoni',
                        'description' => 'Roti bakar dengan pilihan topping: coklat, keju, atau kaya.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Roti & Bakery',
                    ],
                    [
                        'name'        => 'Kopi Susu Harmoni',
                        'description' => 'Kopi susu kekinian dengan espresso double shot dan susu segar.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 11. Taman Indie
            [
                'user' => [
                    'name'     => 'Taman Indie Malang',
                    'email'    => 'tamaninde.malang@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Taman Indie',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran taman yang asri di Jl. Araya Megah No.9 Malang. Rating 4.5 ⭐ dari 6.952 ulasan. Harga Rp 50-75K.',
                    'address'           => 'Jl. Araya Megah No.9, Malang, Jawa Timur',
                    'address_detail'    => 'Kawasan Araya, Malang',
                    'latitude'          => -7.9750,
                    'longitude'         => 112.6400,
                    'maps_url'          => 'https://maps.app.goo.gl/z3cdrcA4KYP8Bekv5',
                    'open_time'         => '11:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Bakar Taman Indie',
                        'description' => 'Nasi bakar dengan isian ayam dan jamur, dibungkus daun pisang.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sate Ayam Taman Indie',
                        'description' => 'Sate ayam dengan bumbu kacang spesial dan lontong.',
                        'ori_price'   => 48000,
                        'disc_price'  => 30000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Tarik Taman Indie',
                        'description' => 'Teh tarik khas Malaysia dengan busa susu yang kental.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // PASURUAN (6 merchant)
            // ═══════════════════════════════════════════════════════

            // 12. Warung Teko Beji
            [
                'user' => [
                    'name'     => 'Warung Teko Beji Pasuruan',
                    'email'    => 'warungteko.pasuruan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Warung Teko Beji',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran khas Jawa di Jl. Gajahbendo No.56 Pasuruan. Rating 4.6 ⭐ dari 5.356 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Gajahbendo No.56, Beji, Pasuruan, Jawa Timur',
                    'address_detail'    => 'Jalan Gajahbendo, Kecamatan Beji Pasuruan',
                    'latitude'          => -7.6450,
                    'longitude'         => 112.9070,
                    'maps_url'          => 'https://maps.app.goo.gl/FDyxw48Qv4GCAHQNA',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Rawon Warung Teko',
                        'description' => 'Rawon khas Pasuruan dengan daging sapi segar dan bumbu kluwek.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sate Kambing Warung Teko',
                        'description' => 'Sate kambing muda dengan bumbu kecap spesial dan lontong.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Dawet Warung Teko',
                        'description' => 'Dawet ayu dengan santan segar dan gula merah cair.',
                        'ori_price'   => 12000,
                        'disc_price'  => 8000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 13. Wizzmie Pasuruan
            [
                'user' => [
                    'name'     => 'Wizzmie Pasuruan',
                    'email'    => 'wizzmie.pasuruan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Wizzmie Pasuruan',
                    'business_category' => 'fnb',
                    'description'       => 'Noodle shop populer di Jl. Pahlawan No.21 Pasuruan. Rating 4.8 ⭐ dari 6.780 ulasan. Harga Rp 1-25.000.',
                    'address'           => 'Jl. Pahlawan No.21, Pasuruan, Jawa Timur',
                    'address_detail'    => 'Jalan Pahlawan, pusat kota Pasuruan',
                    'latitude'          => -7.6467,
                    'longitude'         => 112.9067,
                    'maps_url'          => 'https://maps.app.goo.gl/vY1ZQDVjgiWtqXMJ8',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Mie Wiz Original',
                        'description' => 'Mie khas Wizzmie dengan kuah kaldu ayam spesial dan topping lengkap.',
                        'ori_price'   => 20000,
                        'disc_price'  => 12000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mie Wiz Pedas Level 5',
                        'description' => 'Mie Wizzmie pedas ekstrem untuk pencinta pedas sejati.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Wizzmie',
                        'description' => 'Teh manis dingin segar, pelengkap sempurna mie panas.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 14. Kebon Pring Rumah Makan Lesehan
            [
                'user' => [
                    'name'     => 'Kebon Pring Lesehan Pasuruan',
                    'email'    => 'kebonpring.pasuruan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Kebon Pring Rumah Makan Lesehan',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Jawa lesehan di Jl. Jend. A. Yani No.235 Pasuruan. Rating 4.3 ⭐ dari 3.183 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Jend. A. Yani No.235, Pasuruan, Jawa Timur',
                    'address_detail'    => 'Jalan Jenderal A. Yani, Pasuruan',
                    'latitude'          => -7.6455,
                    'longitude'         => 112.9080,
                    'maps_url'          => 'https://maps.app.goo.gl/3ZcfLcBJqx4DaKG88',
                    'open_time'         => '08:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ayam Kampung Goreng Kebon Pring',
                        'description' => 'Ayam kampung goreng renyah dengan sambal bawang dan lalapan.',
                        'ori_price'   => 40000,
                        'disc_price'  => 25000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Liwet Kebon Pring',
                        'description' => 'Nasi liwet dengan ikan asin, tempe, dan sambal hijau.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Wedang Jahe Kebon Pring',
                        'description' => 'Wedang jahe hangat dengan serutan kelapa muda.',
                        'ori_price'   => 12000,
                        'disc_price'  => 8000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 15. Rumah Makan Budja
            [
                'user' => [
                    'name'     => 'Rumah Makan Budja Pasuruan',
                    'email'    => 'rmbudja.pasuruan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Rumah Makan Budja',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran lokal terpercaya di Jl. Urip Sumoharjo Pasuruan. Rating 4.5 ⭐ dari 462 ulasan. Sajira tersedia siang.',
                    'address'           => 'Jl. Urip Sumoharjo, Pasuruan, Jawa Timur',
                    'address_detail'    => 'Jalan Urip Sumoharjo, Pasuruan',
                    'latitude'          => -7.6460,
                    'longitude'         => 112.9060,
                    'maps_url'          => 'https://maps.app.goo.gl/CnrDLvZ5RqSqx7Am8',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Campur Budja',
                        'description' => 'Nasi campur lengkap dengan lauk: ayam, tempe, tahu, dan sayur.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Pecel Ayam Budja',
                        'description' => 'Ayam goreng dengan sambal pecel kacang spesial.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Jeruk Peras Budja',
                        'description' => 'Jeruk peras segar tanpa pemanis buatan.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 16. Valencia Bakery, Cafe & Resto
            [
                'user' => [
                    'name'     => 'Valencia Bakery Cafe Pasuruan',
                    'email'    => 'valencia.pasuruan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Valencia Bakery, Cafe & Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Bakery dan cafe di Jl. Hayam Wuruk No.11 Pasuruan. Rating 4.3 ⭐ dari 982 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Hayam Wuruk No.11, Pasuruan, Jawa Timur',
                    'address_detail'    => 'Jalan Hayam Wuruk, Pasuruan',
                    'latitude'          => -7.6472,
                    'longitude'         => 112.9075,
                    'maps_url'          => 'https://maps.app.goo.gl/cgyffq9JdvUHDg5BA',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Croissant Mentega Valencia',
                        'description' => 'Croissant segar dengan mentega Perancis, renyah di luar lembut di dalam.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Roti & Bakery',
                    ],
                    [
                        'name'        => 'Kue Tart Ulang Tahun Valencia',
                        'description' => 'Kue tart coklat lapis dengan topping buah segar.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Cappuccino Valencia',
                        'description' => 'Cappuccino dengan seni latte art, menggunakan biji kopi pilihan.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 17. KURNIA Restaurant
            [
                'user' => [
                    'name'     => 'KURNIA Restaurant Pasuruan',
                    'email'    => 'kurnia.pasuruan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'KURNIA Restaurant',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Jend. A. Yani No.49-51 Pasuruan. Rating 4.2 ⭐ dari 1.528 ulasan. Harga Rp 25-50K. Buka jam 7 pagi.',
                    'address'           => 'Jl. Jend. A. Yani No.49-51, Pasuruan, Jawa Timur',
                    'address_detail'    => 'Jalan Jenderal A. Yani, dekat pusat kota Pasuruan',
                    'latitude'          => -7.6480,
                    'longitude'         => 112.9055,
                    'maps_url'          => 'https://maps.app.goo.gl/TKdbSurA7fLe2pGj8',
                    'open_time'         => '07:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Gudeg Kurnia',
                        'description' => 'Gudeg Jogja asli dengan nasi, ayam, dan sambal krecek.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Soto Lamongan Kurnia',
                        'description' => 'Soto Lamongan dengan kuning gurih dan koya renyah.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Cendol Kurnia',
                        'description' => 'Cendol pandan segar dengan santan dan gula merah.',
                        'ori_price'   => 12000,
                        'disc_price'  => 8000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // KEDIRI (6 merchant)
            // ═══════════════════════════════════════════════════════

            // 18. Resto Keboen Rodjo Kediri
            [
                'user' => [
                    'name'     => 'Resto Keboen Rodjo Kediri',
                    'email'    => 'keboenrodjo.kediri@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Resto Keboen Rodjo Kediri',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Indonesia bernuansa alam di Jl. Mayor Bismo No.419 Kediri. Rating 4.5 ⭐ dari 4.664 ulasan.',
                    'address'           => 'Jl. Mayor Bismo No.419, Kediri, Jawa Timur',
                    'address_detail'    => 'Jalan Mayor Bismo, Kediri',
                    'latitude'          => -7.8161,
                    'longitude'         => 112.0118,
                    'maps_url'          => 'https://maps.app.goo.gl/TLda7RSc6XRnjzok8',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ayam Bakar Keboen Rodjo',
                        'description' => 'Ayam kampung bakar dengan bumbu rempah alami khas Kediri.',
                        'ori_price'   => 42000,
                        'disc_price'  => 26000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Ikan Gurame Bakar Keboen Rodjo',
                        'description' => 'Gurame segar dibakar dengan bumbu kecombrang dan sereh.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Kelapa Muda Keboen Rodjo',
                        'description' => 'Kelapa muda langsung dari buah, menyegarkan di siang hari.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 19. Grand Panglima Resto
            [
                'user' => [
                    'name'     => 'Grand Panglima Resto Kediri',
                    'email'    => 'grandpanglima.kediri@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Grand Panglima Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Chinese di Jl. Panglima Polim No.25 Kediri. Rating 4.7 ⭐ dari 3.663 ulasan. Harga Rp 50-75K.',
                    'address'           => 'Jl. Panglima Polim No.25, Kediri, Jawa Timur',
                    'address_detail'    => 'Jalan Panglima Polim, Kediri',
                    'latitude'          => -7.8170,
                    'longitude'         => 112.0125,
                    'maps_url'          => 'https://maps.app.goo.gl/ANEgLceAxKQMk81n8',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Hainam Grand Panglima',
                        'description' => 'Nasi hainam dengan ayam rebus dan kuah kaldu bening spesial.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Dim Sum Basket Grand Panglima',
                        'description' => 'Basket dim sum isi 8 pcs: hakau, siomai, dan cheong fun.',
                        'ori_price'   => 68000,
                        'disc_price'  => 42000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Teh Oolong Grand Panglima',
                        'description' => 'Teh oolong premium diseduh dengan air panas 90 derajat.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 20. Pandan Kediri Resto & Cafe
            [
                'user' => [
                    'name'     => 'Pandan Kediri Resto Cafe',
                    'email'    => 'pandan.kediri@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Pandan Kediri Resto & Cafe',
                    'business_category' => 'fnb',
                    'description'       => 'Bar & cafe dengan menu variatif di Jl. Hayam Wuruk No.40 Kediri. Rating 4.2 ⭐ dari 1.697 ulasan. Harga Rp 50-75K.',
                    'address'           => 'Jl. Hayam Wuruk No.40, Kediri, Jawa Timur',
                    'address_detail'    => 'Jalan Hayam Wuruk, Kediri',
                    'latitude'          => -7.8155,
                    'longitude'         => 112.0110,
                    'maps_url'          => 'https://maps.app.goo.gl/qCD2zGAhR9nkqQWy9',
                    'open_time'         => '11:00',
                    'close_time'        => '23:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Burger Crispy Pandan',
                        'description' => 'Burger ayam crispy dengan saus spesial dan sayuran segar.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Pasta Aglio Olio Pandan',
                        'description' => 'Pasta aglio olio dengan bawang putih, cabai, dan parsley.',
                        'ori_price'   => 62000,
                        'disc_price'  => 38000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Matcha Latte Pandan',
                        'description' => 'Matcha latte premium dengan susu oat, tersedia hot dan iced.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 21. Kayu Manis
            [
                'user' => [
                    'name'     => 'Kayu Manis Kediri',
                    'email'    => 'kayumanis.kediri@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Kayu Manis',
                    'business_category' => 'fnb',
                    'description'       => 'Tempat makan bernuansa tradisional di Jl. Erlangga No.10 Kediri. Rating 4.3 ⭐ dari 3.876 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Erlangga No.10, Kediri, Jawa Timur',
                    'address_detail'    => 'Jalan Erlangga, Kediri',
                    'latitude'          => -7.8165,
                    'longitude'         => 112.0130,
                    'maps_url'          => 'https://maps.app.goo.gl/ziNzKb24fjLq1XJa7',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Pecel Kayu Manis',
                        'description' => 'Nasi pecel dengan sayuran rebus dan bumbu kacang khas Kediri.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Tahu Campur Kayu Manis',
                        'description' => 'Tahu campur khas Jawa dengan kuah petis dan lontong.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Klepon Kayu Manis',
                        'description' => 'Minuman segar dengan bola klepon pandan dalam santan dingin.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 22. Restaurant Pondok Kampoeng Nelayan
            [
                'user' => [
                    'name'     => 'Pondok Kampoeng Nelayan Kediri',
                    'email'    => 'pondoknelayan.kediri@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Restaurant Pondok Kampoeng Nelayan',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran seafood di Jl. Singosari No.30 Kediri. Rating 4.5 ⭐ dari 1.652 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Singosari No.30, Kediri, Jawa Timur',
                    'address_detail'    => 'Jalan Singosari, Kediri',
                    'latitude'          => -7.8145,
                    'longitude'         => 112.0100,
                    'maps_url'          => 'https://maps.app.goo.gl/HZYZeAkvuLuSkSbN9',
                    'open_time'         => '11:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ikan Bakar Nelayan',
                        'description' => 'Ikan segar pilihan dibakar dengan bumbu nelayan khas Kediri.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Udang Goreng Tepung Nelayan',
                        'description' => 'Udang segar dibalut tepung crispy dengan saus tartar.',
                        'ori_price'   => 48000,
                        'disc_price'  => 30000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Nelayan',
                        'description' => 'Teh manis segar, minuman sederhana pelengkap seafood.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 23. Resto Sambel Idjo Kediri
            [
                'user' => [
                    'name'     => 'Resto Sambel Idjo Kediri',
                    'email'    => 'sambelidjo.kediri@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Resto Sambel Idjo Kediri Restaurant',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran khas Jawa di Jl. Panglima Sudirman Kediri. Rating 4.2 ⭐ dari 1.633 ulasan. Harga Rp 25-50K. Buka jam 9.',
                    'address'           => 'Jl. Panglima Sudirman, Kediri, Jawa Timur',
                    'address_detail'    => 'Jalan Panglima Sudirman, Kediri',
                    'latitude'          => -7.8175,
                    'longitude'         => 112.0115,
                    'maps_url'          => 'https://maps.app.goo.gl/AN9HeLkzXCXcA1JU8',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ayam Goreng Sambel Idjo',
                        'description' => 'Ayam goreng dengan sambal ijo khas Kediri, pedas segar.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Tempe Penyet Sambel Idjo',
                        'description' => 'Tempe goreng dipenyet dengan sambal ijo dan lalapan.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Jeruk Sambel Idjo',
                        'description' => 'Jeruk peras dingin segar untuk menyeimbangkan pedas sambel.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // GRESIK (6 merchant)
            // ═══════════════════════════════════════════════════════

            // 24. Mustikarasa Cafe & Resto
            [
                'user' => [
                    'name'     => 'Mustikarasa Cafe Resto Gresik',
                    'email'    => 'mustikarasa.gresik@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Mustikarasa Cafe & Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Cafe dan restoran di Jl. Tri Dharma No.9 Gresik. Rating 4.7 ⭐ dari 830 ulasan. Sajira tersedia tiap siang.',
                    'address'           => 'Jl. Tri Dharma No.9, Gresik, Jawa Timur',
                    'address_detail'    => 'Jalan Tri Dharma, pusat kota Gresik',
                    'latitude'          => -7.1567,
                    'longitude'         => 112.6527,
                    'maps_url'          => 'https://maps.app.goo.gl/RdS3jQZ9yX3qStXB8',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Seafood Mustikarasa',
                        'description' => 'Nasi goreng dengan udang, cumi, dan sayuran segar.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Bakso Sapi Mustikarasa',
                        'description' => 'Bakso sapi asli dengan kuah bening gurih dan mie kuning.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kopi Hitam Mustikarasa',
                        'description' => 'Kopi hitam tubruk dengan biji kopi pilihan Jawa.',
                        'ori_price'   => 12000,
                        'disc_price'  => 8000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 25. Abu ali cafe and resto
            [
                'user' => [
                    'name'     => 'Abu Ali Cafe Resto Gresik',
                    'email'    => 'abuali.gresik@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Abu Ali Cafe and Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Nyai Ageng Pinatih No.2 Gresik. Rating 4.7 ⭐ dari 191 ulasan. Harga Rp 50-75K. Sajira malam.',
                    'address'           => 'Jl. Nyai Ageng Pinatih No.2, Gresik, Jawa Timur',
                    'address_detail'    => 'Jalan Nyai Ageng Pinatih, Gresik',
                    'latitude'          => -7.1572,
                    'longitude'         => 112.6533,
                    'maps_url'          => 'https://maps.app.goo.gl/UHBi9n58yqLKZ1UBA',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Kabsa Abu Ali',
                        'description' => 'Nasi kabsa Arab dengan daging kambing rempah khas Timur Tengah.',
                        'ori_price'   => 75000,
                        'disc_price'  => 46000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mandi Ayam Abu Ali',
                        'description' => 'Nasi mandi dengan ayam panggang bumbu Arab spesial.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Teh Arab Abu Ali',
                        'description' => 'Teh Arab dengan rempah kayu manis dan kapulaga.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 26. Angon Jiwo Cafe & Resto
            [
                'user' => [
                    'name'     => 'Angon Jiwo Cafe Resto Gresik',
                    'email'    => 'angonjiwo.gresik@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Angon Jiwo Cafe & Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Kapten Dulasim No.28 Gresik. Rating 4.6 ⭐ dari 1.700 ulasan. Sajira tersedia siang.',
                    'address'           => 'Jl. Kapten Dulasim No.28, Gresik, Jawa Timur',
                    'address_detail'    => 'Jalan Kapten Dulasim, Gresik',
                    'latitude'          => -7.1560,
                    'longitude'         => 112.6520,
                    'maps_url'          => 'https://maps.app.goo.gl/d4GtjmCpruRefmru9',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Angon Jiwo',
                        'description' => 'Nasi goreng kampung dengan telur, sayuran, dan kerupuk.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sate Ayam Angon Jiwo',
                        'description' => 'Sate ayam 10 tusuk dengan bumbu kacang dan lontong.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Wedang Uwuh Angon Jiwo',
                        'description' => 'Minuman herbal tradisional dengan rempah-rempah hangat.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 27. One Place Restaurant and Cafe
            [
                'user' => [
                    'name'     => 'One Place Restaurant Gresik',
                    'email'    => 'oneplace.gresik@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'One Place Restaurant and Cafe',
                    'business_category' => 'fnb',
                    'description'       => 'Cafe di Jl. Panglima Sudirman No.1 Gresik. Rating 4.5 ⭐ dari 821 ulasan. Harga Rp 50-75K. Sajira siang.',
                    'address'           => 'Jl. Panglima Sudirman No.1, Gresik, Jawa Timur',
                    'address_detail'    => 'Jalan Panglima Sudirman, pusat Gresik',
                    'latitude'          => -7.1575,
                    'longitude'         => 112.6540,
                    'maps_url'          => 'https://maps.app.goo.gl/Zy8D8yRrP7A6UChA9',
                    'open_time'         => '11:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Set Western One Place',
                        'description' => 'Steak ayam dengan kentang goreng dan salad segar.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Club Sandwich One Place',
                        'description' => 'Sandwich isi ayam, telur, selada, dan tomat dengan roti toasting.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Roti & Bakery',
                    ],
                    [
                        'name'        => 'Americano One Place',
                        'description' => 'Americano double shot espresso, tersedia hot dan iced.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 28. Bebek Goreng H. Slamet
            [
                'user' => [
                    'name'     => 'Bebek Goreng H Slamet Gresik',
                    'email'    => 'bebekgoreng.gresik@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Bebek Goreng H. Slamet',
                    'business_category' => 'fnb',
                    'description'       => 'Bebek goreng legendaris di Jl. Jawa No.42 Gresik. Rating 4.6 ⭐ dari 2.985 ulasan. Harga Rp 50-75K.',
                    'address'           => 'Jl. Jawa No.42, Gresik, Jawa Timur',
                    'address_detail'    => 'Jalan Jawa, Gresik',
                    'latitude'          => -7.1565,
                    'longitude'         => 112.6515,
                    'maps_url'          => 'https://maps.app.goo.gl/NfEBpUCKbehstoPh7',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Bebek Goreng Spesial H. Slamet',
                        'description' => 'Bebek goreng renyah dengan bumbu rempah rahasia H. Slamet.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Bebek Bakar H. Slamet',
                        'description' => 'Bebek dibakar dengan bumbu kecap manis dan arang batok.',
                        'ori_price'   => 70000,
                        'disc_price'  => 43000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Tawar H. Slamet',
                        'description' => 'Teh tawar dingin segar pelengkap bebek goreng.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 29. Ikan Bakar Cianjur - Gresik
            [
                'user' => [
                    'name'     => 'Ikan Bakar Cianjur Gresik',
                    'email'    => 'ikanbakarcianjur.gresik@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Ikan Bakar Cianjur - Gresik',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran ikan bakar di Jl. Veteran No.157 Gresik. Rating 4.5 ⭐ dari 2.549 ulasan. Buka jam 9 pagi.',
                    'address'           => 'Jl. Veteran No.157, Gresik, Jawa Timur',
                    'address_detail'    => 'Jalan Veteran, Gresik',
                    'latitude'          => -7.1555,
                    'longitude'         => 112.6510,
                    'maps_url'          => 'https://maps.app.goo.gl/NxzGuPXYjxnFWwXg9',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ikan Bakar Cianjur Spesial',
                        'description' => 'Ikan segar dibakar dengan bumbu Cianjur yang khas dan pedas.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Cumi Bakar Cianjur',
                        'description' => 'Cumi segar dibakar dengan sambal kecombrang pedas manis.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Jus Alpukat Cianjur',
                        'description' => 'Jus alpukat kental dengan susu kental manis.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // MOJOKERTO (6 merchant)
            // ═══════════════════════════════════════════════════════

            // 30. Latar Resto
            [
                'user' => [
                    'name'     => 'Latar Resto Mojokerto',
                    'email'    => 'latar.mojokerto@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Latar Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Empunala No.229 Mojokerto. Rating 4.9 ⭐ dari 323 ulasan. Harga Rp 25-50K. Sajira siang.',
                    'address'           => 'Jl. Empunala No.229, Mojokerto, Jawa Timur',
                    'address_detail'    => 'Jalan Empunala, Mojokerto',
                    'latitude'          => -7.4706,
                    'longitude'         => 112.4340,
                    'maps_url'          => 'https://maps.app.goo.gl/6FebRMQqjekhcn6H9',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Rawon Latar Resto',
                        'description' => 'Rawon daging sapi khas Mojokerto dengan kuah kluwek pekat.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Onde Onde Latar Resto',
                        'description' => 'Onde onde khas Mojokerto isi kacang hijau dengan wijen di luar.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Es Jeruk Nipis Latar',
                        'description' => 'Jeruk nipis peras dingin dengan sedikit gula aren.',
                        'ori_price'   => 12000,
                        'disc_price'  => 8000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 31. PARRESTO
            [
                'user' => [
                    'name'     => 'PARRESTO Mojokerto',
                    'email'    => 'parresto.mojokerto@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'PARRESTO',
                    'business_category' => 'fnb',
                    'description'       => 'Industrial hub untuk ribs, fries & more di Jl. Raya Ijen No.27 Mojokerto. Rating 4.5 ⭐ dari 1.198 ulasan.',
                    'address'           => 'Jl. Raya Ijen No.27, Mojokerto, Jawa Timur',
                    'address_detail'    => 'Jalan Raya Ijen, Mojokerto',
                    'latitude'          => -7.4715,
                    'longitude'         => 112.4348,
                    'maps_url'          => 'https://maps.app.goo.gl/w2gW7gLgYqao9cqM7',
                    'open_time'         => '11:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ribs BBQ PARRESTO',
                        'description' => 'Iga babi/sapi BBQ dengan saus smoky spesial dan kentang.',
                        'ori_price'   => 95000,
                        'disc_price'  => 58000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Crispy Fries PARRESTO',
                        'description' => 'Kentang goreng renyah dengan bumbu rahasia PARRESTO.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Lemon Tea PARRESTO',
                        'description' => 'Teh lemon segar dengan es batu, menyegarkan setelah makan ribs.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 32. Warung Apung Rahmawati Mojokerto
            [
                'user' => [
                    'name'     => 'Warung Apung Rahmawati Mojokerto',
                    'email'    => 'warungapung.mojokerto@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Warung Apung Rahmawati Mojokerto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran apung di atas air Mojokerto, Genengan RT.02/RW.14. Rating 4.1 ⭐ dari 1.587 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Genengan RT.02/RW.14, Mojokerto, Jawa Timur',
                    'address_detail'    => 'Warung apung di atas sungai Genengan, Mojokerto',
                    'latitude'          => -7.4720,
                    'longitude'         => 112.4335,
                    'maps_url'          => 'https://maps.app.goo.gl/y9j2Mrnkt4mNdmZo7',
                    'open_time'         => '11:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ikan Gurame Asam Manis Rahmawati',
                        'description' => 'Gurame segar dengan saus asam manis, dimakan sambil view sungai.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nila Bakar Rahmawati',
                        'description' => 'Ikan nila bakar dengan bumbu kunyit dan daun kemangi.',
                        'ori_price'   => 48000,
                        'disc_price'  => 30000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Tawar Rahmawati',
                        'description' => 'Teh tawar dingin, minuman sederhana untuk tempat makan apung.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 33. ARA All You Can Eat Mojokerto
            [
                'user' => [
                    'name'     => 'ARA All You Can Eat Mojokerto',
                    'email'    => 'ara.mojokerto@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'ARA All You Can Eat Mojokerto',
                    'business_category' => 'fnb',
                    'description'       => 'Buffet all-you-can-eat di Jl. Benteng Pancasila No.9 Mojokerto. Rating 4.4 ⭐ dari 2.872 ulasan. Harga Rp 100-125K.',
                    'address'           => 'Jl. Benteng Pancasila No.9, Mojokerto, Jawa Timur',
                    'address_detail'    => 'Jalan Benteng Pancasila, Mojokerto',
                    'latitude'          => -7.4710,
                    'longitude'         => 112.4355,
                    'maps_url'          => 'https://maps.app.goo.gl/PQNVz91WkXmn6fps8',
                    'open_time'         => '11:30',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Paket AYCE ARA Lunch',
                        'description' => 'All-you-can-eat siang hari dengan 50+ menu pilihan.',
                        'ori_price'   => 115000,
                        'disc_price'  => 70000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Paket AYCE ARA Dinner',
                        'description' => 'All-you-can-eat malam dengan menu lebih lengkap termasuk grill.',
                        'ori_price'   => 125000,
                        'disc_price'  => 78000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Refill Minuman ARA',
                        'description' => 'Minuman refill tak terbatas: teh, jeruk, dan soft drink.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 34. Dewi Sri Garden Resto
            [
                'user' => [
                    'name'     => 'Dewi Sri Garden Resto Mojokerto',
                    'email'    => 'dewisri.mojokerto@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Dewi Sri Garden Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Jawa di Jl. Raya Gayaman No.57 Mojokerto. Rating 4.4 ⭐ dari 1.627 ulasan. Sajira tersedia siang.',
                    'address'           => 'Jl. Raya Gayaman No.57, Mojokerto, Jawa Timur',
                    'address_detail'    => 'Jalan Raya Gayaman, Mojokerto',
                    'latitude'          => -7.4698,
                    'longitude'         => 112.4330,
                    'maps_url'          => 'https://maps.app.goo.gl/eieKdKz28ZXPnAUu5',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Pecel Dewi Sri',
                        'description' => 'Nasi pecel lengkap dengan sayuran rebus dan sambal kacang.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Ayam Goreng Kremes Dewi Sri',
                        'description' => 'Ayam goreng crispy dengan kremesan renyah dan lalapan.',
                        'ori_price'   => 32000,
                        'disc_price'  => 20000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Degan Dewi Sri',
                        'description' => 'Air kelapa degan segar langsung dari buahnya.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 35. Waroeng Sekar Sari
            [
                'user' => [
                    'name'     => 'Waroeng Sekar Sari Mojokerto',
                    'email'    => 'sekar.mojokerto@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Waroeng Sekar Sari',
                    'business_category' => 'fnb',
                    'description'       => 'Warung Jawa di Jl. Empunala, Mojokerto. Rating 4.4 ⭐ dari 917 ulasan. Harga Rp 25-50K. Sajira sore.',
                    'address'           => 'Jl. Empunala, Mojokerto, Jawa Timur',
                    'address_detail'    => 'Jalan Empunala, Mojokerto',
                    'latitude'          => -7.4725,
                    'longitude'         => 112.4342,
                    'maps_url'          => 'https://maps.app.goo.gl/T5V4CjESHWYDg7Cq9',
                    'open_time'         => '10:00',
                    'close_time'        => '20:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Soto Ayam Sekar Sari',
                        'description' => 'Soto ayam bening dengan bihun, telur, dan tomat segar.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Campur Sekar Sari',
                        'description' => 'Nasi campur rumahan dengan lauk sederhana: ayam, tempe, sayur.',
                        'ori_price'   => 20000,
                        'disc_price'  => 13000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Teh Hangat Sekar Sari',
                        'description' => 'Teh hangat manis sederhana khas warung Jawa.',
                        'ori_price'   => 5000,
                        'disc_price'  => 3000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // MADIUN (5 merchant)
            // ═══════════════════════════════════════════════════════

            // 36. Lombok Idjo Madiun
            [
                'user' => [
                    'name'     => 'Lombok Idjo Madiun',
                    'email'    => 'lombokidjo.madiun@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Lombok Idjo Madiun',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Jawa modern di Jl. Kalimantan No.36 Madiun. Rating 4.3 ⭐ dari 4.101 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Kalimantan No.36, Madiun, Jawa Timur',
                    'address_detail'    => 'Jalan Kalimantan, pusat kota Madiun',
                    'latitude'          => -7.6289,
                    'longitude'         => 111.5231,
                    'maps_url'          => 'https://maps.app.goo.gl/DZgBSU4Tjkk77ecV9',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Pecel Madiun Lombok Idjo',
                        'description' => 'Nasi pecel khas Madiun dengan bumbu kacang rasa lombok hijau.',
                        'ori_price'   => 20000,
                        'disc_price'  => 13000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Ayam Goreng Lombok Idjo',
                        'description' => 'Ayam goreng dengan sambal lombok hijau khas Madiun.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Lombok Idjo',
                        'description' => 'Teh manis dingin segar khas warung Jawa.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 37. Ayam Goreng Pemuda
            [
                'user' => [
                    'name'     => 'Ayam Goreng Pemuda Madiun',
                    'email'    => 'ayamgorengpemuda.madiun@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Ayam Goreng Pemuda',
                    'business_category' => 'fnb',
                    'description'       => 'Ayam goreng di Jl. H. Agus Salim No.154 Madiun. Rating 4.8 ⭐ dari 8.047 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. H. Agus Salim No.154, Madiun, Jawa Timur',
                    'address_detail'    => 'Jalan H. Agus Salim, Madiun',
                    'latitude'          => -7.6295,
                    'longitude'         => 111.5238,
                    'maps_url'          => 'https://maps.app.goo.gl/ApnTbs2w5mVZM2Bo8',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ayam Goreng Krispi Pemuda',
                        'description' => 'Ayam goreng krispi extra renyah dengan bumbu rahasia Pemuda.',
                        'ori_price'   => 32000,
                        'disc_price'  => 20000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Paket Nasi Ayam Pemuda',
                        'description' => 'Nasi putih hangat + ayam goreng + lalapan + sambal.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Jeruk Pemuda',
                        'description' => 'Jeruk peras segar tanpa tambahan pemanis.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 38. Nawasena Garden Resto & Ballroom
            [
                'user' => [
                    'name'     => 'Nawasena Garden Resto Madiun',
                    'email'    => 'nawasena.madiun@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Nawasena Garden Resto & Ballroom',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran garden di Jl. H. Agus Salim No.90 Madiun. Rating 4.6 ⭐ dari 1.625 ulasan. Harga Rp 50-75K.',
                    'address'           => 'Jl. H. Agus Salim No.90, Madiun, Jawa Timur',
                    'address_detail'    => 'Jalan H. Agus Salim, Madiun',
                    'latitude'          => -7.6282,
                    'longitude'         => 111.5225,
                    'maps_url'          => 'https://maps.app.goo.gl/jzeUwSM6iWg5JguE9',
                    'open_time'         => '07:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Set Dinner Nawasena',
                        'description' => 'Dinner set di taman: sup, main course, dan dessert pilihan.',
                        'ori_price'   => 125000,
                        'disc_price'  => 78000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Grilled Salmon Nawasena',
                        'description' => 'Salmon panggang dengan saus lemon butter dan kentang panggang.',
                        'ori_price'   => 95000,
                        'disc_price'  => 58000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mocktail Garden Nawasena',
                        'description' => 'Mocktail segar dengan bahan-bahan alami dari taman.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 39. Pecel Sri Tanjung
            [
                'user' => [
                    'name'     => 'Pecel Sri Tanjung Madiun',
                    'email'    => 'pecelsritanjung.madiun@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Pecel Sri Tanjung',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran pecel khas Madiun di Jl. Cokroaminoto No.143 Madiun. Rating 4.3 ⭐ dari 719 ulasan. Harga Rp 1-25.000.',
                    'address'           => 'Jl. Cokroaminoto No.143, Madiun, Jawa Timur',
                    'address_detail'    => 'Jalan Cokroaminoto, Madiun',
                    'latitude'          => -7.6300,
                    'longitude'         => 111.5242,
                    'maps_url'          => 'https://maps.app.goo.gl/h7SSSowtd9ZZ8UsY8',
                    'open_time'         => '06:00',
                    'close_time'        => '13:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Pecel Madiun Spesial',
                        'description' => 'Pecel khas Madiun dengan bumbu kacang legendaris, sayuran rebus pilihan.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Pecel + Ayam Goreng',
                        'description' => 'Pecel Madiun lengkap dengan tambahan sepotong ayam goreng.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Teh Manis Hangat Sri Tanjung',
                        'description' => 'Teh hangat manis khas warung Jawa yang sederhana.',
                        'ori_price'   => 5000,
                        'disc_price'  => 3000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 40. Srasadesa (Sego Sambel & Seafood)
            [
                'user' => [
                    'name'     => 'Srasadesa Madiun',
                    'email'    => 'srasadesa.madiun@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Srasadesa (Sego Sambel & Seafood)',
                    'business_category' => 'fnb',
                    'description'       => 'Sego sambel dan seafood di Jl. Jawa No.8 Madiun. Rating 4.3 ⭐ dari 2.125 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Jawa No.8, Madiun, Jawa Timur',
                    'address_detail'    => 'Jalan Jawa, Madiun',
                    'latitude'          => -7.6307,
                    'longitude'         => 111.5248,
                    'maps_url'          => 'https://maps.app.goo.gl/3CYwgfrAkhMfjX168',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Sego Sambel Cumi Srasadesa',
                        'description' => 'Nasi dengan sambal dan cumi goreng tepung.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sego Sambel Udang Srasadesa',
                        'description' => 'Nasi dengan sambal pedas dan udang goreng mentega.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Tawar Srasadesa',
                        'description' => 'Teh tawar dingin, cocok menyeimbangkan pedas sego sambel.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // BANYUWANGI (6 merchant)
            // ═══════════════════════════════════════════════════════

            // 41. Srengenge Wetan
            [
                'user' => [
                    'name'     => 'Srengenge Wetan Banyuwangi',
                    'email'    => 'srengenge.banyuwangi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Srengenge Wetan',
                    'business_category' => 'fnb',
                    'description'       => 'Classic fare di Jl. Panglima Besar Sudirman No.175, RW.2 Banyuwangi. Rating 4.5 ⭐ dari 3.109 ulasan.',
                    'address'           => 'Jl. Panglima Besar Sudirman No.175 RW.2, Banyuwangi, Jawa Timur',
                    'address_detail'    => 'Jalan Panglima Besar Sudirman, Banyuwangi',
                    'latitude'          => -8.2192,
                    'longitude'         => 114.3691,
                    'maps_url'          => 'https://maps.app.goo.gl/xxHx31yTG4kNQwuz8',
                    'open_time'         => '07:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Sego Tempong Srengenge',
                        'description' => 'Nasi tempong khas Banyuwangi dengan lauk ikan goreng dan sambal super pedas.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Pecel Rawon Srengenge',
                        'description' => 'Perpaduan unik pecel dan rawon khas Banyuwangi.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Dawet Srengenge',
                        'description' => 'Dawet cendol segar dengan santan dan gula merah.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 42. Warunk Loji
            [
                'user' => [
                    'name'     => 'Warunk Loji Banyuwangi',
                    'email'    => 'warunkloji.banyuwangi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Warunk Loji',
                    'business_category' => 'fnb',
                    'description'       => 'Warung 24 jam di Jl. Jenderal Ahmad Yani No.01 Banyuwangi. Rating 4.5 ⭐ dari 1.064 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Jenderal Ahmad Yani No.01, Banyuwangi, Jawa Timur',
                    'address_detail'    => 'Jalan Ahmad Yani, Banyuwangi',
                    'latitude'          => -8.2200,
                    'longitude'         => 114.3700,
                    'maps_url'          => 'https://maps.app.goo.gl/eyhd11nK9KZrjuxN7',
                    'open_time'         => '00:00',
                    'close_time'        => '23:59',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Loji Malam',
                        'description' => 'Nasi goreng spesial tersedia 24 jam untuk kamu yang lapar tengah malam.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Indomie Rebus Telur Loji',
                        'description' => 'Indomie rebus dengan telur dan sayuran, comfort food tengah malam.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kopi Tubruk Loji',
                        'description' => 'Kopi tubruk hitam pekat untuk menemani malam panjang.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 43. Osing Deles Cafe & Resto
            [
                'user' => [
                    'name'     => 'Osing Deles Cafe Resto Banyuwangi',
                    'email'    => 'osingdeles.banyuwangi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Osing Deles Cafe & Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Cafe khas Osing di Jl. KH. Agus Salim No.12A Banyuwangi. Rating 4.5 ⭐ dari 1.977 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. KH. Agus Salim No.12A, Banyuwangi, Jawa Timur',
                    'address_detail'    => 'Jalan KH. Agus Salim, Banyuwangi',
                    'latitude'          => -8.2185,
                    'longitude'         => 114.3682,
                    'maps_url'          => 'https://maps.app.goo.gl/xyWfT5REt3h4MAiy5',
                    'open_time'         => '08:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Pecel Pitik Osing Deles',
                        'description' => 'Ayam kampung dengan bumbu Osing khas Banyuwangi, pedas gurih.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sego Cawuk Osing Deles',
                        'description' => 'Nasi cawuk khas Banyuwangi dengan kuah ikan dan kelapa parut.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kopi Osing Deles',
                        'description' => 'Kopi arabika lokal Banyuwangi diseduh tradisional.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 44. Baron Ndut's Steaks & Burgers
            [
                'user' => [
                    'name'     => 'Baron Nduts Steaks Burgers Banyuwangi',
                    'email'    => 'baronnduts.banyuwangi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => "Baron Ndut's Steaks & Burgers Banyuwangi",
                    'business_category' => 'fnb',
                    'description'       => 'Steak & burger di Jl. KH. Agus Salim No.20a Banyuwangi. Rating 4.7 ⭐ dari 1.729 ulasan. Harga Rp 50-75K.',
                    'address'           => 'Jl. KH. Agus Salim No.20a, Banyuwangi, Jawa Timur',
                    'address_detail'    => 'Jalan KH. Agus Salim, Banyuwangi',
                    'latitude'          => -8.2178,
                    'longitude'         => 114.3675,
                    'maps_url'          => 'https://maps.app.goo.gl/JdMi5FTs9SQjTT2c8',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Tenderloin Steak Baron Ndut',
                        'description' => 'Steak tenderloin medium well dengan saus mushroom dan kentang.',
                        'ori_price'   => 95000,
                        'disc_price'  => 58000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Monster Burger Baron Ndut',
                        'description' => 'Double beef patty dengan cheese, bacon, dan saus spesial.',
                        'ori_price'   => 75000,
                        'disc_price'  => 46000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Milkshake Coklat Baron Ndut',
                        'description' => 'Milkshake coklat kental dingin dengan whipped cream.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 45. Mentari Restaurant Banyuwangi
            [
                'user' => [
                    'name'     => 'Mentari Restaurant Banyuwangi',
                    'email'    => 'mentari.banyuwangi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Mentari Restaurant',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran seafood di Jl. Kolonel Sugiono No.17 Banyuwangi. Rating 4.7 ⭐ dari 726 ulasan. Sajira malam.',
                    'address'           => 'Jl. Kolonel Sugiono No.17, Banyuwangi, Jawa Timur',
                    'address_detail'    => 'Jalan Kolonel Sugiono, Banyuwangi',
                    'latitude'          => -8.2170,
                    'longitude'         => 114.3668,
                    'maps_url'          => 'https://maps.app.goo.gl/mTUyK8suD6W81dQd9',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Kepiting Saus Tiram Mentari',
                        'description' => 'Kepiting segar dengan saus tiram gurih dan nasi putih.',
                        'ori_price'   => 85000,
                        'disc_price'  => 52000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Udang Bakar Mentari',
                        'description' => 'Udang segar dibakar dengan bumbu kecap manis pedas.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Kelapa Muda Mentari',
                        'description' => 'Kelapa muda segar langsung dari buahnya, menyegarkan.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 46. Dapoer Umma
            [
                'user' => [
                    'name'     => 'Dapoer Umma Banyuwangi',
                    'email'    => 'dapoerumma.banyuwangi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Dapoer Umma',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Arab di Jl. Villa Bukit Mas Banyuwangi. Rating 4.7 ⭐ dari 542 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Villa Bukit Mas, Banyuwangi, Jawa Timur',
                    'address_detail'    => 'Villa Bukit Mas, Banyuwangi',
                    'latitude'          => -8.2162,
                    'longitude'         => 114.3660,
                    'maps_url'          => 'https://maps.app.goo.gl/pUxwaWGGjFBX2SALA',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Briyani Dapoer Umma',
                        'description' => 'Nasi briyani dengan ayam berbumbu rempah Timur Tengah.',
                        'ori_price'   => 42000,
                        'disc_price'  => 26000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kebab Dapoer Umma',
                        'description' => 'Kebab daging sapi dengan saus yoghurt dan sayuran segar.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Teh Arab Mint Dapoer Umma',
                        'description' => 'Teh Arab dengan daun mint segar, menyegarkan.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // JEMBER (5 merchant)
            // ═══════════════════════════════════════════════════════

            // 47. De Terrace Cafe & Resto
            [
                'user' => [
                    'name'     => 'De Terrace Cafe Resto Jember',
                    'email'    => 'deterrace.jember@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'De Terrace Cafe & Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Cafe dan restoran di Jl. Trunojoyo Jl. Kauman No.42 Jember. Rating 4.7 ⭐ dari 1.245 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Trunojoyo, Jl. Kauman No.42, Jember, Jawa Timur',
                    'address_detail'    => 'Jalan Trunojoyo, Jember',
                    'latitude'          => -8.1724,
                    'longitude'         => 113.7004,
                    'maps_url'          => 'https://maps.app.goo.gl/kfchzFf52DiFxmp49',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng De Terrace',
                        'description' => 'Nasi goreng spesial dengan topping ayam, udang, dan sayuran.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Chicken Cordon Bleu De Terrace',
                        'description' => 'Ayam isi keju dan ham, digoreng crispy dengan saus mushroom.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kopi Susu De Terrace',
                        'description' => 'Kopi susu kekinian dengan espresso dan susu segar.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 48. Wizzmie Jember
            [
                'user' => [
                    'name'     => 'Wizzmie Jember',
                    'email'    => 'wizzmie.jember@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Wizzmie Jember',
                    'business_category' => 'fnb',
                    'description'       => 'Noodle shop terpopuler di Jl. Kalimantan No.46b Jember. Rating 4.8 ⭐ dari 15.014 ulasan. Harga Rp 1-25.000.',
                    'address'           => 'Jl. Kalimantan No.46b, Jember, Jawa Timur',
                    'address_detail'    => 'Jalan Kalimantan, Jember',
                    'latitude'          => -8.1730,
                    'longitude'         => 113.7012,
                    'maps_url'          => 'https://maps.app.goo.gl/RGzKY6NpoSJLnXvA8',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Mie Wiz Original Jember',
                        'description' => 'Mie Wizzmie khas Jember dengan kuah kaldu spesial.',
                        'ori_price'   => 20000,
                        'disc_price'  => 12000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mie Wiz Ayam Geprek Jember',
                        'description' => 'Mie Wizzmie dengan topping ayam geprek super pedas.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Wizzmie Jember',
                        'description' => 'Teh manis dingin, pelengkap mie panas Wizzmie.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 49. Resto Legian Jember
            [
                'user' => [
                    'name'     => 'Resto Legian Jember',
                    'email'    => 'restologian.jember@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Resto Legian Jember',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Gajah Mada No.78 Jember. Rating 4.3 ⭐ dari 1.715 ulasan. Sajira tersedia siang.',
                    'address'           => 'Jl. Gajah Mada No.78, Jember, Jawa Timur',
                    'address_detail'    => 'Jalan Gajah Mada, pusat kota Jember',
                    'latitude'          => -8.1716,
                    'longitude'         => 113.6998,
                    'maps_url'          => 'https://maps.app.goo.gl/2UkPN7EDpFTEvBcB9',
                    'open_time'         => '11:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ayam Betutu Resto Legian',
                        'description' => 'Ayam betutu Bali dengan bumbu base genep rempah lengkap.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Campur Legian',
                        'description' => 'Nasi campur Bali dengan pilihan lauk 5 macam.',
                        'ori_price'   => 40000,
                        'disc_price'  => 25000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Kelapa Muda Legian',
                        'description' => 'Kelapa muda segar langsung dari buahnya.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 50. Semeru Cafe & Restaurant
            [
                'user' => [
                    'name'     => 'Semeru Cafe Restaurant Jember',
                    'email'    => 'semeru.jember@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Semeru Cafe & Restaurant',
                    'business_category' => 'fnb',
                    'description'       => 'Cafe bernuansa gunung di Gg. Lembah Permai No.9-109 Jember. Rating 4.5 ⭐ dari 881 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Gg. Lembah Permai No.9-109, Jember, Jawa Timur',
                    'address_detail'    => 'Gang Lembah Permai, Jember',
                    'latitude'          => -8.1736,
                    'longitude'         => 113.7020,
                    'maps_url'          => 'https://maps.app.goo.gl/iAmKgF3rww74m7mc9',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Semeru',
                        'description' => 'Nasi goreng dengan bumbu rempah khas cafe bernuansa alam.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Soto Semeru Khas Jember',
                        'description' => 'Soto khas Jember dengan kuah bening dan isian lengkap.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kopi Arabika Semeru',
                        'description' => 'Kopi arabika single origin dari lereng Semeru.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 51. Restoran Taman Mangli Indah
            [
                'user' => [
                    'name'     => 'Taman Mangli Indah Jember',
                    'email'    => 'tamanmangli.jember@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Restoran Taman Mangli Indah',
                    'business_category' => 'fnb',
                    'description'       => 'Family-friendly restaurant di Jl. Hayam Wuruk No.183 Jember. Rating 4.4 ⭐ dari 2.020 ulasan. Harga Rp 50-75K.',
                    'address'           => 'Jl. Hayam Wuruk No.183, Jember, Jawa Timur',
                    'address_detail'    => 'Jalan Hayam Wuruk, Jember',
                    'latitude'          => -8.1742,
                    'longitude'         => 113.7028,
                    'maps_url'          => 'https://maps.app.goo.gl/kTL82BZNwjDam9Pg8',
                    'open_time'         => '11:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ikan Bakar Taman Mangli',
                        'description' => 'Ikan segar dibakar di taman yang asri, cocok untuk keluarga.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Ayam Goreng Taman Mangli',
                        'description' => 'Ayam goreng kampung dengan lalapan dan sambal segar.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Taman Mangli',
                        'description' => 'Teh manis dingin yang pas untuk menemani makan di taman.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // LAMONGAN (6 merchant)
            // ═══════════════════════════════════════════════════════

            // 52. Warung Kaliotik
            [
                'user' => [
                    'name'     => 'Warung Kaliotik Lamongan',
                    'email'    => 'warungkaliotik.lamongan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Warung Kaliotik',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Jawa di Jl. Jaksa Agung Suprapto No.27 Lamongan. Rating 4.4 ⭐ dari 4.767 ulasan. Buka jam 6 pagi.',
                    'address'           => 'Jl. Jaksa Agung Suprapto No.27, Lamongan, Jawa Timur',
                    'address_detail'    => 'Jalan Jaksa Agung Suprapto, Lamongan',
                    'latitude'          => -7.1177,
                    'longitude'         => 112.4170,
                    'maps_url'          => 'https://maps.app.goo.gl/cpBcXSKUehbuYMSe6',
                    'open_time'         => '06:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Soto Lamongan Kaliotik',
                        'description' => 'Soto Lamongan asli dengan kuning gurih, koya, dan suwiran ayam.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Tahu Campur Lamongan Kaliotik',
                        'description' => 'Tahu campur dengan petis udang Lamongan dan mie kuning.',
                        'ori_price'   => 20000,
                        'disc_price'  => 13000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Dawet Lamongan',
                        'description' => 'Dawet segar khas Lamongan dengan santan dan gula merah.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 53. LA Restaurant Lamongan
            [
                'user' => [
                    'name'     => 'LA Restaurant Lamongan',
                    'email'    => 'larestaurant.lamongan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'LA Restaurant',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Kusuma Negara No.03 Lamongan. Rating 4.5 ⭐ dari 231 ulasan. Harga Rp 25-50K. Buka jam 8.',
                    'address'           => 'Jl. Kusuma Negara No.03, Lamongan, Jawa Timur',
                    'address_detail'    => 'Jalan Kusuma Negara, Lamongan',
                    'latitude'          => -7.1183,
                    'longitude'         => 112.4177,
                    'maps_url'          => 'https://maps.app.goo.gl/V9paodf85xGKKeGj7',
                    'open_time'         => '08:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Rawon LA Restaurant',
                        'description' => 'Rawon daging dengan kuah kluwek hitam pekat khas Lamongan.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Lele Goreng Sajira LA',
                        'description' => 'Lele goreng renyah dengan nasi, lalapan, dan sambal terasi.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis LA Restaurant',
                        'description' => 'Teh manis dingin segar untuk teman makan siang.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 54. Resto Pinky Lamongan
            [
                'user' => [
                    'name'     => 'Resto Pinky Lamongan',
                    'email'    => 'restopinky.lamongan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Resto Pinky Lamongan',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Indonesia di VCF5+3PG, Jl. Kali Anyar Lamongan. Rating 4.5 ⭐ dari 92 ulasan. Sajira tersedia siang.',
                    'address'           => 'VCF5+3PG, Jl. Kali Anyar, Lamongan, Jawa Timur',
                    'address_detail'    => 'Jalan Kali Anyar, Lamongan',
                    'latitude'          => -7.1190,
                    'longitude'         => 112.4183,
                    'maps_url'          => 'https://maps.app.goo.gl/wmUQFaT8nUY241rt7',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ayam Penyet Resto Pinky',
                        'description' => 'Ayam goreng dipenyet dengan sambal bawang dan lalapan.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Goreng Pinky',
                        'description' => 'Nasi goreng dengan bumbu tradisional dan kerupuk.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Jeruk Pinky',
                        'description' => 'Jeruk peras dingin segar tanpa pemanis buatan.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 55. Warung Apung Rahmawati Lamongan
            [
                'user' => [
                    'name'     => 'Warung Apung Rahmawati Lamongan',
                    'email'    => 'warungapung.lamongan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Warung Apung Rahmawati Lamongan',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran keluarga seafood apung di Jl. Simpang Jl. Kusuma Bangsa No.6 Lamongan. Rating 4.2 ⭐ dari 1.193 ulasan.',
                    'address'           => 'Jl. Simpang Jl. Kusuma Bangsa No.6, Lamongan, Jawa Timur',
                    'address_detail'    => 'Simpang Kusuma Bangsa, Lamongan',
                    'latitude'          => -7.1196,
                    'longitude'         => 112.4190,
                    'maps_url'          => 'https://maps.app.goo.gl/NSguDtQGUNGDCKNh7',
                    'open_time'         => '11:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Kepiting Rebus Rahmawati Lamongan',
                        'description' => 'Kepiting segar direbus dengan bumbu rempah, dimakan sambil lihat danau.',
                        'ori_price'   => 75000,
                        'disc_price'  => 46000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nila Bakar Rahmawati Lamongan',
                        'description' => 'Ikan nila bakar dengan bumbu kecap dan sambal.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Kelapa Muda Rahmawati',
                        'description' => 'Kelapa muda segar dari Lamongan, menyegarkan.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 56. Mie Gacoan Lamongan
            [
                'user' => [
                    'name'     => 'Mie Gacoan Lamongan',
                    'email'    => 'miegacoan.lamongan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Mie Gacoan Lamongan',
                    'business_category' => 'fnb',
                    'description'       => 'Noodle shop 24 jam di Jl. Panglima Sudirman No.108 Lamongan. Rating 4.8 ⭐ dari 12.796 ulasan. Harga Rp 1-25.000.',
                    'address'           => 'Jl. Panglima Sudirman No.108, Lamongan, Jawa Timur',
                    'address_detail'    => 'Jalan Panglima Sudirman, Lamongan',
                    'latitude'          => -7.1170,
                    'longitude'         => 112.4163,
                    'maps_url'          => 'https://maps.app.goo.gl/bNFp68RgGy67UEZQ9',
                    'open_time'         => '00:00',
                    'close_time'        => '23:59',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Mie Gacoan Level 3',
                        'description' => 'Mie Gacoan dengan level pedas 3, kuah kaldu udang spesial.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mie Setan Level 5',
                        'description' => 'Mie Gacoan paling pedas dengan topping ceker dan telur.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Poci Gacoan',
                        'description' => 'Teh poci dingin khas Gacoan, manis dan segar.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 57. Cafe D'KOTA Sunan Drajat
            [
                'user' => [
                    'name'     => 'Cafe DKOTA Sunan Drajat Lamongan',
                    'email'    => 'cafedkota.lamongan@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => "Cafe D'KOTA Sunan Drajat",
                    'business_category' => 'fnb',
                    'description'       => 'Cafe di dekat wisata Sunan Drajat Lamongan. Rating 4.4 ⭐ dari 166 ulasan. Harga Rp 25-50K. Sajira sore.',
                    'address'           => 'Lamongan, Jawa Timur',
                    'address_detail'    => 'Area wisata Sunan Drajat, Lamongan',
                    'latitude'          => -7.1163,
                    'longitude'         => 112.4157,
                    'maps_url'          => 'https://maps.app.goo.gl/57w5TntUpG5uTFtM9',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Kampung D\'KOTA',
                        'description' => 'Nasi goreng kampung dengan cita rasa sederhana yang lezat.',
                        'ori_price'   => 20000,
                        'disc_price'  => 13000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Pisang Goreng Crispy D\'KOTA',
                        'description' => 'Pisang goreng dengan balutan tepung crispy, topping coklat atau keju.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Es Kopi Susu D\'KOTA',
                        'description' => 'Kopi susu dingin yang menyegarkan khas cafe kekinian.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // BLITAR (6 merchant)
            // ═══════════════════════════════════════════════════════

            // 58. Wizzmie Kota Blitar
            [
                'user' => [
                    'name'     => 'Wizzmie Kota Blitar',
                    'email'    => 'wizzmie.blitar@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Wizzmie Kota Blitar',
                    'business_category' => 'fnb',
                    'description'       => 'Noodle shop di Jl. S. Supriadi No.105 Blitar. Rating 4.8 ⭐ dari 15.532 ulasan. Harga Rp 1-25.000. Sajira siang.',
                    'address'           => 'Jl. S. Supriadi No.105, Blitar, Jawa Timur',
                    'address_detail'    => 'Jalan S. Supriadi, Blitar',
                    'latitude'          => -8.0953,
                    'longitude'         => 112.1608,
                    'maps_url'          => 'https://maps.app.goo.gl/UoFqDKvCsNKwUxdr7',
                    'open_time'         => '09:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Mie Wiz Blitar Original',
                        'description' => 'Mie Wizzmie khas Blitar dengan kuah kaldu sapi spesial.',
                        'ori_price'   => 20000,
                        'disc_price'  => 12000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mie Wiz Blitar Pedas',
                        'description' => 'Mie Wizzmie Blitar versi pedas dengan cabai rawit melimpah.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Wizzmie Blitar',
                        'description' => 'Teh manis dingin pelengkap mie panas Wizzmie.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 59. Keshini Restaurant Cafe Blitar
            [
                'user' => [
                    'name'     => 'Keshini Restaurant Cafe Blitar',
                    'email'    => 'keshini.blitar@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Keshini Restaurant Cafe Blitar',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran cafe di Jl. Cemara No.199 Blitar. Rating 4.6 ⭐ dari 1.036 ulasan. Harga Rp 25-50K. Buka siang.',
                    'address'           => 'Jl. Cemara No.199, Blitar, Jawa Timur',
                    'address_detail'    => 'Jalan Cemara, Blitar',
                    'latitude'          => -8.0960,
                    'longitude'         => 112.1615,
                    'maps_url'          => 'https://maps.app.goo.gl/Dede2nuwy5gEKytR6',
                    'open_time'         => '12:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Keshini Spesial',
                        'description' => 'Nasi goreng dengan topping seafood dan sayuran segar.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Croffle Keshini',
                        'description' => 'Croffle (croissant waffle) dengan topping matcha dan cream.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Kopi Susu Gula Aren Keshini',
                        'description' => 'Kopi susu dengan gula aren asli, manis alami dan harum.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 60. Ayam Bakar Bu Mamik
            [
                'user' => [
                    'name'     => 'Ayam Bakar Bu Mamik Blitar',
                    'email'    => 'ayambakarbumamik.blitar@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Ayam Bakar Bu Mamik',
                    'business_category' => 'fnb',
                    'description'       => 'Ayam bakar legendaris di Jl. Kalimantan No.11a Blitar. Rating 4.5 ⭐ dari 4.549 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Kalimantan No.11a, Blitar, Jawa Timur',
                    'address_detail'    => 'Jalan Kalimantan, Blitar',
                    'latitude'          => -8.0967,
                    'longitude'         => 112.1622,
                    'maps_url'          => 'https://maps.app.goo.gl/btfcdunvm8rdtZGp6',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ayam Bakar Bu Mamik Spesial',
                        'description' => 'Ayam bakar dengan bumbu khas Bu Mamik yang sudah legendaris di Blitar.',
                        'ori_price'   => 40000,
                        'disc_price'  => 25000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Paket Nasi Ayam Bakar Bu Mamik',
                        'description' => 'Nasi hangat + ayam bakar + lalapan + sambal + es teh.',
                        'ori_price'   => 50000,
                        'disc_price'  => 31000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Bu Mamik',
                        'description' => 'Teh manis dingin khas warung sederhana, menyegarkan.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 61. Kuning Kitchen and Cafe
            [
                'user' => [
                    'name'     => 'Kuning Kitchen Cafe Blitar',
                    'email'    => 'kuningkitchen.blitar@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Kuning Kitchen and Cafe',
                    'business_category' => 'fnb',
                    'description'       => 'Industrial-chic cafe di Jl. S. Supriadi No.16 Blitar. Rating 4.5 ⭐ dari 2.115 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. S. Supriadi No.16, Blitar, Jawa Timur',
                    'address_detail'    => 'Jalan S. Supriadi, Blitar',
                    'latitude'          => -8.0946,
                    'longitude'         => 112.1600,
                    'maps_url'          => 'https://maps.app.goo.gl/oYCLEJKXU2QL2sPE9',
                    'open_time'         => '11:30',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Noodle Bowl Kuning Kitchen',
                        'description' => 'Bowl mie dengan kuah kaldu ayam, topping telur dan sayuran.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Rice Bowl Salmon Kuning Kitchen',
                        'description' => 'Nasi bowl dengan salmon sashimi dan saus teriyaki.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Latte Kuning Kitchen',
                        'description' => 'Latte dengan susu segar dan seni latte art cantik.',
                        'ori_price'   => 32000,
                        'disc_price'  => 20000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 62. Rumah Makan Joglo
            [
                'user' => [
                    'name'     => 'Rumah Makan Joglo Blitar',
                    'email'    => 'rmjoglo.blitar@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Rumah Makan Joglo',
                    'business_category' => 'fnb',
                    'description'       => 'Diner di Jalan Maluku No.59, Karangtengah, Kanigoro Blitar. Rating 4.5 ⭐ dari 2.157 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jalan Maluku No.59, Karangtengah, Kanigoro, Blitar, Jawa Timur',
                    'address_detail'    => 'Jalan Maluku, Karangtengah Blitar',
                    'latitude'          => -8.0974,
                    'longitude'         => 112.1630,
                    'maps_url'          => 'https://maps.app.goo.gl/sozHaoKAbdMSX9br5',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Pecel Joglo',
                        'description' => 'Pecel khas Blitar dengan bumbu kacang dan sayuran rebus.',
                        'ori_price'   => 20000,
                        'disc_price'  => 13000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Ayam Goreng Joglo',
                        'description' => 'Ayam goreng kampung dengan lalapan dan sambal terasi.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Jeruk Joglo',
                        'description' => 'Jeruk peras segar dengan sedikit gula, menyegarkan.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 63. Mata Hati Cafe - Blitar
            [
                'user' => [
                    'name'     => 'Mata Hati Cafe Blitar',
                    'email'    => 'matahati.blitar@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Mata Hati Cafe - Blitar',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran cafe di Jl. Veteran No.14 Blitar. Rating 4.3 ⭐ dari 662 ulasan. Harga Rp 25-50K. Buka jam 9.',
                    'address'           => 'Jl. Veteran No.14, Blitar, Jawa Timur',
                    'address_detail'    => 'Jalan Veteran, Blitar',
                    'latitude'          => -8.0980,
                    'longitude'         => 112.1638,
                    'maps_url'          => 'https://maps.app.goo.gl/Vxe51uD8ongqVDhZA',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Mata Hati',
                        'description' => 'Nasi goreng spesial dengan telur mata sapi dan kerupuk.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Waffle Mata Hati',
                        'description' => 'Waffle crispy dengan topping es krim vanilla dan madu.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Es Kopi Susu Mata Hati',
                        'description' => 'Kopi susu dingin dengan gula aren, manis dan harum.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // PROBOLINGGO (5 merchant)
            // ═══════════════════════════════════════════════════════

            // 64. Wizzmie Probolinggo
            [
                'user' => [
                    'name'     => 'Wizzmie Probolinggo',
                    'email'    => 'wizzmie.probolinggo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Wizzmie Probolinggo',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran noodle di Jl. Raya Panglima Sudirman No.355 Probolinggo. Rating 4.8 ⭐ dari 6.987 ulasan.',
                    'address'           => 'Jl. Raya Panglima Sudirman No.355, Probolinggo, Jawa Timur',
                    'address_detail'    => 'Jalan Panglima Sudirman, Probolinggo',
                    'latitude'          => -7.7543,
                    'longitude'         => 113.2159,
                    'maps_url'          => 'https://maps.app.goo.gl/fEjPKUEtSvtfRYCz5',
                    'open_time'         => '09:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Mie Wiz Probolinggo Original',
                        'description' => 'Mie Wizzmie khas Probolinggo dengan kuah udang spesial.',
                        'ori_price'   => 20000,
                        'disc_price'  => 12000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mie Wiz Pedas Probolinggo',
                        'description' => 'Mie Wizzmie versi pedas khas Probolinggo.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Wizzmie Probolinggo',
                        'description' => 'Teh manis dingin pelengkap mie panas.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 65. Garden City Resto
            [
                'user' => [
                    'name'     => 'Garden City Resto Probolinggo',
                    'email'    => 'gardencity.probolinggo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Garden City Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Bromo No.62 Probolinggo. Rating 4.4 ⭐ dari 539 ulasan. Harga Rp 25-50K. Buka jam 11.',
                    'address'           => 'Jl. Bromo No.62, Probolinggo, Jawa Timur',
                    'address_detail'    => 'Jalan Bromo, Probolinggo',
                    'latitude'          => -7.7550,
                    'longitude'         => 113.2166,
                    'maps_url'          => 'https://maps.app.goo.gl/RFjEnkCYwH6XeXPM8',
                    'open_time'         => '11:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Steak Wagyu Garden City',
                        'description' => 'Steak wagyu medium dengan saus lada hitam dan kentang panggang.',
                        'ori_price'   => 95000,
                        'disc_price'  => 58000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Chicken Schnitzel Garden City',
                        'description' => 'Ayam Schnitzel crispy dengan saus mushroom creamy.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Milkshake Strawberry Garden City',
                        'description' => 'Milkshake stroberi segar dengan whipped cream.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 66. Orin Hall & Resto
            [
                'user' => [
                    'name'     => 'Orin Hall Resto Probolinggo',
                    'email'    => 'orinhall.probolinggo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Orin Hall & Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Family-friendly di 7626+P3F, Jl. D.I. Panjaitan No.1A Probolinggo. Rating 4.3 ⭐ dari 1.449 ulasan.',
                    'address'           => 'Jl. D.I. Panjaitan No.1A, Probolinggo, Jawa Timur',
                    'address_detail'    => 'Jalan D.I. Panjaitan, Probolinggo',
                    'latitude'          => -7.7557,
                    'longitude'         => 113.2173,
                    'maps_url'          => 'https://maps.app.goo.gl/9yB35zDbERFVfUXF8',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Paket Keluarga Orin Hall',
                        'description' => 'Paket keluarga 4 orang: nasi, 3 lauk, sayur, dan es teh.',
                        'ori_price'   => 120000,
                        'disc_price'  => 75000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Goreng Orin Hall',
                        'description' => 'Nasi goreng spesial dengan topping ayam dan udang.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Jus Mangga Orin Hall',
                        'description' => 'Jus mangga segar pilihan dari buah mangga Probolinggo.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 67. Sumber Hidup
            [
                'user' => [
                    'name'     => 'Sumber Hidup Probolinggo',
                    'email'    => 'sumberhidup.probolinggo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Sumber Hidup',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Chinese nostalgia di Jl. Dr. Moch Saleh No.02 Probolinggo. Rating 4.4 ⭐ dari 3.956 ulasan.',
                    'address'           => 'Jl. Dr. Moch Saleh No.02, Probolinggo, Jawa Timur',
                    'address_detail'    => 'Jalan Dr. Moch Saleh, Probolinggo',
                    'latitude'          => -7.7536,
                    'longitude'         => 113.2152,
                    'maps_url'          => 'https://maps.app.goo.gl/hDP2JCR2DKgpmMrM8',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Tim Sumber Hidup',
                        'description' => 'Nasi tim khas Chinese dengan ayam, jamur, dan kuah kaldu.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Capcay Goreng Sumber Hidup',
                        'description' => 'Capcay sayuran dengan daging ayam dan saus tiram.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Krim Sumber Hidup',
                        'description' => 'Es krim homemade nostalgic khas restoran Chinese lawas.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 68. Depot Rawon dan Sop Buntut D&C 19 Depot & Cafe
            [
                'user' => [
                    'name'     => 'Depot Rawon Sop Buntut DC19 Probolinggo',
                    'email'    => 'depotdc19.probolinggo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Depot Rawon dan Sop Buntut D&C 19 Depot & Cafe',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Pahlawan No.19 Probolinggo. Rating 4.4 ⭐ dari 1.619 ulasan. Harga Rp 25-50K. Buka jam 8.',
                    'address'           => 'Jl. Pahlawan No.19, Probolinggo, Jawa Timur',
                    'address_detail'    => 'Jalan Pahlawan, Probolinggo',
                    'latitude'          => -7.7528,
                    'longitude'         => 113.2145,
                    'maps_url'          => 'https://maps.app.goo.gl/CeDKFNxswBs7Z9546',
                    'open_time'         => '08:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Rawon Daging DC19',
                        'description' => 'Rawon daging sapi dengan kuah kluwek hitam pekat khas Probolinggo.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sop Buntut DC19',
                        'description' => 'Sop buntut sapi dengan kuah bening gurih dan kentang.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Jeruk DC19',
                        'description' => 'Jeruk peras segar dingin, pelengkap rawon dan sop.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // LUMAJANG (3 merchant)
            // ═══════════════════════════════════════════════════════

            // 69. Warung BROMO ASRI LUMAJANG
            [
                'user' => [
                    'name'     => 'Warung Bromo Asri Lumajang',
                    'email'    => 'bromoasri.lumajang@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Warung BROMO ASRI LUMAJANG',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Imam Bonjol No.18 Lumajang. Rating 4.3 ⭐ dari 652 ulasan. Harga Rp 25-50K. Buka jam 7 pagi.',
                    'address'           => 'Jl. Imam Bonjol No.18, Lumajang, Jawa Timur',
                    'address_detail'    => 'Jalan Imam Bonjol, Lumajang',
                    'latitude'          => -8.1302,
                    'longitude'         => 113.2237,
                    'maps_url'          => 'https://maps.app.goo.gl/QCbS9bGsMzixS4qb7',
                    'open_time'         => '07:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Soto Lumajang Bromo Asri',
                        'description' => 'Soto khas Lumajang dengan kuah bening gurih dan ayam suwir.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Rawon Bromo Asri',
                        'description' => 'Rawon daging Lumajang dengan kuah kluwek pekat.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Bromo Asri',
                        'description' => 'Teh manis dingin segar pelengkap sarapan pagi.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 70. Ciao Kitchen & Coffee
            [
                'user' => [
                    'name'     => 'Ciao Kitchen Coffee Lumajang',
                    'email'    => 'ciaokitchen.lumajang@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Ciao Kitchen & Coffee',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran cafe di Jl. Yos Sudarso No.10 Lumajang. Rating 4.8 ⭐ dari 814 ulasan. Harga Rp 25-50K. Buka jam 10.',
                    'address'           => 'Jl. Yos Sudarso No.10, Lumajang, Jawa Timur',
                    'address_detail'    => 'Jalan Yos Sudarso, Lumajang',
                    'latitude'          => -8.1310,
                    'longitude'         => 113.2245,
                    'maps_url'          => 'https://maps.app.goo.gl/DUTeysP8jHFHnwht8',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Pasta Bolognese Ciao',
                        'description' => 'Pasta bolognese dengan daging cincang dan saus tomat homemade.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Chicken Wrap Ciao',
                        'description' => 'Wrap dengan ayam panggang, sayuran segar, dan saus mayo.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Cappuccino Ciao Kitchen',
                        'description' => 'Cappuccino premium dengan seni latte art cantik.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 71. Wakul Bu Tjipto
            [
                'user' => [
                    'name'     => 'Wakul Bu Tjipto Lumajang',
                    'email'    => 'wakulbutjipto.lumajang@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Wakul Bu Tjipto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Lumajang. Rating 4.3 ⭐ dari 1.996 ulasan. Harga Rp 25-50K. Sajira tersedia siang.',
                    'address'           => 'Lumajang, Jawa Timur',
                    'address_detail'    => 'Pusat kota Lumajang',
                    'latitude'          => -8.1318,
                    'longitude'         => 113.2253,
                    'maps_url'          => 'https://maps.app.goo.gl/UQCokLC6NgrFrcqV7',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Pecel Bu Tjipto',
                        'description' => 'Pecel khas Lumajang dengan bumbu kacang dan sayuran rebus.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Ayam Goreng Bu Tjipto',
                        'description' => 'Ayam goreng kampung dengan lalapan dan sambal.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Tawar Bu Tjipto',
                        'description' => 'Teh tawar dingin sederhana khas warung makan Jawa.',
                        'ori_price'   => 5000,
                        'disc_price'  => 3000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // BONDOWOSO (3 merchant)
            // ═══════════════════════════════════════════════════════

            // 72. Pandanwangi Resto
            [
                'user' => [
                    'name'     => 'Pandanwangi Resto Bondowoso',
                    'email'    => 'pandanwangi.bondowoso@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Pandanwangi Resto',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Ahmad Yani No.28 Bondowoso. Rating 4.8 ⭐ dari 649 ulasan. Buka jam 7 pagi. Sajira sore.',
                    'address'           => 'Jl. Ahmad Yani No.28, Bondowoso, Jawa Timur',
                    'address_detail'    => 'Jalan Ahmad Yani, Bondowoso',
                    'latitude'          => -7.9116,
                    'longitude'         => 113.8227,
                    'maps_url'          => 'https://maps.app.goo.gl/f9b7xvEcc5a55ymM8',
                    'open_time'         => '07:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Tape Bondowoso Pandanwangi',
                        'description' => 'Tape singkong khas Bondowoso yang manis dan lembut.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Nasi Rawon Pandanwangi',
                        'description' => 'Rawon khas Bondowoso dengan kluwek dan daging sapi pilihan.',
                        'ori_price'   => 30000,
                        'disc_price'  => 19000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Pandanwangi',
                        'description' => 'Teh manis segar dingin khas warung Jawa.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 73. Jojo Resto n Coffee
            [
                'user' => [
                    'name'     => 'Jojo Resto n Coffee Bondowoso',
                    'email'    => 'jojo.bondowoso@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Jojo Resto n Coffee',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran dan kafe di Jl. Diponegoro No.22 Bondowoso. Rating 4.3 ⭐ dari 768 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Diponegoro No.22, Bondowoso, Jawa Timur',
                    'address_detail'    => 'Jalan Diponegoro, Bondowoso',
                    'latitude'          => -7.9122,
                    'longitude'         => 113.8234,
                    'maps_url'          => 'https://maps.app.goo.gl/iaYAmzBKwu3MfDFd9',
                    'open_time'         => '09:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Jojo',
                        'description' => 'Nasi goreng dengan bumbu spesial dan topping ayam.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Roti Bakar Jojo',
                        'description' => 'Roti bakar dengan berbagai pilihan topping: meses, selai, atau keju.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Roti & Bakery',
                    ],
                    [
                        'name'        => 'Kopi Susu Jojo',
                        'description' => 'Kopi susu kekinian dengan gula aren Bondowoso.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 74. The Waroeng
            [
                'user' => [
                    'name'     => 'The Waroeng Bondowoso',
                    'email'    => 'thewaroeng.bondowoso@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'The Waroeng',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Indonesia di Jl. Sukowono I No.7, RW.9 Bondowoso. Rating 4.5 ⭐ dari 1.447 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Sukowono I No.7 RW.9, Bondowoso, Jawa Timur',
                    'address_detail'    => 'Jalan Sukowono, Bondowoso',
                    'latitude'          => -7.9130,
                    'longitude'         => 113.8241,
                    'maps_url'          => 'https://maps.app.goo.gl/RHrARYWYmiDhjBwV6',
                    'open_time'         => '09:15',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Iga Bakar The Waroeng',
                        'description' => 'Iga sapi dibakar dengan bumbu kecap asam manis.',
                        'ori_price'   => 75000,
                        'disc_price'  => 46000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Goreng Iga The Waroeng',
                        'description' => 'Nasi goreng dengan potongan iga sapi empuk dan telur.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Lemon The Waroeng',
                        'description' => 'Teh dingin dengan perasan lemon segar.',
                        'ori_price'   => 12000,
                        'disc_price'  => 8000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // SITUBONDO (3 merchant)
            // ═══════════════════════════════════════════════════════

            // 75. Kaliurang Eatery
            [
                'user' => [
                    'name'     => 'Kaliurang Eatery Situbondo',
                    'email'    => 'kaliurang.situbondo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Kaliurang Eatery',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Banyuwangi Situbondo. Rating 4.7 ⭐ dari 459 ulasan. Harga Rp 25-50K. Buka jam 10.',
                    'address'           => 'Jl. Banyuwangi, Situbondo, Jawa Timur',
                    'address_detail'    => 'Jalan Banyuwangi, Situbondo',
                    'latitude'          => -7.7062,
                    'longitude'         => 114.0077,
                    'maps_url'          => 'https://maps.app.goo.gl/vVgRbS9fZDP4jdzK8',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Soto Situbondo Kaliurang',
                        'description' => 'Soto khas Situbondo dengan kuah bening dan isian lengkap.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Ikan Bakar Kaliurang',
                        'description' => 'Ikan laut segar dibakar dengan bumbu kecap pedas.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Kelapa Muda Kaliurang',
                        'description' => 'Kelapa muda segar dari Situbondo, menyegarkan.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 76. Ikan Bakar Pemuda
            [
                'user' => [
                    'name'     => 'Ikan Bakar Pemuda Situbondo',
                    'email'    => 'ikanbakar.situbondo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Ikan Bakar Pemuda',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran ikan bakar di Jl. Nasional 1 Situbondo. Rating 4.5 ⭐ dari 950 ulasan. Harga Rp 25-50K. Buka jam 9.30.',
                    'address'           => 'Jl. Nasional 1, Situbondo, Jawa Timur',
                    'address_detail'    => 'Jalan Nasional 1, Situbondo',
                    'latitude'          => -7.7070,
                    'longitude'         => 114.0085,
                    'maps_url'          => 'https://maps.app.goo.gl/zC3s11htksjsciS87',
                    'open_time'         => '09:30',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ikan Bakar Spesial Pemuda',
                        'description' => 'Ikan laut segar dibakar dengan bumbu spesial khas Situbondo.',
                        'ori_price'   => 50000,
                        'disc_price'  => 31000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Cumi Bakar Pemuda',
                        'description' => 'Cumi segar dibakar dengan bumbu kecap dan sambal.',
                        'ori_price'   => 55000,
                        'disc_price'  => 34000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Pemuda',
                        'description' => 'Teh manis dingin segar pelengkap ikan bakar.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 77. SIMPOSIUM CAFE & RESTO
            [
                'user' => [
                    'name'     => 'Simposium Cafe Resto Situbondo',
                    'email'    => 'simposium.situbondo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'SIMPOSIUM CAFE & RESTO',
                    'business_category' => 'fnb',
                    'description'       => 'Cafe dan restoran di Pasar Situbondo. Rating 4.6 ⭐ dari 150 ulasan. Harga Rp 25-50K. Buka jam 2 siang.',
                    'address'           => 'Pasar, Situbondo, Jawa Timur',
                    'address_detail'    => 'Area Pasar, Situbondo',
                    'latitude'          => -7.7078,
                    'longitude'         => 114.0093,
                    'maps_url'          => 'https://maps.app.goo.gl/o6Ua5ydBGZfhum5Y6',
                    'open_time'         => '14:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Burger Simposium',
                        'description' => 'Burger double beef dengan saus special Simposium.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Goreng Simposium',
                        'description' => 'Nasi goreng dengan topping ayam geprek dan telur.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kopi Susu Simposium',
                        'description' => 'Kopi susu kekinian dengan gula aren khas Situbondo.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // TULUNGAGUNG (3 merchant)
            // ═══════════════════════════════════════════════════════

            // 78. Tiga Dapoer Batavia
            [
                'user' => [
                    'name'     => 'Tiga Dapoer Batavia Tulungagung',
                    'email'    => 'tigadapoer.tulungagung@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Tiga Dapoer Batavia',
                    'business_category' => 'fnb',
                    'description'       => 'Family-friendly restaurant di Jl. Mastrip Tulungagung. Rating 4.4 ⭐ dari 1.422 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Mastrip, Tulungagung, Jawa Timur',
                    'address_detail'    => 'Jalan Mastrip, Tulungagung',
                    'latitude'          => -8.0657,
                    'longitude'         => 111.9032,
                    'maps_url'          => 'https://maps.app.goo.gl/6SYbbjagCFz1JdpT7',
                    'open_time'         => '10:30',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Paket Family Tiga Dapoer',
                        'description' => 'Paket keluarga dengan 4 nasi, 3 lauk, dan minuman.',
                        'ori_price'   => 110000,
                        'disc_price'  => 68000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Goreng Batavia',
                        'description' => 'Nasi goreng ala Betawi dengan bumbu khas dan kerupuk.',
                        'ori_price'   => 32000,
                        'disc_price'  => 20000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Jeruk Manis Tiga Dapoer',
                        'description' => 'Jeruk peras dingin segar dengan sedikit gula.',
                        'ori_price'   => 12000,
                        'disc_price'  => 8000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 79. The DOME's Cafe & Resto
            [
                'user' => [
                    'name'     => 'The DOMEs Cafe Resto Tulungagung',
                    'email'    => 'thedomes.tulungagung@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => "The DOME's Cafe & Resto",
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Urip Sumoharjo No.72B Tulungagung. Rating 4.5 ⭐ dari 1.710 ulasan. Harga Rp 50-75K. Buka 10.30.',
                    'address'           => 'Jl. Urip Sumoharjo No.72B, Tulungagung, Jawa Timur',
                    'address_detail'    => 'Jalan Urip Sumoharjo, Tulungagung',
                    'latitude'          => -8.0664,
                    'longitude'         => 111.9040,
                    'maps_url'          => 'https://maps.app.goo.gl/qD44CMAHfWc2DdXA9',
                    'open_time'         => '10:30',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Dome Steak Tulungagung',
                        'description' => 'Steak sapi pilihan dengan saus dan kentang goreng.',
                        'ori_price'   => 75000,
                        'disc_price'  => 46000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Pizza Dome Spesial',
                        'description' => 'Pizza dengan topping keju, ayam, dan saus tomat homemade.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Dome Frappe',
                        'description' => 'Frappe kopi dingin dengan topping whipped cream.',
                        'ori_price'   => 38000,
                        'disc_price'  => 24000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 80. Sambal Bakar Lamongan Tulungagung
            [
                'user' => [
                    'name'     => 'Sambal Bakar Lamongan Tulungagung',
                    'email'    => 'sambalbakar.tulungagung@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Sambal Bakar Lamongan Tulungagung',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran di Jl. Mayor Sujadi No.77 Tulungagung. Rating 4.8 ⭐ dari 404 ulasan. Harga Rp 1-25.000. Buka jam 7.',
                    'address'           => 'Jl. Mayor Sujadi No.77, Tulungagung, Jawa Timur',
                    'address_detail'    => 'Jalan Mayor Sujadi, Tulungagung',
                    'latitude'          => -8.0672,
                    'longitude'         => 111.9048,
                    'maps_url'          => 'https://maps.app.goo.gl/HNEqytWK5YWgL1sTA',
                    'open_time'         => '07:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Lele Bakar Sambal Lamongan',
                        'description' => 'Lele bakar dengan sambal Lamongan pedas gurih dan nasi.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Ayam Bakar Sambal Lamongan',
                        'description' => 'Ayam bakar dengan sambal khas Lamongan dan lalapan segar.',
                        'ori_price'   => 25000,
                        'disc_price'  => 16000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Sambal Lamongan',
                        'description' => 'Teh manis dingin pelengkap ayam dan lele bakar pedas.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // PONOROGO (2 merchant)
            // ═══════════════════════════════════════════════════════

            // 81. Lesehan dan Pemancingan Citra Alam
            [
                'user' => [
                    'name'     => 'Lesehan Pemancingan Citra Alam Ponorogo',
                    'email'    => 'citraalam.ponorogo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Lesehan dan Pemancingan Citra Alam',
                    'business_category' => 'fnb',
                    'description'       => 'Diner dan kolam pancing di Jl. Tribusono Ponorogo. Rating 4.3 ⭐ dari 1.763 ulasan. Harga Rp 25-50K.',
                    'address'           => 'Jl. Tribusono, Ponorogo, Jawa Timur',
                    'address_detail'    => 'Jalan Tribusono, Ponorogo',
                    'latitude'          => -7.8650,
                    'longitude'         => 111.4634,
                    'maps_url'          => 'https://maps.app.goo.gl/tvUvMGPiVk6y8f7t6',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ikan Gurame Bakar Citra Alam',
                        'description' => 'Gurame hasil tangkap sendiri dibakar dengan bumbu rempah.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Goreng Seafood Citra Alam',
                        'description' => 'Nasi goreng dengan ikan, udang, dan cumi segar.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Kelapa Muda Citra Alam',
                        'description' => 'Kelapa muda segar langsung dari buahnya.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 82. D'Sultan Resto
            [
                'user' => [
                    'name'     => "D'Sultan Resto Ponorogo",
                    'email'    => 'dsultan.ponorogo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => "D'Sultan Resto",
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Jawa di Jl. Poncowolo No.2b Ponorogo. Rating 4.5 ⭐ dari 1.300 ulasan. Harga Rp 25-50K. Sajira siang.',
                    'address'           => 'Jl. Poncowolo No.2b, Ponorogo, Jawa Timur',
                    'address_detail'    => 'Jalan Poncowolo, Ponorogo',
                    'latitude'          => -7.8657,
                    'longitude'         => 111.4641,
                    'maps_url'          => 'https://maps.app.goo.gl/8xLBskpm3yzeJKRF8',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => "Sate Ayam D'Sultan",
                        'description' => 'Sate ayam Ponorogo terkenal dengan bumbu kacang dan lontong.',
                        'ori_price'   => 32000,
                        'disc_price'  => 20000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => "Nasi Rawon D'Sultan",
                        'description' => 'Rawon daging sapi khas Ponorogo dengan kuah kluwek.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => "Es Jeruk D'Sultan",
                        'description' => 'Jeruk peras dingin segar, menyegarkan di siang hari.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // ═══════════════════════════════════════════════════════
            // NGAWI (2 merchant)
            // ═══════════════════════════════════════════════════════

            // 83. Rumah Makan Duta
            [
                'user' => [
                    'name'     => 'Rumah Makan Duta Ngawi',
                    'email'    => 'rmduta.ngawi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Rumah Makan Duta',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Indonesia 24 jam di Jl. Raya Solo-Ngawi No.KM.6 Ngawi. Rating 4.3 ⭐ dari 7.991 ulasan. Harga Rp 1-25.000.',
                    'address'           => 'Jl. Raya Solo - Ngawi No.KM.6, Ngawi, Jawa Timur',
                    'address_detail'    => 'Jalan Raya Solo-Ngawi KM.6, Ngawi',
                    'latitude'          => -7.4054,
                    'longitude'         => 111.4468,
                    'maps_url'          => 'https://maps.app.goo.gl/JqBzXS2aLSUDiZ3x9',
                    'open_time'         => '00:00',
                    'close_time'        => '23:59',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Pecel Duta Ngawi',
                        'description' => 'Pecel khas Ngawi dengan bumbu kacang dan sayuran segar.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Soto Duta Ngawi',
                        'description' => 'Soto ayam khas Jawa dengan kuah bening gurih.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Duta',
                        'description' => 'Teh manis dingin tersedia 24 jam di Rumah Makan Duta.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 84. Rumah Makan Duta 3 Ngawi
            [
                'user' => [
                    'name'     => 'Rumah Makan Duta 3 Ngawi',
                    'email'    => 'rmduta3.ngawi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Rumah Makan Duta 3 Ngawi',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran 24 jam di Jl. Dr. Radjiman Ngawi. Rating 4.4 ⭐ dari 4.108 ulasan. Harga Rp 25-50K. Delivery tersedia.',
                    'address'           => 'Jl. Dr. Radjiman, Ngawi, Jawa Timur',
                    'address_detail'    => 'Jalan Dr. Radjiman, Ngawi',
                    'latitude'          => -7.4061,
                    'longitude'         => 111.4475,
                    'maps_url'          => 'https://maps.app.goo.gl/L8bGAjqfHJ7DifRV9',
                    'open_time'         => '00:00',
                    'close_time'        => '23:59',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Rawon Duta 3 Ngawi',
                        'description' => 'Rawon daging sapi khas Ngawi tersedia 24 jam.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Nasi Goreng Duta 3',
                        'description' => 'Nasi goreng 24 jam untuk perut lapar tengah malam.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Manis Duta 3',
                        'description' => 'Teh manis dingin tersedia sepanjang hari dan malam.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],
        ]; // end $merchants

        // ── Buat Merchant + Produk ────────────────────────────────
        foreach ($merchants as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['user']['email']],
                $data['user']
            );

            $profile = MerchantProfile::firstOrCreate(
                ['user_id' => $user->id],
                array_merge($data['profile'], ['user_id' => $user->id])
            );

            foreach ($data['products'] as $prod) {
                $catId = isset($cats[$prod['category']]) ? $cats[$prod['category']]->id : null;
                Product::firstOrCreate(
                    ['name' => $prod['name'], 'merch_id' => $profile->id],
                    [
                        'merch_id'    => $profile->id,
                        'category_id' => $catId,
                        'description' => $prod['description'],
                        'ori_price'   => $prod['ori_price'],
                        'disc_price'  => $prod['disc_price'],
                        'stock'       => rand(3, 15),
                        'pickup_mtd'  => 'both',
                        'is_active'   => true,
                    ]
                );
            }

            $this->command->info("✅ '{$data['profile']['store_name']}' berhasil dibuat.");
        }

        $this->command->info('');
        $this->command->info('🗺️  84 Merchant Asli Jawa Timur berhasil di-seed!');
        $this->command->info('📍 18 Kota: Surabaya, Malang, Pasuruan, Kediri, Gresik, Mojokerto, Madiun, Banyuwangi, Jember, Lamongan, Blitar, Probolinggo, Lumajang, Bondowoso, Situbondo, Tulungagung, Ponorogo, Ngawi');
    }
}
