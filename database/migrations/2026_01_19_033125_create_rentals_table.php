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
       Schema::create('rentals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained();
    $table->foreignId('tool_id')->constrained();
    $table->integer('quantity'); 
    $table->enum('rent_type',['gratis','sewa']);
    $table->date('start_date');
    $table->date('end_date');
    $table->date('return_date')->nullable();
    $table->text('reason');
    $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->enum('status', ['pending', 'active', 'returned', 'late', 'waiting_photo_approval', 'waiting_return_approval','cancelled'])->default('pending');
    $table->decimal('total_cost',10,2)->default(0);
    $table->decimal('fine',10,2)->default(0);
    $table->foreignId('approved_by')->nullable()->constrained('users');
    $table->timestamps();

    $table->string('identity_file');
    $table->string('self_photo');
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
