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
        Schema::table('export_bills', function (Blueprint $table) {
            $table->foreignId('export_lc_id')->nullable()->after('file_id')->constrained('export_lcs')->onDelete('set null');
            $table->index(['file_id', 'export_lc_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('export_bills', function (Blueprint $table) {
            $table->dropForeign(['export_lc_id']);
            $table->dropIndex(['file_id', 'export_lc_id']);
            $table->dropColumn('export_lc_id');
        });
    }
};
