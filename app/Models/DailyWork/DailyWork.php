<?php

namespace App\Models\DailyWork;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;
use Carbon\Carbon;

class DailyWork extends Model
{
    use HasFactory;

    protected $table = 'daily_works';

    protected $fillable = [
        'task_id',
        'order_id',
        'user_id', 
        'work_date',
        'description',
        'hours_spent',
        'status',
        'remarks',
        'rejection_reason',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_at'
    ];

    protected $casts = [
        'work_date' => 'date',
        'hours_spent' => 'decimal:2',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Constants for better maintainability
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted'; 
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_SUBMITTED, 
        self::STATUS_APPROVED,
        self::STATUS_REJECTED
    ];

    /**
     * Get the task this daily work belongs to
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the user who performed this work
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who created this record
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this record
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the user who approved this work
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Alias for approver (for backward compatibility)
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    /**
     * Get the order this work belongs to
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(\App\Models\OrderMaster::class, 'order_id');
    }

    /**
     * Scope for specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for specific date range
     */
    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('work_date', [$startDate, $endDate]);
    }

    /**
     * Scope for specific status
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for pending approval
     */
    public function scopePendingApproval($query)
    {
        return $query->where('status', 'submitted');
    }

    /**
     * Scope for approved works
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Check if work is editable
     */
    public function isEditable(): bool
    {
        // Super Admin can edit any daily work
        if (auth()->check() && auth()->user()->isSuperAdmin()) {
            return true;
        }

        // Approved work is locked
        if ($this->status === 'approved') {
            return false;
        }

        // Check if task is completed
        if ($this->task && $this->task->isCompleted()) {
            return false;
        }

        // Check if work date is not in future
        if ($this->work_date->isFuture()) {
            return false;
        }

        return true;
    }

    /**
     * Check if work can be submitted
     */
    public function canBeSubmitted(): bool
    {
        return $this->status === 'draft' && $this->isEditable();
    }

    /**
     * Check if work can be approved
     */
    public function canBeApproved(): bool
    {
        return $this->status === 'submitted';
    }

    /**
     * Submit for approval
     */
    public function submit(): bool
    {
        if (!$this->canBeSubmitted()) {
            return false;
        }

        $this->status = 'submitted';
        $this->updated_by = auth()->id();
        return $this->save();
    }

    /**
     * Approve the work
     */
    public function approve($remarks = null): bool
    {
        if (!$this->canBeApproved()) {
            return false;
        }

        $this->status = 'approved';
        $this->approved_by = auth()->id();
        $this->approved_at = now();
        $this->remarks = $remarks;
        $this->updated_by = auth()->id();
        
        $result = $this->save();

        // Update task status and hours
        if ($result && $this->task) {
            $this->task->updateStatusFromDailyWork();
        }

        return $result;
    }

    /**
     * Reject the work
     */
    public function reject($reason): bool
    {
        if (!$this->canBeApproved()) {
            return false;
        }

        $this->status = 'rejected';
        $this->rejection_reason = $reason;
        $this->approved_by = null;
        $this->approved_at = null;
        $this->updated_by = auth()->id();
        
        return $this->save();
    }

    /**
     * Validate work date
     */
    public function validateWorkDate(): bool
    {
        // No future dates
        if ($this->work_date->isFuture()) {
            return false;
        }

        return true;
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'draft' => 'bg-secondary',
            'submitted' => 'bg-warning',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-secondary'
        };
    }
}