<?php

namespace App\Models\DailyWork;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\OrderMaster;
use App\Models\User;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    protected $table = 'tasks';

    protected $fillable = [
        'order_id',
        'name', 
        'description',
        'status',
        'priority',
        'start_date',
        'end_date', 
        'estimated_hours',
        'actual_hours',
        'assigned_to',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Constants for better maintainability
    const STATUS_OPEN = 'open';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';

    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';

    const STATUSES = [self::STATUS_OPEN, self::STATUS_IN_PROGRESS, self::STATUS_COMPLETED];
    const PRIORITIES = [self::PRIORITY_LOW, self::PRIORITY_MEDIUM, self::PRIORITY_HIGH];

    /**
     * Get the order that this task belongs to
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(OrderMaster::class, 'order_id');
    }

    /**
     * Get the user assigned to this task
     */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the user who created this task
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this task
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get all daily work logs for this task
     */
    public function dailyWorks(): HasMany
    {
        return $this->hasMany(DailyWork::class);
    }

    /**
     * Get approved daily work logs only
     */
    public function approvedDailyWorks(): HasMany
    {
        return $this->hasMany(DailyWork::class)->where('status', 'approved');
    }

    /**
     * Scope for active orders only
     */
    public function scopeForActiveOrders($query)
    {
        return $query->whereHas('order', function ($q) {
            $q->whereNull('closed_at'); // Assuming orders have closed_at field
        });
    }

    /**
     * Scope for tasks assigned to specific user
     */
    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    /**
     * Scope for tasks with specific status
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Check if task is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if task allows new daily work entries
     */
    public function allowsNewWork(): bool
    {
        // Completed tasks don't allow new entries
        if ($this->isCompleted()) {
            return false;
        }

        // Check if order is closed
        if ($this->order && $this->order->closed_at) {
            return false;
        }

        return true;
    }

    /**
     * Auto-update task status based on daily work
     */
    public function updateStatusFromDailyWork(): void
    {
        $approvedHours = $this->approvedDailyWorks()->sum('hours_spent');
        
        if ($approvedHours > 0 && $this->status === 'open') {
            $this->status = 'in_progress';
            $this->save();
        }

        // Update actual hours
        $this->actual_hours = $approvedHours;
        $this->save();
    }

    /**
     * Get completion percentage
     */
    public function getCompletionPercentage(): float
    {
        if (!$this->estimated_hours || $this->estimated_hours <= 0) {
            return 0;
        }

        return min(100, ($this->actual_hours / $this->estimated_hours) * 100);
    }
}