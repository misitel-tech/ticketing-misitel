<?php

namespace App\Imports;

use App\Models\User;
use App\Services\UserAccountService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;

/**
 * Expected Excel columns (header row, case-insensitive, spaces become underscores):
 * nik | name | email | department | division | branch_id | role
 *
 * role must be one of: user, it, procurement
 * Rows with an email that already exists are skipped automatically (see rules()).
 */
class UsersImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable;

    protected array $createdUsers = [];
    protected array $failures = [];

    public function __construct(protected UserAccountService $accounts)
    {
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            // Skip completely empty rows
            if (empty($row['email'])) {
                continue;
            }

            $role = strtolower($row['role'] ?? 'user');

            $user = $this->accounts->createWithDefaultPassword([
                'nik' => $row['nik'] ?? null,
                'name' => $row['name'],
                'email' => strtolower(trim($row['email'])),
                'department' => $row['department'] ?? null,
                'division' => $row['division'] ?? null,
                'branch_id' => $row['branch_id'] ?? null,
                'role' => $role,
            ]);

            $this->createdUsers[] = [
                'name' => $user->name,
                'email' => $user->email,
                'default_password' => $this->accounts->generateDefaultPassword($user->nik ?? $user->email),
            ];
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:user,it,procurement,User,IT,Procurement'],
            'nik' => ['nullable', 'string', 'max:100', 'unique:users,nik'],
        ];
    }

    public function onFailure(Failure ...$failures): void
    {
        foreach ($failures as $failure) {
            $this->failures[] = [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
            ];
        }
    }

    public function getCreatedUsers(): array
    {
        return $this->createdUsers;
    }

    public function getFailures(): array
    {
        return $this->failures;
    }
}
