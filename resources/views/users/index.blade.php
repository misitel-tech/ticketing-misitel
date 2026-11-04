<x-layout title="Manage Users">

    {{-- Import result summary, if redirected back from an import --}}
    @if (session('import_created'))
        <x-card title="Import Results" class="mb-6">
            @php $created = session('import_created', []); $failures = session('import_failures', []); @endphp

            @if (count($created))
                <p class="text-sm font-medium text-slate-700 mb-2">{{ count($created) }} user(s) created — default passwords (share securely, they must change it on first login):</p>
                <div class="overflow-x-auto mb-4">
                    <table class="w-full text-sm border border-slate-100 rounded-lg">
                        <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                            <tr>
                                <th class="px-4 py-2 text-left">Name</th>
                                <th class="px-4 py-2 text-left">Email</th>
                                <th class="px-4 py-2 text-left">Default Password</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($created as $row)
                                <tr>
                                    <td class="px-4 py-2">{{ $row['name'] }}</td>
                                    <td class="px-4 py-2">{{ $row['email'] }}</td>
                                    <td class="px-4 py-2 font-mono">{{ $row['default_password'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if (count($failures))
                <p class="text-sm font-medium text-red-600 mb-2">{{ count($failures) }} row(s) failed to import:</p>
                <ul class="text-sm text-red-600 list-disc list-inside">
                    @foreach ($failures as $failure)
                        <li>Row {{ $failure['row'] }}: {{ implode(', ', $failure['errors']) }}</li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    @endif

    <x-card padding="false">
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-slate-100">
            <form method="GET" class="flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, NIK..." class="rounded-lg border-slate-300 text-sm">
                <select name="role" class="rounded-lg border-slate-300 text-sm">
                    <option value="">All Roles</option>
                    <option value="user" @selected(request('role')=='user')>User</option>
                    <option value="it" @selected(request('role')=='it')>IT</option>
                    <option value="procurement" @selected(request('role')=='procurement')>Procurement</option>
                    <option value="ga" @selected(request('role')=='ga')>General Affair</option>
                    <option value="hr" @selected(request('role')=='hr')>Human Resource</option>
                    <option value="accounting" @selected(request('role')=='accounting')>Accounting</option>
                </select>
                <x-button type="submit" variant="secondary">Filter</x-button>
            </form>
            <div class="flex gap-2">
                <a href="{{ route('users.import.form') }}"><x-button variant="secondary">📥 Bulk Import</x-button></a>
                <a href="{{ route('users.create') }}"><x-button>+ Add User</x-button></a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">NIK</th>
                        <th class="px-5 py-3 text-left">Name</th>
                        <th class="px-5 py-3 text-left">Email</th>
                        <th class="px-5 py-3 text-left">Department</th>
                        <th class="px-5 py-3 text-left">Role</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3">{{ $user->nik ?? '-' }}</td>
                            <td class="px-5 py-3 font-medium">{{ $user->name }}</td>
                            <td class="px-5 py-3">{{ $user->email }}</td>
                            <td class="px-5 py-3">{{ $user->department ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <x-badge :color="match($user->role) {
                                    'user' => 'blue',
                                    'it' => 'purple',
                                    'procurement' => 'indigo',
                                    'ga' => 'green',
                                    'hr' => 'pink',
                                    default => 'slate'
                                }">
                                    {{ match($user->role) {
                                        'ga' => 'General Affair',
                                        'hr' => 'Human Resource',
                                        'it' => 'IT',
                                        'procurement' => 'Procurement',
                                        default => ucfirst($user->role)
                                    } }}
                                </x-badge>
                            </td>
                            <td class="px-5 py-3">
                                @if ($user->status_active)
                                    <x-badge color="green">Active</x-badge>
                                @else
                                    <x-badge color="red">Inactive</x-badge>
                                @endif
                                @if ($user->must_change_password)
                                    <x-badge color="orange">Must change PW</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('users.edit', $user) }}" class="text-primary-600 hover:underline">Edit</a>

                                <form action="{{ route('users.reset-password', $user) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Reset password for {{ $user->name }}?');">
                                    @csrf
                                    <button type="submit" class="text-slate-500 hover:underline">Reset PW</button>
                                </form>

                                <form action="{{ route('users.toggle-active', $user) }}" method="POST" class="inline"
                                      onsubmit="return confirm('{{ $user->status_active ? 'Deactivate' : 'Activate' }} {{ $user->name }}?');">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="{{ $user->status_active ? 'text-red-600' : 'text-green-600' }} hover:underline">
                                        {{ $user->status_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $users->links() }}</div>
    </x-card>
</x-layout>
