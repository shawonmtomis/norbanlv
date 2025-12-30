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
     */
    protected static function boot()
    {
        parent::boot();

        // Before saving, set last_update_date to today
        static::saving(function ($model) {
            $model->last_update_date = Carbon::today()->format('Y-m-d');
        });
    }
}
