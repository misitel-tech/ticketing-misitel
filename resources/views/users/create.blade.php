<x-layout title="Add User">
    <x-card>
        <form method="POST" action="{{ route('users.store') }}" class="space-y-5 max-w-2xl">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-input label="NIK" name="nik" value="{{ old('nik') }}" />
                <x-input label="Name" name="name" required value="{{ old('name') }}" />
                <x-input label="Email" name="email" type="email" required value="{{ old('email') }}" />
                <x-select label="Role" name="role" required
                    :options="['user' => 'User', 'it' => 'IT', 'procurement' => 'Procurement', 'ga' => 'General Affair', 'hr' => 'Human Resource', 'accounting' => 'Accounting']"
                    selected="user" />
                <x-input label="Department" name="department" value="{{ old('department') }}" />
                <x-input label="Division" name="division" value="{{ old('division') }}" />
                <x-input label="Branch" name="branch_id" value="{{ old('branch_id', 'HO') }}" />
            </div>

            <div class="bg-blue-50 border border-blue-200 text-blue-800 text-sm px-4 py-3 rounded-lg">
                A default password will be generated automatically based on the NIK/email.
                It will be shown once after saving — share it with the employee. They'll be
                required to change it on first login.
            </div>

            <div class="flex gap-3">
                <x-button type="submit">Create User</x-button>
                <a href="{{ route('users.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
