<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asset_id' => ['nullable', 'exists:assets,id', 'required_without:manual_asset_name'],
            'manual_asset_name' => ['nullable', 'string', 'max:255', 'required_without:asset_id'],
            'manual_code_ga' => ['nullable', 'string', 'max:100', 'unique:assets,code_ga', 'required_with:manual_asset_name'],
            'manual_ram' => ['nullable', 'string', 'max:100'],
            'manual_storage' => ['nullable', 'string', 'max:100'],
            'manual_serial_number' => ['nullable', 'string', 'max:100'],
            'manual_notes' => ['nullable', 'string', 'max:2000'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'asset_id.required_without' => 'Pilih aset yang ada atau masukkan data aset baru.',
            'manual_asset_name.required_without' => 'Masukkan nama aset atau pilih dari daftar yang ada.',
            'manual_code_ga.required_with' => 'Code GA wajib diisi untuk aset baru.',
            'manual_code_ga.unique' => 'Code GA sudah ada di sistem.',
        ];
    }
}
