<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVendorProcessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vendor_id' => ['nullable', 'exists:vendors,id'],
            'vendor_name' => ['required', 'string', 'max:255'],
            'vendor_address' => ['nullable', 'string', 'max:2000'],
            'sent_date' => ['required', 'date'],
            'estimated_days' => ['required', 'integer', 'min:1'],
            'expected_return_date' => ['required', 'date', 'after_or_equal:sent_date'],
            'vendor_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
