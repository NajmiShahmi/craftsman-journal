<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('game_results', 'result_message')) {
            Schema::table('game_results', function (Blueprint $table) {
                $table->string('result_message')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('game_results', 'result_message')) {
            Schema::table('game_results', function (Blueprint $table) {
                $table->dropColumn('result_message');
            });
        }
    }
};
