<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignBastRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled in controller
    }

    public function rules(): array
    {
        return [
            'signature_method' => ['required', 'in:typed,canvas'],
            'signature_name' => ['required', 'string', 'max:255'],
            'signature_canvas' => ['nullable', 'string', 'max:100000'], // Base64 encoded image
        ];
    }

    public function messages(): array
    {
        return [
            'signature_method.required' => 'Metode tanda tangan harus dipilih',
            'signature_name.required' => 'Nama penandatangan harus diisi',
        ];
    }
}
