<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JatimReviewSeeder extends Seeder
{
    public function run(): void
    {
        $consumers = [32, 75, 78, 89];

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
            'Selalu puas setiap order, tidak pernah mengecewakan sama sekali!',
            'Makanannya fresh banget, bisa kerasa bedanya dari yang lain.',
            'Murah meriah tapi kualitasnya premium, pas banget buat kantong mahasiswa.',
            'Pelayanannya cepat dan makanannya selalu hangat, suka banget!',
            'Ini favorit saya kalau mau makan enak tanpa keluar banyak uang!',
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

        $replies = [
            'Terima kasih banyak atas ulasan positifnya! Kami sangat senang bisa menyajikan yang terbaik. Sampai jumpa lagi! 🙏',
            'Wah, makasih ulasannya kak! Semoga bisa jadi pelanggan setia kami ya. Salam dari dapur kami! 😊',
            'Alhamdulillah, senang sekali membaca ulasan ini. Kami akan terus menjaga kualitas untuk Anda. Terima kasih!',
            'Terima kasih sudah mampir dan meluangkan waktu untuk review! Kami tunggu kunjungan berikutnya ya. 🙏',
            'Makasih banyak kak ulasannya! Jangan lupa ajak keluarga dan teman-teman ya. Sampai jumpa! 😄',
        ];

        // 84 merchant Jatim ID 49-132
        $merchantIds = range(49, 132);

        // Konteks per merchant berdasarkan kota
        $contexts = [
            // SURABAYA (49-54)
            49 => ['makanan berat signature menu-nya enak banget', 'diskon surplus-nya sangat membantu', 'lokasi strategis dan mudah ditemukan'],
            50 => ['buffet-nya variatif dan fresh setiap hari', 'nasi goreng spesialnya juara', 'suasana restorannya nyaman dan bersih'],
            51 => ['view rooftop-nya keren sambil makan enak', 'grilled chicken-nya empuk dan bumbu meresap', 'sunset mocktail-nya segar dan instagramable'],
            52 => ['fusion menu-nya unik dan lezat', 'pasta carbonara-nya creamy dan authentic', 'cold brew-nya pas untuk menemani makan siang'],
            53 => ['ikan bakar kecombrang-nya khas dan enak', 'suasana keluarga yang nyaman banget', 'es kelapa mudanya segar dan langsung dari buah'],
            54 => ['soto ayam-nya kuah bening gurih khas', 'rawon-nya hitam pekat dan sedap', 'es campur-nya lengkap dan segar'],

            // MALANG (55-59)
            55 => ['rawon Malang-nya autentik dan kaya rempah', 'soto Malang-nya beda dari yang lain', 'teh sereh-nya harum dan menyegarkan'],
            56 => ['menu vegetarian-nya variatif dan sehat', 'gado-gado saus kacang homemade-nya enak', 'jamu kunyit asem-nya segar alami'],
            57 => ['rijsttafel imperial-nya mewah tapi worth it', 'sate lilit Bali-nya autentik banget', 'suasana hotel Tugu yang bersejarah dan elegan'],
            58 => ['sarapan set-nya lengkap dan mengenyangkan', 'roti bakar-nya crispy dan topping melimpah', 'kopi susu-nya pas untuk pagi hari'],
            59 => ['nasi bakar daun pisang-nya harum dan enak', 'sate ayam bumbu kacang-nya kental dan gurih', 'teh tarik-nya kental dan menyegarkan'],

            // PASURUAN (60-65)
            60 => ['rawon khas Pasuruan-nya kluwek-nya terasa', 'sate kambing-nya muda dan tidak prengus', 'dawet ayu-nya manis dan segar'],
            61 => ['mie Wizzmie-nya kuah kaldu-nya mantap', 'level pedas-nya bisa disesuaikan selera', 'teh manis-nya pas menemani mie panas'],
            62 => ['ayam kampung goreng-nya renyah dan gurih', 'nasi liwet-nya harum dan traditional', 'wedang jahe-nya hangat dan berkhasiat'],
            63 => ['nasi campur-nya lauk-lauknya lengkap', 'pecel ayam-nya sambal kacang-nya enak', 'jeruk peras-nya segar tanpa pemanis'],
            64 => ['croissant mentega-nya flaky dan buttery', 'kue tart-nya cantik dan rasanya lembut', 'cappuccino-nya latte art-nya bagus'],
            65 => ['gudeg Jogja-nya disini autentik banget', 'soto Lamongan-nya koya-nya melimpah', 'es cendol-nya pandan segar dan nikmat'],

            // KEDIRI (66-71)
            66 => ['ayam bakar bumbu rempah-nya meresap sempurna', 'gurame bakar kecombrang-nya unik dan enak', 'suasana alam yang asri dan nyaman'],
            67 => ['nasi hainam-nya kuah kaldu bening gurih', 'dim sum basket-nya fresh bukan frozen', 'teh oolong-nya premium dan authentic'],
            68 => ['burger crispy-nya saus spesial-nya enak', 'pasta aglio olio-nya bawang putih-nya harum', 'matcha latte-nya premium dan tidak pahit'],
            69 => ['nasi pecel-nya bumbu kacang khas Kediri', 'tahu campur petis-nya unik dan lezat', 'es klepon-nya unik dan segar'],
            70 => ['ikan bakar nelayan-nya fresh dari sungai', 'udang goreng tepung-nya crispy dan renyah', 'minuman sederhananya cocok teman seafood'],
            71 => ['ayam goreng sambal ijo-nya pedas segar', 'tempe penyet-nya dipenyet sempurna', 'jeruk peras-nya menyeimbangkan pedas'],

            // GRESIK (72-77)
            72 => ['nasi goreng seafood-nya udang cumi-nya fresh', 'bakso sapi-nya kuah bening dan gurih', 'kopi hitam tubruk-nya khas dan pekat'],
            73 => ['nasi kabsa Arab-nya rempah Timur Tengah-nya kuat', 'mandi ayam-nya daging-nya empuk dan harum', 'teh Arab-nya kayu manis kapulaga-nya khas'],
            74 => ['nasi goreng kampung-nya sederhana dan lezat', 'sate ayam bumbu kacang-nya porsi 10 tusuk pas', 'wedang uwuh-nya rempah-nya hangat'],
            75 => ['set western-nya steak ayam-nya empuk', 'club sandwich-nya roti toasting-nya renyah', 'americano double shot-nya kuat dan segar'],
            76 => ['bebek goreng bumbu rahasia-nya crispy', 'bebek bakar kecap-nya manis gurih', 'teh tawar-nya sederhana tapi menyegarkan'],
            77 => ['ikan bakar Cianjur-nya bumbu-nya meresap', 'cumi bakar sambal kecombrang-nya unik', 'jus alpukat-nya kental dan creamy'],

            // MOJOKERTO (78-83)
            78 => ['rawon Mojokerto-nya kluwek pekat dan gurih', 'onde onde khas Mojokerto-nya isian melimpah', 'jeruk nipis gula aren-nya segar alami'],
            79 => ['ribs BBQ-nya smoky sauce-nya enak banget', 'crispy fries-nya bumbu rahasia-nya nagih', 'lemon tea-nya segar setelah makan ribs'],
            80 => ['gurame asam manis-nya view sungai-nya indah', 'nila bakar kemangi-nya harum dan lezat', 'suasana warung apung-nya unik dan nyaman'],
            81 => ['AYCE lunch-nya menu-nya 50+ pilihan variatif', 'AYCE dinner-nya grill-nya paling enak', 'refill minuman-nya worth it banget'],
            82 => ['nasi pecel-nya sayuran-nya fresh dan beragam', 'ayam goreng kremes-nya renyah tahan lama', 'es degan-nya langsung dari buah segar'],
            83 => ['soto ayam-nya kuah bening dan segar', 'nasi campur-nya lauk rumahan yang lezat', 'teh hangat-nya cocok untuk sore hari'],

            // MADIUN (84-88)
            84 => ['nasi pecel Madiun-nya bumbu lombok ijo-nya khas', 'ayam goreng sambal ijo-nya pedas segar', 'teh manis-nya cocok teman pecel'],
            85 => ['ayam goreng krispi-nya extra renyah dan gurih', 'paket nasi ayam-nya lalapan-nya fresh', 'jeruk peras-nya segar tanpa pemanis'],
            86 => ['dinner set taman-nya suasana garden-nya enak', 'grilled salmon-nya lemon butter-nya pas', 'mocktail garden-nya bahan alami segar'],
            87 => ['pecel Madiun-nya bumbu kacang legendaris', 'pecel ayam goreng-nya lauk-nya tambah nikmat', 'teh hangat-nya cocok untuk pagi hari'],
            88 => ['sego sambel cumi-nya pedas dan gurih', 'sego sambel udang goreng mentega-nya enak', 'teh tawar-nya menyeimbangkan pedasnya'],

            // BANYUWANGI (89-94)
            89 => ['sego tempong-nya sambal super pedas khas', 'pecel rawon-nya perpaduan unik dan lezat', 'dawet segar-nya santan dan gula merah'],
            90 => ['nasi goreng 24 jam-nya tersedia kapan saja', 'indomie rebus telur-nya comfort food terbaik', 'kopi tubruk-nya pekat teman begadang'],
            91 => ['pecel pitik-nya bumbu Osing-nya autentik', 'sego cawuk-nya khas Banyuwangi yang langka', 'kopi arabika lokal-nya single origin segar'],
            92 => ['tenderloin steak-nya medium well sempurna', 'monster burger-nya double patty-nya kenyang', 'milkshake coklat-nya kental dan dingin'],
            93 => ['kepiting saus tiram-nya segar dan gurih', 'udang bakar kecap-nya manis pedas mantap', 'kelapa muda-nya langsung dari buahnya'],
            94 => ['nasi briyani-nya rempah Timur Tengah-nya kuat', 'kebab-nya daging sapi saus yoghurt-nya enak', 'teh Arab mint-nya menyegarkan'],

            // JEMBER (95-99)
            95 => ['nasi goreng-nya topping seafood-nya fresh', 'chicken cordon bleu-nya isian keju ham-nya enak', 'kopi susu-nya espresso double shot-nya kuat'],
            96 => ['mie Wizzmie Jember-nya kuah kaldu-nya khas', 'level pedas bisa disesuaikan selera', 'teh manis-nya pelengkap mie panas sempurna'],
            97 => ['ayam betutu Bali-nya base genep-nya meresap', 'nasi campur Bali-nya lauk 5 macam-nya variatif', 'kelapa muda-nya segar dan alami'],
            98 => ['nasi goreng bumbu rempah-nya harum dan enak', 'soto khas Jember-nya kuah bening gurih', 'kopi arabika Semeru-nya single origin khas'],
            99 => ['ikan bakar di taman-nya suasana keluarga enak', 'ayam goreng kampung-nya lalapan-nya fresh', 'teh manis-nya cocok teman makan di taman'],

            // LAMONGAN (100-105)
            100 => ['soto Lamongan-nya koya-nya melimpah dan gurih', 'tahu campur petis Lamongan-nya khas', 'es dawet Lamongan-nya gula merah-nya pas'],
            101 => ['rawon khas Lamongan-nya kluwek-nya pekat', 'lele goreng-nya renyah dan tidak berminyak', 'teh manis-nya segar teman makan siang'],
            102 => ['ayam penyet-nya sambal bawang-nya pedas enak', 'nasi goreng tradisional-nya bumbu-nya meresap', 'jeruk peras-nya segar tanpa pemanis'],
            103 => ['kepiting rebus rempah-nya sambil lihat danau', 'nila bakar kecap-nya manis dan gurih', 'kelapa muda Lamongan-nya segar alami'],
            104 => ['mie Gacoan level 3-nya kuah udang-nya gurih', 'mie setan level 5-nya ceker telur-nya enak', 'teh poci-nya manis dan khas Gacoan'],
            105 => ['nasi goreng kampung-nya sederhana dan lezat', 'pisang goreng crispy-nya topping coklat-nya enak', 'es kopi susu-nya manis dan segar'],

            // BLITAR (106-111)
            106 => ['mie Wizzmie Blitar-nya kuah kaldu sapi-nya enak', 'level pedas bisa disesuaikan selera', 'teh manis-nya pelengkap mie panas'],
            107 => ['nasi goreng seafood-nya topping-nya lengkap', 'croffle matcha cream-nya unik dan enak', 'kopi susu gula aren-nya manis alami'],
            108 => ['ayam bakar Bu Mamik-nya bumbu legendaris Blitar', 'paket nasi ayam bakar-nya lalapan-nya fresh', 'teh manis-nya cocok teman ayam bakar'],
            109 => ['noodle bowl-nya kuah kaldu-nya gurih enak', 'rice bowl salmon-nya teriyaki-nya pas', 'latte latte art-nya cantik dan enak'],
            110 => ['nasi pecel-nya bumbu kacang-nya khas Blitar', 'ayam goreng lalapan-nya sambal terasi-nya enak', 'jeruk peras-nya segar dan alami'],
            111 => ['nasi goreng telur mata sapi-nya sederhana enak', 'waffle es krim vanilla-nya crispy dan lembut', 'es kopi susu gula aren-nya harum manis'],

            // PROBOLINGGO (112-116)
            112 => ['mie Wizzmie-nya kuah udang Probolinggo-nya khas', 'level pedas bisa disesuaikan selera', 'teh manis-nya pelengkap mie panas'],
            113 => ['steak wagyu-nya medium sempurna dan juicy', 'chicken schnitzel-nya crispy dan saus mushroom-nya enak', 'milkshake strawberry-nya segar dan kental'],
            114 => ['paket keluarga-nya porsi 4 orang worth it', 'nasi goreng udang ayam-nya topping-nya lengkap', 'jus mangga Probolinggo-nya segar dan manis'],
            115 => ['nasi tim Chinese-nya ayam jamur-nya gurih', 'capcay goreng-nya sayuran-nya segar dan enak', 'es krim homemade nostalgia-nya unik'],
            116 => ['rawon-nya kuah kluwek pekat khas Probolinggo', 'sop buntut-nya kuah bening gurih dan segar', 'jeruk peras-nya pelengkap rawon dan sop'],

            // LUMAJANG (117-119)
            117 => ['soto Lumajang-nya kuah bening dan gurih', 'rawon-nya kluwek pekat khas Lumajang', 'teh manis-nya cocok pelengkap sarapan'],
            118 => ['pasta bolognese-nya daging cincang-nya enak', 'chicken wrap-nya saus mayo-nya segar', 'cappuccino-nya latte art-nya cantik'],
            119 => ['nasi pecel-nya bumbu kacang-nya khas', 'ayam goreng kampung-nya lalapan-nya segar', 'teh tawar-nya sederhana khas warung Jawa'],

            // BONDOWOSO (120-122)
            120 => ['tape Bondowoso-nya manis lembut harum khas', 'rawon-nya kluwek dan daging sapi pilihan', 'teh manis-nya segar pelengkap makan'],
            121 => ['nasi goreng-nya bumbu spesial-nya enak', 'roti bakar-nya topping meses keju-nya crispy', 'kopi susu gula aren Bondowoso-nya harum'],
            122 => ['iga bakar kecap asam manis-nya empuk enak', 'nasi goreng iga-nya potongan iga-nya besar', 'teh lemon-nya perasan lemon segar'],

            // SITUBONDO (123-125)
            123 => ['soto Situbondo-nya kuah bening-nya gurih', 'ikan bakar kecap pedas-nya fresh laut', 'kelapa muda Situbondo-nya segar alami'],
            124 => ['ikan bakar spesial-nya bumbu pesisir-nya khas', 'cumi bakar kecap sambal-nya pedas manis', 'teh manis-nya pelengkap ikan bakar'],
            125 => ['burger double beef-nya saus spesial-nya enak', 'nasi goreng ayam geprek telur-nya pedas gurih', 'kopi susu gula aren-nya manis dan harum'],

            // TULUNGAGUNG (126-128)
            126 => ['paket family-nya 4 nasi 3 lauk-nya lengkap', 'nasi goreng ala Betawi-nya bumbu-nya khas', 'jeruk manis-nya segar dan alami'],
            127 => ['dome steak-nya medium perfect dan juicy', 'pizza keju ayam tomat-nya homemade-nya enak', 'dome frappe-nya whipped cream-nya enak'],
            128 => ['lele bakar sambal Lamongan-nya pedas gurih', 'ayam bakar sambal Lamongan-nya lalapan fresh', 'teh manis-nya pelengkap yang pedas'],

            // PONOROGO (129-130)
            129 => ['gurame bakar bumbu rempah-nya enak segar', 'nasi goreng seafood-nya ikan udang cumi-nya fresh', 'kelapa muda-nya langsung dari buah segar'],
            130 => ['sate ayam Ponorogo-nya bumbu kacang kental', 'rawon Ponorogo-nya kluwek-nya pekat gurih', 'jeruk peras-nya menyegarkan di siang hari'],

            // NGAWI (131-132)
            131 => ['nasi pecel Ngawi-nya bumbu kacang-nya khas', 'soto ayam Jawa-nya kuah bening gurih', 'teh manis-nya tersedia 24 jam segar'],
            132 => ['rawon 24 jam-nya tersedia kapan saja', 'nasi goreng tengah malam-nya selalu enak', 'teh manis-nya tersedia sepanjang hari'],
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $fakeOrderId = 200000;
        $usedOrderIds = [];
        $totalInserted = 0;

        foreach ($merchantIds as $merchantId) {
            $ratings = [5, 5, 5, 4, 5, 4, 4, 5, 5, 4, 3, 5, 4, 5, 4];
            shuffle($ratings);

            $ctx = $contexts[$merchantId] ?? [
                'makanannya enak dan fresh setiap hari',
                'harga terjangkau dan kualitas terjaga',
                'pelayanan cepat dan ramah',
            ];

            for ($i = 0; $i < 15; $i++) {
                $rating = $ratings[$i];
                $consumerId = $consumers[array_rand($consumers)];

                if ($rating == 5) {
                    $base = $comments5[array_rand($comments5)];
                } elseif ($rating == 4) {
                    $base = $comments4[array_rand($comments4)];
                } else {
                    $base = $comments3[array_rand($comments3)];
                }

                $ctxText = $ctx[array_rand($ctx)];
                $comment = ucfirst($ctxText) . '. ' . $base;

                // Fake order ID unik
                while (in_array($fakeOrderId, $usedOrderIds)) {
                    $fakeOrderId++;
                }
                $usedOrderIds[] = $fakeOrderId;
                $orderId = $fakeOrderId++;

                $createdAt = Carbon::now()->subDays(rand(1, 180));

                $merchantReply = null;
                $repliedAt = null;
                if ($rating >= 4 && rand(1, 10) <= 6) {
                    $merchantReply = $replies[array_rand($replies)];
                    $repliedAt = $createdAt->copy()->addHours(rand(2, 48));
                }

                DB::table('reviews')->insert([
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

                $totalInserted++;
            }

            // Update rating & review_count di merchant_profiles
            $avgRating = DB::table('reviews')
                ->where('merchant_profile_id', $merchantId)
                ->avg('rating');

            $reviewCount = DB::table('reviews')
                ->where('merchant_profile_id', $merchantId)
                ->count();

            DB::table('merchant_profiles')
                ->where('id', $merchantId)
                ->update([
                    'rating'       => round($avgRating, 1),
                    'review_count' => $reviewCount,
                    'updated_at'   => now(),
                ]);

            $merchant = DB::table('merchant_profiles')->where('id', $merchantId)->first();
            $this->command->info("✅ '{$merchant->store_name}' — 15 ulasan | rating: " . round($avgRating, 1));
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $total = DB::table('reviews')->count();
        $this->command->info('');
        $this->command->info("🌟 {$totalInserted} ulasan baru berhasil ditambahkan!");
        $this->command->info("🌟 Total semua ulasan sekarang: {$total}");
        $this->command->info('📍 84 Merchant Jatim sudah punya rating & ulasan!');
    }
}