<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | ERD entity: CHILD (cID, cName, cDateOfBirth, cGender, cProfilePicture)
 | Relationship: PARENT "Manage" CHILD  (1..1 to 0..*)  ->  pID foreign key.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child', function (Blueprint $table) {
            $table->increments('cID');
            $table->unsignedInteger('pID');
            $table->string('cName', 100);
            $table->date('cDateOfBirth');
            $table->string('cGender', 10);
            $table->string('cProfilePicture')->nullable();

            $table->foreign('pID')->references('pID')->on('parent')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child');
    }
};
