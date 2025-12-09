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
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->constrained('messages')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // storage disk used (public, s3, gdrive_link, dropbox_link, etc.)
            $table->string('disk');
            // path on disk or external URL
            $table->string('path_or_url');
            // mime type of the file
            $table->string('mime');
            // size in bytes
            $table->unsignedBigInteger('size');
            // meta information (JSON) such as width/height for images, duration for audio
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
