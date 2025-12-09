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
        Schema::table('maintenance_tickets', function (Blueprint $table) {
            // Add started_at field
            $table->date('started_at')->nullable()->after('opened_at');
            
            // Update status enum to include in_progress
            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_tickets', function (Blueprint $table) {
            $table->dropColumn('started_at');
            $table->enum('status', ['open', 'closed'])->default('open')->change();
        });
    }
};
