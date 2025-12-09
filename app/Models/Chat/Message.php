<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Message Model
 *
 * Represents a message sent within a conversation. Messages can be of
 * different types (text, image, file, voice, system) and may refer to a
 * parent message when used as a reply/thread. Messages can also be
 * forwarded from another message.
 *
 * @property int $id
 * @property int $conversation_id
 * @property int $user_id
 * @property string|null $body
 * @property string $type
 * @property int|null $parent_id
 * @property int|null $forwarded_from_id
 * @property \Carbon\Carbon|null $edited_at
 * @property \Carbon\Carbon|null $deleted_for_all_at
 */
class Message extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'conversation_id',
        'user_id',
        'body',
        'type',
        'parent_id',
        'forwarded_from_id',
        'edited_at',
        'deleted_for_all_at',
        'pinned_at',
        'pinned_by',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array<int, string>
     */
    protected $dates = [
        'edited_at',
        'deleted_for_all_at',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Message::class, 'parent_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(MessageReaction::class);
    }

    public function stars(): HasMany
    {
        return $this->hasMany(MessageStar::class);
    }

    public function reads(): HasMany
    {
        return $this->hasMany(MessageRead::class);
    }

    public function mentions(): HasMany
    {
        return $this->hasMany(Mention::class);
    }
}
