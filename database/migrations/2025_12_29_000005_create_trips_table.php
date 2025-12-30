<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle Management: Trips table
 *
 * Records vehicle trips with start/end times, KM readings,
 * and calculated billing information.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('trip_no')->unique();
            $table->date('trip_date');
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->foreignId('driver_id')->nullable()->constrained('drivers');
            $table->foreignId('customer_id')->nullable()->constrained('vehicle_customers');
            $table->foreignId('rate_card_id')->nullable()->constrained('rate_cards');
            
            // Trip timing
            $table->datetime('start_time');
            $table->datetime('end_time')->nullable();
            $table->integer('total_minutes')->nullable();
            $table->integer('ot_minutes')->default(0);
            
            // KM readings
            $table->decimal('start_km', 10, 2);
            $table->decimal('end_km', 10, 2)->nullable();
            $table->decimal('total_km', 10, 2)->nullable();
            
            // Billing calculation
            $table->decimal('km_charge', 10, 2)->default(0);
            $table->decimal('ot_charge', 10, 2)->default(0);
            $table->decimal('weekend_adjustment', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            
            $table->string('purpose')->nullable();
            $table->text('destination')->nullable();
            $table->enum('status', ['ongoing', 'completed', 'cancelled'])->default('ongoing');
            $table->boolean('is_weekend')->default(false);
            $table->boolean('is_holiday')->default(false);
            $table->json('route_details')->nullable();
            $table->text('remarks')->nullable();
            
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            
            $table->index(['vehicle_id', 'trip_date']);
            $table->index(['customer_id', 'trip_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};