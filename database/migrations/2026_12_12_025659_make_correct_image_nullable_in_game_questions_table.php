<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_questions', function (Blueprint $table) {
            $table->string('correct_image')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Keep correct_image nullable to preserve existing records.
    }
};
