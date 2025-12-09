<?php

namespace App\Http\Requests\Assets;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * AssetRequest handles validation for creating and updating assets.
 *
 * It validates that foreign keys reference existing records and that
 * numeric fields such as purchase cost and depreciation values are within
 * sensible ranges. The warranty_end field is prohibited because it is
 * computed automatically based on purchase_date and warranty_months. File
 * inputs are validated in the controller to allow optional uploads.
 */
class AssetRequest extends FormRequest
{
    /**
     * Determine if the user is authorised to make this request.
     *
     * This example allows all authenticated users to submit the request. In a
     * real application you would typically gate this behind a policy.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('asset')?->id;
        return [
            'asset_tag'        => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('assets', 'asset_tag')->ignore($id),
            ],
            'name'             => 'required|string|max:255',
            'model'            => 'nullable|string|max:255',
            'serial'           => 'nullable|string|max:255',
            'asset_status_id'  => 'required|exists:asset_statuses,id',
            'asset_type_id'    => 'nullable|exists:asset_types,id',
            'vendor_id'        => 'nullable|exists:vendors,id',
            'department_id'    => 'nullable|exists:system_departments,id',
            'factory_id'       => 'nullable|exists:system_factories,id',
            'location_id'      => 'nullable|exists:system_locations,id',
            'location_text'    => 'nullable|string|max:120',
            'purchase_date'    => 'nullable|date',
            'purchase_cost'    => 'nullable|numeric|min:0',
            'warranty_months'  => 'nullable|integer|min:0',
            // warranty_end is computed automatically; do not allow manual input
            'warranty_end'     => 'prohibited',
            'depreciation_method' => 'nullable|string|max:50',
            'useful_life_months'  => 'nullable|integer|min:0',
            'residual_value'     => 'nullable|numeric|min:0',
            // File uploads - now handled as separate fields
            'photo'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'invoice'            => 'nullable|file|mimes:pdf|max:5120',
            // meta is handled automatically
        ];
    }
}