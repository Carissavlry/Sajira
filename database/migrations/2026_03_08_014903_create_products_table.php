<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merch_id')
                  ->constrained('merchant_profiles')
                  ->onDelete('cascade');
            $table->foreignId('category_id')              // O12: Kategori produk
                  ->nullable()
                  ->constrained('categories')
                  ->onDelete('set null');
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('photo', 255)->nullable();
            $table->decimal('disc_price', 10, 2);
            $table->unsignedInteger('stock')              // O1: Manajemen stok
                  ->default(0);
            $table->string('avail_time', 100)->nullable();
            $table->enum('pickup_mtd', ['takeaway', 'delivery', 'both']);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();                        // P7: Soft delete
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};