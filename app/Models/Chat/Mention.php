<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mention Model
 *
 * Represents a mention made within a message. Mentions can refer to
 * different entity types (user, style, buyer, brand, job). The
 * mentioned_id identifies the referenced record.
 */
class Mention extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'message_id',
        'mentioned_type',
        'mentioned_id',
        'raw_token',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}
