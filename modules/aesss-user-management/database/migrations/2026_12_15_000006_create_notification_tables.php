<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | ERD entity: NOTIFICATION (nID, nType, nChannel, nMessage, nCreatedDateTime, nStatus)
 | Relationship: USER_ACCOUNT "Receives" NOTIFICATION (1..1 to 0..*) -> uacID.
 | nActionLink comes from the Data Dictionary (link to the related page).
 |
 | Data Dictionary entity: NotificationPreference
 | (PreferenceID, NotificationType, IsEnabled, ReminderFrequency) + uacID.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification', function (Blueprint $table) {
            $table->increments('nID');
            $table->unsignedInteger('uacID');
            $table->string('nType', 30);          // screening_reminder, report_ready, game_activity, system
            $table->string('nChannel', 20)->default('In-app');   // In-app / Email
            $table->text('nMessage');
            $table->string('nActionLink')->nullable();
            $table->dateTime('nCreatedDateTime');
            $table->string('nStatus', 10)->default('Unread');    // Unread / Read

            $table->foreign('uacID')->references('uacID')->on('user_account')->onDelete('cascade');
        });

        Schema::create('notification_preference', function (Blueprint $table) {
            $table->increments('npID');
            $table->unsignedInteger('uacID');
            $table->string('npType', 30);
            $table->boolean('npIsEnabled')->default(true);
            $table->string('npReminderFrequency', 20)->default('Immediately'); // Immediately / Daily / Weekly

            $table->foreign('uacID')->references('uacID')->on('user_account')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preference');
        Schema::dropIfExists('notification');
    }
};
