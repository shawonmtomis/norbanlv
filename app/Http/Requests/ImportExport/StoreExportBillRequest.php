<?php

namespace App\Http\Requests\ImportExport;

use Illuminate\Foundation\Http\FormRequest;

class StoreExportBillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $fileId = $this->route('file')?->id;
        
        return [
            'export_lc_id' => 'nullable|exists:export_lcs,id',
            'invoice_no' => [
                'required',
                'string',
                'max:100',
                // Ensure invoice no is unique per file
                \Illuminate\Validation\Rule::unique('export_bills', 'invoice_no')
                    ->where('file_id', $fileId)
                    ->ignore($this->route('export_bill')?->id)
            ],
            'invoice_date' => 'required|date',
            'exp_no' => 'nullable|string|max:100',
            'exp_date' => 'nullable|date|after_or_equal:invoice_date',
            'export_qty' => [
                'required',
                'integer',
                'min:1',
                // Business rule: Export qty validation
                function ($attribute, $value, $fail) use ($fileId) {
                    if ($fileId) {
                        $file = \App\Models\ImportExport\File::find($fileId);
                        if ($file) {
                            $orderQty = $file->exportLc?->order_qty ?? $file->order_qty ?? 0;
                            $existingExportQty = \App\Models\ImportExport\ExportBill::where('file_id', $fileId)
                                ->when($this->route('exportBill'), function ($query) {
                                    return $query->where('id', '!=', $this->route('exportBill')->id);
                                })
                                ->sum('export_qty');
                            
                            $totalExportQty = $existingExportQty + $value;
                            
                            if ($orderQty > 0 && $totalExportQty > ($orderQty * 1.05)) { // 5% tolerance
                                $fail("Total export quantity ({$totalExportQty} Pcs) cannot exceed order quantity ({$orderQty} Pcs) plus 5% tolerance.");
                            }
                        }
                    }
                }
            ],
            'net_weight' => 'nullable|numeric|min:0',
            'invoice_value' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99'
            ],
            'realized_amount' => [
                'nullable',
                'numeric',
                'min:0',
                // Business rule: Realized amount cannot exceed invoice value
                function ($attribute, $value, $fail) {
                    $invoiceValue = $this->input('invoice_value', 0);
                    if ($value > $invoiceValue) {
                        $fail('Realized amount cannot exceed invoice value.');
                    }
                }
            ],
            'realization_date' => 'nullable|date|after_or_equal:invoice_date',
            'bl_awb' => 'nullable|string|max:100',
            'shipping_bill' => 'nullable|string|max:100',
            'bank_bill' => 'nullable|string|max:100',
            'master_lc_no' => 'nullable|string|max:100',
            'bl_awb_date' => 'nullable|date',
            'shipping_bill_date' => 'nullable|date',
            'bank_bill_date' => 'nullable|date',
            'master_lc_date' => 'nullable|date',
            'remarks' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'file_id.required' => 'File is required.',
            'file_id.exists' => 'Selected file does not exist.',
            'invoice_no.required' => 'Invoice No is required.',
            'invoice_date.required' => 'Invoice Date is required.',
            'export_qty.required' => 'Export Quantity is required.',
            'invoice_value.required' => 'Invoice Value is required.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $fileId = $this->input('file_id');
            $exportQty = $this->input('export_qty', 0);
            $realizedAmount = $this->input('realized_amount', 0);
            $invoiceValue = $this->input('invoice_value', 0);
            
            // Validate realized amount <= invoice value
            if ($realizedAmount > $invoiceValue) {
                $validator->errors()->add('realized_amount', 'Realized Amount cannot exceed Invoice Value.');
            }
            
            // Validate export qty doesn't exceed order qty
            if ($fileId) {
                $file = \App\Models\ImportExport\File::find($fileId);
                if ($file) {
                    $orderQty = $file->exportLc ? $file->exportLc->order_qty : $file->order_qty;
                    $totalExportQty = $file->exportBills->sum('export_qty') + $exportQty;
                    
                    if ($orderQty > 0 && $totalExportQty > $orderQty) {
                        $validator->errors()->add('export_qty', 'Total Export Quantity cannot exceed Order Quantity (' . $orderQty . ').');
                    }
                }
            }
        });
    }
}

