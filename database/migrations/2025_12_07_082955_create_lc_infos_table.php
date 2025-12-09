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
        Schema::create('lc_infos', function (Blueprint $table) {
            $table->id();
            $table->string('file_no')->unique();
            
            // Foreign Keys
            $table->foreignId('factory_id')->nullable()->constrained('system_factories');
            $table->foreignId('buyer_id')->nullable()->constrained('buyers');
            $table->foreignId('item_id')->nullable()->constrained('items');
            $table->foreignId('bank_id')->nullable()->constrained('banks');
            
            // UD Information
            $table->string('ud_no')->nullable();
            $table->date('ud_date')->nullable();
            
            // Job Information
            $table->string('job_no')->nullable();
            
            // Shipment Dates
            $table->date('shipment_start_date')->nullable();
            $table->date('shipment_end_date')->nullable();
            
            // Export LC Information (can be moved to export_lcs table, kept here for quick access)
            $table->string('export_lc_no')->nullable();
            $table->date('export_lc_date')->nullable();
            
            // Order Information
            $table->integer('order_qty')->default(0);
            $table->decimal('order_value', 15, 2)->default(0.00);
            $table->decimal('yarn_required', 15, 3)->default(0.000);
            
            // Status
            $table->enum('status', [
                'created',
                'export_lc_opened',
                'btb_lc_opened',
                'yarn_received',
                'export_bills_added',
                'realization_completed',
                'closed'
            ])->default('created')->index();
            
            // Notes
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable();
            
            // Audit Fields
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['file_no', 'status']);
            $table->index(['buyer_id', 'status']);
            $table->index(['bank_id', 'status']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lc_infos');
    }
};
