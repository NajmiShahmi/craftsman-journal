<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | ERD entity: STAFF (sID, sName, sPhoneNumber)
 | (The ERD box shows "cPhoneNumber" – we use sPhoneNumber so the prefix matches the table.)
 | sOrganization comes from the Create Account screen (organization name).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->increments('sID');
            $table->unsignedInteger('uacID')->unique();
            $table->string('sName', 100);
            $table->string('sPhoneNumber', 20)->nullable();
            $table->string('sOrganization', 150)->nullable();

            $table->foreign('uacID')->references('uacID')->on('user_account')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
