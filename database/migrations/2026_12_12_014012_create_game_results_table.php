<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('game_results')) {
            Schema::create('game_results', function (Blueprint $table) {
                $table->id();
                $table->integer('total_questions')->default(3);
                $table->integer('correct_answers')->default(0);
                $table->integer('total_stars')->default(0);
                $table->string('result_message')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Preserve the existing game_results table.
    }
};
