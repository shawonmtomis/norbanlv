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
        Schema::table('btb_lcs', function (Blueprint $table) {
            // Make quantity fields nullable instead of having default values
            $table->decimal('btb_lc_qty_kgs', 15, 3)->nullable()->default(null)->change();
            $table->decimal('btb_lc_value', 15, 2)->nullable()->default(null)->change();
            $table->decimal('rmg_qty', 15, 3)->nullable()->default(null)->change();
            $table->decimal('yarn_qty_in_ud', 15, 3)->nullable()->default(null)->change();
            $table->decimal('rmg_qty_in_ud', 15, 3)->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('btb_lcs', function (Blueprint $table) {
            // Revert back to default values
            $table->decimal('btb_lc_qty_kgs', 15, 3)->default(0.000)->change();
            $table->decimal('btb_lc_value', 15, 2)->default(0.00)->change();
            $table->decimal('rmg_qty', 15, 3)->default(0.000)->change();
            $table->decimal('yarn_qty_in_ud', 15, 3)->default(0.000)->change();
            $table->decimal('rmg_qty_in_ud', 15, 3)->default(0.000)->change();
        });
    }
};
