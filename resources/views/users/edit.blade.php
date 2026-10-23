<x-layout title="Edit User">
    <x-card>
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5 max-w-2xl">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-input label="NIK" name="nik" value="{{ old('nik', $user->nik) }}" />
                <x-input label="Name" name="name" required value="{{ old('name', $user->name) }}" />
                <x-input label="Email" name="email" type="email" required value="{{ old('email', $user->email) }}" />
                <x-select label="Role" name="role" required
                    :options="['user' => 'User', 'it' => 'IT', 'procurement' => 'Procurement', 'ga' => 'General Affair', 'hr' => 'Human Resource']"
                    :selected="$user->role" />
                <x-input label="Department" name="department" value="{{ old('department', $user->department) }}" />
                <x-input label="Division" name="division" value="{{ old('division', $user->division) }}" />
                <x-input label="Branch" name="branch_id" value="{{ old('branch_id', $user->branch_id) }}" />
                <x-select label="Status" name="status_active"
                    :options="[1 => 'Active', 0 => 'Inactive']"
                    :selected="(int) $user->status_active" required />
            </div>

            <div class="flex gap-3">
                <x-button type="submit">Save Changes</x-button>
                <a href="{{ route('users.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
