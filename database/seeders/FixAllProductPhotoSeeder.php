<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixAllProductPhotoSeeder extends Seeder
{
    public function run(): void
    {
        $photos = [
            // ===== SIDOARJO (id 18-47) =====
            // MAMPIRO - nasi ayam bakar, nasi campur, es teh
            18 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam bakar nasi
            19 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi campur
            20 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // SOOYUMYUM - fried chicken, tteokbokki, boba
            21 => 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?w=400', // fried chicken
            22 => 'https://images.unsplash.com/photo-1635363638580-c2809d049eee?w=400', // tteokbokki
            23 => 'https://images.unsplash.com/photo-1558857563-b371033873b8?w=400',    // boba

            // MIE KLUNTUNG - mie goreng, mie spesial, es jeruk
            24 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie goreng
            25 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie spesial
            26 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // KREMESAN - ayam kremesan, kremesan, tahu tempe
            27 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            28 => 'https://images.unsplash.com/photo-1562802378-063ec186a863?w=400',    // ayam kremesan
            29 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400',    // tahu tempe

            // DIMSUM DJUARA RASA - dimsum mentai, dimsum mix, siomay
            30 => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400',    // dimsum
            31 => 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=400', // dimsum mix
            32 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // siomay

            // KONGKOE - nasi goreng, mie goreng, kopi susu
            33 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            34 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie goreng
            35 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi susu

            // FOOD & FRIENDS - nasi lauk, sop buntut, jus alpukat
            36 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi lauk
            37 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // sop buntut
            38 => 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?w=400', // jus alpukat

            // BU YAYUK - prasmanan, sayur lodeh, tempe mendoan
            39 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // prasmanan
            40 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // sayur lodeh
            41 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400',    // tempe mendoan

            // D'BREAKFAST - sandwich telur, sandwich ayam, roti bakar
            42 => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=400', // sandwich telur
            43 => 'https://images.unsplash.com/photo-1567234669003-dce7a7a88821?w=400', // sandwich ayam
            44 => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400', // roti bakar

            // CORIANDER - nasi goreng, steak ayam, kopi arabika
            45 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            46 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400',    // steak ayam
            47 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi arabika

            // ===== JATIM (id 129-380) =====
            // merch 49 - Makan Kitchen
            129 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi ayam
            130 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // sop
            131 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi

            // merch 50 - Arumanis
            132 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            133 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            134 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 51 - Sky 36
            135 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400',    // steak
            136 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400', // pasta
            137 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi

            // merch 52 - Domicile
            138 => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', // burger
            139 => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400', // pizza
            140 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi

            // merch 53 - Gubug Makan Mang Engking
            141 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan gurame
            142 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // udang bakar
            143 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa

            // merch 54 - Kayanna
            144 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            145 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // sup
            146 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // minuman

            // merch 55 - Javanine (RAWON, SOTO MALANG, ES TEH SEREH)
            147 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // rawon kuah hitam
            148 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // soto bening
            149 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh sereh

            // merch 56 - Madame Wang (DIMSUM)
            150 => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400',    // dimsum
            151 => 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=400', // dimsum mix
            152 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // siomay

            // merch 57 - Melati
            153 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            154 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam
            155 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // minuman

            // merch 58 - Harmoni
            156 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            157 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam
            158 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi

            // merch 59 - Taman Indie
            159 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400',    // western
            160 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // sop
            161 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi

            // merch 60 - Warung Teko Beji
            162 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            163 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            164 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // teh

            // merch 61 - Wizzmie Pasuruan
            165 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie original
            166 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie pedas
            167 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 62 - Kebon Pring
            168 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            169 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400',    // tempe
            170 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa

            // merch 63 - RM Budja
            171 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            172 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // lauk
            173 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // minuman

            // merch 64 - Valencia Bakery
            174 => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=400',    // roti/croissant
            175 => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400',    // kue/pastry
            176 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi

            // merch 65 - KURNIA
            177 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi
            178 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam
            179 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // minuman

            // merch 66 - Keboen Rodjo
            180 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            181 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400',    // tempe
            182 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa

            // merch 67 - Grand Panglima (NASI HAINAM, DIMSUM, TEH OOLONG)
            183 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi hainam
            184 => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=400',    // dimsum basket
            185 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // teh oolong

            // merch 68 - Pandan Kediri (BURGER, PASTA, MATCHA)
            186 => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', // burger crispy
            187 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400', // pasta aglio
            188 => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=400',    // matcha latte

            // merch 69 - Kayu Manis (NASI PECEL, TAHU CAMPUR, ES KLEPON)
            189 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            190 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // tahu campur
            191 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es klepon

            // merch 70 - Nelayan (IKAN BAKAR, UDANG GORENG, ES TEH)
            192 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            193 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // udang goreng tepung
            194 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 71 - Sambel Idjo (AYAM GORENG, TEMPE PENYET, ES JERUK)
            195 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            196 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400',    // tempe penyet
            197 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 72 - Mustikarasa (NASI GORENG SEAFOOD, BAKSO, KOPI)
            198 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng seafood
            199 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // bakso sapi
            200 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi hitam

            // merch 73 - Abu Ali (NASI KABSA, MANDI AYAM, TEH ARAB)
            201 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi kabsa
            202 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // mandi ayam
            203 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // teh arab

            // merch 74 - Angon Jiwo (NASI GORENG, SATE AYAM, WEDANG UWUH)
            204 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            205 => 'https://images.unsplash.com/photo-1555248132-3cb4b6f1e494?w=400',    // sate ayam
            206 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // wedang uwuh

            // merch 75 - One Place (SET WESTERN, CLUB SANDWICH, AMERICANO)
            207 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400',    // set western
            208 => 'https://images.unsplash.com/photo-1567234669003-dce7a7a88821?w=400', // club sandwich
            209 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // americano

            // merch 76 - H. Slamet (BEBEK GORENG, BEBEK BAKAR, ES TEH)
            210 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // bebek goreng
            211 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // bebek bakar
            212 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 77 - Ikan Bakar Cianjur (IKAN BAKAR, CUMI BAKAR, JUS ALPUKAT)
            213 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            214 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // cumi bakar
            215 => 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?w=400', // jus alpukat

            // merch 78 - Latar Resto (NASI RAWON, ONDE ONDE, ES JERUK)
            216 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // nasi rawon
            217 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // onde onde
            218 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 79 - PARRESTO (RIBS BBQ, CRISPY FRIES, LEMON TEA)
            219 => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400',    // ribs bbq
            220 => 'https://images.unsplash.com/photo-1576107232684-1279f97e4b17?w=400', // crispy fries
            221 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // lemon tea

            // merch 80 - Rahmawati Mojokerto (IKAN GURAME, NILA BAKAR, ES TEH)
            222 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan gurame
            223 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // nila bakar
            224 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 81 - ARA AYCE (PAKET LUNCH, PAKET DINNER, REFILL)
            225 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400',    // buffet lunch
            226 => 'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?w=400', // buffet dinner
            227 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // refill minuman

            // merch 82 - Dewi Sri (NASI PECEL, AYAM GORENG KREMES, ES DEGAN)
            228 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            229 => 'https://images.unsplash.com/photo-1562802378-063ec186a863?w=400',    // ayam kremes
            230 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es degan kelapa

            // merch 83 - Sekar Sari (SOTO AYAM, NASI CAMPUR, TEH HANGAT)
            231 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // soto ayam
            232 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi campur
            233 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // teh hangat

            // merch 84 - Lombok Idjo (NASI PECEL MADIUN, AYAM GORENG, ES TEH)
            234 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            235 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            236 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 85 - Ayam Goreng Pemuda (AYAM KRISPI, PAKET NASI AYAM, ES JERUK)
            237 => 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?w=400', // ayam krispi
            238 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // paket nasi ayam
            239 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 86 - Nawasena (SET DINNER, GRILLED SALMON, MOCKTAIL)
            240 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400',    // set dinner
            241 => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=400', // grilled salmon
            242 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // mocktail

            // merch 87 - Pecel Sri Tanjung (PECEL SPESIAL, PECEL+AYAM, TEH HANGAT)
            243 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // pecel spesial
            244 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // pecel + ayam
            245 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // teh hangat

            // merch 88 - Srasadesa (SEGO SAMBEL CUMI, SEGO SAMBEL UDANG, ES TEH)
            246 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // cumi
            247 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // udang sambel
            248 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 89 - Srengenge Wetan (SEGO TEMPONG, PECEL RAWON, ES DAWET)
            249 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // sego tempong
            250 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // pecel rawon
            251 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es dawet

            // merch 90 - Warunk Loji (NASI GORENG MALAM, INDOMIE REBUS, KOPI TUBRUK)
            252 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            253 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // indomie rebus
            254 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi tubruk

            // merch 91 - Osing Deles (PECEL PITIK, SEGO CAWUK, KOPI OSING)
            255 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // pecel pitik
            256 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // sego cawuk
            257 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi osing

            // merch 92 - Baron Ndut (TENDERLOIN STEAK, MONSTER BURGER, MILKSHAKE)
            258 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400',    // tenderloin steak
            259 => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', // monster burger
            260 => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400', // milkshake coklat

            // merch 93 - Mentari (KEPITING SAUS TIRAM, UDANG BAKAR, ES KELAPA)
            261 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // kepiting
            262 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // udang bakar
            263 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 94 - Dapoer Umma (NASI BRIYANI, KEBAB, TEH ARAB MINT)
            264 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi briyani
            265 => 'https://images.unsplash.com/photo-1606755456206-b25206cde27e?w=400', // kebab
            266 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // teh arab

            // merch 95 - De Terrace (NASI GORENG, CHICKEN CORDON BLEU, KOPI SUSU)
            267 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            268 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // chicken cordon bleu
            269 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi susu

            // merch 96 - Wizzmie Jember (MIE ORIGINAL, MIE AYAM GEPREK, ES TEH)
            270 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie original
            271 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie ayam geprek
            272 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 97 - Resto Legian (AYAM BETUTU, NASI CAMPUR, ES KELAPA)
            273 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam betutu
            274 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi campur bali
            275 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 98 - Semeru Cafe (NASI GORENG, SOTO JEMBER, KOPI ARABIKA)
            276 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            277 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // soto jember
            278 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // kopi arabika

            // merch 99 - Taman Mangli (IKAN BAKAR, AYAM GORENG, ES TEH)
            279 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            280 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            281 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 100 - Kaliotik (SOTO LAMONGAN, TAHU CAMPUR, ES DAWET)
            282 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // soto lamongan
            283 => 'https://images.unsplash.com/photo-1609501676725-7186f017a4b4?w=400', // tahu campur
            284 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es dawet

            // merch 101 - LA Restaurant (NASI RAWON, LELE GORENG, ES TEH)
            285 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // nasi rawon
            286 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // lele goreng
            287 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 102 - Resto Pinky (AYAM PENYET, NASI GORENG, ES JERUK)
            288 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400',    // ayam penyet
            289 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            290 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 103 - Rahmawati Lamongan (KEPITING, NILA BAKAR, ES KELAPA)
            291 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // kepiting rebus
            292 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // nila bakar
            293 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 104 - Mie Gacoan (MIE LEVEL 3, MIE SETAN, ES TEH POCI)
            294 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie pedas level 3
            295 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie setan level 5
            296 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh poci

            // merch 105 - D'KOTA (NASI GORENG KAMPUNG, PISANG GORENG, ES KOPI SUSU)
            297 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng kampung
            298 => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400', // pisang goreng crispy
            299 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // es kopi susu

            // merch 106 - Wizzmie Blitar (MIE ORIGINAL, MIE PEDAS, ES TEH)
            300 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie original
            301 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie pedas
            302 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 107 - Keshini (NASI GORENG SPESIAL, CROFFLE, KOPI GULA AREN)
            303 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng spesial
            304 => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400',    // croffle
            305 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi gula aren

            // merch 108 - Bu Mamik (AYAM BAKAR, PAKET NASI AYAM BAKAR, ES TEH)
            306 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam bakar
            307 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // paket nasi ayam bakar
            308 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 109 - Kuning Kitchen (NOODLE BOWL, RICE BOWL SALMON, LATTE)
            309 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // noodle bowl
            310 => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=400', // rice bowl salmon
            311 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // latte

            // merch 110 - RM Joglo (NASI PECEL, AYAM GORENG, ES JERUK)
            312 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            313 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            314 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 111 - Mata Hati (NASI GORENG, WAFFLE, ES KOPI SUSU)
            315 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            316 => 'https://images.unsplash.com/photo-1562376552-0d160a2f238d?w=400',    // waffle
            317 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // es kopi susu

            // merch 112 - Wizzmie Probolinggo (MIE ORIGINAL, MIE PEDAS, ES TEH)
            318 => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400', // mie original
            319 => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', // mie pedas
            320 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 113 - Garden City (STEAK WAGYU, CHICKEN SCHNITZEL, MILKSHAKE)
            321 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400',    // steak wagyu
            322 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // chicken schnitzel
            323 => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400', // milkshake strawberry

            // merch 114 - Orin Hall (PAKET KELUARGA, NASI GORENG, JUS MANGGA)
            324 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400',    // paket keluarga
            325 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            326 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // jus mangga

            // merch 115 - Sumber Hidup (NASI TIM, CAPCAY GORENG, ES KRIM)
            327 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi tim
            328 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // capcay goreng
            329 => 'https://images.unsplash.com/photo-1576229558664-e5e0b20b91f5?w=400', // es krim

            // merch 116 - Depot DC19 (RAWON DAGING, SOP BUNTUT, ES JERUK)
            330 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // rawon daging
            331 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // sop buntut
            332 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 117 - Bromo Asri (SOTO LUMAJANG, NASI RAWON, ES TEH)
            333 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // soto lumajang
            334 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // nasi rawon
            335 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 118 - Ciao Kitchen (PASTA BOLOGNESE, CHICKEN WRAP, CAPPUCCINO)
            336 => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400', // pasta bolognese
            337 => 'https://images.unsplash.com/photo-1567234669003-dce7a7a88821?w=400', // chicken wrap
            338 => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', // cappuccino

            // merch 119 - Bu Tjipto (NASI PECEL, AYAM GORENG, ES TEH TAWAR)
            339 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            340 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam goreng
            341 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh tawar

            // merch 120 - Pandanwangi (TAPE BONDOWOSO, NASI RAWON, ES TEH)
            342 => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400',    // tape bondowoso
            343 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // nasi rawon
            344 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 121 - Jojo Resto (NASI GORENG, ROTI BAKAR, KOPI SUSU)
            345 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            346 => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400', // roti bakar
            347 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi susu

            // merch 122 - The Waroeng (IGA BAKAR, NASI GORENG IGA, ES TEH LEMON)
            348 => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400',    // iga bakar
            349 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng iga
            350 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh lemon

            // merch 123 - Kaliurang Eatery (SOTO SITUBONDO, IKAN BAKAR, ES KELAPA)
            351 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // soto situbondo
            352 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar
            353 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 124 - Ikan Bakar Pemuda (IKAN BAKAR SPESIAL, CUMI BAKAR, ES TEH)
            354 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan bakar spesial
            355 => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=400', // cumi bakar
            356 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 125 - Simposium (BURGER, NASI GORENG, KOPI SUSU)
            357 => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400', // burger simposium
            358 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            359 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // kopi susu

            // merch 126 - Tiga Dapoer (PAKET FAMILY, NASI GORENG BATAVIA, ES JERUK)
            360 => 'https://images.unsplash.com/photo-1555992336-03a23c7b20ee?w=400',    // paket family
            361 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng batavia
            362 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 127 - The DOME's (DOME STEAK, PIZZA DOME, DOME FRAPPE)
            363 => 'https://images.unsplash.com/photo-1558030006-450675393462?w=400',    // dome steak
            364 => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400', // pizza dome
            365 => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400', // dome frappe

            // merch 128 - Sambal Bakar (LELE BAKAR, AYAM BAKAR, ES TEH)
            366 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // lele bakar
            367 => 'https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?w=400', // ayam bakar
            368 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 129 - Citra Alam (IKAN GURAME BAKAR, NASI GORENG SEAFOOD, ES KELAPA)
            369 => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400', // ikan gurame bakar
            370 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng seafood
            371 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es kelapa muda

            // merch 130 - D'Sultan (SATE AYAM, NASI RAWON, ES JERUK)
            372 => 'https://images.unsplash.com/photo-1555248132-3cb4b6f1e494?w=400',    // sate ayam
            373 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // nasi rawon
            374 => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?w=400', // es jeruk

            // merch 131 - RM Duta (NASI PECEL, SOTO, ES TEH)
            375 => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400', // nasi pecel
            376 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // soto
            377 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh

            // merch 132 - RM Duta 3 (RAWON, NASI GORENG, ES TEH)
            378 => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=400',    // rawon
            379 => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', // nasi goreng
            380 => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400',    // es teh
        ];

        foreach ($photos as $id => $url) {
            DB::table('products')->where('id', $id)->update(['photo' => $url]);
        }
        $this->command->info('✅ Fix semua foto produk selesai!');
    }
}
