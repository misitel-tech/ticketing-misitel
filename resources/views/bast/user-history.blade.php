<x-layout title="My BAST Records">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">📋 My BAST Records</h1>
        <p class="text-slate-600 mt-1">View and manage your BAST signatures</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-card class="text-center">
            <p class="text-3xl font-bold text-blue-600">{{ $stats['total'] }}</p>
            <p class="text-sm text-slate-600 mt-1">Total BAST</p>
        </x-card>
        <x-card class="text-center">
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
            <p class="text-sm text-slate-600 mt-1">Pending Signature</p>
        </x-card>
        <x-card class="text-center">
            <p class="text-3xl font-bold text-green-600">{{ $stats['completed'] }}</p>
            <p class="text-sm text-slate-600 mt-1">Completed</p>
        </x-card>
    </div>

    <!-- BAST History Table -->
    <x-card padding="false">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 text-slate-500 text-xs font-semibold uppercase tracking-wide">
                    <tr>
                        <th class="px-5 py-3 text-left">Asset Name</th>
                        <th class="px-5 py-3 text-left">Document #</th>
                        <th class="px-5 py-3 text-left">IT Signed</th>
                        <th class="px-5 py-3 text-left">You Signed</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Created</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($basts as $bast)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- Asset Name -->
                            <td class="px-5 py-3 font-medium text-slate-800">
                                {{ $bast->assetCodeRequest->asset_name ?? 'Unknown' }}
                            </td>

                            <!-- Document Number -->
                            <td class="px-5 py-3 text-xs font-mono text-slate-600 bg-slate-50 px-2 py-1 rounded">
                                {{ $bast->document_number }}
                            </td>

                            <!-- IT Signed -->
                            <td class="px-5 py-3">
                                @if ($bast->signed_by_it_at)
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                                        ✓ {{ $bast->signed_by_it_at->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                                        ⊘ Pending
                                    </span>
                                @endif
                            </td>

                            <!-- You Signed -->
                            <td class="px-5 py-3">
                                @if ($bast->signed_by_recipient_at)
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                                        ✓ {{ $bast->signed_by_recipient_at->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">
                                        ⏳ Pending
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-3">
                                @if ($bast->status === 'completed')
                                    <x-badge color="green">✓ Completed</x-badge>
                                @elseif ($bast->status === 'pending_recipient_sign')
                                    <x-badge color="yellow">⏳ Waiting Your Signature</x-badge>
                                @else
                                    <x-badge color="gray">{{ ucfirst(str_replace('_', ' ', $bast->status)) }}</x-badge>
                                @endif
                            </td>

                            <!-- Created Date -->
                            <td class="px-5 py-3 text-slate-600">
                                {{ $bast->created_at->format('d M Y') }}
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-3 text-right space-x-1">
                                @if ($bast->status === 'pending_recipient_sign')
                                    <a href="{{ route('bast.user-show', $bast) }}" 
                                       class="text-blue-600 hover:underline text-sm font-medium">
                                        Sign
                                    </a>
                                @endif
                                <a href="{{ route('bast.user-show', $bast) }}" class="text-primary-600 hover:underline text-sm">
                                    View
                                </a>
                                <a href="{{ route('bast.download-pdf', $bast) }}" 
                                   class="text-primary-600 hover:underline text-sm" target="_blank">
                                    PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-400">
                                Tidak ada BAST record untuk Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if ($basts->count() > 0)
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $basts->links() }}
            </div>
        @endif
    </x-card>
</x-layout>
