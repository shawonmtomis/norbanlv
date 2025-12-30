<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add missing columns to vehicles table
 * - current_driver_id: For current driver assignment
 * - driver_id: For primary driver assignment
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            // Add current driver assignment
            $table->unsignedBigInteger('current_driver_id')->nullable()->after('status');
            $table->foreign('current_driver_id')->references('id')->on('drivers')->onDelete('set null');
            
            // Add primary driver assignment
            $table->unsignedBigInteger('driver_id')->nullable()->after('current_driver_id');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('set null');
            
            // Add plate number field if missing
            if (!Schema::hasColumn('vehicles', 'plate_number')) {
                $table->string('plate_number')->unique()->nullable()->after('registration_no');
            }
            
            // Add current_km field for better naming
            $table->decimal('current_km', 10, 2)->default(0)->after('current_meter_reading');
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign(['current_driver_id']);
            $table->dropForeign(['driver_id']);
            $table->dropColumn(['current_driver_id', 'driver_id', 'current_km']);
            
            if (Schema::hasColumn('vehicles', 'plate_number')) {
                $table->dropColumn('plate_number');
            }
        });
    }
};