<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the audit_items table.
 *
 * Stores the results of auditing individual assets during a session. Each
 * record captures where the asset was found, who holds it at the time of
 * checking, its condition and whether it was missing. The holder snapshot
 * uses polymorphic fields to record either a user or department.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_session_id')->constrained('audit_sessions');
            $table->foreignId('asset_id')->constrained('assets');
            $table->string('found_location_text')->nullable();
            $table->string('holder_snapshot_type')->nullable();
            $table->unsignedBigInteger('holder_snapshot_id')->nullable();
            $table->enum('condition', ['new', 'good', 'fair', 'poor', 'missing'])->default('good');
            $table->date('checked_at')->nullable();
            $table->foreignId('checked_by')->nullable()->constrained('users');
            $table->text('note')->nullable();
            $table->boolean('is_missing')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('audit_items');
    }
};