<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Vendor model.
 *
 * Represents a supplier or vendor from whom assets are purchased or services
 * are procured. Maintenance tickets may reference a vendor.
 */
class Vendor extends Model
{
    protected $table = 'vendors';
    protected $fillable = [
        'name',
        'contact',
        'phone',
        'email',
        'address',
        'notes',
        'status',
    ];
    /**
     * Assets purchased from this vendor.
     */
    public function assets()
    {
        return $this->hasMany(\App\Models\Assets\Asset::class, 'vendor_id');
    }
    /**
     * Maintenance tickets associated with this vendor.
     */
    public function maintenanceTickets()
    {
        return $this->hasMany(MaintenanceTicket::class);
    }
}