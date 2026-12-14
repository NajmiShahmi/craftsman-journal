<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('game_results', 'total_stars')) {
            Schema::table('game_results', function (Blueprint $table) {
                $table->integer('total_stars')->default(0);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('game_results', 'total_stars')) {
            Schema::table('game_results', function (Blueprint $table) {
                $table->dropColumn('total_stars');
            });
        }
    }
};
