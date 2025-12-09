<?php

namespace App\Http\Requests\ImportExport;

use Illuminate\Foundation\Http\FormRequest;

class StoreBtbLcRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $fileId = $this->route('file')?->id;
        $yarnRequired = 0;
        $existingBtbTotal = 0;
        
        if ($fileId) {
            $file = \App\Models\ImportExport\File::with('exportLcs')->find($fileId);
            if ($file && $file->exportLcs->isNotEmpty()) {
                $yarnRequired = $file->exportLcs->sum('yarn_required');
            } elseif ($file) {
                $yarnRequired = $file->yarn_required ?? 0;
            }
            
            // Calculate existing BTB LC total for this file
            $existingBtbTotal = \App\Models\ImportExport\BtbLc::where('file_id', $fileId)
                ->when($this->route('btb_lc'), function ($query) {
                    return $query->where('id', '!=', $this->route('btb_lc')->id);
                })
                ->sum('btb_lc_qty_kgs');
        }
        
        return [
            'export_lc_id' => 'nullable|exists:export_lcs,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'btb_lc_no' => [
                'required',
                'string',
                'max:100',
                // Ensure BTB LC No is unique per file
                \Illuminate\Validation\Rule::unique('btb_lcs', 'btb_lc_no')
                    ->where('file_id', $fileId)
                    ->ignore($this->route('btb_lc')?->id)
            ],
            'btb_lc_date' => 'required|date',
            'accessories_item' => 'nullable|string|max:255',
            'btb_lc_qty_kgs' => [
                'nullable',
                'numeric',
                'min:0',
                // Business rule: Total BTB LC quantity should not exceed yarn required + 10% tolerance
                function ($attribute, $value, $fail) use ($yarnRequired, $existingBtbTotal) {
                    if ($value === null || $value === '') {
                        return; // Skip validation if empty
                    }
                    
                    $totalBtbQty = $existingBtbTotal + $value;
                    $maxAllowed = $yarnRequired * 1.1; // 10% tolerance
                    
                    if ($yarnRequired > 0 && $totalBtbQty > $maxAllowed) {
                        $fail("Total BTB LC quantity ({$totalBtbQty} Kgs) cannot exceed yarn required ({$yarnRequired} Kgs) plus 10% tolerance. Maximum allowed: " . number_format($maxAllowed, 3) . " Kgs.");
                    }
                }
            ],
            'btb_lc_value' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99' // 8 digits + 2 decimal places
            ],
            'rmg_qty' => 'nullable|numeric|min:0',
            'ud_amd_no' => 'nullable|string|max:100',
            'yarn_qty_in_ud' => 'nullable|numeric|min:0',
            'rmg_qty_in_ud' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'file_id.required' => 'File is required.',
            'file_id.exists' => 'Selected file does not exist.',
            'btb_lc_no.required' => 'BTB LC No is required.',
            'btb_lc_date.required' => 'BTB LC Date is required.',
            'btb_lc_qty_kgs.required' => 'BTB LC Quantity (Kgs) is required.',
            'btb_lc_value.required' => 'BTB LC Value is required.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $fileId = $this->input('file_id');
            $btbLcQty = $this->input('btb_lc_qty_kgs', 0);
            
            if ($fileId) {
                $file = \App\Models\ImportExport\File::find($fileId);
                if ($file) {
                    $yarnRequired = $file->exportLc ? $file->exportLc->yarn_required : $file->yarn_required;
                    $totalBtbQty = $file->btbLcs->sum('btb_lc_qty_kgs') + $btbLcQty;
                    
                    if ($yarnRequired > 0 && $totalBtbQty > $yarnRequired) {
                        $validator->errors()->add('btb_lc_qty_kgs', 'Total BTB LC Quantity cannot exceed Yarn Required (' . $yarnRequired . ').');
                    }
                }
            }
        });
    }
}

