<?php

namespace App\Http\Requests\ImportExport;

use Illuminate\Foundation\Http\FormRequest;

class StoreExportLcRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'export_lc_no' => 'required|string|max:100',
            'export_lc_date' => 'required|date',
            'order_qty' => 'nullable|integer|min:1',
            'order_value' => 'nullable|numeric|min:0',
            'per_pcs_yarn' => 'nullable|numeric|min:0',
            'yarn_required' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'export_lc_no.required' => 'Export LC No is required.',
            'export_lc_date.required' => 'Export LC Date is required.',
        ];
    }
}

