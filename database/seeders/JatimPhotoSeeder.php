<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JatimPhotoSeeder extends Seeder
{
    public function run(): void
    {
        // =====================
        // FOTO MERCHANT (84 merchant, merch_id 49-132)
        // =====================
        $merchantPhotos = [
            49 => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800', // Makan Kitchen
            50 => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800', // Arumanis
            51 => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=800', // Sky 36
            52 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800', // Domicile
            53 => 'https://images.unsplash.com/photo-1552566626-52f8b828a4e3?w=800', // Gubug Makan
            54 => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=800', // Kayanna
            55 => 'https://images.unsplash.com/photo-1537047902294-62a40c20a6ae?w=800', // Javanine
            56 => 'https://images.unsplash.com/photo-1550966871-3ed3cbe818b5?w=800', // Madame Wang
            57 => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800', // Melati
            58 => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=800', // Harmoni
            59 => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?w=800', // Taman Indie
            60 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=800', // Warung Teko
            61 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=800', // Wizzmie Pasuruan
            62 => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800', // Kebon Pring
            63 => 'https://images.unsplash.com/photo-1552566626-52f8b828a4e3?w=800', // RM Budja
            64 => 'https://images.unsplash.com/photo-1481833761820-0509d3217039?w=800', // Valencia Bakery
            65 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800', // KURNIA
            66 => 'https://images.unsplash.com/photo-1537047902294-62a40c20a6ae?w=800', // Keboen Rodjo
            67 => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=800', // Grand Panglima
            68 => 'https://images.unsplash.com/photo-1550966871-3ed3cbe818b5?w=800', // Pandan Kediri
            69 => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800', // Kayu Manis
            70 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=800', // Nelayan
            71 => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=800', // Sambel Idjo
            72 => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800', // Mustikarasa
            73 => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800', // Abu Ali
            74 => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?w=800', // Angon Jiwo
            75 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800', // One Place
            76 => 'https://images.unsplash.com/photo-1552566626-52f8b828a4e3?w=800', // H. Slamet
            77 => 'https://images.unsplash.com/photo-1537047902294-62a40c20a6ae?w=800', // Ikan Bakar Cianjur
            78 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=800', // Latar Resto
            79 => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=800', // PARRESTO
            80 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=800', // Rahmawati Mojokerto
            81 => 'https://images.unsplash.com/photo-1550966871-3ed3cbe818b5?w=800', // ARA AYCE
            82 => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=800', // Dewi Sri
            83 => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?w=800', // Sekar Sari
            84 => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800', // Lombok Idjo
            85 => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=800', // Ayam Goreng Pemuda
            86 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800', // Nawasena
            87 => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800', // Pecel Sri Tanjung
            88 => 'https://images.unsplash.com/photo-1537047902294-62a40c20a6ae?w=800', // Srasadesa
            89 => 'https://images.unsplash.com/photo-1552566626-52f8b828a4e3?w=800', // Srengenge Wetan
            90 => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=800', // Warunk Loji
            91 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=800', // Osing Deles
            92 => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800', // Baron Ndut
            93 => 'https://images.unsplash.com/photo-1550966871-3ed3cbe818b5?w=800', // Mentari
            94 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=800', // Dapoer Umma
            95 => 'https://images.unsplash.com/photo-1481833761820-0509d3217039?w=800', // De Terrace
            96 => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=800', // Wizzmie Jember
            97 => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?w=800', // Resto Legian
            98 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800', // Semeru Cafe
            99 => 'https://images.unsplash.com/photo-1537047902294-62a40c20a6ae?w=800', // Taman Mangli
            100 => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800', // Kaliotik
            101 => 'https://images.unsplash.com/photo-1552566626-52f8b828a4e3?w=800', // LA Restaurant
            102 => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=800', // Resto Pinky
            103 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=800', // Rahmawati Lamongan
            104 => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=800', // Mie Gacoan
            105 => 'https://images.unsplash.com/photo-1550966871-3ed3cbe818b5?w=800', // D'KOTA
            106 => 'https://images.unsplash.com/photo-1481833761820-0509d3217039?w=800', // Wizzmie Blitar
            107 => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800', // Keshini
            108 => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800', // Bu Mamik
            109 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800', // Kuning Kitchen
            110 => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?w=800', // RM Joglo
            111 => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=800', // Mata Hati
            112 => 'https://images.unsplash.com/photo-1537047902294-62a40c20a6ae?w=800', // Wizzmie Probolinggo
            113 => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800', // Garden City
            114 => 'https://images.unsplash.com/photo-1552566626-52f8b828a4e3?w=800', // Orin Hall
            115 => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=800', // Sumber Hidup
            116 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=800', // Depot DC19
            117 => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=800', // Bromo Asri
            118 => 'https://images.unsplash.com/photo-1550966871-3ed3cbe818b5?w=800', // Ciao Kitchen
            119 => 'https://images.unsplash.com/photo-1481833761820-0509d3217039?w=800', // Bu Tjipto
            120 => 'https://images.unsplash.com/photo-1544148103-0773bf10d330?w=800', // Pandanwangi
            121 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800', // Jojo Resto
            122 => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800', // The Waroeng
            123 => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800', // Kaliurang Eatery
            124 => 'https://images.unsplash.com/photo-1537047902294-62a40c20a6ae?w=800', // Ikan Bakar Pemuda
            125 => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=800', // Simposium
            126 => 'https://images.unsplash.com/photo-1552566626-52f8b828a4e3?w=800', // Tiga Dapoer
            127 => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=800', // The DOME's
            128 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=800', // Sambal Bakar
            129 => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=800', // Citra Alam
            130 => 'https://images.unsplash.com/photo-1550966871-3ed3cbe818b5?w=800', // D'Sultan
            131 => 'https://images.unsplash.com/photo-1481833761820-0509d3217039?w=800', // RM Duta
            132 => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=800', // RM Duta 3
        ];

        foreach ($merchantPhotos as $id => $url) {
            DB::table('merchant_profiles')->where('id', $id)->update(['photo' => $url]);
        }
        $this->command->info('✅ Foto 84 merchant Jatim selesai!');

        // =====================
        // FOTO PRODUK (252 produk, id 129-380)
        // =====================
        $productPhotos = [
            // merch 49 - Makan Kitchen Surabaya
            129 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi ayam
            130 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // sop
            131 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi

            // merch 50 - Arumanis
            132 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            133 => 'https://images.unsplash.com/photo-1562802378-063ec186a863?w=400', // ayam goreng
            134 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 51 - Sky 36
            135 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400', // steak
            136 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400', // pasta
            137 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi arabika

            // merch 52 - Domicile
            138 => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', // burger
            139 => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400', // pizza
            140 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi

            // merch 53 - Gubug Makan Mang Engking
            141 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan gurame
            142 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // udang
            143 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa

            // merch 54 - Kayanna
            144 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            145 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // sup
            146 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // minuman

            // merch 55 - Javanine
            147 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            148 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie
            149 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi

            // merch 56 - Madame Wang
            150 => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400', // dimsum
            151 => 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=400', // dimsum mix
            152 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // siomay

            // merch 57 - Melati
            153 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            154 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam
            155 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // minuman

            // merch 58 - Harmoni
            156 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            157 => 'https://images.unsplash.com/photo-1562802378-063ec186a863?w=400', // ayam
            158 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi

            // merch 59 - Taman Indie
            159 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400', // western
            160 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // sop
            161 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi

            // merch 60 - Warung Teko Beji
            162 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan
            163 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            164 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // teh

            // merch 61 - Wizzmie Pasuruan
            165 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie original
            166 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie pedas
            167 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 62 - Kebon Pring
            168 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            169 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400', // tempe
            170 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa

            // merch 63 - RM Budja
            171 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            172 => 'https://images.unsplash.com/photo-1562802378-063ec186a863?w=400', // lauk
            173 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // minuman

            // merch 64 - Valencia Bakery
            174 => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=400', // roti
            175 => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400', // croissant
            176 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi

            // merch 65 - KURNIA
            177 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            178 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam
            179 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // minuman

            // merch 66 - Keboen Rodjo
            180 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            181 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400', // tempe
            182 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa

            // merch 67 - Grand Panglima
            183 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi hainam
            184 => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400', // dimsum
            185 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // teh oolong

            // merch 68 - Pandan Kediri
            186 => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', // burger
            187 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400', // pasta
            188 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // matcha latte

            // merch 69 - Kayu Manis
            189 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            190 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // tahu campur
            191 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es klepon

            // merch 70 - Nelayan
            192 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            193 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // udang goreng
            194 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 71 - Sambel Idjo
            195 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            196 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400', // tempe penyet
            197 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 72 - Mustikarasa
            198 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng seafood
            199 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // bakso
            200 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi hitam

            // merch 73 - Abu Ali
            201 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi kabsa
            202 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // mandi ayam
            203 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // teh arab

            // merch 74 - Angon Jiwo
            204 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            205 => 'https://images.unsplash.com/photo-1555248132-3cb4b6f1e494?w=400', // sate ayam
            206 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // wedang uwuh

            // merch 75 - One Place
            207 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400', // set western
            208 => 'https://images.unsplash.com/photo-1567234669003-dce7a7a88821?w=400', // club sandwich
            209 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // americano

            // merch 76 - H. Slamet bebek
            210 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // bebek goreng
            211 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // bebek bakar
            212 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 77 - Ikan Bakar Cianjur
            213 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            214 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // cumi bakar
            215 => 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?w=400', // jus alpukat

            // merch 78 - Latar Resto
            216 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // nasi rawon
            217 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // onde onde
            218 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 79 - PARRESTO
            219 => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400', // ribs bbq
            220 => 'https://images.unsplash.com/photo-1576107232684-1279f97e4b17?w=400', // crispy fries
            221 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // lemon tea

            // merch 80 - Rahmawati Mojokerto
            222 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan gurame
            223 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // nila bakar
            224 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 81 - ARA AYCE
            225 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400', // paket lunch
            226 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=400', // paket dinner
            227 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // refill minuman

            // merch 82 - Dewi Sri
            228 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            229 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng kremes
            230 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es degan

            // merch 83 - Sekar Sari
            231 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // soto ayam
            232 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi campur
            233 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // teh hangat

            // merch 84 - Lombok Idjo
            234 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel madiun
            235 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            236 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 85 - Ayam Goreng Pemuda
            237 => 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?w=400', // ayam krispi
            238 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // paket nasi ayam
            239 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 86 - Nawasena
            240 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400', // set dinner
            241 => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=400', // grilled salmon
            242 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // mocktail

            // merch 87 - Pecel Sri Tanjung
            243 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // pecel spesial
            244 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // pecel + ayam
            245 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // teh hangat

            // merch 88 - Srasadesa
            246 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // sego sambel cumi
            247 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // sego sambel udang
            248 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 89 - Srengenge Wetan
            249 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // sego tempong
            250 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // pecel rawon
            251 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es dawet

            // merch 90 - Warunk Loji
            252 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng malam
            253 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // indomie rebus
            254 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi tubruk

            // merch 91 - Osing Deles
            255 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // pecel pitik
            256 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // sego cawuk
            257 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi osing

            // merch 92 - Baron Ndut
            258 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400', // tenderloin steak
            259 => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', // monster burger
            260 => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400', // milkshake coklat

            // merch 93 - Mentari (seafood)
            261 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // kepiting
            262 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // udang bakar
            263 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 94 - Dapoer Umma
            264 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi briyani
            265 => 'https://images.unsplash.com/photo-1606755456206-b25206cde27e?w=400', // kebab
            266 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // teh arab mint

            // merch 95 - De Terrace
            267 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            268 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // chicken cordon bleu
            269 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi susu

            // merch 96 - Wizzmie Jember
            270 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie original
            271 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie ayam geprek
            272 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 97 - Resto Legian
            273 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam betutu
            274 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi campur
            275 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 98 - Semeru Cafe
            276 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            277 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // soto
            278 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi arabika

            // merch 99 - Taman Mangli
            279 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            280 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            281 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 100 - Kaliotik
            282 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // soto lamongan
            283 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // tahu campur
            284 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es dawet

            // merch 101 - LA Restaurant
            285 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // nasi rawon
            286 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // lele goreng
            287 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 102 - Resto Pinky
            288 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400', // ayam penyet
            289 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            290 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 103 - Rahmawati Lamongan
            291 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // kepiting rebus
            292 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // nila bakar
            293 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 104 - Mie Gacoan
            294 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie gacoan level 3
            295 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie setan level 5
            296 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh poci

            // merch 105 - D'KOTA
            297 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng kampung
            298 => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400', // pisang goreng
            299 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // es kopi susu

            // merch 106 - Wizzmie Blitar
            300 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie original
            301 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie pedas
            302 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 107 - Keshini
            303 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng spesial
            304 => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400', // croffle
            305 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi susu gula aren

            // merch 108 - Bu Mamik
            306 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam bakar spesial
            307 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // paket nasi ayam bakar
            308 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 109 - Kuning Kitchen
            309 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // noodle bowl
            310 => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=400', // rice bowl salmon
            311 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // latte

            // merch 110 - RM Joglo
            312 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            313 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            314 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 111 - Mata Hati
            315 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            316 => 'https://images.unsplash.com/photo-1562376552-0d160a2f238d?w=400', // waffle
            317 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // es kopi susu

            // merch 112 - Wizzmie Probolinggo
            318 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie original
            319 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie pedas
            320 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 113 - Garden City
            321 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400', // steak wagyu
            322 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // chicken schnitzel
            323 => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400', // milkshake strawberry

            // merch 114 - Orin Hall
            324 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400', // paket keluarga
            325 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            326 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // jus mangga

            // merch 115 - Sumber Hidup
            327 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi tim
            328 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // capcay goreng
            329 => 'https://images.unsplash.com/photo-1576229558664-e5e0b20b91f5?w=400', // es krim

            // merch 116 - Depot DC19
            330 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // rawon daging
            331 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // sop buntut
            332 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 117 - Bromo Asri
            333 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // soto lumajang
            334 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // nasi rawon
            335 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 118 - Ciao Kitchen
            336 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400', // pasta bolognese
            337 => 'https://images.unsplash.com/photo-1567234669003-dce7a7a88821?w=400', // chicken wrap
            338 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // cappuccino

            // merch 119 - Bu Tjipto
            339 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            340 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            341 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh tawar

            // merch 120 - Pandanwangi
            342 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400', // tape bondowoso
            343 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // nasi rawon
            344 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 121 - Jojo Resto
            345 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            346 => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400', // roti bakar
            347 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi susu

            // merch 122 - The Waroeng
            348 => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400', // iga bakar
            349 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng iga
            350 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh lemon

            // merch 123 - Kaliurang Eatery
            351 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // soto situbondo
            352 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            353 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 124 - Ikan Bakar Pemuda
            354 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar spesial
            355 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // cumi bakar
            356 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 125 - Simposium
            357 => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', // burger simposium
            358 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng simposium
            359 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi susu simposium

            // merch 126 - Tiga Dapoer
            360 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400', // paket family
            361 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng batavia
            362 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 127 - The DOME's
            363 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400', // dome steak
            364 => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400', // pizza dome
            365 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // dome frappe

            // merch 128 - Sambal Bakar
            366 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // lele bakar
            367 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam bakar
            368 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 129 - Citra Alam
            369 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan gurame bakar
            370 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng seafood
            371 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 130 - D'Sultan
            372 => 'https://images.unsplash.com/photo-1555248132-3cb4b6f1e494?w=400', // sate ayam
            373 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // nasi rawon
            374 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 131 - RM Duta Ngawi
            375 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            376 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // soto
            377 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh

            // merch 132 - RM Duta 3
            378 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400', // rawon
            379 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            380 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', // es teh
        ];

        foreach ($productPhotos as $id => $url) {
            DB::table('products')->where('id', $id)->update(['photo' => $url]);
        }
        $this->command->info('✅ Foto 252 produk Jatim selesai!');
    }
}