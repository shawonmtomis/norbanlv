<?php

namespace App\Models\Chat;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ChatMessage extends Model
{
    public function chat()
    {
        return $this->belongsTo(Chat::class, 'chat_id', 'id');
    }

    public function user() {
        return $this->hasOne(User::class, 'id', 'user_id');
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
    public function replyToMessage()
    {
        return $this->hasOne(ChatMessage::class, 'id', 'reply_to_message_id');
    }

    public function replyToAttachments()
    {
        return $this->hasMany(ReplyToAttachment::class, 'chat_message_id', 'id')->where('user_id', auth()->user()->id);
    }

    public function readUsers() // a message read
    {
        return $this->hasMany(ChatMessageRead::class, 'chat_message_id', 'id');
    }

    public function myMessageReadsBy()
    {
        return $this->hasMany(ChatMessageRead::class, 'chat_message_id', 'id')
            ->where('user_id', '!=', auth()->id())
            ->whereHas('message', function ($q) {
                $q->where('user_id', auth()->id());
            });
    }

    public function getIsReadAttribute()
    {
        $authId = auth()->id();
        $reads = $this->readUsers ?? collect();
        // Receiver
        if ($this->user_id !== $authId) {
            return $reads->contains('user_id', $authId);
        }
        // Sender
        return $reads->where('user_id', '!=', $authId)->isNotEmpty();
    }

    public function pinedMessage() {
        return $this->hasOne(ChatMessagePined::class, 'chat_message_id', 'id')->where('pined_by', auth()->id());
    }

    public function forwardedFrom() // message only forwarded from one
    {
        // This message was forwarded FROM another message
        return $this->belongsTo(ChatMessage::class, 'forwarded_from_message_id');
    }

//    public function forwardedTo() // message forwarded to many
//    {
//        // This message has been forwarded TO many other messages
//        return $this->hasMany(ChatMessage::class, 'forwarded_from_message_id');
//    }

}
