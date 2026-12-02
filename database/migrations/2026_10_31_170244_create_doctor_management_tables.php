<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });

        Schema::create('specializations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id();

            // Optional login account (role: Doctor)
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();

            // Auto-generated after insert, e.g. DOC-00001
            $table->string('doctor_code', 20)->nullable()->unique();

            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();

            // Personal
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->date('date_of_birth')->nullable();
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('photo')->nullable();

            // Professional
            $table->string('qualification')->nullable();
            $table->string('medical_registration_number', 100)->nullable()->unique();
            $table->unsignedTinyInteger('experience_years')->nullable()->default(0);
            $table->decimal('consultation_fee', 10, 2)->nullable()->default(0);
            $table->date('joining_date')->nullable();
            $table->text('bio')->nullable();

            $table->enum('status', ['Active', 'Inactive'])->default('Active');

            $table->timestamps();
            $table->softDeletes();
        });

        // A doctor can have many specializations
        Schema::create('doctor_specialization', function (Blueprint $table) {
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('specialization_id')->constrained('specializations')->cascadeOnDelete();
            $table->primary(['doctor_id', 'specialization_id']);
        });

        // Weekly recurring availability (a doctor can have several slots per day)
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->enum('day_of_week', ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']);
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('slot_duration')->default(15); // minutes per appointment
            $table->unsignedSmallInteger('max_patients')->nullable();
            $table->timestamps();

            $table->index(['doctor_id', 'day_of_week']);
        });

        // Time off / unavailable dates
        Schema::create('doctor_leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->date('date_from');
            $table->date('date_to');
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->index(['doctor_id', 'date_from', 'date_to']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_leaves');
        Schema::dropIfExists('doctor_schedules');
        Schema::dropIfExists('doctor_specialization');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('specializations');
        Schema::dropIfExists('departments');
    }
};
