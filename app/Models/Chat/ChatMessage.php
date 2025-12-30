<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    public function chat()
    {
        return $this->belongsTo(Chat::class, 'chat_id', 'id');
    }

    public function attachments()
    {
        return $this->hasMany(ChatMessageAttachment::class, 'chat_message_id', 'id');
    }

    public function reactions()
    {
        return $this->hasMany(ChatMessageReaction::class);
    }

    public function reactionCounts()
    {
        return $this->reactions()->selectRaw('reaction, COUNT(*) as count')->groupBy('reaction');
    }

    public function readUsers()
    {
        return $this->hasMany(ChatMessageRead::class, 'chat_message_id', 'id');
    }
}
