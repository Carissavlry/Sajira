<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Ubah ke VARCHAR dulu supaya bisa update bebas
        DB::statement("ALTER TABLE orders MODIFY status VARCHAR(50) NOT NULL DEFAULT 'pending'");

        // Step 2: Update data lama ke status baru
        DB::table('orders')->where('status', 'approved')->update(['status' => 'pending']);
        DB::table('orders')->where('status', 'ready')->update(['status' => 'processing']);
        DB::table('orders')->where('status', 'delivering')->update(['status' => 'shipped']);

        // Step 3: Ubah ke enum baru
        DB::statement("ALTER TABLE orders MODIFY status ENUM('pending','paid','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending'");

        // Step 4: Tambah kolom refund
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('refund_status', ['none', 'pending', 'processed'])
                ->default('none')->after('status');
            $table->timestamp('cancelled_at')->nullable()->after('refund_status');
        });
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status VARCHAR(50) NOT NULL DEFAULT 'approved'");

        DB::table('orders')->where('status', 'pending')->update(['status' => 'approved']);
        DB::table('orders')->where('status', 'processing')->update(['status' => 'ready']);
        DB::table('orders')->where('status', 'shipped')->update(['status' => 'delivering']);

        DB::statement("ALTER TABLE orders MODIFY status ENUM('approved','ready','delivering','completed') NOT NULL DEFAULT 'approved'");

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['refund_status', 'cancelled_at']);
        });
    }
};