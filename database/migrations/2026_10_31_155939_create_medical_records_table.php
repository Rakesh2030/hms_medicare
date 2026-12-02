<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')->constrained('patients')->restrictOnDelete();

            // Visit
            $table->date('visit_date');
            $table->enum('visit_type', ['OPD', 'IPD', 'Emergency', 'Follow-up'])->default('OPD');

            // Clinical details
            $table->text('chief_complaint');
            $table->text('symptoms')->nullable();
            $table->text('diagnosis');
            $table->text('treatment')->nullable();
            $table->text('prescription')->nullable();
            $table->text('lab_tests')->nullable();

            // Vitals
            $table->string('blood_pressure', 20)->nullable();   // 120/80
            $table->unsignedSmallInteger('pulse_rate')->nullable(); // bpm
            $table->decimal('temperature', 4, 1)->nullable();   // °F
            $table->decimal('weight', 5, 2)->nullable();        // kg

            $table->date('follow_up_date')->nullable();
            $table->text('notes')->nullable();

            // Who wrote this record (doctor_id will be linked in Doctor Management)
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'visit_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
