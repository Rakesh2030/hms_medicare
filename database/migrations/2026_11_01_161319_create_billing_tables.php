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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Auto-generated after insert, e.g. INV-000001
            $table->string('invoice_no', 20)->nullable()->unique();

            $table->foreignId('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('patient_appointments')->nullOnDelete();
            $table->foreignId('admission_id')->nullable()->constrained('admissions')->nullOnDelete();

            $table->date('invoice_date');

            // Draft (editable) -> Issued (locked) -> Partially Paid -> Paid ; or Cancelled
            $table->enum('status', ['Draft', 'Issued', 'Partially Paid', 'Paid', 'Cancelled'])->default('Draft');
            $table->dateTime('issued_at')->nullable();

            // Totals are always calculated on the server
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_percent', 5, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);

            $table->text('notes')->nullable();

            $table->dateTime('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'invoice_date']);
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('hospital_service_id')->nullable()->constrained('hospital_services')->nullOnDelete();

            // service, consultation, bed, custom (useful for reports later)
            $table->string('item_type', 20)->default('service');

            $table->string('description');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);

            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Receipt number, e.g. RCT-000001
            $table->string('receipt_no', 20)->nullable()->unique();

            $table->foreignId('invoice_id')->constrained('invoices')->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['Cash', 'Card', 'UPI', 'Bank Transfer', 'Cheque', 'Insurance']);
            $table->date('payment_date');
            $table->string('reference_no', 100)->nullable();
            $table->string('notes')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('payment_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
    }
};
