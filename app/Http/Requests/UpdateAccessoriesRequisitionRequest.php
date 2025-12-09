<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAccessoriesRequisitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'factory_id' => 'required|integer',
            'buyer_id' => 'required|integer',
            'brand_id' => 'required|integer',
            'season_id' => 'required|integer',
            'style' => 'required|string',
            'job_no' => 'required|string',
            'fabrication' => 'required|integer',
            'order_booking_date' => 'required|date',
            'delivery_date' => 'required|date',
            'image' => 'nullable|image',
            'ticket_qty' => 'nullable|numeric',
            'pac' => 'nullable|numeric',
            'order_qty' => 'nullable|numeric',
            'extra_purchase_percentage' => 'nullable|numeric',
            'order_qty_with_percentage' => 'nullable|numeric',
            'garment_fob_price' => 'nullable|numeric',
            'total_garment_value' => 'nullable|numeric',
            'accessories_item' => 'required|integer',
            'accessories_name_id' => 'required|integer',
            'supplier_id' => 'required|integer',
            'buyer_nominated' => 'nullable|string',
            'cost_per_pcs' => 'nullable|numeric',
            'cost_per_dzn' => 'nullable|numeric',
            'acc_value' => 'nullable|numeric',
            'accessories_cost_percentage' => 'nullable|numeric',
            'accessories_rate' => 'nullable|numeric',
            'unit_id' => 'required|integer',
            'remarks' => 'nullable|string',
        ];
    }
}
