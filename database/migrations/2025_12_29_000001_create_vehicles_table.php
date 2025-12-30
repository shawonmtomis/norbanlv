<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle Management: Vehicles table
 *
 * Stores vehicle master data with registration details,
 * fuel type, and current meter reading for tracking.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('registration_no')->unique();
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->year('manufacturing_year')->nullable();
            $table->enum('fuel_type', ['petrol', 'diesel', 'cng', 'electric', 'hybrid']);
            $table->enum('vehicle_type', ['car', 'van', 'truck', 'motorcycle', 'bus']);
            $table->enum('status', ['active', 'maintenance', 'inactive', 'sold'])->default('active');
            $table->decimal('current_meter_reading', 10, 2)->default(0);
            $table->decimal('last_service_km', 10, 2)->nullable();
            $table->date('registration_date')->nullable();
            $table->date('insurance_expiry')->nullable();
            $table->date('tax_token_expiry')->nullable();
            $table->json('documents')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};