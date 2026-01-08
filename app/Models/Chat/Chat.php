<?php

namespace App\Models\Chat;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Chat extends Model
{
    protected $fillable = [
        'is_group',
        'type',
        'chat_name',
        'chat_group_image',
        'chat_group_image_path',
        'mime_type',
        'disk',
        'created_by',
    ];
//    type = 'private', 'presence', 'public'


    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');

    }

    public function users()
    {
        return $this->hasMany(ChatUser::class, 'chat_id', 'id');
    }

    public function getSingleChatReceiverAttribute()
    {
        if ($this->is_group) {
            return null;
        }
        if ($this->users()->count() !== 2) {
            return null;
        }

        return $this->users()->where('user_id', '!=', auth()->user()->id)->first();
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function lastMessage()
    {
        return $this->hasOne(ChatMessage::class)->latestOfMany();
    }

    public function unreadMessages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_id', 'id')
            ->where('user_id', '!=', auth()->user()->id)
            ->whereDoesntHave('readUsers', function ($q) {
                $q->where('user_id', auth()->user()->id);
            });
    }

    public function pinedMessages()
    {
        return $this->messages()
            ->join(
                'chat_message_pineds',
                'chat_message_pineds.chat_message_id',
                '=',
                'chat_messages.id'
            )
            ->where('chat_message_pineds.pined_by', auth()->id())
            ->orderBy('chat_message_pineds.pined_at', 'asc')
            ->select('chat_messages.*')
            ->with('pinedMessage');
    }
}
