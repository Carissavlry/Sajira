<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\MerchantProfile;
use App\Models\Category;
use App\Models\Product;

class RealMerchantSeeder extends Seeder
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

        // ── Data Merchant Asli Sidoarjo & Surabaya ────────────────
        $merchants = [

            // 1. MAMPIRO.SIDOARJO — Kec. Sukodono, Sidoarjo
            [
                'user' => [
                    'name'     => 'MAMPIRO SIDOARJO',
                    'email'    => 'mampiro.sidoarjo@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'MAMPIRO.SIDOARJO',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran dengan menu nusantara lengkap. Rating 4.6 ⭐ dari 143 ulasan. Sajira tersedia tiap sore sebelum tutup.',
                    'address'           => 'Jalan Raya Sukodono Rt 01 Rw 02, Sukodono, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Jalan Raya Sukodono, depan perumahan',
                    'latitude'          => -7.398351,
                    'longitude'         => 112.7031165,
                    'maps_url'          => 'https://maps.app.goo.gl/vgZrLV63VYdASkyK9',
                    'open_time'         => '10:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Ayam Bakar Mampiro',
                        'description' => 'Ayam bakar bumbu khas Mampiro dengan nasi putih hangat. Sisa stok sore hari diskon besar.',
                        'ori_price'   => 28000,
                        'disc_price'  => 17000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Paket Nasi Campur Mampiro',
                        'description' => 'Nasi campur dengan lauk pilihan: ayam, tempe, tahu, dan sayur.',
                        'ori_price'   => 22000,
                        'disc_price'  => 13000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Teh Jumbo Mampiro',
                        'description' => 'Es teh manis segar ukuran jumbo, cocok diminum saat siang.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 2. SooYumYum — Kec. Buduran, Sidoarjo
            [
                'user' => [
                    'name'     => 'SooYumYum Sidoarjo',
                    'email'    => 'sooyumyum@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'SooYumYum',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran Korean-style dengan menu kekinian. Rating 4.9 ⭐ dari 69 ulasan. Sajira tersedia tiap malam.',
                    'address'           => 'Jl. Gatot Subroto, Buduran, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Dekat Jalan Lingkar Timur Sidoarjo',
                    'latitude'          => -7.4130869,
                    'longitude'         => 112.7255414,
                    'maps_url'          => 'https://maps.app.goo.gl/n2P7cGJiz2A2EEVe9',
                    'open_time'         => '11:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Korean Fried Chicken Box',
                        'description' => 'Ayam goreng ala Korea dengan saus spesial, sisa stok malam.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Tteokbokki Sajira',
                        'description' => 'Kue beras Korea dengan saus pedas manis, stok terbatas.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Boba Milk Tea',
                        'description' => 'Milk tea dengan boba kenyal, tersedia berbagai rasa.',
                        'ori_price'   => 22000,
                        'disc_price'  => 14000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 3. Mie Kluntung Pak Mitro Asli — Kec. Waru, Sidoarjo
            [
                'user' => [
                    'name'     => 'Mie Kluntung Pak Mitro',
                    'email'    => 'miekluntung.mitro@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Mie Kluntung Pak Mitro Asli',
                    'business_category' => 'fnb',
                    'description'       => 'Mie kluntung khas Sidoarjo yang legendaris. Rating 4.8 ⭐ dari 39 ulasan. Sajira sore hari sebelum habis.',
                    'address'           => 'Blok G no. 2, Perumahan Jl. Raya Puri Sejahtera, Waru, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Perumahan Puri Sejahtera, Waru',
                    'latitude'          => -7.4398629,
                    'longitude'         => 112.7037922,
                    'maps_url'          => 'https://maps.app.goo.gl/RG9T353egAPPGjrb9',
                    'open_time'         => '09:00',
                    'close_time'        => '21:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Mie Kluntung Original',
                        'description' => 'Mie kluntung asli khas Sidoarjo dengan kuah kaldu ayam spesial.',
                        'ori_price'   => 20000,
                        'disc_price'  => 12000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mie Kluntung Spesial + Telur',
                        'description' => 'Mie kluntung dengan tambahan telur rebus dan ayam suwir.',
                        'ori_price'   => 25000,
                        'disc_price'  => 15000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Jeruk Segar',
                        'description' => 'Es jeruk peras segar, cocok menemani mie kluntung.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 4. Warung Kremesan Cak Yudi — Kec. Gedangan, Sidoarjo
            [
                'user' => [
                    'name'     => 'Warung Kremesan Cak Yudi',
                    'email'    => 'kremesan.cakyudi@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Warung Kremesan Cak Yudi',
                    'business_category' => 'fnb',
                    'description'       => 'Warung ayam kremesan legendaris khas Jawa Timur. Rating tinggi dari pelanggan setia. Sajira tiap sore.',
                    'address'           => 'Jl. Gatot Subroto, Gedangan, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Depan area pertokoan Gedangan',
                    'latitude'          => -7.4089534,
                    'longitude'         => 112.7203153,
                    'maps_url'          => 'https://maps.app.goo.gl/iRAYBAUot7mhNnEK8',
                    'open_time'         => '09:00',
                    'close_time'        => '20:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Ayam Kremesan Nasi',
                        'description' => 'Ayam goreng kremesan renyah dengan nasi putih. Sisa stok sore.',
                        'ori_price'   => 25000,
                        'disc_price'  => 15000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kremesan 100gr',
                        'description' => 'Kremesan renyah 100gr, cocok untuk camilan atau pelengkap nasi.',
                        'ori_price'   => 15000,
                        'disc_price'  => 9000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Tahu Tempe Kremes',
                        'description' => 'Tahu dan tempe goreng kremesan, lauk hemat favorit.',
                        'ori_price'   => 12000,
                        'disc_price'  => 7000,
                        'category'    => 'Makanan Berat',
                    ],
                ],
            ],

            // 5. Djuara Rasa Dimsum Mentai — Kec. Sukodono, Sidoarjo
            [
                'user' => [
                    'name'     => 'Djuara Rasa Dimsum',
                    'email'    => 'djuararasa.dimsum@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Djuara Rasa Dimsum Mentai',
                    'business_category' => 'fnb',
                    'description'       => 'Dimsum mentai premium dengan rating 5.0 ⭐ dari 22 ulasan. Harga Rp 25-50K. Sajira tersedia tiap malam.',
                    'address'           => 'Jl. Nangka No.52, Sukodono, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Jalan Nangka, area kuliner Sukodono',
                    'latitude'          => -7.398463,
                    'longitude'         => 112.7233171,
                    'maps_url'          => 'https://maps.app.goo.gl/3Tjgp7KG4HjW48w76',
                    'open_time'         => '11:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Dimsum Mentai 5pcs',
                        'description' => 'Dimsum dengan saus mentai creamy di atasnya. 5 pcs per porsi.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Dimsum Mix 10pcs',
                        'description' => 'Campuran dimsum original dan mentai, 10 pcs. Hemat dan kenyang.',
                        'ori_price'   => 55000,
                        'disc_price'  => 35000,
                        'category'    => 'Snack & Kue',
                    ],
                    [
                        'name'        => 'Siomay Goreng Sajira',
                        'description' => 'Siomay goreng crispy dengan saus kacang spesial.',
                        'ori_price'   => 25000,
                        'disc_price'  => 15000,
                        'category'    => 'Snack & Kue',
                    ],
                ],
            ],

            // 6. KONGKOE MILLENNIALS — Kec. Gedangan, Sidoarjo
            [
                'user' => [
                    'name'     => 'KONGKOE MILLENNIALS',
                    'email'    => 'kongkoe.millennials@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'KONGKOE MILLENNIALS',
                    'business_category' => 'fnb',
                    'description'       => 'Diner kekinian dengan menu variatif. Rating 4.2 ⭐ dari 681 ulasan. Harga mulai Rp 1-25K. Sajira tiap malam.',
                    'address'           => 'Griya Permata Gedangan Blok B1 No 02, Gedangan, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Perumahan Griya Permata Gedangan',
                    'latitude'          => -7.3880504,
                    'longitude'         => 112.719196,
                    'maps_url'          => 'https://maps.app.goo.gl/AEpNyy19WMzipD4U7',
                    'open_time'         => '10:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 6,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Kongkoe',
                        'description' => 'Nasi goreng spesial dengan topping lengkap khas Kongkoe.',
                        'ori_price'   => 20000,
                        'disc_price'  => 12000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Mie Goreng Spesial',
                        'description' => 'Mie goreng dengan bumbu rahasia, tersedia pedas dan original.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Es Kopi Susu Kongkoe',
                        'description' => 'Kopi susu kekinian dengan rasa pas, tidak terlalu manis.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 7. Food & Friends Puri Surya Jaya — Kec. Gedangan, Sidoarjo
            [
                'user' => [
                    'name'     => 'Food and Friends Puri Surya',
                    'email'    => 'foodfriends.purisurya@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Food & Friends - Puri Surya Jaya',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran dengan menu variatif dan lezat. Rating 4.4 ⭐ dari 440 ulasan. Harga Rp 25-50K. Buka hingga 21.30.',
                    'address'           => 'JP3H+RHH, Unnamed Road, Puri Surya Jaya, Gedangan, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Kawasan Puri Surya Jaya, Gedangan',
                    'latitude'          => -7.3954768,
                    'longitude'         => 112.7294432,
                    'maps_url'          => 'https://maps.app.goo.gl/U439tR2y1CwWfLky5',
                    'open_time'         => '11:00',
                    'close_time'        => '21:30',
                    'delivery_radius'   => 7,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Paket Nasi + Lauk Pilihan',
                        'description' => 'Nasi dengan lauk pilihan: ayam, ikan, atau daging. Porsi besar.',
                        'ori_price'   => 35000,
                        'disc_price'  => 22000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sop Buntut Spesial',
                        'description' => 'Sop buntut dengan kuah bening segar, disajikan dengan nasi.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Jus Alpukat Krim',
                        'description' => 'Jus alpukat segar dengan tambahan krim susu.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],

            // 8. Depot Bu Yayuk PRASMANAN — Kec. Sukodono, Sidoarjo
            [
                'user' => [
                    'name'     => 'Depot Bu Yayuk Prasmanan',
                    'email'    => 'depot.buyayuk@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Depot Bu Yayuk PRASMANAN',
                    'business_category' => 'fnb',
                    'description'       => 'Depot prasmanan dengan menu rumahan lengkap. Rating 4.5 ⭐ dari 154 ulasan. Harga mulai Rp 1-25K.',
                    'address'           => 'JP29+V32, Jl. Santren RT.04/RW.06, Sukodono, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Jalan Santren, Sukodono',
                    'latitude'          => -7.3978616,
                    'longitude'         => 112.7176454,
                    'maps_url'          => 'https://maps.app.goo.gl/DzMrr2rR5hXbXLr79',
                    'open_time'         => '07:00',
                    'close_time'        => '22:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Paket Prasmanan Lengkap',
                        'description' => 'Nasi + 3 lauk pilihan dari prasmanan Bu Yayuk. Hemat dan mengenyangkan.',
                        'ori_price'   => 20000,
                        'disc_price'  => 12000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Sayur Lodeh Bu Yayuk',
                        'description' => 'Sayur lodeh dengan santan gurih, cocok dengan nasi hangat.',
                        'ori_price'   => 10000,
                        'disc_price'  => 6000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Tempe Mendoan Sajira',
                        'description' => 'Tempe mendoan goreng tepung tipis, renyah di luar lembut di dalam.',
                        'ori_price'   => 8000,
                        'disc_price'  => 5000,
                        'category'    => 'Snack & Kue',
                    ],
                ],
            ],

            // 9. d'Breakfast by Ir's Kitchen — Kec. Gedangan, Sidoarjo
            [
                'user' => [
                    'name'     => "d'Breakfast Ir's Kitchen",
                    'email'    => 'dbreakfast.irskitchen@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => "d'Breakfast (Take away Sandwich) by Ir's Kitchen",
                    'business_category' => 'fnb',
                    'description'       => 'Sandwich takeaway premium dengan bahan segar. Rating 4.8 ⭐ dari 83 ulasan. Tutup jam 19.00, Sajira tersedia sore.',
                    'address'           => 'Griya Permata Gedangan, Jl. Bima No.O2 - 24 tahap 3, Gedangan, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Perumahan Griya Permata Gedangan, Jalan Bima',
                    'latitude'          => -7.3860308,
                    'longitude'         => 112.7154229,
                    'maps_url'          => 'https://maps.app.goo.gl/98EoJXTwttSUHC8HA',
                    'open_time'         => '06:00',
                    'close_time'        => '19:00',
                    'delivery_radius'   => 5,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Sandwich Telur & Keju',
                        'description' => 'Sandwich dengan telur dadar dan keju leleh, cocok untuk sarapan.',
                        'ori_price'   => 25000,
                        'disc_price'  => 15000,
                        'category'    => 'Roti & Bakery',
                    ],
                    [
                        'name'        => 'Sandwich Ayam Mayo',
                        'description' => 'Sandwich ayam dengan saus mayo spesial, fresh setiap pagi.',
                        'ori_price'   => 28000,
                        'disc_price'  => 17000,
                        'category'    => 'Roti & Bakery',
                    ],
                    [
                        'name'        => 'Roti Bakar Coklat Keju',
                        'description' => 'Roti bakar dengan topping coklat dan keju, sisa stok sore.',
                        'ori_price'   => 18000,
                        'disc_price'  => 11000,
                        'category'    => 'Roti & Bakery',
                    ],
                ],
            ],

            // 10. Coriander Resto and Lounge — Kec. Sedati, Sidoarjo (dekat Bandara Juanda)
            [
                'user' => [
                    'name'     => 'Coriander Resto and Lounge',
                    'email'    => 'coriander.resto@sajira.id',
                    'password' => Hash::make('merchant123'),
                    'role'     => 'merchant',
                ],
                'profile' => [
                    'store_name'        => 'Coriander Resto and Lounge',
                    'business_category' => 'fnb',
                    'description'       => 'Restoran premium dekat Bandara Juanda. Rating 4.6 ⭐ dari 47 ulasan. Buka 24 jam. Sajira tersedia tengah malam.',
                    'address'           => 'Jl. Raya Bandara Juanda No.73, Sedati, Sidoarjo, Jawa Timur',
                    'address_detail'    => 'Jalan Raya Bandara Juanda, dekat Terminal 1',
                    'latitude'          => -7.3806224,
                    'longitude'         => 112.7458246,
                    'maps_url'          => 'https://maps.app.goo.gl/mQniiijqY5U1Y2Ho9',
                    'open_time'         => '00:00',
                    'close_time'        => '23:59',
                    'delivery_radius'   => 10,
                    'status'            => 'approved',
                ],
                'products' => [
                    [
                        'name'        => 'Nasi Goreng Coriander',
                        'description' => 'Nasi goreng signature Coriander dengan bumbu rempah premium.',
                        'ori_price'   => 45000,
                        'disc_price'  => 28000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Steak Ayam Lada Hitam',
                        'description' => 'Steak ayam dengan saus lada hitam, disajikan dengan kentang.',
                        'ori_price'   => 65000,
                        'disc_price'  => 40000,
                        'category'    => 'Makanan Berat',
                    ],
                    [
                        'name'        => 'Kopi Arabika Coriander',
                        'description' => 'Kopi arabika premium, tersedia hot dan iced.',
                        'ori_price'   => 28000,
                        'disc_price'  => 18000,
                        'category'    => 'Minuman',
                    ],
                ],
            ],
        ];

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
        $this->command->info('🗺️  10 Merchant Asli Sidoarjo berhasil di-seed!');
    }
}