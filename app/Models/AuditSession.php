<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * AuditSession model.
 *
 * Groups audit items under a single session. The scope field stores JSON
 * defining the scope of the audit (e.g. departments, factories). Use the
 * status field to track the lifecycle of the audit.
 */
class AuditSession extends Model
{
    protected $table = 'audit_sessions';
    protected $fillable = [
        'name',
        'scope',
        'scheduled_for',
        'status',
        'started_at',
        'ended_at',
        'created_by',
        'notes',
    ];
    protected $casts = [
        'scope'        => 'array',
        'scheduled_for'=> 'date',
        'started_at'   => 'date',
        'ended_at'     => 'date',
    ];
    /**
     * User who created this session.
     */
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
    /**
     * Audit items belonging to this session.
     */
    public function items()
    {
        return $this->hasMany(AuditItem::class, 'audit_session_id');
    }
}