<x-layout title="Disposal Requests">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Disposal Requests</h2>
            <p class="text-slate-600 text-sm mt-1">Review and approve asset disposal requests</p>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="mb-6 border-b border-slate-200">
        <nav class="-mb-px flex gap-6">
            <a href="{{ route('ga.disposals.index', ['status' => 'pending']) }}" 
               class="pb-3 px-1 border-b-2 font-medium text-sm {{ $status === 'pending' ? 'border-primary-500 text-primary-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                Pending
                @if($disposals->where('disposal_status', 'pending')->count() > 0)
                    <span class="ml-2 py-0.5 px-2 rounded-full text-xs {{ $status === 'pending' ? 'bg-primary-100 text-primary-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $disposals->where('disposal_status', 'pending')->count() }}
                    </span>
                @endif
            </a>
            <a href="{{ route('ga.disposals.index', ['status' => 'approved']) }}"
               class="pb-3 px-1 border-b-2 font-medium text-sm {{ $status === 'approved' ? 'border-primary-500 text-primary-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                Approved
            </a>
            <a href="{{ route('ga.disposals.index', ['status' => 'rejected']) }}"
               class="pb-3 px-1 border-b-2 font-medium text-sm {{ $status === 'rejected' ? 'border-primary-500 text-primary-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                Rejected
            </a>
            <a href="{{ route('ga.disposals.index', ['status' => 'all']) }}"
               class="pb-3 px-1 border-b-2 font-medium text-sm {{ $status === 'all' ? 'border-primary-500 text-primary-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                All
            </a>
        </nav>
    </div>

    {{-- Disposal List --}}
    @if($disposals->count() > 0)
        <x-card>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-slate-700">Asset</th>
                            <th class="px-4 py-3 text-left font-medium text-slate-700">Reason</th>
                            <th class="px-4 py-3 text-left font-medium text-slate-700">Requested By</th>
                            <th class="px-4 py-3 text-left font-medium text-slate-700">Date</th>
                            <th class="px-4 py-3 text-left font-medium text-slate-700">Status</th>
                            <th class="px-4 py-3 text-right font-medium text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($disposals as $asset)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $asset->asset_name }}</p>
                                        <p class="text-xs text-slate-500">{{ $asset->code_ga }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-slate-700">{{ $asset->disposal_reason }}</p>
                                    @if($asset->disposal_reason_detail)
                                        <p class="text-xs text-slate-500 mt-1">{{ Str::limit($asset->disposal_reason_detail, 50) }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    {{ $asset->disposalRequestedBy?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    {{ $asset->disposal_requested_at?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    @if($asset->disposal_status === 'pending')
                                        <x-badge color="yellow">Pending</x-badge>
                                    @elseif($asset->disposal_status === 'approved')
                                        <x-badge color="green">Approved</x-badge>
                                    @elseif($asset->disposal_status === 'rejected')
                                        <x-badge color="red">Rejected</x-badge>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('ga.disposals.show', $asset) }}" class="text-primary-600 hover:underline text-sm">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $disposals->links() }}
        </div>
    @else
        <x-card>
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-slate-900">No disposal requests</h3>
                <p class="mt-1 text-sm text-slate-500">
                    @if($status === 'pending')
                        There are no pending disposal requests at the moment.
                    @else
                        No {{ $status }} disposal requests found.
                    @endif
                </p>
            </div>
        </x-card>
    @endif
</x-layout>
