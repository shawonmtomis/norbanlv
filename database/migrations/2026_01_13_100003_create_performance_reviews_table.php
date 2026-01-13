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
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->year('review_year');
            $table->tinyInteger('review_month')->unsigned(); // 1-12
            $table->decimal('total_hours_logged', 10, 2)->default(0.00);
            $table->integer('total_tasks_completed')->default(0);
            $table->integer('total_work_days')->default(0);
            $table->decimal('avg_daily_hours', 8, 2)->default(0.00);
            $table->decimal('supervisor_score', 5, 2)->nullable(); // Manual score out of 100
            $table->text('supervisor_comments')->nullable();
            $table->enum('status', ['draft', 'submitted', 'locked'])->default('draft');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();

            // Constraints
            $table->unique(['user_id', 'review_year', 'review_month']); // One review per user per month
            $table->index(['review_year', 'review_month', 'status']);
            $table->index(['reviewed_by', 'submitted_at']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
    }
};