<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchant_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->string('store_name', 150);
            $table->text('address');
            $table->text('description')->nullable();        // P8: Deskripsi toko
            $table->string('photo', 255)->nullable();       // P4: Foto/logo toko
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->time('open_time')->nullable();          // P6: Jam operasional
            $table->time('close_time')->nullable();         // P6: Jam operasional
            $table->unsignedSmallInteger('delivery_radius') // O5: Radius delivery
                  ->default(5);
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');
            $table->string('siup_nib', 255)->nullable();   // O11: Dokumen SIUP/NIB
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_profiles');
    }
};