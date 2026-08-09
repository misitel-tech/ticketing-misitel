<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVendorProcessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'actual_return_date' => ['required', 'date'],
            'repair_cost' => ['nullable', 'numeric', 'min:0'],
            'vendor_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
