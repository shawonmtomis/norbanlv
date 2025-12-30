<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Weekend and Holiday Configuration Table
 * For managing weekend days and holiday dates
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weekend_holiday_config', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['weekend', 'holiday']);
            $table->string('name'); // e.g., 'Friday', 'Eid-ul-Fitr'
            $table->date('date')->nullable(); // for holidays
            $table->tinyInteger('day_of_week')->nullable(); // 0=Sunday, 1=Monday, etc for weekends
            $table->decimal('multiplier', 5, 2)->default(1.5); // e.g., 1.5x for weekends
            $table->decimal('extra_rate', 10, 2)->default(0); // fixed extra amount
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['type', 'is_active']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekend_holiday_config');
    }
};