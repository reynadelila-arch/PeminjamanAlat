<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('voucher_codes', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->boolean('is_active')->default(true);
        $table->date('expired_at')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('voucher_codes');
}};
