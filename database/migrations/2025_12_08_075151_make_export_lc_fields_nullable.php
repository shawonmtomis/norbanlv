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
        Schema::table('export_lcs', function (Blueprint $table) {
            $table->integer('order_qty')->nullable()->change();
            $table->decimal('order_value', 15, 2)->nullable()->change();
            $table->decimal('per_pcs_yarn', 10, 3)->nullable()->change();
            $table->decimal('yarn_required', 15, 3)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('export_lcs', function (Blueprint $table) {
            $table->integer('order_qty')->nullable(false)->change();
            $table->decimal('order_value', 15, 2)->nullable(false)->change();
            $table->decimal('per_pcs_yarn', 10, 3)->nullable(false)->change();
            $table->decimal('yarn_required', 15, 3)->nullable(false)->change();
        });
    }
};
