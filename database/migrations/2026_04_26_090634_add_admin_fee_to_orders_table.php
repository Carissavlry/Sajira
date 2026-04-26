<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('admin_fee', 10, 2)->default(0)->after('total_price');
        });

        // Isi admin_fee untuk order yang sudah ada
        DB::statement("UPDATE orders SET admin_fee = total_price * 0.10 WHERE status != 'cancelled'");
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('admin_fee');
        });
    }
};