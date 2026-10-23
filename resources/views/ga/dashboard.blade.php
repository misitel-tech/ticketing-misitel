<x-layout title="GA Dashboard">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">GA Dashboard</h2>
        <p class="text-slate-600 text-sm mt-1">Asset management and disposal approvals</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Assets</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($stats['total_assets']) }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Pending Code Requests</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ number_format($stats['pending_code_requests']) }}</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
            </div>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Pending Disposal</p>
                    <p class="text-2xl font-bold text-orange-600 mt-1">{{ number_format($stats['pending_disposal']) }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Active Assets</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ number_format($stats['active_assets']) }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </x-card>

        <x-card>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Retired Assets</p>
                    <p class="text-2xl font-bold text-slate-600 mt-1">{{ number_format($stats['retired_assets']) }}</p>
                </div>
                <div class="w-12 h-12 bg-slate-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
            </div>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Pending Actions --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Pending Code Requests --}}
            @if($pendingCodeRequests->count() > 0)
                <x-card>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900">📋 Pending Code Requests</h3>
                        <a href="{{ route('asset-code-requests.pending-approvals') }}" class="text-sm text-primary-600 hover:underline">View All →</a>
                    </div>

                    <div class="space-y-3">
                        @foreach($pendingCodeRequests as $req)
                            <div class="border border-slate-200 rounded-lg p-4 hover:border-slate-300 transition-colors">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h4 class="font-medium text-slate-900">{{ $req->asset_name }}</h4>
                                            <span class="px-2 py-0.5 text-xs font-medium bg-slate-100 text-slate-700 rounded">{{ $req->category }}</span>
                                        </div>
                                        <p class="text-sm text-slate-600 mb-2">
                                            <span class="font-medium">For:</span> {{ $req->recipient->name }}
                                        </p>
                                        <div class="flex items-center gap-4 text-xs text-slate-500">
                                            <span>👤 {{ $req->requestedBy->name }}</span>
                                            <span>📅 {{ $req->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <a href="{{ route('asset-code-requests.show', $req) }}" 
                                           class="px-3 py-1 text-sm bg-primary-600 text-white rounded hover:bg-primary-700 transition-colors text-center">
                                            Review
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @else
                <x-card>
                    <div class="text-center py-6">
                        <svg class="mx-auto h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-slate-900">No pending code requests</h3>
                        <p class="mt-1 text-sm text-slate-500">All code requests have been approved.</p>
                    </div>
                </x-card>
            @endif

            {{-- Pending Disposal Approvals --}}
            @if($pendingDisposals->count() > 0)
                <x-card>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-slate-900">⚠️ Pending Disposal Approvals</h3>
                        <a href="{{ route('ga.disposals.index') }}" class="text-sm text-primary-600 hover:underline">View All →</a>
                    </div>

                    <div class="space-y-3">
                        @foreach($pendingDisposals as $asset)
                            <div class="border border-slate-200 rounded-lg p-4 hover:border-slate-300 transition-colors">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h4 class="font-medium text-slate-900">{{ $asset->asset_name }}</h4>
                                            <span class="px-2 py-0.5 text-xs font-medium bg-slate-100 text-slate-700 rounded">{{ $asset->code_ga }}</span>
                                        </div>
                                        <p class="text-sm text-slate-600 mb-2">
                                            <span class="font-medium">Reason:</span> {{ $asset->disposal_reason }}
                                            @if($asset->disposal_reason_detail)
                                                - {{ Str::limit($asset->disposal_reason_detail, 100) }}
                                            @endif
                                        </p>
                                        <div class="flex items-center gap-4 text-xs text-slate-500">
                                            <span>👤 {{ $asset->disposalRequestedBy?->name ?? 'Unknown' }}</span>
                                            <span>📅 {{ $asset->disposal_requested_at?->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <a href="{{ route('ga.disposals.show', $asset) }}" 
                                           class="px-3 py-1 text-sm bg-primary-600 text-white rounded hover:bg-primary-700 transition-colors text-center">
                                            Review
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @else
                <x-card>
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-slate-900">No pending disposal requests</h3>
                        <p class="mt-1 text-sm text-slate-500">All disposal requests have been processed.</p>
                    </div>
                </x-card>
            @endif

            {{-- Recent Activities --}}
            @if($recentActivities->count() > 0)
                <x-card>
                    <h3 class="text-lg font-semibold text-slate-900 mb-4">📊 Recent Activities</h3>
                    <div class="space-y-3">
                        @foreach($recentActivities as $activity)
                            <div class="flex items-start gap-3 text-sm">
                                <span class="text-lg">{{ $activity['icon'] }}</span>
                                <div class="flex-1">
                                    <p class="text-slate-800">{{ $activity['message'] }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $activity['time']->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endif
        </div>

        {{-- Right Column: Quick Stats --}}
        <div class="space-y-6">
            {{-- Assets by Location --}}
            @if($assetsByLocation->count() > 0)
                <x-card>
                    <h3 class="text-lg font-semibold text-slate-900 mb-4">📍 Assets by Location</h3>
                    <div class="space-y-3">
                        @foreach($assetsByLocation as $location)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-slate-700">{{ $location->location ?? 'Unknown' }}</span>
                                <span class="text-sm font-semibold text-slate-900">{{ $location->total }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-200">
                        <a href="{{ route('assets.index') }}" class="text-sm text-primary-600 hover:underline">View All Assets →</a>
                    </div>
                </x-card>
            @endif

            {{-- Quick Actions --}}
            <x-card>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">⚡ Quick Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('assets.index') }}" class="block w-full px-4 py-2 text-sm text-center bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                        View All Assets
                    </a>
                    <a href="{{ route('ga.disposals.index') }}" class="block w-full px-4 py-2 text-sm text-center bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                        Disposal Requests
                    </a>
                    <a href="{{ route('assets.index', ['status' => 'retired']) }}" class="block w-full px-4 py-2 text-sm text-center bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">
                        Retired Assets
                    </a>
                </div>
            </x-card>
        </div>
    </div>
</x-layout>

