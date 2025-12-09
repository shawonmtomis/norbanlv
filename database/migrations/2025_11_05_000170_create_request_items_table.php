<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the request_items table.
 *
 * Each record represents a line item within a request. The asset_type_id is
 * optional if you want to reference a catalogue SKU instead; supply one or
 * the other. Justification can be specified per line item.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('requests')->onDelete('cascade');
            $table->foreignId('asset_type_id')->nullable()->constrained('asset_types');
            $table->string('catalog_sku')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->text('justification')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('request_items');
    }
};