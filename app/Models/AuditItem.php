<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * AuditItem model.
 *
 * Represents the audit record for a single asset. Includes the location
 * where the asset was found, the holder snapshot and condition at the time
 * of the check. A boolean `is_missing` flags missing assets.
 */
class AuditItem extends Model
{
    protected $table = 'audit_items';
    protected $fillable = [
        'audit_session_id',
        'asset_id',
        'found_location_text',
        'current_location',
        'holder_snapshot_type',
        'holder_snapshot_id',
        'condition',
        'checked_at',
        'checked_by',
        'note',
        'notes',
        'is_missing',
    ];
    protected $casts = [
        'checked_at' => 'date',
        'is_missing' => 'boolean',
    ];
    /**
     * Audit session this item belongs to.
     */
    public function session()
    {
        return $this->belongsTo(AuditSession::class, 'audit_session_id');
    }
    
    /**
     * Audit session this item belongs to (alias).
     */
    public function auditSession()
    {
        return $this->belongsTo(AuditSession::class, 'audit_session_id');
    }
    /**
     * The asset being audited.
     */
    public function asset()
    {
        return $this->belongsTo(\App\Models\Assets\Asset::class, 'asset_id');
    }
    /**
     * Holder snapshot (user or department) captured during audit.
     */
    public function holderSnapshot(): MorphTo
    {
        return $this->morphTo(null, 'holder_snapshot_type', 'holder_snapshot_id');
    }
    /**
     * User who checked the asset.
     */
    public function checkedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'checked_by');
    }
}