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
        Schema::create('lc_yarn_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_id')->constrained('lc_infos')->onDelete('cascade');
            $table->foreignId('btb_lc_id')->nullable()->constrained('btb_lcs')->onDelete('set null');
            
            // Receipt Information
            $table->string('bill_entry_no')->nullable();
            $table->string('btmea_no')->nullable();
            $table->decimal('yarn_received_qty', 15, 3)->default(0.000);
            $table->date('received_date')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['file_id', 'received_date']);
            $table->index('bill_entry_no');
            $table->index('btmea_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lc_yarn_receipts');
    }
};
