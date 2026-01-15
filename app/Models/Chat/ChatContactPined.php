<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Model;

class ChatContactPined extends Model
{
    protected $fillable = [
        'chat_id',
        'pined_by',
        'pined_at',
    ];

    public function chat(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Chat::class, 'chat_id', 'id');
    }
}
