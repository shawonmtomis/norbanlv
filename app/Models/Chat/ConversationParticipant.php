<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ConversationParticipant Model
 *
 * Represents the membership of a user in a conversation. Contains
 * per-user settings such as role, pinned status, mute settings, etc.
 *
 * @property int $id
 * @property int $conversation_id
 * @property int $user_id
 * @property string $role
 * @property \Carbon\Carbon|null $pinned_at
 * @property \Carbon\Carbon|null $muted_until
 * @property \Carbon\Carbon|null $archived_at
 * @property int|null $last_read_message_id
 * @property \Carbon\Carbon $joined_at
 */
class ConversationParticipant extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'conversation_participants';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'conversation_id',
        'user_id',
        'role',
        'pinned_at',
        'muted_until',
        'archived_at',
        'last_read_message_id',
        'joined_at',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array<int, string>
     */
    protected $dates = [
        'pinned_at',
        'muted_until',
        'archived_at',
        'joined_at',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function lastReadMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_read_message_id');
    }
}
