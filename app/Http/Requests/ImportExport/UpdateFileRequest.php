<?php

namespace App\Http\Requests\ImportExport;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $fileId = $this->route('file') ? $this->route('file')->id : null;
        
        return [
            'file_no' => [
                'required',
                'string',
                'max:100',
                Rule::unique('lc_infos', 'file_no')->ignore($fileId)
            ],
            'factory_id' => 'nullable|exists:system_factories,id',
            'buyer_id' => 'nullable|exists:buyers,id',
            'item_id' => 'nullable|exists:items,id',
            'bank_id' => 'nullable|exists:banks,id',
            'ud_no' => 'nullable|string|max:100',
            'ud_date' => 'nullable|date',
            'job_no' => 'nullable|string|max:100',
            'shipment_start_date' => 'nullable|date',
            'shipment_end_date' => 'nullable|date|after_or_equal:shipment_start_date',
            'export_lc_no' => 'nullable|string|max:100',
            'export_lc_date' => 'nullable|date',
            'order_qty' => 'nullable|integer|min:0',
            'order_value' => 'nullable|numeric|min:0',
            'yarn_required' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:created,export_lc_opened,btb_lc_opened,yarn_received,export_bills_added,realization_completed,closed',
            'notes' => 'nullable|string|max:2000',
            'internal_notes' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'file_no.required' => 'File No is required.',
            'file_no.unique' => 'This File No already exists.',
            'shipment_end_date.after_or_equal' => 'Shipment end date must be after or equal to start date.',
        ];
    }
}

