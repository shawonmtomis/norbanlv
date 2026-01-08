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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['private', 'presence', 'public']);
            $table->boolean('is_group')->default(false)->comment('boolean (true or false)'); // false = 1-1
            $table->string('chat_name')->nullable()->comment('Give a name of this chat');          // group name
            $table->string('chat_group_image', 400)->nullable()->comment('Set an image of this chat group');
            $table->string('chat_group_image_path')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('disk')->default('private')->comment('public, private, amazon s3, google etc');
            $table->foreignId('created_by')->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
