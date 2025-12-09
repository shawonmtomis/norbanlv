<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create the maintenance_tickets table.
 *
 * Tracks maintenance activities (service, repair, inspection) for assets. Cost
 * fields are numeric with two decimal places. Attachments column can store
 * file references (e.g. invoices or reports) as JSON. The status field
 * indicates whether the ticket is open or closed.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets');
            $table->enum('type', ['service', 'repair', 'inspection']);
            $table->foreignId('vendor_id')->nullable()->constrained('vendors');
            $table->date('opened_at');
            $table->date('closed_at')->nullable();
            $table->text('description')->nullable();
            $table->decimal('estimated_cost', 12, 2)->nullable();
            $table->decimal('final_cost', 12, 2)->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->json('attachments')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('maintenance_tickets');
    }
};