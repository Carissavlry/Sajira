<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        // Consumer IDs yang ada
        $consumers = [32, 75, 78, 89];

        // Nama consumer untuk variasi komentar
        $consumerNames = [
            32 => 'Siti',
            75 => 'Carissa',
            78 => 'Sajira User',
            89 => 'Carissa S',
        ];

        // Komentar asli per kategori rating
        $comments5 = [
            'Enak banget! Recommended banget buat yang mau hemat tapi tetap kenyang dan puas.',
            'Mantap jiwa! Porsinya besar, rasanya autentik, harganya sangat worth it.',
            'Sudah lama jadi langganan, kualitasnya konsisten dan selalu fresh.',
            'Top markotop! Ini yang paling enak se-Jawa Timur menurut saya.',
            'Luar biasa! Rasa rumahan yang bikin kangen, apalagi harganya diskon.',
            'Sempurna! Packaging rapi, makanan masih panas waktu diambil, rasanya nendang.',
            'Favorit keluarga kami! Anak-anak sampai minta lagi terus.',
            'Beneran recommended! Sajian autentik yang susah dicari di tempat lain.',
            'Harga surplus tapi kualitas bintang lima, puas banget order di sini!',
            'Wajib coba! Cita rasa asli daerah yang terjaga dengan baik.',
        ];

        $comments4 = [
            'Enak dan fresh, harga juga terjangkau. Sedikit kurang pedas tapi overall oke.',
            'Bagus! Rasanya enak, cuma waktu tunggu agak lama tapi worth it.',
            'Recommended, porsinya pas, rasanya autentik khas daerah sini.',
            'Puas dengan pembelian ini. Rasa tidak mengecewakan, akan order lagi.',
            'Lumayan enak, harga sesuai kualitas. Packaging juga rapi dan bersih.',
            'Rasanya mantap, meski tampilan sederhana tapi cita rasa juara.',
            'Bagus banget untuk harga segini. Lebih enak dari yang di mall.',
            'Enak! Tapi stok sering habis cepat, harus order lebih awal.',
            'Kualitas terjaga, rasa konsisten setiap order. Sukses terus!',
            'Oke banget! Autentik dan bikin nagih, pasti balik lagi.',
        ];

        $comments3 = [
            'Rasanya standar, tidak terlalu istimewa tapi cukup untuk perut lapar.',
            'Biasa aja sih, mungkin ekspektasi saya terlalu tinggi. Tapi oke lah.',
            'Cukup enak, porsi agak kecil untuk harganya. Tapi masih oke.',
            'Lumayan, bisa jadi pilihan kalau lagi hemat. Rasa cukup.',
            'Oke saja, tidak ada yang spesial tapi juga tidak mengecewakan.',
        ];

        // Data merchant lengkap dengan konteks ulasan spesifik
        $merchantReviews = [
            // ── SIDOARJO ASLI ──
            4  => ['name' => 'Warung Bu Siti',         'ctx' => ['nasi campur bungkusnya rapi dan masih hangat', 'sambel terasi Bu Siti juara, bikin nambah terus', 'lauk pauknya lengkap dan segar setiap hari']],
            5  => ['name' => 'Kafe Berkah',             'ctx' => ['minumannya segar dan tidak terlalu manis', 'suasana kafennya nyaman buat nongkrong', 'menu varian banyak dan harga bersahabat']],
            6  => ['name' => 'Toko Snack Malang',       'ctx' => ['snacknya renyah dan tidak terlalu asin', 'camilan khas Malang yang susah dicari di Sidoarjo', 'cocok buat oleh-oleh keluarga']],
            7  => ['name' => 'Bakery Sidoarjo Fresh',   'ctx' => ['rotinya empuk dan masih fresh dari oven', 'varian rasa banyak, favorit saya keju susu', 'harga lebih murah dari bakery mall tapi kualitas sama']],
            8  => ['name' => 'Warung Sayur Pak Budi',   'ctx' => ['sayurnya segar langsung dari petani lokal', 'bumbu masakan Pak Budi autentik dan tidak MSG berlebih', 'cocok untuk yang mau makan sehat dan hemat']],
            9  => ['name' => 'Bakery Sidoarjo',         'ctx' => ['croissantnya flaky dan buttery banget', 'roti tawarnya lembut tahan lama', 'kue ulang tahunnya cantik dan enak']],
            11 => ['name' => 'MAMPIRO.SIDOARJO',        'ctx' => ['konsepnya unik, makanan lokal Sidoarjo dikemas modern', 'antriannya panjang tapi worth it banget', 'tempat favorit kalau mau kulineran di Sidoarjo']],
            12 => ['name' => 'SooYumYum',               'ctx' => ['menu Koreannya autentik, bukan abal-abal', 'tteokbokkinya pedas gurih pas banget', 'porsi besar untuk harga yang sangat terjangkau']],
            13 => ['name' => 'Mie Kluntung Pak Mitro',  'ctx' => ['mie kluntungnya kenyal dan kuahnya gurih khas', 'topping lengkap dan segar, tidak pelit', 'ini mie terenak yang pernah saya makan di Sidoarjo']],
            14 => ['name' => 'Warung Kremesan Cak Yudi','ctx' => ['kremesannya kriuk renyah dan tidak berminyak', 'ayam gorengnya empuk sampai ke tulang', 'sambal bawangnya legend, bikin nagih']],
            15 => ['name' => 'Djuara Rasa Dimsum',      'ctx' => ['dimsumnya fresh, bukan frozen, beda banget rasanya', 'mentainya creamy dan tidak terlalu asin', 'worth it banget buat harga segini']],
            16 => ['name' => 'KONGKOE MILLENNIALS',     'ctx' => ['tempat nongkrong estetik dengan harga mahasiswa', 'kopinya enak dan tidak terlalu pahit', 'WiFi kencang, cocok buat kerja sambil makan']],
            17 => ['name' => 'Food & Friends',          'ctx' => ['suasana restonya nyaman dan instagramable', 'menu westernnya enak dan porsi generous', 'cocok buat gathering keluarga atau teman']],
            18 => ['name' => 'Depot Bu Yayuk',          'ctx' => ['prasmanannya lengkap banget, banyak pilihan lauk', 'harganya sangat terjangkau untuk kualitas depot', 'Bu Yayuk selalu ramah dan pelayanannya cepat']],
            19 => ['name' => "d'Breakfast Sandwich",    'ctx' => ['sandwichnya fresh dan filling banget untuk sarapan', 'roti homemade-nya beda dari sandwich biasa', 'pas banget takeaway ke kantor, praktis dan enak']],
            20 => ['name' => 'Coriander Resto',         'ctx' => ['atmosfer loungenya elegan tapi harga masih oke', 'menu fusion-nya kreatif dan rasanya tidak mengecewakan', 'cocok buat dinner spesial atau anniversary']],

            // ── SURABAYA ──
            21 => ['name' => 'Rawon Setan Mbak Endang', 'ctx' => ['kuah rawonnya hitam pekat dan gurih khas Surabaya', 'daging sapinya empuk dan tidak bau, kualitas premium', 'ini rawon terenak yang pernah saya makan seumur hidup']],
            22 => ['name' => 'Sate Klopo Ibu Asih',     'ctx' => ['sate kloponya legend Surabaya, beda dari sate biasa', 'bumbu kelapanya meresap sempurna ke dagingnya', 'antre panjang tapi tidak pernah kapok, selalu enak']],
            23 => ['name' => 'Depot Bu Rudy',           'ctx' => ['sambal Bu Rudy ikonik banget, cocolan sempurna', 'nasinya pulen dan semua lauknya fresh', 'salah satu depot paling terkenal dan konsisten di Surabaya']],
            24 => ['name' => 'Soto Ambengan Pak Sadi',  'ctx' => ['sotonya bening gurih khas Ambengan Surabaya', 'koyanya melimpah dan dagingnya empuk', 'sudah makan soto ini sejak kecil, rasanya tidak berubah']],
            25 => ['name' => 'Sego Sambel Mak Yeye',    'ctx' => ['sambelnya nendang banget, pedas gurih mantap', 'lauk pilihannya banyak dan fresh setiap hari', 'harga paling worth it se-Surabaya untuk ukuran porsinya']],

            // ── MALANG ──
            26 => ['name' => 'Bakso President Malang',  'ctx' => ['baksonya kenyal dan kuahnya kaldu sapi asli', 'sudah berdiri puluhan tahun, kualitas tidak pernah turun', 'wajib mampir kalau ke Malang, ini bakso terenak']],
            27 => ['name' => 'Rawon Nguling',           'ctx' => ['rawon Nguling terkenal se-Jawa Timur, rasanya unik', 'kuahnya lebih ringan dari rawon Surabaya tapi tetap gurih', 'dagingnya melt in the mouth, enak banget']],
            28 => ['name' => 'Toko Oen Malang',         'ctx' => ['es krimnya legendaris sejak zaman Belanda, wajib coba', 'suasana vintage-nya bikin nostalgia, tempat bersejarah Malang', 'harga es krim memang agak mahal tapi pengalaman tak ternilai']],

            // ── KEDIRI ──
            29 => ['name' => 'Soto Podjok Kediri',      'ctx' => ['soto Kediri dengan kuah kuning khas yang unik', 'sudah berdiri sejak 1926, rasanya autentik banget', 'wajib coba kalau mampir Kediri, sejarah kuliner asli']],

            // ── GRESIK ──
            30 => ['name' => 'Nasi Krawu Bu Tiban',     'ctx' => ['nasi krawu khas Gresik yang susah dicari di kota lain', 'daging serundengnya gurih manis, nasi pulen harum', 'ini makanan wajib kalau ke Gresik, autentik banget']],

            // ── MOJOKERTO ──
            31 => ['name' => 'Onde Onde Mbah Kung',     'ctx' => ['onde ondenya besar dan isian kacang hijau melimpah', 'kulit wijen renyah tapi dalamnya lembut, ini originalnya', 'oleh-oleh wajib dari Mojokerto, sudah puluhan tahun']],

            // ── MADIUN ──
            32 => ['name' => 'Nasi Pecel Madiun Bu Lies','ctx' => ['pecel Madiun beda dari pecel biasa, bumbu kacangnya khas', 'sayurannya fresh dan beragam, tidak layu', 'ini kuliner khas Madiun yang sudah terkenal kemana-mana']],

            // ── BANYUWANGI ──
            33 => ['name' => 'Pecel Pitik Bu Arum',     'ctx' => ['pecel pitik khas Using Banyuwangi yang langka', 'ayamnya empuk dengan bumbu rempah khas adat Using', 'susah cari yang autentik seperti ini, wajib coba']],

            // ── JEMBER ──
            34 => ['name' => 'Suwar Suwir Bu Nanik',    'ctx' => ['suwar suwirnya kenyal manis khas Jember', 'oleh-oleh favorit dari Jember yang sudah terkenal', 'packagingnya bagus, cocok buat hadiah keluarga']],

            // ── LAMONGAN ──
            35 => ['name' => 'Soto Lamongan Cak Aan',   'ctx' => ['soto Lamongan dengan koya yang melimpah dan gurih', 'ini soto Lamongan yang paling autentik menurut saya', 'kuahnya bening tapi kaya rasa, nambah terus']],

            // ── BLITAR ──
            36 => ['name' => 'Pecel Blitar Mbak Sri',   'ctx' => ['bumbu pecel Blitar lebih manis dari daerah lain, unik', 'sayurannya segar dan beragam, tidak pelit', 'wajib coba buat yang suka kuliner tradisional Jawa']],

            // ── PASURUAN ──
            37 => ['name' => 'Sate Madura Pak Hasan',   'ctx' => ['sate Madura asli Pasuruan, beda dari sate pinggir jalan', 'bumbu kacangnya kental manis sempurna, tidak encer', 'sudah berdiri sejak 1978, kualitas tidak perlu diragukan']],

            // ── PROBOLINGGO ──
            38 => ['name' => 'Ikan Bakar Bromo',        'ctx' => ['ikannya fresh dari nelayan Probolinggo langsung', 'bumbu rujak bakarnya pedas manis meresap sempurna', 'favorit wisatawan sebelum naik Bromo, selalu rame']],

            // ── LUMAJANG ──
            39 => ['name' => 'Pisang Agung Bu Sari',    'ctx' => ['pisang agung Lumajang memang ukurannya jumbo banget', 'olahannya kreatif dan rasanya tidak kalah dari cafe modern', 'oleh-oleh khas Lumajang yang wajib dibawa pulang']],

            // ── BONDOWOSO ──
            40 => ['name' => 'Tape Bondowoso Mbak Rina','ctx' => ['tape Bondowoso memang terenak se-Indonesia, terbukti!', 'manis lembut harum, dibungkus daun pisang asli', 'setiap ke Bondowoso pasti beli tape sini, tidak ada duanya']],

            // ── SITUBONDO ──
            41 => ['name' => 'Seafood Bakar Pak Yanto', 'ctx' => ['ikannya fresh banget, segar dari nelayan lokal', 'bumbu bakarnya khas pesisir utara, tidak ada duanya', 'harga bersahabat untuk kualitas seafood premium']],

            // ── TULUNGAGUNG ──
            42 => ['name' => 'Ayam Lodho Bu Parti',     'ctx' => ['ayam lodho khas Tulungagung yang susah dicari di kota lain', 'kuah santannya kental gurih meresap ke ayam kampungnya', 'ini kuliner langka yang wajib dicoba, autentik sekali']],

            // ── PONOROGO ──
            43 => ['name' => 'Sate Ponorogo Pak Darto', 'ctx' => ['sate Ponorogo beda dari sate Madura, dagingnya lebih besar', 'bumbu kacangnya kental manis khas Ponorogo yang original', 'sudah terkenal sejak 1985, tidak perlu diragukan lagi']],

            // ── NGAWI ──
            44 => ['name' => 'Pecel Ngawi Bu Endang',   'ctx' => ['pecel Ngawi disajikan di daun pisang, tradisional banget', 'bumbu kacangnya manis sedikit pedas khas Ngawi', 'buka pagi saja, jadi harus datang awal atau kehabisan']],

            // ── BOJONEGORO ──
            45 => ['name' => 'Ledre Bojonegoro Pak Slamet', 'ctx' => ['ledre Bojonegoro hampir punah, untung Pak Slamet masih jual', 'wafernya tipis renyah dengan isian gula kelapa asli', 'oleh-oleh paling unik dari Bojonegoro, beda dari yang lain']],

            // ── TUBAN ──
            46 => ['name' => 'Warung Legen Pak Karno',  'ctx' => ['legen segar dari pohon lontar asli Tuban, manis alami', 'minuman tradisional yang susah dicari di luar Tuban', 'nasi boran Tubannya juga enak banget, kuliner langka']],

            // ── BANGKALAN ──
            47 => ['name' => 'Bebek Songkem Bu Maryam', 'ctx' => ['bebek songkem khas Madura, dikukus dengan bumbu petis asli', 'dagingnya empuk dan bumbu meresap sampai ke tulang', 'ini kuliner ikonik Bangkalan yang wajib dicoba sekali seumur hidup']],

            // ── PAMEKASAN ──
            48 => ['name' => 'Soto Madura Cak Imam',    'ctx' => ['soto Madura asli Pamekasan beda dari yang di Surabaya', 'kuahnya bening gurih dengan daging sapi empuk melimpah', 'ini soto Madura paling autentik yang pernah saya makan']],
        ];

        $usedOrderIds = [];
        $fakeOrderId  = 100000; // order fiktif untuk review seeder

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($merchantReviews as $merchantId => $data) {
            $realOrders = DB::table('orders')
                ->where('merch_pr_id', $merchantId)
                ->where('status', 'completed')
                ->pluck('id')
                ->toArray();

            $ratings = [5, 5, 5, 4, 5, 4, 4, 5, 5, 4, 3, 5, 4, 5, 4];
            shuffle($ratings);

            $reviewCount = min(15, max(8, count($ratings)));

            for ($i = 0; $i < $reviewCount; $i++) {
                $rating     = $ratings[$i];
                $consumerId = $consumers[array_rand($consumers)];

                if ($rating == 5) {
                    $baseComment = $comments5[array_rand($comments5)];
                } elseif ($rating == 4) {
                    $baseComment = $comments4[array_rand($comments4)];
                } else {
                    $baseComment = $comments3[array_rand($comments3)];
                }

                $ctx     = $data['ctx'][array_rand($data['ctx'])];
                $comment = ucfirst($ctx) . '. ' . $baseComment;

                if (!empty($realOrders)) {
                    $orderId = array_shift($realOrders);
                } else {
                    $orderId = $fakeOrderId++;
                }

                if (in_array($orderId, $usedOrderIds)) {
                    $orderId = $fakeOrderId++;
                }
                $usedOrderIds[] = $orderId;

                $createdAt = Carbon::now()->subDays(rand(1, 180));

                $merchantReply = null;
                $repliedAt     = null;
                if ($rating >= 4 && rand(1, 10) <= 6) {
                    $replies = [
                        'Terima kasih banyak atas ulasan positifnya! Kami sangat senang bisa menyajikan yang terbaik. Sampai jumpa lagi! 🙏',
                        'Wah, makasih ulasannya kak! Semoga bisa jadi pelanggan setia kami ya. Salam dari dapur kami! 😊',
                        'Alhamdulillah, senang sekali membaca ulasan ini. Kami akan terus menjaga kualitas untuk Anda. Terima kasih!',
                        'Terima kasih sudah mampir dan meluangkan waktu untuk review! Kami tunggu kunjungan berikutnya ya. 🙏',
                        'Makasih banyak kak ulasannya! Jangan lupa ajak keluarga dan teman-teman ya. Sampai jumpa! 😄',
                    ];
                    $merchantReply = $replies[array_rand($replies)];
                    $repliedAt     = $createdAt->copy()->addHours(rand(2, 48));
                }

                DB::table('reviews')->insertOrIgnore([
                    'order_id'            => $orderId,
                    'consumer_id'         => $consumerId,
                    'merchant_profile_id' => $merchantId,
                    'rating'              => $rating,
                    'comment'             => $comment,
                    'merchant_reply'      => $merchantReply,
                    'replied_at'          => $repliedAt,
                    'created_at'          => $createdAt,
                    'updated_at'          => $createdAt,
                ]);
            }

            $this->command->info("✅ '{$data['name']}' — {$reviewCount} ulasan ditambahkan.");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $total = DB::table('reviews')->count();
        $this->command->info('');
        $this->command->info("🌟 Total reviews sekarang: {$total}");
    }
}