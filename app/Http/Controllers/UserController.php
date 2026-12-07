<?php

namespace App\Http\Controllers;

use App\Exports\UserTemplateExport;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Imports\UsersImport;
use App\Models\User;
use App\Services\UserAccountService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function __construct(protected UserAccountService $accounts)
    {
    }

    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->query('search'), function ($q, $term) {
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('nik', 'like', "%{$term}%");
                });
            })
            ->when($request->query('role'), fn ($q, $role) => $q->where('role', $role))
            ->when($request->query('department'), fn ($q, $d) => $q->where('department', $d))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    /**
     * Create a single user manually. Password is auto-generated
     * (see UserAccountService) and the account is flagged to force
     * a password change on first login.
     */
    public function store(StoreUserRequest $request)
    {
        $user = $this->accounts->createWithDefaultPassword($request->validated());
        $defaultPassword = $this->accounts->generateDefaultPassword($user->nik ?? $user->email);

        return redirect()->route('users.index')
            ->with('success', "User {$user->name} created. Default password: {$defaultPassword} (user will be asked to change it on first login).");
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());

        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    /**
     * Toggle a user's active status (soft "disable" instead of deleting,
     * so ticket history stays intact).
     */
    public function toggleActive(User $user)
    {
        $user->update(['status_active' => ! $user->status_active]);

        return back()->with('success', $user->status_active ? 'User activated.' : 'User deactivated.');
    }

    /**
     * IT resets a user's password back to the default pattern.
     * The plain password is shown once via flash message.
     */
    public function resetPassword(User $user)
    {
        $defaultPassword = $this->accounts->resetToDefaultPassword($user);

        return back()->with('success', "Password for {$user->name} has been reset to: {$defaultPassword} (they must change it on next login).");
    }
    
    public function importForm()
    {
        return view('users.import');
    }

    public function importTemplate()
    {
        return Excel::download(new UserTemplateExport, 'user-import-template.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $import = new UsersImport($this->accounts);
        Excel::import($import, $request->file('file'));

        $created = $import->getCreatedUsers();
        $failures = $import->getFailures();

        return redirect()->route('users.index')
            ->with('import_created', $created)
            ->with('import_failures', $failures)
            ->with('success', count($created) . ' user(s) imported successfully.'
                . (count($failures) ? ' ' . count($failures) . ' row(s) failed — see details below.' : ''));
    }
}
