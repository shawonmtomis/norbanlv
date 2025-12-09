<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * RequestApproval model.
 *
 * Tracks the approval decision for a request by a given role. Each request
 * may have multiple approvals from different roles. The decision field
 * captures whether the approval was granted or rejected.
 */
class RequestApproval extends Model
{
    protected $table = 'request_approvals';
    protected $fillable = [
        'request_id',
        'role',
        'approver_id',
        'decision',
        'decided_at',
        'comment',
    ];
    protected $casts = [
        'decided_at' => 'date',
    ];
    /**
     * Parent request.
     */
    public function request()
    {
        return $this->belongsTo(Request::class);
    }
    /**
     * Approver user.
     */
    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approver_id');
    }
}