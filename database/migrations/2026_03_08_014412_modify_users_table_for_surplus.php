<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom email_verified_at bawaan Breeze (kita kelola sendiri)
            $table->dropColumn('email_verified_at');

            // Tambah kolom baru
            $table->enum('role', ['admin', 'merchant', 'consumer'])
                  ->default('consumer')
                  ->after('email');
            $table->string('phone', 20)->nullable()->after('role');
            $table->text('address')->nullable()->after('phone');
            $table->string('photo', 255)->nullable()->after('address');
            $table->string('oauth_prov', 50)->nullable()->after('photo');
            $table->string('oauth_id', 100)->nullable()->after('oauth_prov');
            $table->timestamp('email_verified_at')->nullable()->after('oauth_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'phone', 'address', 'photo',
                'oauth_prov', 'oauth_id'
            ]);
            $table->timestamp('email_verified_at')->nullable();
        });
    }
};