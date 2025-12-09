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
        Schema::create('lc_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_id')->constrained('lc_infos')->onDelete('cascade');
            
            // Status Information
            $table->string('status')->nullable(); // Previous status
            $table->string('new_status');
            $table->text('remarks')->nullable();
            
            // Audit
            $table->foreignId('updated_by')->nullable()->constrained('users');
            
            $table->timestamps();
            
            // Indexes
            $table->index(['file_id', 'created_at']);
            $table->index('new_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lc_status_logs');
    }
};
