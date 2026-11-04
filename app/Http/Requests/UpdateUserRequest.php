<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')->id ?? $this->route('user');

        return [
            'nik' => ['nullable', 'string', 'max:100', 'unique:users,nik,' . $userId],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $userId],
            'department' => ['nullable', 'string', 'max:255'],
            'division' => ['nullable', 'string', 'max:255'],
            'branch_id' => ['nullable', 'string', 'max:100'],
            'role' => ['required', 'in:user,it,procurement,ga,hr,accounting'],
            'status_active' => ['required', 'boolean'],
        ];
    }
}
