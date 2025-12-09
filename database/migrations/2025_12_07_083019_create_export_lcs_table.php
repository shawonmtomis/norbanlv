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
        Schema::create('export_lcs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_id')->unique()->constrained('lc_infos')->onDelete('cascade');
            
            // Export LC Information
            $table->string('export_lc_no');
            $table->date('export_lc_date');
            
            // Order Information
            $table->integer('order_qty')->default(0);
            $table->decimal('order_value', 15, 2)->default(0.00);
            
            // Yarn Calculation
            $table->decimal('per_pcs_yarn', 10, 3)->nullable(); // Yarn per piece for auto-calculation
            $table->decimal('yarn_required', 15, 3)->default(0.000); // Auto-calculated or manual override
            
            $table->timestamps();
            
            // Indexes
            $table->index('export_lc_no');
            $table->index('export_lc_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('export_lcs');
    }
};
