<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();           // Kode voucher
            $table->string('description')->nullable();  // Keterangan voucher
            $table->boolean('is_active')->default(true);// Aktif/nonaktif
            $table->integer('max_uses')->nullable();    // Null = unlimited
            $table->integer('used_count')->default(0);  // Sudah dipakai berapa kali
            $table->date('expires_at')->nullable();     // Null = tidak expired
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
