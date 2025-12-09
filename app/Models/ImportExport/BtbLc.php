<?php

namespace App\Models\ImportExport;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\System\Supplier;

class BtbLc extends Model
{
    protected $table = 'btb_lcs';

    protected $fillable = [
        'file_id',
        'export_lc_id',
        'supplier_id',
        'btb_lc_no',
        'btb_lc_date',
        'accessories_item',
        'btb_lc_qty_kgs',
        'btb_lc_value',
        'rmg_qty',
        'ud_amd_no',
        'yarn_qty_in_ud',
        'rmg_qty_in_ud',
        'status',
        'remarks',
    ];

    protected $casts = [
        'btb_lc_date' => 'date',
        'btb_lc_qty_kgs' => 'decimal:3',
        'btb_lc_value' => 'decimal:2',
        'rmg_qty' => 'decimal:3',
        'yarn_qty_in_ud' => 'decimal:3',
        'rmg_qty_in_ud' => 'decimal:3',
    ];

    // Relationships
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    public function exportLc(): BelongsTo
    {
        return $this->belongsTo(ExportLc::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function yarnReceipts(): HasMany
    {
        return $this->hasMany(LcYarnReceipt::class);
    }

    // Calculate yarn received for this BTB LC
    public function getYarnReceived(): float
    {
        return $this->yarnReceipts->sum('yarn_received_qty');
    }

    // Calculate yarn balance for this BTB LC
    public function getYarnBalance(): float
    {
        return max(0, $this->btb_lc_qty_kgs - $this->getYarnReceived());
    }

    // Update status based on yarn received
    public function updateStatus(): void
    {
        $yarnReceived = $this->getYarnReceived();
        
        if ($yarnReceived >= $this->btb_lc_qty_kgs) {
            $this->status = 'closed';
        } elseif ($yarnReceived > 0) {
            $this->status = 'partial';
        } else {
            $this->status = 'open';
        }
        
        $this->save();
    }

    // Accessors
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'closed' => 'success', // Green
            'partial' => 'warning', // Yellow
            'open' => 'danger', // Red
            default => 'secondary'
        };
    }

    // Boot method to update status when saved
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($btbLc) {
            $btbLc->updateStatus();
            
            // Update file status
            if ($btbLc->file) {
                $btbLc->file->updateStatus();
            }
        });
    }
}

