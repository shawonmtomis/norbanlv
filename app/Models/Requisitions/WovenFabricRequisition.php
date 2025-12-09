<?php

namespace App\Models\Requisitions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\System\Factory;
use App\Models\Buyer;
use App\Models\Brand;
use App\Models\Style\Season;
use App\Models\Dept;
use App\Models\Style\Item;
use App\Models\Yarns\Gsm;

class WovenFabricRequisition extends Model
{
    protected $fillable = [
        'sl',
        'factory_id',
        'buyer_id',
        'brand_id',
        'season_id',
        'dept_id',
        'item_id',
        'gsm_id',
        'delivery_date',
        'order_booking_date',
        'po_wise_rfi_sd_date',
        'yarn_booking_date',
        'no_of_style',
        'style',
        'order_type',
        'job_no',
        'contract_number',
        'cad_image',
        'wash',
        'order_color',
        'fabric_type',
        'fabrication',
        'parts',
        'yarn_type',
        'yarn_count',
        'composition',
        'order_qty',
        'fob_price',
        'fob_value',
        'quantity_pcs',
        'cutting_percentage',
        'qty_with_percentage',
        'cad_consumption',
        'process_loss_percentage',
        'cad_with_process_loss',
        'feeding_percentage',
        'sample_yarn',
        'bulk_yarn',
        'total_req_yarn',
        'greige_fabric',
        'stock_yarn',
        'is_active',
    ];
    protected $casts = [
        'delivery_date' => 'date',
        'order_booking_date' => 'date',
        'po_wise_rfi_sd_date' => 'date',
        'yarn_booking_date' => 'date',
        'no_of_style' => 'integer',
        'order_qty' => 'integer',
        'quantity_pcs' => 'integer',
        'fob_price' => 'decimal:4',
        'fob_value' => 'decimal:2',
        'cutting_percentage' => 'decimal:2',
        'qty_with_percentage' => 'decimal:3',
        'cad_consumption' => 'decimal:3',
        'process_loss_percentage' => 'decimal:2',
        'cad_with_process_loss' => 'decimal:3',
        'feeding_percentage' => 'decimal:2',
        'sample_yarn' => 'decimal:3',
        'bulk_yarn' => 'decimal:3',
        'total_req_yarn' => 'decimal:3',
        'greige_fabric' => 'decimal:3',
        'stock_yarn' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    /**
     * Get the factory that owns the requisition.
     */
    public function factory(): BelongsTo
    {
        return $this->belongsTo(Factory::class);
    }

    /**
     * Get the buyer that owns the requisition.
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Buyer::class);
    }

    /**
     * Get the brand that owns the requisition.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the season that owns the requisition.
     */
    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    /**
     * Get the department that owns the requisition.
     */
    public function dept(): BelongsTo
    {
        return $this->belongsTo(Dept::class);
    }

    /**
     * Get the item that owns the requisition.
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Get the GSM that owns the requisition.
     */
    public function gsm(): BelongsTo
    {
        return $this->belongsTo(Gsm::class);
    }
}
