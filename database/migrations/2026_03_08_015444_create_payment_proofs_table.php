<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_proofs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                  ->unique()
                  ->constrained('orders')
                  ->onDelete('cascade');
            $table->string('proof_photo', 255);
            $table->timestamp('uploaded_at')     // P10: Timestamp upload
                  ->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_proofs');
    }
};