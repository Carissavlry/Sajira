<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 30)->unique(); // P9: Nomor order readable
            $table->foreignId('consumer_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('merch_pr_id')
                  ->constrained('merchant_profiles')
                  ->onDelete('cascade');
            $table->enum('deliv_mtd', ['takeaway', 'delivery']);
            $table->enum('pay_mtd', ['transfer', 'bayar_ditempat', 'cod']);
            $table->enum('status', ['approved', 'ready', 'delivering', 'completed'])
                  ->default('approved');
            $table->decimal('total_price', 10, 2);
            $table->text('deliv_addr')->nullable();
            $table->decimal('cons_lat', 10, 7)->nullable();
            $table->decimal('cons_lng', 10, 7)->nullable();
            $table->text('notes')->nullable();            // P5: Catatan pesanan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};