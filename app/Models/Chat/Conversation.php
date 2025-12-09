<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Conversation Model
 *
 * Represents a chat thread. Conversations can be of two types:
 * - direct: one to one private chat between two users.
 * - group/public: multi-user chat. Public conversations allow any user to join.
 *
 * @property int $id
 * @property string $type
 * @property string|null $title
 * @property string|null $photo_path
 * @property string|null $description
 * @property bool $is_public
 * @property int|null $created_by
 */
class Conversation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'title',
        'photo_path',
        'description',
        'is_public',
        'created_by',
    ];

    /**
     * Creator of the conversation.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Participants of the conversation.
     */
    public function participants(): HasMany
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    /**
     * Users in this conversation.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\User::class, 'conversation_participants')
            ->withPivot(['role', 'pinned_at', 'muted_until', 'archived_at', 'last_read_message_id', 'joined_at'])
            ->withTimestamps();
    }

    /**
     * Messages associated with the conversation.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
