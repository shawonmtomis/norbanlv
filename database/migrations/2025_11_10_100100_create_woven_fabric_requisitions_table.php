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
        Schema::create('woven_fabric_requisitions', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->foreignId('factory_id')->nullable()->constrained('system_factories')->nullOnDelete();
            $table->foreignId('buyer_id')->nullable()->constrained('buyers')->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
            $table->foreignId('season_id')->nullable()->constrained('seasons')->nullOnDelete();
            $table->foreignId('dept_id')->nullable()->constrained('depts')->nullOnDelete();
            $table->foreignId('item_id')->nullable()->constrained('items')->nullOnDelete();
            $table->foreignId('gsm_id')->nullable()->constrained('gsms')->nullOnDelete();
            
            // Dates
            $table->date('delivery_date')->nullable();
            $table->date('order_booking_date')->nullable();
            $table->date('po_wise_rfi_sd_date')->nullable();
            $table->date('yarn_booking_date')->nullable();
            
            // Style and Order Information
            $table->integer('no_of_style')->nullable();
            $table->string('style')->nullable();
            $table->string('order_type')->nullable();
            $table->string('job_no')->nullable();
            $table->string('contract_number')->nullable();
            $table->string('cad_image')->nullable();
            
            // Item Details
            $table->string('wash')->nullable();
            $table->string('order_color')->nullable();
            $table->string('fabric_type')->nullable();
            $table->string('fabrication')->nullable();
            $table->string('parts')->nullable();
            
            // Yarn Details (keeping same columns for consistency)
            $table->string('yarn_type')->nullable();
            $table->string('yarn_count')->nullable();
            $table->string('composition')->nullable();
            
            // Quantities and Pricing
            $table->integer('order_qty')->default(0);
            $table->decimal('fob_price', 10, 4)->default(0);
            $table->decimal('fob_value', 15, 2)->default(0);
            $table->integer('quantity_pcs')->default(0);
            
            // Calculations (Yds-based for Woven)
            $table->decimal('cutting_percentage', 8, 2)->default(0);
            $table->decimal('qty_with_percentage', 12, 3)->default(0);
            $table->decimal('cad_consumption', 12, 3)->default(0)->comment('CAD/CON in Yds');
            $table->decimal('process_loss_percentage', 8, 2)->default(0);
            $table->decimal('cad_with_process_loss', 12, 3)->default(0)->comment('Yds');
            $table->decimal('feeding_percentage', 8, 2)->default(0);
            $table->decimal('sample_yarn', 12, 3)->default(0)->comment('Sample Fabric in Yds');
            $table->decimal('bulk_yarn', 12, 3)->default(0)->comment('Bulk Fabric in Yds');
            $table->decimal('total_req_yarn', 12, 3)->default(0)->comment('Total Req Fabric in Yds');
            $table->decimal('greige_fabric', 12, 3)->default(0)->comment('Yds');
            $table->decimal('stock_yarn', 12, 3)->default(0)->comment('Stock Fabric in Yds');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Indexes
            $table->index('factory_id');
            $table->index('buyer_id');
            $table->index('brand_id');
            $table->index('style');
            $table->index('contract_number');
            $table->index('delivery_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('woven_fabric_requisitions');
    }
};
