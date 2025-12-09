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
        Schema::create('banks', function (Blueprint $table) {
            $table->id();
            $table->string('bank_code')->unique();
            $table->string('name');
            $table->enum('bank_type', ['Commercial', 'Islamic', 'Government', 'Private', 'Foreign', 'Development'])->index();
            $table->string('swift_code')->nullable()->unique();
            $table->string('branch_name')->nullable();
            $table->string('branch_code')->nullable();
            
            // Contact Information
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            
            // Address Information
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->default('Bangladesh');
            $table->string('postal_code')->nullable();
            
            // Banking Information
            $table->json('account_types')->nullable(); // ['savings', 'current', 'fixed_deposit', etc.]
            $table->string('routing_number')->nullable();
            $table->text('bank_details')->nullable();
            
            // Performance Metrics
            $table->integer('total_accounts')->default(0);
            $table->decimal('total_balance', 15, 2)->default(0.00);
            $table->decimal('average_transaction_value', 15, 2)->default(0.00);
            
            // Files
            $table->string('logo')->nullable();
            $table->json('documents')->nullable(); // Store multiple document paths
            
            // Status and Notes
            $table->enum('status', ['active', 'inactive', 'suspended', 'closed'])->default('active')->index();
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable(); // For internal team use only
            
            // Timestamps and Soft Deletes
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['bank_type', 'status']);
            $table->index(['status', 'country']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banks');
    }
};
