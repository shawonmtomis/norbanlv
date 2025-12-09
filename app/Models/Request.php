<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Request model.
 *
 * Represents a user request for assets. Holds aggregated item counts and
 * status for approval workflow. Meta can store additional workflow data.
 */
class Request extends Model
{
    protected $table = 'requests';
    protected $fillable = [
        'request_no',
        'requester_id',
        'requested_for_id',
        'department_id',
        'priority',
        'needed_by',
        'status',
        'items_count',
        'qty_total',
        'meta',
    ];
    protected $casts = [
        'needed_by' => 'date',
        'meta'      => 'array',
    ];
    /**
     * The user who requested the assets.
     */
    public function requester()
    {
        return $this->belongsTo(\App\Models\User::class, 'requester_id');
    }
    /**
     * The user for whom the assets are requested.
     */
    public function requestedFor()
    {
        return $this->belongsTo(\App\Models\User::class, 'requested_for_id');
    }
    /**
     * The department making the request.
     */
    public function department()
    {
        return $this->belongsTo(\App\Models\System\Department::class, 'department_id');
    }
    /**
     * Items within this request.
     */
    public function items()
    {
        return $this->hasMany(RequestItem::class);
    }
    /**
     * Approval decisions for this request.
     */
    public function approvals()
    {
        return $this->hasMany(RequestApproval::class);
    }
}