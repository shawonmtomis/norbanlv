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
        Schema::table('users', function (Blueprint $table) {
            // Status of the user within the chat system (online, offline, busy, dnd).
            $table->string('status')->default('offline')->after('is_active');
            // Custom status message set by the user (e.g. "In a meeting").
            $table->string('custom_status')->nullable()->after('status');
            // Timestamp of the last time the user was seen online.
            $table->timestamp('last_seen')->nullable()->after('custom_status');
            // User's preferred chat theme (light, dark, etc.).
            $table->string('chat_theme')->default('light')->after('last_seen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'custom_status', 'last_seen', 'chat_theme']);
        });
    }
};
