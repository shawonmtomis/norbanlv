<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle Management: Maintenance Logs table
 *
 * Records vehicle maintenance activities including
 * services, repairs, and parts replacement.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->date('maintenance_date');
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->enum('maintenance_type', ['service', 'repair', 'parts_replacement', 'inspection']);
            $table->string('description');
            $table->decimal('cost', 10, 2)->default(0);
            $table->decimal('odometer_reading', 10, 2)->nullable();
            $table->string('service_provider')->nullable();
            $table->date('next_service_date')->nullable();
            $table->decimal('next_service_km', 10, 2)->nullable();
            $table->json('parts_used')->nullable();
            $table->text('remarks')->nullable();
            
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['vehicle_id', 'maintenance_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_maintenance_logs');
    }
};