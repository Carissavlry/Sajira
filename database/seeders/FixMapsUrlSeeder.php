<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixMapsUrlSeeder extends Seeder
{
    public function run(): void
    {
        $merchants = DB::table('merchant_profiles')->get();

        foreach ($merchants as $m) {
            if ($m->latitude && $m->longitude) {
                $mapsUrl = 'https://www.google.com/maps?q=' . $m->latitude . ',' . $m->longitude;
                DB::table('merchant_profiles')
                    ->where('id', $m->id)
                    ->update(['maps_url' => $mapsUrl]);
                $this->command->info("✅ {$m->store_name} → {$mapsUrl}");
            }
        }

        $this->command->info('');
        $this->command->info('🗺️ Semua maps_url sudah diupdate pakai koordinat asli!');
    }
}