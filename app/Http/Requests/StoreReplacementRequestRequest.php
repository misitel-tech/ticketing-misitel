<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Used for both the FIRST submission and RESUBMISSION (after "needs_revision")
 * of the formal replacement request form — filled by the ticket's owner.
 */
class StoreReplacementRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'request_type' => ['required', 'in:laptop,barang'],
            'requires_signature' => ['nullable', 'boolean'],
            'purpose' => ['required', 'string', 'max:2000'],
            'proposed_spec' => ['required', 'string', 'max:2000'],
            'reference_link' => ['nullable', 'url', 'max:500'],
            'reference_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
