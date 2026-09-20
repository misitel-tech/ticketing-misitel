<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:open,in_progress,internal_repair,waiting_replacement_form,waiting_procurement,sent_to_vendor,waiting_vendor,item_returned,completed,closed'],
            'is_warranty' => ['nullable', 'boolean'],
            'diagnosis' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required_with:diagnosis', 'in:low,medium,high,urgent'],
            'recommended_vendor_id' => ['nullable', 'exists:vendors,id'],
            'resolution' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'priority.required_with' => 'Priority is required when providing a diagnosis.',
            'priority.in' => 'Priority must be one of: Low, Medium, High, or Urgent.',
        ];
    }
}
