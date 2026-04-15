<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("
            ALTER TABLE rentals 
            MODIFY status ENUM(
                'active',
                'waiting_return_approval',
                'returned',
                'late'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE rentals 
            MODIFY status ENUM(
                'active',
                'returned',
                'late'
            ) NOT NULL
        ");
    }
};
