<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle Management: Invoice Items table
 *
 * Links trips to specific invoices. Allows multiple trips
 * to be included in a single invoice.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('vehicle_invoices')->onDelete('cascade');
            $table->foreignId('trip_id')->constrained('trips');
            $table->decimal('km_charge', 10, 2)->default(0);
            $table->decimal('ot_charge', 10, 2)->default(0);
            $table->decimal('weekend_adjustment', 10, 2)->default(0);
            $table->decimal('line_total', 10, 2)->default(0);
            $table->timestamps();
            
            $table->unique(['invoice_id', 'trip_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_invoice_items');
    }
};