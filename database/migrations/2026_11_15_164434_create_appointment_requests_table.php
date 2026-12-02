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
        Schema::create('appointment_requests', function (Blueprint $table) {
            $table->id();

            // Auto-generated after insert, e.g. REQ-000001
            $table->string('reference_no', 20)->nullable()->unique();

            // Who is asking
            $table->string('name');
            $table->string('email');
            $table->string('phone', 25);
            $table->string('phone_normalized', 20)->index(); // digits only, for matching and tracking
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->date('date_of_birth');
            $table->string('mrn', 20)->nullable(); // if they are an existing patient

            // What they want
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('doctors')->nullOnDelete(); // null = any doctor
            $table->date('preferred_date');
            $table->time('preferred_time')->nullable();
            $table->text('reason')->nullable();

            // Handling
            $table->enum('status', ['Pending', 'Confirmed', 'Rejected'])->default('Pending');
            $table->string('rejection_reason')->nullable();
            $table->foreignId('patient_id')->nullable()->constrained('patients')->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('patient_appointments')->nullOnDelete();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('handled_at')->nullable();

            $table->string('ip_address', 45)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'preferred_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_requests');
    }
};
