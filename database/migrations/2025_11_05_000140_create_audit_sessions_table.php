<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the audit_sessions table.
 *
 * Records audit sessions which group together multiple audit items. The scope
 * column is JSON to allow flexible scoping (e.g. by department, factory, type).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('scope')->nullable();
            $table->date('scheduled_for')->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
            $table->date('started_at')->nullable();
            $table->date('ended_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('audit_sessions');
    }
};