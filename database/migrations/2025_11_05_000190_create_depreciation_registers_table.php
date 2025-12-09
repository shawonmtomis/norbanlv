<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the depreciation_registers table.
 *
 * Stores depreciation configuration for each asset. The method field can
 * identify the depreciation technique (e.g. straight_line, declining). The
 * cost, useful_life_months and residual_value fields are taken at the time
 * of configuring depreciation for the asset.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('depreciation_registers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets');
            $table->enum('method', ['straight_line', 'declining'])->default('straight_line');
            $table->decimal('cost', 12, 2);
            $table->unsignedInteger('useful_life_months');
            $table->decimal('residual_value', 12, 2)->default(0);
            $table->date('start_date');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('depreciation_registers');
    }
};