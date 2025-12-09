<?php

namespace App\Http\Requests\Requisitions;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKnitWovenRequisitionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'entry_type' => 'required|in:knit,woven',
            'factory_id' => 'nullable|exists:system_factories,id',
            'buyer_id' => 'nullable|exists:buyers,id',
            'brand_id' => 'nullable|exists:brands,id',
            'season_id' => 'nullable|exists:seasons,id',
            'dept_id' => 'nullable|exists:depts,id',
            'item_id' => 'nullable|exists:items,id',
            'gsm_id' => 'nullable|exists:gsms,id',
            'delivery_date' => 'nullable|date',
            'order_booking_date' => 'nullable|date',
            'po_wise_rfi_sd_date' => 'nullable|date',
            'yarn_booking_date' => 'nullable|date',
            'no_of_style' => 'nullable|integer|min:0',
            'style' => 'nullable|string|max:255',
            'order_type' => 'nullable|string|max:255',
            'job_no' => 'nullable|string|max:255',
            'contract_number' => 'nullable|string|max:255',
            'cad_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'wash' => 'nullable|string|max:255',
            'order_color' => 'nullable|string|max:255',
            'fabric_type' => 'nullable|string|max:255',
            'fabrication' => 'nullable|string|max:255',
            'parts' => 'nullable|string|max:255',
            'yarn_type' => 'nullable|string|max:255',
            'yarn_count' => 'nullable|string|max:255',
            'composition' => 'nullable|string|max:255',
            'order_qty' => 'nullable|integer|min:0',
            'fob_price' => 'nullable|numeric|min:0',
            'fob_value' => 'nullable|numeric|min:0',
            'quantity_pcs' => 'nullable|integer|min:0',
            'cutting_percentage' => 'nullable|numeric|min:0|max:100',
            'qty_with_percentage' => 'nullable|numeric|min:0',
            'cad_consumption' => 'nullable|numeric|min:0',
            'process_loss_percentage' => 'nullable|numeric|min:0|max:100',
            'cad_with_process_loss' => 'nullable|numeric|min:0',
            'feeding_percentage' => 'nullable|numeric|min:0|max:100',
            'sample_yarn' => 'nullable|numeric|min:0',
            'bulk_yarn' => 'nullable|numeric|min:0',
            'total_req_yarn' => 'nullable|numeric|min:0',
            'greige_fabric' => 'nullable|numeric|min:0',
            'stock_yarn' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'entry_type.required' => 'Entry type is required.',
            'entry_type.in' => 'Entry type must be either knit or woven.',
            'cad_image.image' => 'CAD file must be an image.',
            'cad_image.max' => 'CAD image size must not exceed 2MB.',
        ];
    }
}
