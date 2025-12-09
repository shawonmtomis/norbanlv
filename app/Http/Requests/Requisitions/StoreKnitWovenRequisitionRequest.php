<?php

namespace App\Http\Requests\Requisitions;

use Illuminate\Foundation\Http\FormRequest;

class StoreKnitWovenRequisitionRequest extends FormRequest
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
            'rows' => 'required|array|min:1',
            'rows.*.entry_type' => 'required|in:knit,woven',
            'rows.*.factory_id' => 'nullable|exists:system_factories,id',
            'rows.*.buyer_id' => 'nullable|exists:buyers,id',
            'rows.*.brand_id' => 'nullable|exists:brands,id',
            'rows.*.season_id' => 'nullable|exists:seasons,id',
            'rows.*.dept_id' => 'nullable|exists:depts,id',
            'rows.*.item_id' => 'nullable|exists:items,id',
            'rows.*.gsm_id' => 'nullable|exists:gsms,id',
            'rows.*.delivery_date' => 'nullable|date',
            'rows.*.order_booking_date' => 'nullable|date',
            'rows.*.po_wise_rfi_sd_date' => 'nullable|date',
            'rows.*.yarn_booking_date' => 'nullable|date',
            'rows.*.no_of_style' => 'nullable|integer|min:0',
            'rows.*.style' => 'nullable|string|max:255',
            'rows.*.order_type' => 'nullable|string|max:255',
            'rows.*.job_no' => 'nullable|string|max:255',
            'rows.*.contract_number' => 'nullable|string|max:255',
            'rows.*.cad_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rows.*.wash' => 'nullable|string|max:255',
            'rows.*.order_color' => 'nullable|string|max:255',
            'rows.*.fabric_type' => 'nullable|string|max:255',
            'rows.*.fabrication' => 'nullable|string|max:255',
            'rows.*.parts' => 'nullable|string|max:255',
            'rows.*.yarn_type' => 'nullable|string|max:255',
            'rows.*.yarn_count' => 'nullable|string|max:255',
            'rows.*.composition' => 'nullable|string|max:255',
            'rows.*.order_qty' => 'nullable|integer|min:0',
            'rows.*.fob_price' => 'nullable|numeric|min:0',
            'rows.*.fob_value' => 'nullable|numeric|min:0',
            'rows.*.quantity_pcs' => 'nullable|integer|min:0',
            'rows.*.cutting_percentage' => 'nullable|numeric|min:0|max:100',
            'rows.*.qty_with_percentage' => 'nullable|numeric|min:0',
            'rows.*.cad_consumption' => 'nullable|numeric|min:0',
            'rows.*.process_loss_percentage' => 'nullable|numeric|min:0|max:100',
            'rows.*.cad_with_process_loss' => 'nullable|numeric|min:0',
            'rows.*.feeding_percentage' => 'nullable|numeric|min:0|max:100',
            'rows.*.sample_yarn' => 'nullable|numeric|min:0',
            'rows.*.bulk_yarn' => 'nullable|numeric|min:0',
            'rows.*.total_req_yarn' => 'nullable|numeric|min:0',
            'rows.*.greige_fabric' => 'nullable|numeric|min:0',
            'rows.*.stock_yarn' => 'nullable|numeric|min:0',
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
            'rows.required' => 'At least one requisition row is required.',
            'rows.*.entry_type.required' => 'Entry type is required for each row.',
            'rows.*.entry_type.in' => 'Entry type must be either knit or woven.',
            'rows.*.cad_image.image' => 'CAD file must be an image.',
            'rows.*.cad_image.max' => 'CAD image size must not exceed 2MB.',
        ];
    }
}
