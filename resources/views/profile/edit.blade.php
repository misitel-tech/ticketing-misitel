<x-layout title="Profile">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-4xl">
        <x-card title="Profile Information">
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <x-input label="Name" name="name" required value="{{ old('name', $user->name) }}" />
                <x-input label="Email" name="email" type="email" required value="{{ old('email', $user->email) }}" />
                <x-input label="Department" name="department" value="{{ old('department', $user->department) }}" />
                <x-input label="Division" name="division" value="{{ old('division', $user->division) }}" />
                <x-button type="submit">Save Changes</x-button>
            </form>
        </x-card>

        <x-card title="Change Password">
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input label="Current Password" name="current_password" type="password" required />
                <x-input label="New Password" name="password" type="password" required />
                <x-input label="Confirm New Password" name="password_confirmation" type="password" required />
                <x-button type="submit">Update Password</x-button>
            </form>
        </x-card>
    </div>
</x-layout>
