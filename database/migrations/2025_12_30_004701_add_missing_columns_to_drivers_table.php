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
        Schema::table('drivers', function (Blueprint $table) {
            $table->string('driver_id')->nullable()->after('id');
            $table->string('photo')->nullable()->after('name');
            $table->integer('years_of_experience')->nullable()->after('license_type');
            
            // Add index for driver_id for faster lookups
            $table->index('driver_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropIndex(['driver_id']);
            $table->dropColumn(['driver_id', 'photo', 'years_of_experience']);
        });
    }
};
