<?php

namespace App\Models\ImportExport;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\System\Factory;
use App\Models\Buyer;
use App\Models\Style\Item;
use App\Models\System\Bank;
use App\Models\User;

class File extends Model
{
    use SoftDeletes;

    protected $table = 'lc_infos';

    protected $fillable = [
        'file_no',
        'factory_id',
        'buyer_id',
        'item_id',
        'bank_id',
        'ud_no',
        'ud_date',
        'job_no',
        'shipment_start_date',
        'shipment_end_date',
        'export_lc_no',
        'export_lc_date',
        'order_qty',
        'order_value',
        'yarn_required',
        'status',
        'notes',
        'internal_notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'ud_date' => 'date',
        'shipment_start_date' => 'date',
        'shipment_end_date' => 'date',
        'export_lc_date' => 'date',
        'order_qty' => 'integer',
        'order_value' => 'decimal:2',
        'yarn_required' => 'decimal:3',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function factory(): BelongsTo
    {
        return $this->belongsTo(Factory::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Buyer::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    // Export LCs (1:N - A file can have multiple Export LCs)
    public function exportLcs(): HasMany
    {
        return $this->hasMany(ExportLc::class);
    }

    public function btbLcs(): HasMany
    {
        return $this->hasMany(BtbLc::class);
    }

    public function yarnReceipts(): HasMany
    {
        return $this->hasMany(LcYarnReceipt::class);
    }

    public function exportBills(): HasMany
    {
        return $this->hasMany(ExportBill::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(LcStatusLog::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Calculation Methods
    public function calculateYarnBalance(): float
    {
        $yarnReceived = $this->yarnReceipts->sum('yarn_received_qty');
        return max(0, $this->yarn_required - $yarnReceived);
    }

    public function calculateExportBalance(): int
    {
        $exportedQty = $this->exportBills->sum('export_qty');
        $totalOrderQty = $this->exportLcs->sum('order_qty') ?: $this->order_qty;
        return max(0, $totalOrderQty - $exportedQty);
    }

    public function calculatePendingRealization(): float
    {
        $totalRealized = $this->exportBills->sum('realized_amount');
        $totalLcValue = $this->exportLcs->sum('order_value') ?: $this->order_value;
        return max(0, $totalLcValue - $totalRealized);
    }

    public function getTotalYarnReceived(): float
    {
        return $this->yarnReceipts->sum('yarn_received_qty');
    }

    public function getTotalExportQty(): int
    {
        return $this->exportBills->sum('export_qty');
    }

    public function getTotalInvoiceValue(): float
    {
        return $this->exportBills->sum('invoice_value');
    }

    public function getTotalRealizedAmount(): float
    {
        return $this->exportBills->sum('realized_amount');
    }

    public function getTotalShortRealized(): float
    {
        return $this->exportBills->sum('short_realized_amount');
    }

    // Status Update Logic
    
    /**
     * Log an activity without changing file status.
     */
    public function logActivity(string $remarks, ?int $userId = null): void
    {
        try {
            // Check for recent duplicate logs to prevent spam
            $recentLog = LcStatusLog::where('file_id', $this->id)
                ->where('remarks', $remarks)
                ->where('created_at', '>=', now()->subMinutes(1))
                ->first();
                
            if ($recentLog) {
                \Log::warning("Duplicate activity log prevented", [
                    'file_id' => $this->id,
                    'remarks' => $remarks
                ]);
                return;
            }
            
            LcStatusLog::create([
                'file_id' => $this->id,
                'status' => $this->status,
                'new_status' => $this->status, // Same status
                'remarks' => $remarks,
                'updated_by' => $userId ?? auth()->id(),
            ]);
        } catch (\Exception $e) {
            \Log::error("Failed to log activity", [
                'file_id' => $this->id,
                'remarks' => $remarks,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    public function updateStatus(?string $newStatus = null, ?string $remarks = null, ?int $userId = null): void
    {
        if ($newStatus === null) {
            $newStatus = $this->determineStatus();
        }

        $oldStatus = $this->status;
        
        // Validate transition
        if (!$this->canTransitionTo($newStatus)) {
            \Log::warning("Invalid status transition attempted", [
                'file_id' => $this->id,
                'file_no' => $this->file_no,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'user_id' => $userId,
                'remarks' => $remarks
            ]);
            return; // Skip invalid transitions
        }
        
        if ($newStatus !== $oldStatus) {
            $this->status = $newStatus;
            $this->updated_by = $userId ?? auth()->id();
            $this->save();
            
            // Log status change after saving (so we have an ID)
            if ($this->id && $oldStatus) {
                LcStatusLog::create([
                    'file_id' => $this->id,
                    'status' => $oldStatus,
                    'new_status' => $newStatus,
                    'remarks' => $remarks,
                    'updated_by' => $userId ?? auth()->id(),
                ]);
            }

            // Trigger any status-specific actions
            $this->onStatusChanged($oldStatus, $newStatus);
        }
    }

    /**
     * Handle status-specific actions when status changes.
     */
    private function onStatusChanged(string $oldStatus, string $newStatus): void
    {
        switch ($newStatus) {
            case 'realization_completed':
                // Could trigger notifications, reports, etc.
                \Log::info("File realization completed", ['file_no' => $this->file_no]);
                break;
                
            case 'closed':
                // Could archive data, send final reports, etc.
                \Log::info("File closed", ['file_no' => $this->file_no]);
                break;
        }
    }

    protected function determineStatus(): string
    {
        // Reload relationships to ensure we have fresh data
        $this->load(['exportLcs', 'btbLcs', 'yarnReceipts', 'exportBills']);
        
        // Step 1: Check if export LC exists
        if ($this->exportLcs->isEmpty()) {
            return 'created';
        }

        // Step 2: Check if BTB LC exists
        if ($this->btbLcs->isEmpty()) {
            return 'export_lc_opened';
        }

        // Step 3: Check if yarn received (all required yarn received)
        $yarnBalance = $this->calculateYarnBalance();
        $yarnRequired = $this->exportLcs->sum('yarn_required') ?: $this->yarn_required ?? 0;
        
        if ($yarnRequired > 0 && $yarnBalance > ($yarnRequired * 0.05)) { // Allow 5% tolerance
            return 'btb_lc_opened';
        }

        // Step 4: Check if export bills exist
        if ($this->exportBills->isEmpty()) {
            return 'yarn_received';
        }

        // Step 5: Check if realization completed
        $pendingRealization = $this->calculatePendingRealization();
        $totalRealized = $this->getTotalRealizedAmount();
        
        // If fully realized or minimal pending (less than 1% of total value)
        $totalLcValue = $this->exportLcs->sum('order_value') ?: $this->order_value ?? 0;
        if ($totalLcValue > 0 && $pendingRealization <= ($totalLcValue * 0.01)) {
            return 'realization_completed';
        }

        // Has export bills but realization pending
        if ($this->exportBills->isNotEmpty()) {
            return 'export_bills_added';
        }

        // Fallback - should not reach here under normal circumstances
        return $this->status;
    }

    /**
     * Force status update based on current data state.
     * This method can be called to synchronize status with actual data.
     */
    public function syncStatus(?string $remarks = null, ?int $userId = null): void
    {
        $newStatus = $this->determineStatus();
        $this->updateStatus($newStatus, $remarks ?? 'Status synchronized based on current data', $userId);
    }

    /**
     * Check if current status transition is valid.
     */
    public function canTransitionTo(string $newStatus): bool
    {
        $validTransitions = [
            'created' => ['export_lc_opened'],
            'export_lc_opened' => ['btb_lc_opened', 'created'], // Can go back if export LC removed
            'btb_lc_opened' => ['yarn_received', 'export_lc_opened'], // Can go back if BTB LCs removed
            'yarn_received' => ['export_bills_added', 'btb_lc_opened'], // Can go back if yarn removed
            'export_bills_added' => ['realization_completed', 'yarn_received'], // Can go back if bills removed
            'realization_completed' => ['export_bills_added', 'closed'], // Can go back if realization changed
            'closed' => ['realization_completed'], // Can reopen if needed
        ];

        $currentStatus = $this->status;
        
        // Allow same status (no change)
        if ($newStatus === $currentStatus) {
            return true;
        }

        return in_array($newStatus, $validTransitions[$currentStatus] ?? []);
    }

    // Accessors
    public function getYarnBalanceAttribute(): float
    {
        return $this->calculateYarnBalance();
    }

    public function getExportBalanceAttribute(): int
    {
        return $this->calculateExportBalance();
    }

    public function getPendingRealizationAttribute(): float
    {
        return $this->calculatePendingRealization();
    }

    public function getYarnBalanceColorAttribute(): string
    {
        $balance = $this->yarn_balance;
        $received = $this->getTotalYarnReceived();
        
        if ($balance == 0 && $received > 0) {
            return 'success'; // Green
        } elseif ($balance > 0 && $received > 0) {
            return 'warning'; // Yellow
        } else {
            return 'danger'; // Red
        }
    }

    public function getPendingRealizationColorAttribute(): string
    {
        $pending = $this->pending_realization;
        $realized = $this->getTotalRealizedAmount();
        
        if ($pending == 0 && $realized > 0) {
            return 'success'; // Green
        } elseif ($pending > 0 && $realized > 0) {
            return 'warning'; // Yellow
        } else {
            return 'danger'; // Red
        }
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'created' => 'secondary',
            'export_lc_opened' => 'info',
            'btb_lc_opened' => 'primary',
            'yarn_received' => 'success',
            'export_bills_added' => 'warning',
            'realization_completed' => 'success',
            'closed' => 'dark',
            default => 'secondary'
        };
    }

    // Boot method to set created_by
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($file) {
            if (empty($file->created_by)) {
                $file->created_by = auth()->id();
            }
            if (empty($file->status)) {
                $file->status = 'created';
            }
        });

        static::updating(function ($file) {
            if (empty($file->updated_by)) {
                $file->updated_by = auth()->id();
            }
        });
    }
}

