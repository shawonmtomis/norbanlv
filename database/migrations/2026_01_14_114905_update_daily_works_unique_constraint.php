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
        Schema::table('daily_works', function (Blueprint $table) {
            // Drop the existing problematic unique constraint
            $table->dropUnique(['task_id', 'user_id', 'work_date']);
            
            // Allow only one daily work entry per user per order per day
            // This allows multiple tasks under the same order or general work without task
            $table->unique(['user_id', 'order_id', 'work_date'], 'daily_works_user_order_date_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_works', function (Blueprint $table) {
            // Restore the original unique constraint
            $table->dropUnique('daily_works_user_order_date_unique');
            $table->unique(['task_id', 'user_id', 'work_date']);
        });
    }
};
