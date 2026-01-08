<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class OrderMaster extends Model
{
    protected $table = 'order_master';

    protected $guarded = ['id'];

    protected $casts = [
        'tp_rcvd_date' => 'date',
        'po_wise_ldd_etd' => 'date',
        'po_wise_rfi_sd' => 'date',
        'shipout_date' => 'date',

        'nego_order_confm_date' => 'date',
        'yarn_inhouse_req' => 'date',
        'fab_inhouse_req' => 'date',
        'proposed_ldd_etd' => 'date',
        'actual_order_confirm_date' => 'date',

        'reprint_date' => 'date',
        'reprint_ldd_etd' => 'date',
        'reprint_rfi_sd' => 'date',

        'pcd' => 'date',
        'psd' => 'date',
        'ped' => 'date',
        'rfi_plan_date' => 'date',
        'eta_date' => 'date',
        'payment_rcvd_date' => 'date',
        'last_update_date' => 'date',
    ];

    /**
     * Boot method - automatically sync last_update_date with updated_at
     * and calculate fabric_details from component fields
     */
    protected static function boot()
    {
        parent::boot();

        // Before saving, set last_update_date to today
        static::saving(function ($model) {
            $model->last_update_date = Carbon::today()->format('Y-m-d');
            
            // Auto-calculate fabric_details from component fields
            $model->updateFabricDetails();
        });
    }

    /**
     * Calculate and update fabric_details field from component fields
     * Format: fabric_type, gsm GSM, composition, fabric_finish_type
     * Example: Silk, 50 GSM, 100% Cotton, Regular
     */
    public function updateFabricDetails()
    {
        $parts = [];
        
        if (!empty($this->fabric_type)) {
            $parts[] = $this->fabric_type;
        }
        
        if (!empty($this->gsm)) {
            $parts[] = $this->gsm . ' GSM';
        }
        
        if (!empty($this->composition)) {
            $parts[] = $this->composition;
        }
        
        if (!empty($this->fabric_finish_type)) {
            $parts[] = $this->fabric_finish_type;
        }
        
        $this->fabric_details = !empty($parts) ? implode(', ', $parts) : null;
    }

    /**
     * Accessor to get formatted fabric details
     */
    public function getFabricDetailsAttribute($value)
    {
        // If fabric_details is empty but component fields exist, calculate it
        if (empty($value) && ($this->fabric_type || $this->gsm || $this->composition || $this->fabric_finish_type)) {
            $parts = [];
            
            if (!empty($this->fabric_type)) {
                $parts[] = $this->fabric_type;
            }
            
            if (!empty($this->gsm)) {
                $parts[] = $this->gsm . ' GSM';
            }
            
            if (!empty($this->composition)) {
                $parts[] = $this->composition;
            }
            
            if (!empty($this->fabric_finish_type)) {
                $parts[] = $this->fabric_finish_type;
            }
            
            return !empty($parts) ? implode(', ', $parts) : null;
        }
        
        return $value;
    }
}
