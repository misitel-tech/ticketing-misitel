<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} - {{ config('app.name', 'IT Helpdesk') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: false }">

        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-900 text-gray-100 transform transition-transform duration-200
                       -translate-x-full md:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
            <div class="h-16 flex items-center gap-2 px-6 border-b border-gray-800">
                <div class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center font-bold">IT</div>
                <span class="font-semibold text-lg">Helpdesk</span>
            </div>
            <nav class="mt-4 px-3 space-y-1 text-sm">
                @auth
                    @php $role = auth()->user()->role; @endphp

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('dashboard*') ? 'bg-gray-800 text-white' : 'text-gray-300' }}">
                        <span>📊</span> Dashboard
                    </a>

                    <a href="{{ route('tickets.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('tickets.*') ? 'bg-gray-800 text-white' : 'text-gray-300' }}">
                        <span>🎫</span> Tickets
                    </a>

                    @if ($role === 'it')
                        <a href="{{ route('assets.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('assets.*') ? 'bg-gray-800 text-white' : 'text-gray-300' }}">
                            <span>🖥️</span> Assets
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('users.*') ? 'bg-gray-800 text-white' : 'text-gray-300' }}">
                            <span>👥</span> Manage Users
                        </a>
                    @endif

                    @if (in_array($role, ['it', 'procurement']))
                        <a href="{{ route('replacement-requests.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('replacement-requests.*') ? 'bg-gray-800 text-white' : 'text-gray-300' }}">
                            <span>🔁</span> Replacement Requests
                        </a>

                        <div class="pt-3 mt-3 border-t border-gray-800 text-xs uppercase tracking-wide text-gray-500 px-3">Reports</div>
                        <a href="{{ route('export.tickets') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 text-gray-300">
                            <span>📥</span> Export Tickets
                        </a>
                        <a href="{{ route('export.vendors') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 text-gray-300">
                            <span>📥</span> Export Vendors
                        </a>
                    @endif

                    <div class="pt-3 mt-3 border-t border-gray-800 text-xs uppercase tracking-wide text-gray-500 px-3">Account</div>
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 {{ request()->routeIs('profile.*') ? 'bg-gray-800 text-white' : 'text-gray-300' }}">
                        <span>👤</span> Profile
                    </a>
                @endauth
            </nav>
        </aside>

        {{-- Overlay for mobile --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-20 md:hidden" x-cloak></div>

        {{-- Main content --}}
        <div class="flex-1 md:ml-64 flex flex-col min-h-screen">

            {{-- Top navbar --}}
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 md:px-8 sticky top-0 z-10">
                <div class="flex items-center gap-3">
                    <button class="md:hidden text-gray-600" @click="sidebarOpen = !sidebarOpen">☰</button>
                    <h1 class="text-lg font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h1>
                </div>

                @auth
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm px-3 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-100 text-gray-700">
                            Logout
                        </button>
                    </form>
                </div>
                @endauth
            </header>

            {{-- Flash messages --}}
            <div class="px-4 md:px-8 pt-4 space-y-2">
                @if (session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <main class="flex-1 px-4 md:px-8 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.5/cdn.min.js" defer></script>
</body>
</html>
