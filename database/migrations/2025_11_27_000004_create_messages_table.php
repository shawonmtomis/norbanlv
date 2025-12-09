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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // message body for text messages; may be null for attachments only
            $table->text('body')->nullable();
            // message type: text, image, file, voice, system
            $table->string('type')->default('text');
            // for reply/threaded messages
            $table->foreignId('parent_id')->nullable()->constrained('messages')->nullOnDelete();
            // for forwarded messages
            $table->foreignId('forwarded_from_id')->nullable()->constrained('messages')->nullOnDelete();
            // mark message as edited (timestamp when edited)
            $table->timestamp('edited_at')->nullable();
            // mark when deleted for everyone
            $table->timestamp('deleted_for_all_at')->nullable();
            $table->timestamps();
            // indexes to improve queries on conversation and sorting
            $table->index(['conversation_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
