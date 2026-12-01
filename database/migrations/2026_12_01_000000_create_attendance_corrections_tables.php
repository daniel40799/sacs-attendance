<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adviser corrections to RFID attendance (Trello #46).
 *
 * RFID taps in `attendances` are never changed. A correction overrides one
 * learner's status for one school day; every change is kept in the log.
 * Written by sacs-admin (adviser attendance page), read by its attendance
 * summaries (Form 2, tardiness summary, School Form 9).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_corrections', function (Blueprint $table) {
            $table->id();
            $table->string('id_number', 50);
            $table->date('date');
            $table->string('status', 16); // PRESENT, TARDY, HALF_DAY, ABSENT
            $table->string('reason', 500);
            $table->unsignedBigInteger('corrected_by_user_id')->nullable();
            $table->string('corrected_by_name')->nullable();
            $table->timestamps();
            $table->unique(['id_number', 'date']);
            $table->index('date');
        });

        Schema::create('attendance_correction_logs', function (Blueprint $table) {
            $table->id();
            $table->string('id_number', 50);
            $table->date('date');
            $table->string('action', 16); // SET, CLEARED
            $table->string('old_status', 16)->nullable();
            $table->string('new_status', 16)->nullable();
            $table->string('reason', 500);
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->string('actor_name')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['id_number', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_correction_logs');
        Schema::dropIfExists('attendance_corrections');
    }
};
