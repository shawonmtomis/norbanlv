<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vehicle Management: Rate Cards table
 *
 * Configurable rate setup for KM, time, OT and weekend charges.
 * Can be applied globally, per vehicle, customer or project.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rate_cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('applies_to', ['global', 'vehicle', 'customer', 'project']);
            $table->foreignId('applicable_id')->nullable()->index();
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->decimal('rate_per_km', 8, 2)->default(0);
            $table->decimal('rate_per_minute', 8, 2)->default(0);
            $table->integer('ot_threshold_minutes')->default(600); // 10 hours
            $table->enum('weekend_rule_type', ['multiplier', 'fixed_rate', 'fixed_extra'])->default('multiplier');
            $table->decimal('weekend_multiplier', 5, 2)->default(1.5);
            $table->decimal('weekend_fixed_rate', 8, 2)->nullable();
            $table->decimal('weekend_fixed_extra', 8, 2)->nullable();
            $table->json('holiday_rules')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rate_cards');
    }
};