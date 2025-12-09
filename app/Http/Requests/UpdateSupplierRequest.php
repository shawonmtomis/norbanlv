<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSupplierRequest extends FormRequest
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
        $supplierId = $this->route('supplier') ? $this->route('supplier')->id : null;
        
        return [
            'name' => 'required|string|max:255',
            'supplier_type' => 'required|in:Knit,Woven,Accessories',
            'category' => 'nullable|string|max:255',
            'supplier_code' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('suppliers', 'supplier_code')->ignore($supplierId)
            ],
            
            // Contact Information
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('suppliers', 'email')->ignore($supplierId)
            ],
            'website' => 'nullable|url|max:255',
            
            // Address Information
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            
            // Business Information
            'tax_number' => 'nullable|string|max:50',
            'vat_number' => 'nullable|string|max:50',
            'trade_license' => 'nullable|string|max:50',
            'bank_details' => 'nullable|string|max:1000',
            
            // Performance
            'rating' => 'nullable|numeric|min:0|max:5',
            'total_orders' => 'nullable|integer|min:0',
            'total_value' => 'nullable|numeric|min:0',
            'average_lead_time' => 'nullable|numeric|min:0',
            
            // Files
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            
            // Status and Notes
            'status' => 'required|in:active,inactive,pending,blacklisted',
            'notes' => 'nullable|string|max:2000',
            'internal_notes' => 'nullable|string|max:2000',
        ];
    }

    /**
     * Get custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Supplier name is required.',
            'supplier_type.required' => 'Supplier type is required.',
            'supplier_type.in' => 'Supplier type must be Knit, Woven, or Accessories.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'website.url' => 'Please enter a valid website URL.',
            'logo.image' => 'Logo must be an image file.',
            'logo.max' => 'Logo size must be less than 2MB.',
            'documents.*.mimes' => 'Documents must be PDF, DOC, DOCX, XLS, or XLSX files.',
            'documents.*.max' => 'Each document must be less than 10MB.',
            'rating.between' => 'Rating must be between 0 and 5.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'supplier_type' => 'supplier type',
            'contact_person' => 'contact person',
            'postal_code' => 'postal code',
            'tax_number' => 'tax number',
            'vat_number' => 'VAT number',
            'trade_license' => 'trade license',
            'bank_details' => 'bank details',
            'total_orders' => 'total orders',
            'total_value' => 'total value',
            'average_lead_time' => 'average lead time',
            'internal_notes' => 'internal notes',
        ];
    }
}
