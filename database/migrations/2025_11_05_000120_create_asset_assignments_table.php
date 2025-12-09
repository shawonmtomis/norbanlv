<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the asset_assignments table.
 *
 * Records the assignment history of assets to users or departments. Uses
 * polymorphic fields `assignee_type` and `assignee_id` to allow both
 * `Users\User` and `Users\Department` as assignees. The status field tracks
 * whether the assignment is active, returned or overdue.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets');
            $table->string('assignee_type');
            $table->unsignedBigInteger('assignee_id');
            $table->date('assigned_at');
            $table->date('expected_return_at')->nullable();
            $table->date('returned_at')->nullable();
            $table->enum('condition_out', ['new', 'good', 'fair', 'poor'])->nullable();
            $table->enum('condition_in', ['new', 'good', 'fair', 'poor'])->nullable();
            $table->text('remarks')->nullable();
            $table->enum('status', ['active', 'returned', 'overdue'])->default('active');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};