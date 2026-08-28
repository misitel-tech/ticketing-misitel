<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserAccountService
{
    /**
     * Generate password default: <NIK>@Help<tahun>
     * Contoh: EMP1001@Help26
     */
    public function generateDefaultPassword(string $nikOrIdentifier): string
    {
        $base = Str::slug($nikOrIdentifier, '');
        $base = $base !== '' ? strtoupper(substr($base, 0, 10)) : 'USER' . rand(1000, 9999);

        return $base . '@Help' . now()->format('y');
    }

    public function createWithDefaultPassword(array $data): User
    {
        $identifier = $data['nik'] ?? $data['email'];
        $defaultPassword = $this->generateDefaultPassword($identifier);

        return User::create(array_merge($data, [
            'role' => $data['role'] ?? 'user',
            'password' => Hash::make($defaultPassword),
            'must_change_password' => true,
            'status_active' => $data['status_active'] ?? true,
        ]));
    }

    public function resetToDefaultPassword(User $user): string
    {
        $identifier = $user->nik ?? $user->email;
        $defaultPassword = $this->generateDefaultPassword($identifier);

        $user->update([
            'password' => Hash::make($defaultPassword),
            'must_change_password' => true,
        ]);

        return $defaultPassword;
    }
}
