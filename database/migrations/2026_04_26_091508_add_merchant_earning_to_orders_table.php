<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('merchant_earning', 10, 2)->default(0)->after('admin_fee');
        });

        // Isi merchant_earning untuk order yang sudah ada
        DB::statement("UPDATE orders SET merchant_earning = total_price - admin_fee WHERE status != 'cancelled'");
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('merchant_earning');
        });
    }
};