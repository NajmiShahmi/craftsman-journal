<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | Data Dictionary entity: PasswordResetToken
 | (TokenID, Token, ExpiryDate, isUsed, CreatedAt) + uacID of the owner.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_token', function (Blueprint $table) {
            $table->increments('tokenID');
            $table->unsignedInteger('uacID');
            $table->string('token', 100)->unique();
            $table->dateTime('expiryDate');
            $table->boolean('isUsed')->default(false);
            $table->dateTime('createdAt');

            $table->foreign('uacID')->references('uacID')->on('user_account')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_token');
    }
};
