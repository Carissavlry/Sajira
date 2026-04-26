<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RealReviewSeeder extends Seeder
{
    public function run(): void
    {
        // ── Consumer IDs yang ada ─────────────────────────────────
        $consumers = [32, 75, 78, 89];

        // ── Data ulasan asli per merchant ─────────────────────────
        $reviewsData = [
            // 11 = MAMPIRO.SIDOARJO
            11 => [
                ['consumer_id' => 32, 'rating' => 5, 'comment' => 'Makanannya enak banget, porsi besar dan harganya murah. Cocok buat makan siang!'],
                ['consumer_id' => 75, 'rating' => 4, 'comment' => 'Nasi campurnya lengkap, lauknya fresh. Recommended!'],
                ['consumer_id' => 78, 'rating' => 5, 'comment' => 'Soto ayamnya kuahnya bening segar, dagingnya empuk. Pasti balik lagi.'],
                ['consumer_id' => 89, 'rating' => 4, 'comment' => 'Harga terjangkau, rasa nggak kalah sama restoran mahal.'],
            ],
            // 12 = SooYumYum
            12 => [
                ['consumer_id' => 32, 'rating' => 5, 'comment' => 'Tteokbokkinya enak banget! Pedasnya pas, sausnya authentic.'],
                ['consumer_id' => 75, 'rating' => 4, 'comment' => 'Corn dog kejunya meleleh, recommended buat yang suka Korean food!'],
                ['consumer_id' => 78, 'rating' => 5, 'comment' => 'Kimbap tunanya fresh, nggak amis sama sekali. Mantap!'],
                ['consumer_id' => 89, 'rating' => 4, 'comment' => 'Sajira sangat membantu, makanannya masih hangat waktu diambil.'],
            ],
            // 13 = Mie Kluntung Pak Mitro
            13 => [
                ['consumer_id' => 32, 'rating' => 5, 'comment' => 'Mie kluntungnya legendaris banget! Kenyalnya pas, kuahnya gurih.'],
                ['consumer_id' => 75, 'rating' => 5, 'comment' => 'Sudah langganan dari dulu, rasanya konsisten enak terus!'],
                ['consumer_id' => 78, 'rating' => 5, 'comment' => 'Porsi besar, harga bersahabat. Wajib dicoba kalau ke Sidoarjo!'],
                ['consumer_id' => 89, 'rating' => 4, 'comment' => 'Antriannya panjang tapi worth it banget. Enak!'],
            ],
            // 14 = Warung Kremesan Cak Yudi
            14 => [
                ['consumer_id' => 32, 'rating' => 5, 'comment' => 'Kremesan paling enak di Sidoarjo! Renyahnya tahan lama.'],
                ['consumer_id' => 75, 'rating' => 4, 'comment' => 'Ayamnya juicy, kremesan crispy. Sambalnya mantap!'],
                ['consumer_id' => 78, 'rating' => 5, 'comment' => 'Sudah coba banyak kremesan, ini yang paling enak!'],
                ['consumer_id' => 89, 'rating' => 5, 'comment' => 'Porsi 1/2 ekor cukup buat 2 orang, hemat banget!'],
            ],
            // 15 = Djuara Rasa Dimsum Mentai
            15 => [
                ['consumer_id' => 32, 'rating' => 5, 'comment' => 'Dimsum mentainya juara! Sausnya creamy dan gurih banget.'],
                ['consumer_id' => 75, 'rating' => 4, 'comment' => 'Harga terjangkau untuk kualitas dimsum premium. Recommended!'],
                ['consumer_id' => 78, 'rating' => 4, 'comment' => 'Siomay gorengnya crispy banget, saus kacangnya enak.'],
                ['consumer_id' => 89, 'rating' => 5, 'comment' => 'Dimsum mix 10pcs sangat worth it! Semua enak-enak.'],
            ],
            // 16 = KONGKOE MILLENNIALS
            16 => [
                ['consumer_id' => 32, 'rating' => 4, 'comment' => 'Tempatnya kekinian, makanannya enak. Cocok buat nongkrong!'],
                ['consumer_id' => 75, 'rating' => 4, 'comment' => 'Nasi gorengnya enak, porsi besar. Harga mahasiswa banget!'],
                ['consumer_id' => 78, 'rating' => 5, 'comment' => 'Es kopi susunya enak banget, tidak terlalu manis. Favorit!'],
                ['consumer_id' => 89, 'rating' => 4, 'comment' => 'Mie goreng spesialnya gurih, bumbu meresap. Enak!'],
            ],
            // 17 = Food & Friends Puri Surya Jaya
            17 => [
                ['consumer_id' => 32, 'rating' => 4, 'comment' => 'Sop buntutnya kuahnya bening segar, dagingnya empuk banget!'],
                ['consumer_id' => 75, 'rating' => 5, 'comment' => 'Paket nasi lauk pilihannya lengkap dan lezat. Porsi besar!'],
                ['consumer_id' => 78, 'rating' => 4, 'comment' => 'Jus alpukat krimnya segar, pas untuk cuaca panas Sidoarjo.'],
                ['consumer_id' => 89, 'rating' => 4, 'comment' => 'Restoran nyaman, pelayanan ramah. Cocok untuk keluarga!'],
            ],
            // 18 = Depot Bu Yayuk
            18 => [
                ['consumer_id' => 32, 'rating' => 5, 'comment' => 'Prasmanannya lengkap banget! Sayur lodehnya gurih, tempe mendoannya crispy.'],
                ['consumer_id' => 75, 'rating' => 4, 'comment' => 'Harga murah, rasa rumahan yang bikin kangen. Recommended!'],
                ['consumer_id' => 78, 'rating' => 5, 'comment' => 'Depot favorit keluarga! Selalu ramai tapi worth it.'],
                ['consumer_id' => 89, 'rating' => 4, 'comment' => 'Tempe mendoannya tipis dan crispy, persis seperti di rumah nenek.'],
            ],
            // 19 = d'Breakfast Ir's Kitchen
            19 => [
                ['consumer_id' => 32, 'rating' => 5, 'comment' => 'Sandwich telur kejunya enak banget buat sarapan! Isinya generous.'],
                ['consumer_id' => 75, 'rating' => 5, 'comment' => 'Sandwich ayam mayonya fresh dan lezat. Bahan-bahannya berkualitas!'],
                ['consumer_id' => 78, 'rating' => 4, 'comment' => 'Roti bakar coklat kejunya crispy di luar, lembut di dalam. Yummy!'],
                ['consumer_id' => 89, 'rating' => 5, 'comment' => 'Breakfast terbaik di Gedangan! Selalu order tiap pagi.'],
            ],
            // 20 = Coriander Resto and Lounge
            20 => [
                ['consumer_id' => 32, 'rating' => 5, 'comment' => 'Nasi goreng Coriander juara! Bumbu rempahnya kaya dan harum.'],
                ['consumer_id' => 75, 'rating' => 4, 'comment' => 'Steak ayam lada hitamnya empuk dan sausnya enak. Harga worth it!'],
                ['consumer_id' => 78, 'rating' => 5, 'comment' => 'Buka 24 jam sangat membantu! Kopi arabikanya premium banget.'],
                ['consumer_id' => 89, 'rating' => 4, 'comment' => 'Restoran premium dekat bandara, cocok untuk meeting dan transit.'],
            ],
        ];

        $now = Carbon::now();
        $orderCounter = 100; // mulai dari ID 100 agar tidak bentrok

        foreach ($reviewsData as $merchantId => $reviews) {
            foreach ($reviews as $review) {
                // Buat order dummy
                $orderId = DB::table('orders')->insertGetId([
                    'order_number'   => 'DUMMY-' . $orderCounter,
                    'consumer_id'    => $review['consumer_id'],
                    'merch_pr_id'    => $merchantId,
                    'deliv_mtd'      => 'takeaway',
                    'pay_mtd'        => 'bayar_ditempat',
                    'status'         => 'completed',
                    'refund_status'  => 'none',
                    'total_price'    => 15000,
                    'created_at'     => $now->subDays(rand(1, 60)),
                    'updated_at'     => $now,
                ]);

                // Buat review
                DB::table('reviews')->insertOrIgnore([
                    'order_id'            => $orderId,
                    'consumer_id'         => $review['consumer_id'],
                    'merchant_profile_id' => $merchantId,
                    'rating'              => $review['rating'],
                    'comment'             => $review['comment'],
                    'merchant_reply'      => null,
                    'replied_at'          => null,
                    'created_at'          => $now->subDays(rand(1, 30)),
                    'updated_at'          => $now,
                ]);

                $orderCounter++;
            }

            $this->command->info("✅ Ulasan untuk merchant ID {$merchantId} berhasil dibuat.");
        }

        $this->command->info('');
        $this->command->info('🌟 Semua ulasan asli berhasil di-seed!');
    }
}