<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password - {{ config('app.name', 'IT Helpdesk') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-6">
                <div class="w-14 h-14 mx-auto rounded-xl bg-primary-600 text-white flex items-center justify-center text-xl font-bold mb-3">🔒</div>
                <h1 class="text-xl font-bold text-gray-800">Set a New Password</h1>
                <p class="text-sm text-gray-500 mt-1">This is your first login (or your password was reset). Please set a new password before continuing.</p>
            </div>

            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded-lg mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.password.force.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-input label="Current (Default) Password" name="current_password" type="password" required />
                    <x-input label="New Password" name="password" type="password" required />
                    <x-input label="Confirm New Password" name="password_confirmation" type="password" required />
                    <x-button type="submit" class="w-full">Save & Continue</x-button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:underline w-full text-center">Logout instead</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
