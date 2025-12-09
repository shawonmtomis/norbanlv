<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the asset_types table.
 *
 * Asset types categorise assets (e.g. Laptop, Monitor). Each type may have
 * default depreciation and warranty policies attached via the `useful_life_months` and
 * `warranty_months` fields. If you do not need depreciation yet you can leave
 * these values null.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('useful_life_months')->nullable();
            $table->unsignedInteger('warranty_months')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('asset_types');
    }
};