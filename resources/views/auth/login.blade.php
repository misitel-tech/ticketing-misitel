<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name', 'IT Helpdesk') }}</title>
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-6">
                <div class="w-14 h-14 mx-auto rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 text-white flex items-center justify-center text-xl font-bold mb-3 shadow-lg shadow-primary-900/20">
                    <img src="{{ asset('images/logo_misitel.png') }}">
                </div>
                <h1 class="text-xl font-bold text-ink-900 tracking-tight">IT Helpdesk Ticketing</h1>
                <p class="text-sm text-ink-500 mt-1">Sign in to manage and track your tickets</p>
            </div>

            <div class="bg-white shadow-card rounded-2xl border border-slate-200/80 p-6">
                @if ($errors->any())
                    <div class="bg-danger-50 border border-danger-100 text-danger-700 text-sm px-4 py-3 rounded-xl mb-4">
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

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300">
                        Remember me
                    </label>

                    <x-button type="submit" class="w-full">Sign In</x-button>
                </form>
            </div>

            <p class="text-center text-xs text-slate-400 mt-6">&copy; {{ date('Y') }} {{ config('app.name') }}. Internal use only.</p>
        </div>
    </div>
</body>
</html>
