<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} - {{ config('app.name', 'IT Helpdesk') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_misitel.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'"> 
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-ink-800">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: false, userMenuOpen: false }">

        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-ink-950 text-ink-300 transform transition-transform duration-200 ease-out flex flex-col
                       -translate-x-full md:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">

            <div class="h-16 flex items-center gap-2.5 px-5 border-b border-white/5 shrink-0">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center font-bold text-white text-sm shadow-lg shadow-primary-900/40">IT</div>
                <span class="font-semibold text-[15px] text-white tracking-tight">Helpdesk</span>
                <button class="ml-auto md:hidden text-ink-400 hover:text-white p-1" @click="sidebarOpen = false">
                    <x-icon name="x" class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto sidebar-scroll mt-3 px-3 pb-4 space-y-0.5 text-sm">
                @auth
                    @php $role = auth()->user()->role; @endphp

                    @php
                        $active = 'group flex items-center gap-3 px-3 py-2 rounded-lg font-medium bg-primary-600/15 text-white ring-1 ring-inset ring-primary-500/30 transition-colors duration-100';
                        $inactive = 'group flex items-center gap-3 px-3 py-2 rounded-lg font-medium text-ink-400 hover:text-white hover:bg-white/5 transition-colors duration-100';
                        $iconActive = 'w-[18px] h-[18px] text-primary-400';
                        $iconInactive = 'w-[18px] h-[18px] text-ink-500 group-hover:text-ink-300';
                    @endphp

                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard*') ? $active : $inactive }}">
                        <x-icon name="dashboard" :class="request()->routeIs('dashboard*') ? $iconActive : $iconInactive" />
                        Dashboard
                    </a>

                    <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? $active : $inactive }}">
                        <x-icon name="ticket" :class="request()->routeIs('tickets.*') ? $iconActive : $iconInactive" />
                        Tickets
                    </a>

                    {{-- BAST Documents: User's own records (regular users only) --}}
                    @if (!in_array($role, ['it', 'ga']))
                        <a href="{{ route('bast.history') }}" class="{{ request()->routeIs('bast.history') ? $active : $inactive }}">
                            <x-icon name="clipboard" :class="request()->routeIs('bast.history') ? $iconActive : $iconInactive" />
                            My BAST Records
                        </a>
                    @endif

                    {{-- BAST Tracking: Monitor all BAST for IT/GA only --}}
                    @if (in_array($role, ['it', 'ga']))
                        <a href="{{ route('bast.tracking') }}" class="{{ request()->routeIs('bast.tracking') ? $active : $inactive }}">
                            <x-icon name="clipboard" :class="request()->routeIs('bast.tracking') ? $iconActive : $iconInactive" />
                            BAST Tracking
                        </a>
                    @endif

                    @if (in_array($role, ['it', 'procurement']))
                        <a href="{{ route('assets.index') }}" class="{{ request()->routeIs('assets.*') ? $active : $inactive }}">
                            <x-icon name="desktop" :class="request()->routeIs('assets.*') ? $iconActive : $iconInactive" />
                            Assets
                        </a>
                    @endif

                    @if ($role === 'it')
                        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? $active : $inactive }}">
                            <x-icon name="users" :class="request()->routeIs('users.*') ? $iconActive : $iconInactive" />
                            Manage Users
                        </a>
                        <a href="{{ route('asset-code-requests.index') }}" class="{{ request()->routeIs('asset-code-requests.*') ? $active : $inactive }}">
                            <x-icon name="tag" :class="request()->routeIs('asset-code-requests.*') ? $iconActive : $iconInactive" />
                            Request Code Asset
                        </a>
                        <a href="{{ route('settings.replacement-signers.edit') }}" class="{{ request()->routeIs('settings.replacement-signers.*') ? $active : $inactive }}">
                            <x-icon name="pencil" :class="request()->routeIs('settings.replacement-signers.*') ? $iconActive : $iconInactive" />
                            Signtory's Name
                        </a>
                    @endif

                    @if (in_array($role, ['it', 'procurement', 'ga', 'hr']))
                        <a href="{{ route('replacement-requests.index') }}" class="{{ request()->routeIs('replacement-requests.*') ? $active : $inactive }}">
                            <x-icon name="repeat" :class="request()->routeIs('replacement-requests.*') ? $iconActive : $iconInactive" />
                            Replacement Requests
                        </a>
                    @endif

                    @if ($role === 'procurement')
                        <a href="{{ route('vendors.index') }}" class="{{ request()->routeIs('vendors.*') ? $active : $inactive }}">
                            <x-icon name="truck" :class="request()->routeIs('vendors.*') ? $iconActive : $iconInactive" />
                            Vendor Management
                        </a>
                    @endif

                    @if ($role === 'ga')
                        <a href="{{ route('assets.index') }}" class="{{ request()->routeIs('assets.*') ? $active : $inactive }}">
                            <x-icon name="desktop" :class="request()->routeIs('assets.*') ? $iconActive : $iconInactive" />
                            Assets
                        </a>
                        <a href="{{ route('asset-code-requests.pending-approvals') }}" class="{{ request()->routeIs('asset-code-requests.pending-approvals') ? $active : $inactive }}">
                            <x-icon name="inbox" :class="request()->routeIs('asset-code-requests.pending-approvals') ? $iconActive : $iconInactive" />
                            Pending Code Requests
                        </a>
                        <a href="{{ route('ga.disposals.index') }}" class="{{ request()->routeIs('ga.disposals.*') ? $active : $inactive }}">
                            <x-icon name="trash" :class="request()->routeIs('ga.disposals.*') ? $iconActive : $iconInactive" />
                            Disposal Approvals
                        </a>
                    @endif

                    @if ($role === 'accounting')
                        <a href="{{ route('accounting.asset-requests.index') }}" class="{{ request()->routeIs('accounting.*') ? $active : $inactive }}">
                            <x-icon name="inbox" :class="request()->routeIs('accounting.*') ? $iconActive : $iconInactive" />
                            Asset Data Requests
                        </a>
                    @endif

                    @if (in_array($role, ['it', 'procurement']))
                        <div class="pt-4 mt-4 border-t border-white/5 text-[11px] font-semibold uppercase tracking-wider text-ink-500 px-3">Reports</div>
                        <a href="{{ route('export.tickets') }}" class="{{ $inactive }}">
                            <x-icon name="download" :class="$iconInactive" />
                            Export Tickets
                        </a>
                        <a href="{{ route('export.vendors') }}" class="{{ $inactive }}">
                            <x-icon name="download" :class="$iconInactive" />
                            Export Vendors
                        </a>
                    @endif

                    <div class="pt-4 mt-4 border-t border-white/5 text-[11px] font-semibold uppercase tracking-wider text-ink-500 px-3">Account</div>
                    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? $active : $inactive }}">
                        <x-icon name="user" :class="request()->routeIs('profile.*') ? $iconActive : $iconInactive" />
                        Profile
                    </a>
                @endauth
            </nav>

            @auth
                <div class="p-3 border-t border-white/5 shrink-0">
                    <div class="flex items-center gap-2.5 px-2 py-2 rounded-lg">
                        <div class="w-8 h-8 rounded-full bg-primary-500/20 text-primary-300 flex items-center justify-center text-xs font-semibold shrink-0">
                            {{ collect(explode(' ', auth()->user()->name))->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-ink-500 capitalize">{{ auth()->user()->role }}</div>
                        </div>
                    </div>
                </div>
            @endauth
        </aside>

        {{-- Overlay for mobile --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-ink-950/60 backdrop-blur-[2px] z-30 md:hidden" x-cloak></div>

        {{-- Main content --}}
        <div class="flex-1 min-w-0 md:ml-64 flex flex-col min-h-screen overflow-x-hidden">

            {{-- Top navbar --}}                                                                                                          
            <header class="h-16 bg-white/80 backdrop-blur-sm border-b border-slate-200 flex items-center justify-between px-4 md:px-8 sticky top-0 z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <button class="md:hidden text-ink-600 hover:text-ink-900 p-1 -ml-1" @click="sidebarOpen = !sidebarOpen">
                        <x-icon name="menu" class="w-6 h-6" />
                    </button>
                    <h1 class="text-lg font-semibold text-ink-900 tracking-tight truncate">{{ $title ?? 'Dashboard' }}</h1>
                </div>

                @auth
                <div class="flex items-center gap-3 shrink-0" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open" class="flex items-center gap-2.5 pl-1.5 pr-2 py-1.5 rounded-full hover:bg-slate-100 transition-colors">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 text-white flex items-center justify-center text-xs font-semibold">
                            {{ collect(explode(' ', auth()->user()->name))->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                        </div>
                        <div class="text-left hidden sm:block leading-tight">
                            <div class="text-sm font-medium text-ink-800">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-ink-400 capitalize">{{ auth()->user()->role }}</div>
                        </div>
                        <x-icon name="chevron-down" class="w-4 h-4 text-ink-400 hidden sm:block" />
                    </button>

                    <div x-show="open" x-cloak x-transition
                         class="absolute right-4 md:right-8 top-14 w-48 bg-white rounded-xl shadow-panel border border-slate-200 py-1.5 z-30 animate-fade-in">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-sm text-ink-700 hover:bg-slate-50/70 transition-colors">
                            <x-icon name="user" class="w-4 h-4 text-ink-400" /> Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-danger-600 hover:bg-danger-50">
                                <x-icon name="logout" class="w-4 h-4" /> Log out
                            </button>
                        </form>
                    </div>
                </div>
                @endauth
            </header>

            {{-- Flash messages --}}
            <div class="px-4 md:px-8 pt-4 space-y-2.5">
                @if (session('success'))
                    <div class="flex items-start gap-2.5 bg-success-50 border border-success-100 text-success-700 text-sm px-4 py-3 rounded-xl">
                        <x-icon name="check-circle" class="w-5 h-5 text-success-500 shrink-0 mt-0.5" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('warning'))
                    <div class="flex items-start gap-2.5 bg-warning-50 border border-warning-100 text-warning-700 text-sm px-4 py-3 rounded-xl">
                        <x-icon name="alert" class="w-5 h-5 text-warning-500 shrink-0 mt-0.5" />
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="flex items-start gap-2.5 bg-danger-50 border border-danger-100 text-danger-700 text-sm px-4 py-3 rounded-xl">
                        <x-icon name="x-circle" class="w-5 h-5 text-danger-500 shrink-0 mt-0.5" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="flex items-start gap-2.5 bg-danger-50 border border-danger-100 text-danger-700 text-sm px-4 py-3 rounded-xl">
                        <x-icon name="x-circle" class="w-5 h-5 text-danger-500 shrink-0 mt-0.5" />
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <main class="flex-1 px-4 md:px-8 py-6 min-w-0">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.5/cdn.min.js" defer></script>
</body>
</html>
