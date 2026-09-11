<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVendorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isProcurement() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('vendors', 'name')->ignore($this->vendor)],
            'address' => ['required', 'string', 'max:1000'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10', 'regex:/^\d{5}$/'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[\d\-\+\(\)\s]+$/'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'Vendor dengan nama ini sudah ada.',
            'kode_pos.regex' => 'Kode pos harus 5 digit angka.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama vendor',
            'address' => 'alamat',
            'provinsi' => 'provinsi',
            'kota' => 'kota',
            'kecamatan' => 'kecamatan',
            'kode_pos' => 'kode pos',
            'phone' => 'nomor telepon',
        ];
    }
}