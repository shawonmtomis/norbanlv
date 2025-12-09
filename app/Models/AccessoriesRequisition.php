<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessoriesRequisition extends Model
{
    use HasFactory;

    protected $fillable = [
        'factory_id',
        'buyer_id',
        'brand_id',
        'season_id',
        'style',
        'job_no',
        'fabrication',
        'order_booking_date',
        'delivery_date',
        'image',
        'ticket_qty',
        'pac',
        'order_qty',
        'extra_purchase_percentage',
        'order_qty_with_percentage',
        'garment_fob_price',
        'total_garment_value',
        'accessories_item',
        'accessories_name_id',
        'supplier_id',
        'buyer_nominated',
        'cost_per_pcs',
        'cost_per_dzn',
        'acc_value',
        'accessories_cost_percentage',
        'accessories_rate',
        'unit_id',
        'remarks',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'order_booking_date' => 'date',
        'order_qty' => 'integer',
        'extra_purchase_percentage' => 'decimal:2',
        'order_qty_with_percentage' => 'decimal:3',
        'garment_fob_price' => 'decimal:4',
        'total_garment_value' => 'decimal:2',
        'ticket_qty' => 'decimal:2',
        'pac' => 'decimal:2',
        'cost_per_pcs' => 'decimal:4',
        'cost_per_dzn' => 'decimal:4',
        'acc_value' => 'decimal:4',
        'accessories_cost_percentage' => 'decimal:2',
        'accessories_rate' => 'decimal:4',
    ];

    /**
     * Get the factory that owns the requisition.
     */
    public function factory()
    {
        return $this->belongsTo(\App\Models\System\Factory::class);
    }

    /**
     * Get the buyer that owns the requisition.
     */
    public function buyer()
    {
        return $this->belongsTo(\App\Models\Buyer::class);
    }

    /**
     * Get the brand that owns the requisition.
     */
    public function brand()
    {
        return $this->belongsTo(\App\Models\Brand::class);
    }

    /**
     * Get the season that owns the requisition.
     */
    public function season()
    {
        return $this->belongsTo(\App\Models\Style\Season::class);
    }

    /**
     * Get the accessories item that owns the requisition.
     */
    public function accessoriesItem()
    {
        return $this->belongsTo(\App\Models\Accessories\AccessoriesItem::class, 'accessories_item');
    }

    /**
     * Get the accessories name that owns the requisition.
     */
    public function accessoriesName()
    {
        return $this->belongsTo(\App\Models\Accessories\AccessoriesName::class, 'accessories_name_id');
    }

    /**
     * Get the supplier that owns the requisition.
     */
    public function supplier()
    {
        return $this->belongsTo(\App\Models\System\Supplier::class, 'supplier_id');
    }

    /**
     * Get the unit that owns the requisition.
     */
    public function unit()
    {
        return $this->belongsTo(\App\Models\Accessories\AccessoriesUnit::class, 'unit_id');
    }
}
