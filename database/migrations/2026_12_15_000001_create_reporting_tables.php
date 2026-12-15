<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Module 3: Reporting
 * Tables follow the Phase 2 local EERD:
 *   REPORT (supertype), CHILD_REPORT and USAGE_REPORT (subtypes, disjoint and total, discriminator rpType).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report', function (Blueprint $table) {
            $table->id('rpID');
            $table->foreignId('uID')->constrained('users')->cascadeOnDelete();      // who requested it
            $table->enum('rpType', ['Progress Report', 'Child Screening History', 'System Usage Report']);
            $table->date('rpPeriodStart');
            $table->date('rpPeriodEnd');
            $table->dateTime('rpGeneratedDateTime');
            $table->enum('rpStatus', ['Active', 'Archived'])->default('Active');
        });

        Schema::create('child_report', function (Blueprint $table) {
            $table->unsignedBigInteger('rpID')->primary();
            $table->unsignedBigInteger('cID')->index();
            $table->unsignedInteger('crTotalScreenings')->default(0);
            $table->decimal('crLatestScore', 6, 2)->nullable();
            $table->enum('crLatestRiskLevel', ['Low', 'Medium', 'High'])->nullable();
            $table->unsignedInteger('crTotalGameSessions')->default(0);
            $table->unsignedInteger('crTotalStars')->default(0);

            $table->foreign('rpID')->references('rpID')->on('report')->cascadeOnDelete();
            // cID points to CHILD (Module 1). Add the foreign key when that table is merged.
        });

        Schema::create('usage_report', function (Blueprint $table) {
            $table->unsignedBigInteger('rpID')->primary();
            $table->unsignedInteger('urTotalChildren')->default(0);
            $table->unsignedInteger('urTotalScreenings')->default(0);
            $table->unsignedInteger('urLowRiskCount')->default(0);
            $table->unsignedInteger('urMediumRiskCount')->default(0);
            $table->unsignedInteger('urHighRiskCount')->default(0);
            $table->unsignedInteger('urTotalGameSessions')->default(0);

            $table->foreign('rpID')->references('rpID')->on('report')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usage_report');
        Schema::dropIfExists('child_report');
        Schema::dropIfExists('report');
    }
};
