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
        Schema::create('conversation_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // role within the conversation: owner, admin, member
            $table->string('role')->default('member');
            // timestamp when the conversation was pinned by the user
            $table->timestamp('pinned_at')->nullable();
            // timestamp until when notifications are muted for this conversation
            $table->timestamp('muted_until')->nullable();
            // timestamp when the conversation was archived by the user
            $table->timestamp('archived_at')->nullable();
            // last read message id for the user (for unread count)
            $table->foreignId('last_read_message_id')->nullable()->constrained('messages')->nullOnDelete();
            // when the user joined the conversation
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();

            $table->unique(['conversation_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_participants');
    }
};
