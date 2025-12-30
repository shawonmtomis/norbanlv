<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle Management: Payments table
 *
 * Records payments received against vehicle invoices.
 * Supports partial and full payments.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_no')->unique();
            $table->date('payment_date');
            $table->foreignId('invoice_id')->constrained('vehicle_invoices');
            $table->foreignId('customer_id')->constrained('vehicle_customers');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['cash', 'bank_transfer', 'cheque', 'card', 'mobile_banking']);
            $table->string('reference_no')->nullable();
            $table->text('notes')->nullable();
            
            $table->foreignId('received_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['invoice_id', 'payment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_payments');
    }
};