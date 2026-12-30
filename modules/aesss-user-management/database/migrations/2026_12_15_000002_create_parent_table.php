<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | ERD entity: PARENT (pID, pName, pPhoneNumber, pAddress)
 | PARENT is a sub-type of USER_ACCOUNT, so it keeps uacID as a foreign key.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent', function (Blueprint $table) {
            $table->increments('pID');
            $table->unsignedInteger('uacID')->unique();
            $table->string('pName', 100);
            $table->string('pPhoneNumber', 20);
            $table->string('pAddress', 255)->nullable();

            $table->foreign('uacID')->references('uacID')->on('user_account')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent');
    }
};
