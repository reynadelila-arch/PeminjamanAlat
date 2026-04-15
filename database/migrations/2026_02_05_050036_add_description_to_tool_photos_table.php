<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tool_photos', function (Blueprint $table) {
            $table->text('description')->nullable()->after('photo');
        });
    }

    public function down()
    {
        Schema::table('tool_photos', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
