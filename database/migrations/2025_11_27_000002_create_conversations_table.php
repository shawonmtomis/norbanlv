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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            // conversation type: 'direct' or 'group'
            $table->string('type');
            // title for group/public conversations
            $table->string('title')->nullable();
            // conversation avatar/photo path
            $table->string('photo_path')->nullable();
            // description/notes for group conversations
            $table->text('description')->nullable();
            // flag to mark group as public (any authenticated user may join)
            $table->boolean('is_public')->default(false);
            // the creator of the conversation (not necessarily the owner; can be null for system generated)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
