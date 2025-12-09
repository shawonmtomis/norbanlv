<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the depreciation_schedules table.
 *
 * Stores the periodic depreciation for each asset. The period_month is a
 * string in the form YYYY-MM. The monthly_dep, acc_dep and nbv fields
 * represent the current period depreciation, accumulated depreciation and
 * net book value respectively.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('depreciation_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets');
            $table->string('period_month');
            $table->decimal('monthly_dep', 12, 2);
            $table->decimal('acc_dep', 12, 2);
            $table->decimal('nbv', 12, 2);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('depreciation_schedules');
    }
};