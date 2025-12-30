<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle Management: Fuel Logs table
 *
 * Records fuel purchases and consumption for vehicles.
 * Helps track fuel efficiency and costs.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_logs', function (Blueprint $table) {
            $table->id();
            $table->date('fuel_date');
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->enum('fuel_type', ['petrol', 'diesel', 'cng', 'electric']);
            $table->decimal('quantity', 8, 2); // Liters or kWh
            $table->decimal('rate_per_unit', 8, 2); // Per liter or kWh
            $table->decimal('total_amount', 10, 2);
            $table->decimal('odometer_reading', 10, 2)->nullable();
            $table->string('fuel_station')->nullable();
            $table->string('attendant')->nullable();
            $table->text('remarks')->nullable();
            
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['vehicle_id', 'fuel_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuel_logs');
    }
};