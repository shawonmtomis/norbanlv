<?php

namespace App\Models\Assets;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Asset model.
 *
 * Represents a trackable asset owned by the organisation. This model
 * encapsulates the relationships to statuses, types, vendors, departments
 * and factories. It automatically computes derived fields such as
 * `warranty_end` and a unique `asset_tag` when saving. Additional metadata,
 * including attachments, is stored as JSON in the `meta` attribute. The
 * current holder fields allow quick lookup of who currently holds the
 * asset without scanning assignment history.
 */
class Asset extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'assets';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'asset_tag',
        'name',
        'model',
        'serial',
        'asset_status_id',
        'asset_type_id',
        'vendor_id',
        'department_id',
        'factory_id',
        'location_id',
        'location_text',
        'purchase_date',
        'purchase_cost',
        'warranty_months',
        'warranty_end',
        'depreciation_method',
        'useful_life_months',
        'residual_value',
        'meta',
        'photo_path',
        'invoice_path',
        'current_holder_type',
        'current_holder_id',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'purchase_date'       => 'date',
        'warranty_end'        => 'date',
        'purchase_cost'       => 'decimal:2',
        'useful_life_months'  => 'integer',
        'residual_value'      => 'decimal:2',
        'meta'               => 'array',
    ];

    /**
     * Boot the model and assign model events.
     */
    protected static function boot(): void
    {
        parent::boot();
        
        // Set default status for new assets
        static::creating(function (self $asset) {
            if (empty($asset->asset_status_id)) {
                $inStockStatus = AssetStatus::where('code', 'in_stock')->first();
                if ($inStockStatus) {
                    $asset->asset_status_id = $inStockStatus->id;
                }
            }
        });
        
        // Automatically compute warranty_end and generate a tag if needed.
        static::saving(function (self $asset) {
            // Generate a tag if missing
            if (empty($asset->asset_tag)) {
                $asset->asset_tag = self::generateTag();
            }
            // Compute warranty_end from purchase_date and warranty_months
            if ($asset->purchase_date && $asset->warranty_months) {
                $asset->warranty_end = Carbon::parse($asset->purchase_date)
                    ->addMonths((int) $asset->warranty_months);
            }
        });
    }

    /**
     * Generate a unique asset tag.
     *
     * The default format is `AST-YYYYMMDD-XXXX`, where XXXX is a random
     * uppercase alphanumeric string. You may customise this method to
     * incorporate prefixes from settings or other business rules.
     */
    public static function generateTag(): string
    {
        return 'AST-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
    }

    /**
     * Relationship to the asset status.
     */
    public function status()
    {
        return $this->belongsTo(AssetStatus::class, 'asset_status_id');
    }

    /**
     * Relationship to the asset type.
     */
    public function type()
    {
        return $this->belongsTo(\App\Models\AssetType::class, 'asset_type_id');
    }

    /**
     * Relationship to the vendor.
     */
    public function vendor()
    {
        return $this->belongsTo(\App\Models\Vendor::class, 'vendor_id');
    }

    /**
     * Relationship to the department that owns the asset.
     */
    public function department()
    {
        return $this->belongsTo(\App\Models\System\Department::class, 'department_id');
    }

    /**
     * Relationship to the factory where the asset is located.
     */
    public function factory()
    {
        return $this->belongsTo(\App\Models\System\Factory::class, 'factory_id');
    }

    /**
     * Relationship to the location where the asset is located.
     */
    public function location()
    {
        return $this->belongsTo(\App\Models\System\Location::class, 'location_id');
    }

    /**
     * All assignments for this asset.
     */
    public function assignments()
    {
        return $this->hasMany(\App\Models\AssetAssignment::class, 'asset_id');
    }

    /**
     * Maintenance tickets associated with this asset.
     */
    public function maintenanceTickets()
    {
        return $this->hasMany(\App\Models\MaintenanceTicket::class, 'asset_id');
    }

    /**
     * Audit items recorded for this asset.
     */
    public function auditItems()
    {
        return $this->hasMany(\App\Models\AuditItem::class, 'asset_id');
    }

    /**
     * Depreciation register associated with this asset.
     */
    public function depreciationRegister()
    {
        return $this->hasOne(\App\Models\DepreciationRegister::class, 'asset_id');
    }

    /**
     * Depreciation schedules for this asset.
     */
    public function depreciationSchedules()
    {
        return $this->hasMany(\App\Models\DepreciationSchedule::class, 'asset_id');
    }
}