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
        Schema::create('patient_appointments', function (Blueprint $table) {
            $table->id();

            // Auto-generated after insert, e.g. APT-000001
            $table->string('appointment_no', 20)->nullable()->unique();

            $table->foreignId('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->restrictOnDelete();

            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->enum('status', ['Scheduled', 'Confirmed', 'Checked-in', 'Completed', 'Cancelled', 'No-show'])
                ->default('Scheduled');

            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->string('cancellation_reason')->nullable();

            $table->foreignId('booked_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Double booking is prevented in code (cancelled slots must be reusable),
            // these indexes keep the slot lookups fast.
            $table->index(['doctor_id', 'appointment_date', 'start_time']);
            $table->index(['patient_id', 'appointment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_appointments');
    }
};
