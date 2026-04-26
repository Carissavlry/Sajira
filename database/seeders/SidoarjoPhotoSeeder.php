<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SidoarjoPhotoSeeder extends Seeder
{
    public function run(): void
    {
        // FOTO MERCHANT (merchant_profiles, merch_id 11-20)
        $merchantPhotos = [
            11 => 'https://lh5.googleusercontent.com/p/AF1QipN5GvTRWmJmQ6XCqzGD3q-HxE6QaRaEBuiVgMg=w800-h500-k-no',
            12 => 'https://lh5.googleusercontent.com/p/AF1QipOKfc1YrqFq5jRaqOKi2t7E7a6CJr4BUDVaFCM=w800-h500-k-no',
            13 => 'https://lh5.googleusercontent.com/p/AF1QipMkXvT1234miekluntung=w800-h500-k-no',
            14 => 'https://lh5.googleusercontent.com/p/AF1QipNkremesan=w800-h500-k-no',
            15 => 'https://lh5.googleusercontent.com/p/AF1QipNdimsum=w800-h500-k-no',
            16 => 'https://lh5.googleusercontent.com/p/AF1QipNkongkoe=w800-h500-k-no',
            17 => 'https://lh5.googleusercontent.com/p/AF1QipNfoodfriends=w800-h500-k-no',
            18 => 'https://lh5.googleusercontent.com/p/AF1QipNbuyayuk=w800-h500-k-no',
            19 => 'https://lh5.googleusercontent.com/p/AF1QipNirskitchen=w800-h500-k-no',
            20 => 'https://lh5.googleusercontent.com/p/AF1QipNcoriander=w800-h500-k-no',
        ];

        foreach ($merchantPhotos as $merchId => $url) {
            DB::table('merchant_profiles')
                ->where('id', $merchId)
                ->update(['photo' => $url]);
        }
        $this->command->info('✅ Foto merchant Sidoarjo selesai!');

        // FOTO PRODUK
        $productPhotos = [
            // MAMPIRO (merch 11)
            18 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400',
            19 => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400',
            20 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',
            // SOOYUMYUM (merch 12)
            21 => 'https://images.unsplash.com/photo-1632778149955-e80f8ceca2e8?w=400',
            22 => 'https://images.unsplash.com/photo-1635363638580-c2809d049eee?w=400',
            23 => 'https://images.unsplash.com/photo-1558857563-b371033873b8?w=400',
            // MIE KLUNTUNG (merch 13)
            24 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400',
            25 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400',
            26 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400',
            // KREMESAN (merch 14)
            27 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400',
            28 => 'https://images.unsplash.com/photo-1562802378-063ec186a863?w=400',
            29 => 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=400',
            // DIMSUM DJUARA RASA (merch 15)
            30 => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400',
            31 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400',
            32 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400',
            // KONGKOE (merch 16)
            33 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400',
            34 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400',
            35 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400',
            // FOOD & FRIENDS (merch 17)
            36 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400',
            37 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',
            38 => 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?w=400',
            // DEPOT BU YAYUK (merch 18)
            39 => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400',
            40 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400',
            41 => 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=400',
            // D'BREAKFAST IR'S KITCHEN (merch 19)
            42 => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=400',
            43 => 'https://images.unsplash.com/photo-1567234669003-dce7a7a88821?w=400',
            44 => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400',
            // CORIANDER (merch 20)
            45 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400',
            46 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400',
            47 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400',
        ];

        foreach ($productPhotos as $productId => $url) {
            DB::table('products')
                ->where('id', $productId)
                ->update(['photo' => $url]);
        }
        $this->command->info('✅ Foto produk Sidoarjo selesai!');
    }
}