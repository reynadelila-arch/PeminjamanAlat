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
       Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->enum('payment_method', ['cash', 'card', 'transfer', 'ewallet', 'qris']);
            $table->string('payment_channel')->nullable(); // contoh: BCA, Mandiri, OVO, DANA, dll
            $table->decimal('amount', 15, 2);
            $table->enum('payment_type',['sewa','denda']);
            $table->enum('status',['paid','unpaid', 'expired','failed'])->default('unpaid');
            $table->date('payment_date')->nullable();
            $table->text('midtrans_qr_string')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('midtrans_order_id')->nullable()->unique();
            $table->string('midtrans_transaction_id')->nullable();
            $table->text('midtrans_snap_token')->nullable();
            $table->text('midtrans_payment_url')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->timestamps();

            $table->index(['rental_id', 'payment_method', 'status']);
            $table->index('midtrans_order_id');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
