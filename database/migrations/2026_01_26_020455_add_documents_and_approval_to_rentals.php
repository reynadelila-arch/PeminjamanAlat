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
    Schema::table('rentals', function (Blueprint $table) {

        if (!Schema::hasColumn('rentals', 'identity_file')) {
            $table->string('identity_file')->nullable();
        }

        if (!Schema::hasColumn('rentals', 'self_photo')) {
            $table->string('self_photo')->nullable();
        }


        if (!Schema::hasColumn('rentals', 'approval_status')) {
            $table->enum('approval_status', ['pending','approved','rejected'])
                  ->default('pending');
        }

        if (!Schema::hasColumn('rentals', 'approved_by')) {
            $table->foreignId('approved_by')
                  ->nullable()
                  ->constrained('users');
        }

    });
}
};