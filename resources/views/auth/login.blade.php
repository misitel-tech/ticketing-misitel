<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name', 'IT Helpdesk') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-6">
                <div class="w-14 h-14 mx-auto rounded-xl bg-primary-600 text-gray-800 flex items-center justify-center text-xl font-bold mb-3">IT</div>
                <h1 class="text-xl font-bold text-gray-800">IT Helpdesk Ticketing</h1>
                <p class="text-sm text-gray-500 mt-1">Sign in to manage and track your tickets</p>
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

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <x-input label="Email" name="email" type="email" required value="{{ old('email') }}" autofocus />
                    <x-input label="Password" name="password" type="password" required />

                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300">
                        Remember me
                    </label>

                    <x-button type="submit" class="w-full">Sign In</x-button>
                </form>
            </div>

            <p class="text-center text-xs text-gray-400 mt-6">&copy; {{ date('Y') }} {{ config('app.name') }}. Internal use only.</p>
        </div>
    </div>
</body>
</html>
