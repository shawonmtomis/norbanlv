<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the assets table.
 *
 * An asset represents a physical or digital item owned by the organisation.
 * This table includes references to status, type, vendor, department and
 * factory as well as financial and warranty information. Depreciation
 * configuration and current holder fields support lifecycle tracking.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_tag')->unique();
            $table->string('name');
            $table->string('model')->nullable();
            $table->string('serial')->nullable()->index();
            // Status and classification
            $table->foreignId('asset_status_id')->constrained('asset_statuses');
            $table->foreignId('asset_type_id')->nullable()->constrained('asset_types');
            $table->foreignId('vendor_id')->nullable()->constrained('vendors');
            // Ownership / placement
            $table->foreignId('department_id')->nullable()->constrained('system_departments');
            $table->foreignId('factory_id')->nullable()->constrained('system_factories');
            $table->string('location_text')->nullable();
            // Financial information
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_cost', 12, 2)->nullable();
            // Warranty information
            $table->integer('warranty_months')->nullable();
            $table->date('warranty_end')->nullable();
            // Depreciation configuration
            $table->string('depreciation_method')->nullable();
            $table->integer('useful_life_months')->nullable();
            $table->decimal('residual_value', 12, 2)->nullable();
            // Misc
            $table->json('meta')->nullable();
            // Current holder (polymorphic) – tracks the assignee currently in possession
            $table->string('current_holder_type')->nullable();
            $table->unsignedBigInteger('current_holder_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
