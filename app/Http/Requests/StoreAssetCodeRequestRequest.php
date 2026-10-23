<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetCodeRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isIt();
    }

    public function rules(): array
    {
        return [
            'asset_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'recipient_id' => ['required', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'asset_name.required' => 'Nama asset harus diisi',
            'category.required' => 'Kategori asset harus diisi',
            'recipient_id.required' => 'Penerima harus dipilih',
            'recipient_id.exists' => 'Penerima tidak ditemukan',
        ];
    }
}
