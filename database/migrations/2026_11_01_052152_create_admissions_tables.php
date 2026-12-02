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
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();

            // Auto-generated after insert, e.g. ADM-000001
            $table->string('admission_no', 20)->nullable()->unique();

            $table->foreignId('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->restrictOnDelete(); // attending doctor
            $table->foreignId('appointment_id')->nullable()->constrained('patient_appointments')->nullOnDelete();

            $table->dateTime('admitted_at');
            $table->text('admission_reason');
            $table->text('diagnosis_on_admission')->nullable();

            $table->enum('status', ['Admitted', 'Discharged'])->default('Admitted');

            // Discharge
            $table->dateTime('discharged_at')->nullable();
            $table->string('discharge_type', 50)->nullable();
            $table->text('discharge_diagnosis')->nullable();
            $table->text('discharge_summary')->nullable();
            $table->text('follow_up_advice')->nullable();

            $table->foreignId('admitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('discharged_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'admitted_at']);
        });

        // Bed history: one row per bed the patient stayed in.
        // The row with to_at = NULL is the current bed.
        Schema::create('admission_beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->constrained('admissions')->cascadeOnDelete();
            $table->foreignId('bed_id')->constrained('beds')->restrictOnDelete();
            $table->dateTime('from_at');
            $table->dateTime('to_at')->nullable();
            $table->decimal('daily_charge', 10, 2)->default(0); // snapshot of the room type charge
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index(['bed_id', 'to_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_beds');
        Schema::dropIfExists('admissions');
    }
};
