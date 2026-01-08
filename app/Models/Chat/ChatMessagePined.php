<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Model;

class ChatMessagePined extends Model
{
    protected $fillable = [
        'chat_message_id',
        'pined_by',
        'pined_at',
    ];

    public function chatMessage(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ChatMessage::class, 'chat_message_id', 'id');
    }
}
