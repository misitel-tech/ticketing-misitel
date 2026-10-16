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
            // Remove sent_date, vendor_notes - procurement just selects vendor
        ];
    }
}
