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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_code')->unique();
            $table->string('name');
            $table->enum('supplier_type', ['Knit', 'Woven', 'Accessories'])->index();
            $table->string('category')->nullable();
            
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
            
            // Business Information
            $table->string('tax_number')->nullable();
            $table->string('vat_number')->nullable();
            $table->string('trade_license')->nullable();
            $table->text('bank_details')->nullable();
            
            // Rating and Performance
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->integer('total_orders')->default(0);
            $table->decimal('total_value', 15, 2)->default(0.00);
            $table->decimal('average_lead_time', 8, 2)->default(0.00); // in days
            
            // Files
            $table->string('logo')->nullable();
            $table->json('documents')->nullable(); // Store multiple document paths
            
            // Status and Notes
            $table->enum('status', ['active', 'inactive', 'pending', 'blacklisted'])->default('active')->index();
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable(); // For internal team use only
            
            // Timestamps and Soft Deletes
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['supplier_type', 'status']);
            $table->index(['status', 'rating']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
