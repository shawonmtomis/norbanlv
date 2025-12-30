<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle Management: Invoices table
 *
 * Groups trips into invoices for billing customers.
 * Multiple trips can be consolidated into one invoice.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->date('invoice_date');
            $table->foreignId('customer_id')->constrained('vehicle_customers');
            $table->date('period_from');
            $table->date('period_to');
            
            // Calculated totals
            $table->decimal('total_km', 10, 2)->default(0);
            $table->integer('total_minutes')->default(0);
            $table->integer('total_ot_minutes')->default(0);
            $table->decimal('km_amount', 10, 2)->default(0);
            $table->decimal('ot_amount', 10, 2)->default(0);
            $table->decimal('weekend_amount', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            
            $table->enum('status', ['draft', 'sent', 'paid', 'overdue', 'cancelled'])->default('draft');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index(['customer_id', 'invoice_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_invoices');
    }
};