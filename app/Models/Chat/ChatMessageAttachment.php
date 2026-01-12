<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ChatMessageAttachment extends Model
{
    protected $fillable = [
        'chat_message_id',
        'file_name',
        'file_path',
        'mime_type',
        'disk',
    ];

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }



    protected static function booted(): void
    {
        static::deleting(function ($attachment) {
            if (!empty($attachment->disk) && !empty($attachment->file_path)) {
                if (Storage::disk($attachment->disk)->exists($attachment->file_path)) {
                    Storage::disk($attachment->disk)->delete($attachment->file_path);
                }
            }
        });
    }

}
