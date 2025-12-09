<?php

namespace App\Http\Requests\Trims;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Trims\TrimStatus;

class UpdateTrimStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var TrimStatus $trim_status */
        $trim_status = $this->route('trim_status');

        return [
            'name' => ['required', 'string', 'max:255', 'unique:trim_statuses,name,' . ($trim_status?->id ?? 'NULL')],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable'],
        ];
    }
}
