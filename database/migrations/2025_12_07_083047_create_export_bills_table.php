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
        Schema::create('export_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_id')->constrained('lc_infos')->onDelete('cascade');
            
            // Invoice Information
            $table->string('invoice_no');
            $table->date('invoice_date');
            
            // Export Information
            $table->string('exp_no')->nullable();
            $table->date('exp_date')->nullable();
            
            // Quantity and Weight
            $table->integer('export_qty')->default(0);
            $table->decimal('net_weight', 15, 3)->default(0.000);
            
            // Financial Information
            $table->decimal('invoice_value', 15, 2)->default(0.00);
            $table->decimal('realized_amount', 15, 2)->default(0.00);
            $table->date('realization_date')->nullable();
            $table->decimal('short_realized_amount', 15, 2)->default(0.00);
            
            // Document Numbers
            $table->string('bl_awb')->nullable();
            $table->string('shipping_bill')->nullable();
            $table->string('bank_bill')->nullable();
            $table->string('master_lc_no')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['file_id', 'invoice_date']);
            $table->index('invoice_no');
            $table->index('exp_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('export_bills');
    }
};
