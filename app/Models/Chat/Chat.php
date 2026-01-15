<?php

namespace App\Models\Chat;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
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

    // =========== Globally Set on Chat by Boot method =============
    public function pinedByAuthUser()
    {
        return $this->hasOne(ChatContactPined::class, 'chat_id', 'id')->where('pined_by', auth()->id());
    }

    public function getSingleChatReceiverAttribute()
    {
        // Group chat has no single receiver
        if ($this->is_group) {
            return null;
        }
        // If users not loaded, load once (prevents N+1)
        if (! $this->relationLoaded('users')) {
            $this->load('users');
        }
        $users = $this->users;
        // Must be exactly 2 users for private chat
        if ($users->count() !== 2) {
            return null;
        }
        // Return the other user (not me)
        return $users->firstWhere('user_id', '!=', auth()->id());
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

    protected static function booted()
    {
        static::addGlobalScope('withPinnedFlag', function (Builder $builder) {
            if (auth()->check()) {
                $builder->withExists([
                    'pinedByAuthUser as is_pined'
                ]);
            }
        });
    }
}
