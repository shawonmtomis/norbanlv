<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the request_approvals table.
 *
 * Captures the approval decisions for asset requests. Each request may have
 * multiple approvals (e.g. manager, asset manager). The role field is a
 * string identifying the approver's role.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('requests')->onDelete('cascade');
            $table->string('role');
            $table->foreignId('approver_id')->constrained('users');
            $table->enum('decision', ['approved', 'rejected'])->nullable();
            $table->date('decided_at')->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('request_approvals');
    }
};