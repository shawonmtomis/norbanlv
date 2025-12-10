<?php

namespace App\Models\ImportExport;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportLc extends Model
{
    protected $table = 'export_lcs';

    protected $fillable = [
        'file_id',
        'export_lc_no',
        'export_lc_date',
        'order_qty',
        'order_value',
        'per_pcs_yarn',
        'yarn_required',
    ];

    protected $casts = [
        'export_lc_date' => 'date',
        'order_qty' => 'integer',
        'order_value' => 'decimal:2',
        'per_pcs_yarn' => 'decimal:3',
        'yarn_required' => 'decimal:3',
    ];

    // Relationships
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    // Boot method to auto-calculate yarn_required
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($exportLc) {
            // Handle null values - convert empty strings to null for proper database storage
            if ($exportLc->order_qty === '') $exportLc->order_qty = null;
            if ($exportLc->order_value === '') $exportLc->order_value = null;
            if ($exportLc->per_pcs_yarn === '') $exportLc->per_pcs_yarn = null;
            if ($exportLc->yarn_required === '') $exportLc->yarn_required = null;
            
            // Auto-calculate yarn_required if per_pcs_yarn and order_qty are provided
            if ($exportLc->per_pcs_yarn && $exportLc->order_qty && !$exportLc->yarn_required) {
                $exportLc->yarn_required = $exportLc->per_pcs_yarn * $exportLc->order_qty;
            }
        });

        static::saved(function ($exportLc) {
            // Update file's total yarn_required from all Export LCs
            if ($exportLc->file) {
                $totalYarnRequired = $exportLc->file->exportLcs()->sum('yarn_required') ?: 0;
                $currentYarnRequired = $exportLc->file->yarn_required;
                $newYarnRequired = $totalYarnRequired > 0 ? $totalYarnRequired : null;
                
                // Only save if yarn_required actually changed to prevent infinite loops
                if ($currentYarnRequired != $newYarnRequired) {
                    $exportLc->file->yarn_required = $newYarnRequired;
                    $exportLc->file->saveQuietly();
                }
            }
        });

        static::deleted(function ($exportLc) {
            // Update file's total yarn_required when Export LC is deleted
            if ($exportLc->file) {
                $totalYarnRequired = $exportLc->file->exportLcs()->sum('yarn_required') ?: 0;
                $currentYarnRequired = $exportLc->file->yarn_required;
                $newYarnRequired = $totalYarnRequired > 0 ? $totalYarnRequired : null;
                
                // Only save if yarn_required actually changed to prevent infinite loops
                if ($currentYarnRequired != $newYarnRequired) {
                    $exportLc->file->yarn_required = $newYarnRequired;
                    $exportLc->file->saveQuietly();
                }
            }
        });
    }
}

