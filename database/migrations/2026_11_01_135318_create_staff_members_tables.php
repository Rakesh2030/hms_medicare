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
        Schema::create('staff_members_tables', function (Blueprint $table) {
            $table->id();

            // Optional login account (its Spatie role follows staff_role)
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();

            // Auto-generated after insert, e.g. EMP-00001
            $table->string('employee_code', 20)->nullable()->unique();

            // Receptionist, Nurse, Lab Technician, Pharmacist, Accountant
            $table->string('staff_role', 50);

            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();

            // Personal
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->date('date_of_birth')->nullable();
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('photo')->nullable();
            $table->text('address')->nullable();

            // Job
            $table->string('designation')->nullable();
            $table->string('qualification')->nullable();
            $table->enum('shift', ['General', 'Morning', 'Evening', 'Night'])->default('General');
            $table->date('joining_date')->nullable();

            // Emergency contact
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();

            $table->enum('status', ['Active', 'Inactive'])->default('Active');

            $table->timestamps();
            $table->softDeletes();

            $table->index('staff_role');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_members');
    }
};
