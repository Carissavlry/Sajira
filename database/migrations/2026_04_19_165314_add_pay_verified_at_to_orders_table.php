<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Bukti transfer dari consumer
            $table->string('payment_proof')->nullable()->after('cancelled_at');
            // Waktu upload bukti transfer
            $table->timestamp('payment_proof_at')->nullable()->after('payment_proof');
            // Waktu verifikasi pembayaran oleh admin/merchant
            $table->timestamp('pay_verified_at')->nullable()->after('payment_proof_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_proof', 'payment_proof_at', 'pay_verified_at']);
        });
    }
};