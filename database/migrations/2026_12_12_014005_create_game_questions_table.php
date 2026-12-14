<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('game_questions')) {
            Schema::create('game_questions', function (Blueprint $table) {
                $table->id();
                $table->string('question_text');
                $table->string('option_one');
                $table->string('option_two');
                $table->string('image_one');
                $table->string('image_two');
                $table->string('correct_answer');
                $table->string('correct_image')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Preserve the existing game_questions table.
    }
};
