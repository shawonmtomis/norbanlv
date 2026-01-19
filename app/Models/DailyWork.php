<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class DailyWork extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'work_date',
        'description',
        'start_time',
        'end_time',
        'total_minutes',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'work_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'approved_at' => 'datetime',
    ];

    /**
     * Boot method to set auto timestamps
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (!$model->work_date) {
                $model->work_date = now()->toDateString();
            }
        });

        static::saving(function ($model) {
            if ($model->start_time && $model->end_time) {
                $model->total_minutes = Carbon::parse($model->start_time)->diffInMinutes(Carbon::parse($model->end_time));
            }
        });
    }

    /**
     * Relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(OrderMaster::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scopes
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePendingApproval($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Accessors
     */
    public function getTotalHoursAttribute()
    {
        return $this->total_minutes ? round($this->total_minutes / 60, 2) : 0;
    }

    public function getFormattedDurationAttribute()
    {
        if (!$this->total_minutes) return '0h 0m';
        
        $hours = intval($this->total_minutes / 60);
        $minutes = $this->total_minutes % 60;
        
        return $hours . 'h ' . $minutes . 'm';
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'working' => '<span class="badge bg-warning">Working</span>',
            'completed' => '<span class="badge bg-info">Pending</span>',
            'approved' => '<span class="badge bg-success">Approved</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
            default => '<span class="badge bg-secondary">Unknown</span>'
        };
    }

    /**
     * Check if work can be edited
     */
    public function canBeEdited()
    {
        return in_array($this->status, ['working', 'completed']);
    }

    /**
     * Check if work can be finished
     */
    public function canBeFinished()
    {
        return $this->status === 'working' && !$this->end_time;
    }

    /**
     * Check if work can be approved/rejected
     */
    public function canBeApproved()
    {
        return $this->status === 'completed';
    }
}