<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the requests table.
 *
 * Asset request workflow: employees can request assets, managers and asset
 * managers can approve or reject. The items_count and qty_total fields
 * store aggregates to simplify reporting.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_no')->unique();
            $table->foreignId('requester_id')->constrained('users');
            $table->foreignId('requested_for_id')->nullable()->constrained('users');
            $table->foreignId('department_id')->nullable()->constrained('system_departments');
            $table->enum('priority', ['low', 'normal', 'high'])->default('normal');
            $table->date('needed_by')->nullable();
            $table->enum('status', [
                'draft',
                'submitted',
                'manager_approved',
                'manager_rejected',
                'assetmgr_approved',
                'assetmgr_rejected',
                'fulfillment_in_progress',
                'fulfilled',
                'cancelled'
            ])->default('draft');
            $table->unsignedInteger('items_count')->default(0);
            $table->unsignedInteger('qty_total')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};