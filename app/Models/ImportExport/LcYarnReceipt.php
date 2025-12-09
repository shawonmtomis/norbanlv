<?php

namespace App\Models\ImportExport;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LcYarnReceipt extends Model
{
    protected $table = 'lc_yarn_receipts';

    protected $fillable = [
        'file_id',
        'btb_lc_id',
        'bill_entry_no',
        'btmea_no',
        'yarn_received_qty',
        'received_date',
        'entry_date',
        'remarks',
    ];

    protected $casts = [
        'yarn_received_qty' => 'decimal:3',
        'received_date' => 'date',
        'entry_date' => 'date',
    ];

    // Relationships
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    public function btbLc(): BelongsTo
    {
        return $this->belongsTo(BtbLc::class);
    }

    // Note: Status updates are handled in the controller to provide better control 
    // and detailed logging of changes
}

