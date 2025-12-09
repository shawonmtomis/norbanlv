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
        Schema::table('audit_items', function (Blueprint $table) {
            // Make condition nullable and add more fields
            $table->enum('condition', ['new', 'good', 'fair', 'poor', 'missing'])->nullable()->change();
            $table->string('current_location')->nullable()->after('found_location_text');
            $table->text('notes')->nullable()->after('note');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audit_items', function (Blueprint $table) {
            $table->enum('condition', ['new', 'good', 'fair', 'poor', 'missing'])->default('good')->change();
            $table->dropColumn(['current_location', 'notes']);
        });
    }
};
