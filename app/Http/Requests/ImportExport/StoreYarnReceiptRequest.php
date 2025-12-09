<?php

namespace App\Http\Requests\ImportExport;

use Illuminate\Foundation\Http\FormRequest;

class StoreYarnReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $fileId = $this->route('file')?->id;
        
        return [
            'btb_lc_id' => 'nullable|exists:btb_lcs,id',
            'bill_entry_no' => [
                'nullable',
                'string',
                'max:100',
                // Either bill_entry_no or btmea_no is required
                'required_without:btmea_no'
            ],
            'btmea_no' => [
                'nullable',
                'string',
                'max:100',
                'required_without:bill_entry_no'
            ],
            'yarn_received_qty' => [
                'required',
                'numeric',
                'min:0.001',
                'max:999999.999',
                // Business rule: Yarn received validation
                function ($attribute, $value, $fail) use ($fileId) {
                    if ($fileId) {
                        $file = \App\Models\ImportExport\File::find($fileId);
                        if ($file) {
                            $yarnRequired = $file->exportLc?->yarn_required ?? $file->yarn_required ?? 0;
                            $existingYarnReceived = \App\Models\ImportExport\LcYarnReceipt::where('file_id', $fileId)
                                ->when($this->route('yarnReceipt'), function ($query) {
                                    return $query->where('id', '!=', $this->route('yarnReceipt')->id);
                                })
                                ->sum('yarn_received_qty');
                            
                            $totalYarnReceived = $existingYarnReceived + $value;
                            
                            // Allow 20% over-receipt for practical purposes
                            if ($yarnRequired > 0 && $totalYarnReceived > ($yarnRequired * 1.2)) {
                                $fail("Total yarn received ({$totalYarnReceived} Kgs) exceeds yarn required ({$yarnRequired} Kgs) by more than 20% tolerance.");
                            }
                        }
                    }
                    
                    // BTB LC specific validation if btb_lc_id is provided
                    $btbLcId = $this->input('btb_lc_id');
                    if ($btbLcId) {
                        $btbLc = \App\Models\ImportExport\BtbLc::find($btbLcId);
                        if ($btbLc) {
                            $existingBtbYarnReceived = \App\Models\ImportExport\LcYarnReceipt::where('btb_lc_id', $btbLcId)
                                ->when($this->route('yarnReceipt'), function ($query) {
                                    return $query->where('id', '!=', $this->route('yarnReceipt')->id);
                                })
                                ->sum('yarn_received_qty');
                            
                            $totalBtbYarnReceived = $existingBtbYarnReceived + $value;
                            
                            // Allow 10% over-receipt for specific BTB LC
                            if ($totalBtbYarnReceived > ($btbLc->btb_lc_qty_kgs * 1.1)) {
                                $fail("Total yarn received for this BTB LC ({$totalBtbYarnReceived} Kgs) exceeds BTB LC quantity ({$btbLc->btb_lc_qty_kgs} Kgs) by more than 10% tolerance.");
                            }
                        }
                    }
                }
            ],
            'received_date' => [
                'nullable',
                'date',
                'before_or_equal:today'
            ],
            'entry_date' => [
                'nullable',
                'date',
                'before_or_equal:today'
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file_id.required' => 'File is required.',
            'file_id.exists' => 'Selected file does not exist.',
            'yarn_received_qty.required' => 'Yarn Received Quantity is required.',
        ];
    }
}

