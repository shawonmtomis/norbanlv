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
        Schema::create('btb_lcs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_id')->constrained('lc_infos')->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers');
            
            // BTB LC Information
            $table->string('btb_lc_no');
            $table->date('btb_lc_date');
            
            // Accessories Information
            $table->string('accessories_item')->nullable();
            
            // Quantity and Value
            $table->decimal('btb_lc_qty_kgs', 15, 3)->default(0.000);
            $table->decimal('btb_lc_value', 15, 2)->default(0.00);
            
            // RMG Information
            $table->decimal('rmg_qty', 15, 3)->default(0.000);
            $table->string('ud_amd_no')->nullable();
            $table->decimal('yarn_qty_in_ud', 15, 3)->default(0.000);
            $table->decimal('rmg_qty_in_ud', 15, 3)->default(0.000);
            
            // Status
            $table->enum('status', ['open', 'partial', 'closed'])->default('open')->index();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['file_id', 'status']);
            $table->index('btb_lc_no');
            $table->index('btb_lc_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('btb_lcs');
    }
};
