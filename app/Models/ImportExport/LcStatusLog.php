<?php

namespace App\Models\ImportExport;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class LcStatusLog extends Model
{
    protected $table = 'lc_status_logs';

    protected $fillable = [
        'file_id',
        'status',
        'new_status',
        'remarks',
        'updated_by',
    ];

    // Relationships
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}

