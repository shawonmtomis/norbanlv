<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Daily KM Run Summary Table
 * For tracking daily vehicle usage
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_km_runs', function (Blueprint $table) {
            $table->id();
            $table->date('run_date');
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->decimal('start_km', 10, 2);
            $table->decimal('end_km', 10, 2);
            $table->decimal('daily_km', 10, 2);
            $table->integer('trip_count')->default(0);
            $table->decimal('fuel_consumed', 8, 2)->default(0);
            $table->decimal('fuel_cost', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->unique(['run_date', 'vehicle_id']);
            $table->index(['vehicle_id', 'run_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_km_runs');
    }
};