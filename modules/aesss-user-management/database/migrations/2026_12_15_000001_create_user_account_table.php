<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | ERD entity: USER_ACCOUNT  (uacID, ucaEmail, ucaPassword)
 | Extra columns from the Data Dictionary: username, status, created date.
 | remember_token is needed by Laravel for the "Remember me" tick box.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_account', function (Blueprint $table) {
            $table->increments('uacID');
            $table->string('ucaUsername', 50)->nullable()->unique();
            $table->string('ucaEmail', 150)->unique();
            $table->string('ucaPassword');
            $table->string('ucaStatus', 20)->default('Active');   // Active / Inactive
            $table->dateTime('ucaCreatedAt')->nullable();
            $table->rememberToken();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_account');
    }
};
