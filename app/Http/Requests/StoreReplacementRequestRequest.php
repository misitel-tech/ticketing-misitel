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
            'has_multiple_items' => ['nullable', 'boolean'],
            'purpose' => ['required', 'string', 'max:2000'],
            
            // For single item (laptop)
            'proposed_spec' => ['required_if:request_type,laptop', 'nullable', 'string', 'max:2000'],
            'reference_link' => ['nullable', 'url', 'max:500'],
            'reference_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            
            // For multiple items (barang)
            'items' => ['required_if:request_type,barang', 'array', 'min:1'],
            'items.*.name' => ['required_with:items', 'string', 'max:500'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.unit_cost' => ['nullable', 'numeric', 'min:0'],
            'items.*.link' => ['nullable', 'url', 'max:500'],
            'items.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
