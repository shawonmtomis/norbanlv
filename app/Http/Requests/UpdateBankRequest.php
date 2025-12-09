<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBankRequest extends FormRequest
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
        $bankId = $this->route('bank') ? $this->route('bank')->id : null;
        
        return [
            'name' => 'required|string|max:255',
            'bank_type' => 'required|in:Commercial,Islamic,Government,Private,Foreign,Development',
            'bank_code' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('banks', 'bank_code')->ignore($bankId)
            ],
            'swift_code' => [
                'nullable',
                'string',
                'max:11',
                Rule::unique('banks', 'swift_code')->ignore($bankId)
            ],
            'branch_name' => 'nullable|string|max:255',
            'branch_code' => 'nullable|string|max:50',
            
            // Contact Information
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('banks', 'email')->ignore($bankId)
            ],
            'website' => 'nullable|url|max:255',
            
            // Address Information
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            
            // Banking Information
            'account_types' => 'nullable|array',
            'account_types.*' => 'nullable|string|in:savings,current,fixed_deposit,recurring_deposit,foreign_currency',
            'routing_number' => 'nullable|string|max:50',
            'bank_details' => 'nullable|string|max:1000',
            
            // Performance Metrics
            'total_accounts' => 'nullable|integer|min:0',
            'total_balance' => 'nullable|numeric|min:0',
            'average_transaction_value' => 'nullable|numeric|min:0',
            
            // Files
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            
            // Status and Notes
            'status' => 'required|in:active,inactive,suspended,closed',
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
            'name.required' => 'Bank name is required.',
            'bank_type.required' => 'Bank type is required.',
            'bank_type.in' => 'Bank type must be Commercial, Islamic, Government, Private, Foreign, or Development.',
            'swift_code.unique' => 'This SWIFT code is already registered.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'website.url' => 'Please enter a valid website URL.',
            'logo.image' => 'Logo must be an image file.',
            'logo.max' => 'Logo size must be less than 2MB.',
            'documents.*.mimes' => 'Documents must be PDF, DOC, DOCX, XLS, or XLSX files.',
            'documents.*.max' => 'Each document must be less than 10MB.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'bank_type' => 'bank type',
            'bank_code' => 'bank code',
            'swift_code' => 'SWIFT code',
            'branch_name' => 'branch name',
            'branch_code' => 'branch code',
            'contact_person' => 'contact person',
            'postal_code' => 'postal code',
            'routing_number' => 'routing number',
            'bank_details' => 'bank details',
            'total_accounts' => 'total accounts',
            'total_balance' => 'total balance',
            'average_transaction_value' => 'average transaction value',
            'account_types' => 'account types',
            'internal_notes' => 'internal notes',
        ];
    }
}

