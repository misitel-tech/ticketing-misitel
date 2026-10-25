<x-layout title="BAST Signing Status Tracking">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">📋 BAST Signing Status Tracking</h1>
        <p class="text-slate-600 mt-1">Real-time monitoring of BAST signatures across the system</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-card class="text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $stats['total'] }}</p>
            <p class="text-sm text-slate-600 mt-1">Total BAST</p>
        </x-card>
        <x-card class="text-center">
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_it_sign'] }}</p>
            <p class="text-sm text-slate-600 mt-1">Waiting IT Signature</p>
        </x-card>
        <x-card class="text-center">
            <p class="text-3xl font-bold text-orange-600">{{ $stats['pending_recipient_sign'] }}</p>
            <p class="text-sm text-slate-600 mt-1">Waiting Recipient</p>
        </x-card>
        <x-card class="text-center">
            <p class="text-3xl font-bold text-green-600">{{ $stats['completed'] }}</p>
            <p class="text-sm text-slate-600 mt-1">Completed</p>
        </x-card>
    </div>

    <!-- Filters -->
    <x-card class="mb-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">All Statuses</option>
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Search</label>
                <input type="text" name="search" placeholder="Asset name, recipient, document #..." value="{{ request('search') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-primary-600 text-white rounded-lg px-4 py-2 text-sm font-medium hover:bg-primary-700 transition-colors">
                    Filter
                </button>
                @if (request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('bast.tracking') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition-colors text-sm font-medium">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </x-card>

    <!-- BAST Tracking Table -->
    <x-card padding="false">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Asset Name</th>
                        <th class="px-5 py-3 text-left">Code GA</th>
                        <th class="px-5 py-3 text-left">Recipient</th>
                        <th class="px-5 py-3 text-left">Department</th>
                        <th class="px-5 py-3 text-left">IT Signed</th>
                        <th class="px-5 py-3 text-left">Recipient Signed</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-left">Created</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($basts as $bast)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-3 font-medium text-slate-800">
                                {{ $bast->assetCodeRequest->asset_name ?? 'Unknown' }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-mono bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                    {{ $bast->code_ga }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <p class="font-medium text-slate-900">{{ $bast->recipient->name ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-600">
                                {{ $bast->recipient->department ?? '-' }}
                            </td>
                            <td class="px-5 py-3">
                                @if ($bast->signed_by_it_at)
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">✓ {{ $bast->signed_by_it_at->format('d/m/y') }}</span>
                                @else
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">⊘ Pending</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                @if ($bast->signed_by_recipient_at)
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">✓ {{ $bast->signed_by_recipient_at->format('d/m/y') }}</span>
                                @else
                                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">⏳ Waiting</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center">
                                @if ($bast->status === 'completed')
                                    <x-badge color="green">✓ Completed</x-badge>
                                @elseif ($bast->status === 'pending_recipient_sign')
                                    <x-badge color="orange">⏳ Recipient</x-badge>
                                @elseif ($bast->status === 'pending_it_sign')
                                    <x-badge color="yellow">⏳ IT Sign</x-badge>
                                @else
                                    <x-badge color="gray">{{ ucfirst(str_replace('_', ' ', $bast->status)) }}</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-slate-600 text-sm">
                                {{ $bast->created_at->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="{{ route('bast.show', $bast) }}" class="text-primary-600 hover:underline text-xs font-medium">View</a>
                                <a href="{{ route('bast.download-pdf', $bast) }}" class="text-primary-600 hover:underline text-xs" target="_blank">PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-8 text-center text-slate-400">
                                Tidak ada BAST records.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if ($basts->count() > 0)
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $basts->links() }}
            </div>
        @endif
    </x-card>
</x-layout>
