<?php

namespace App\Models\Chat;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReplyToAttachment extends Model
{
    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function attachment() {
        return $this->belongsTo(ChatMessageAttachment::class, 'chat_attachment_id', 'id');
    }
}
