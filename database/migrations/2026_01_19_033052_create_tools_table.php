<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tools', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained();
    $table->string('name');
    $table->string('code')->unique();
    $table->enum('condition',['baik','rusak_ringan','rusak']);
    $table->enum('status',['available','borrowed','late','maintenance']);
    $table->integer('stock_available')->default(1);
    $table->integer('stock_total')->default(1);
    $table->decimal('rental_price',10,2)->default(0);
    $table->text('description')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};
