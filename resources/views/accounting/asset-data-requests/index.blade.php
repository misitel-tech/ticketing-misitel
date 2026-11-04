<x-layout title="Permintaan Data Aset">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Permintaan Data Aset</h2>
            <p class="text-slate-600 text-sm mt-1">Lengkapi data aset untuk diagnosis IT</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-orange-50 border-2 border-orange-200 rounded-lg p-4">
            <div class="text-3xl font-bold text-orange-600">{{ $stats['pending'] }}</div>
            <div class="text-sm text-orange-700">Permintaan Menunggu</div>
        </div>
        <div class="bg-green-50 border-2 border-green-200 rounded-lg p-4">
            <div class="text-3xl font-bold text-green-600">{{ $stats['completed'] }}</div>
            <div class="text-sm text-green-700">Selesai Diproses</div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="mb-6 border-b border-slate-200">
        <div class="flex gap-4">
            <a href="{{ route('accounting.asset-requests.index', ['status' => 'pending']) }}" 
               class="px-4 py-2 font-medium border-b-2 {{ $status === 'pending' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-600 hover:text-slate-900' }}">
                Menunggu ({{ $stats['pending'] }})
            </a>
            <a href="{{ route('accounting.asset-requests.index', ['status' => 'completed']) }}" 
               class="px-4 py-2 font-medium border-b-2 {{ $status === 'completed' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-600 hover:text-slate-900' }}">
                Selesai ({{ $stats['completed'] }})
            </a>
        </div>
    </div>

    <!-- Table -->
    @if($requests->count())
        <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Ticket</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Aset</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Diminta Oleh</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-slate-900">Tanggal</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-slate-900">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                        <tr class="border-b border-slate-200 hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <a href="{{ route('tickets.show', $request->ticket) }}" class="font-mono text-blue-600 hover:underline">
                                    {{ $request->ticket->ticket_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $request->asset->asset_name }}</div>
                                <div class="text-sm text-slate-600">{{ $request->asset->code_ga }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">{{ $request->requestedBy->name }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $request->status === 'pending' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $request->status === 'pending' ? 'Menunggu' : 'Selesai' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $request->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($request->isPending())
                                    <a href="{{ route('accounting.asset-requests.edit', $request) }}" 
                                       class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition">
                                        Lengkapi
                                    </a>
                                @else
                                    <a href="{{ route('accounting.asset-requests.edit-completed', $request) }}" 
                                       class="px-3 py-1 bg-amber-600 text-white text-sm rounded hover:bg-amber-700 transition">
                                        Edit Lagi
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                Tidak ada permintaan {{ $status === 'pending' ? 'menunggu' : 'selesai' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($requests->hasPages())
            <div class="mt-6">
                {{ $requests->links() }}
            </div>
        @endif
    @else
        <div class="text-center py-12">
            <div class="text-6xl mb-4">📋</div>
            <h3 class="text-xl font-semibold text-slate-900 mb-2">Tidak Ada Permintaan</h3>
            <p class="text-slate-600">Semua data aset sudah lengkap!</p>
        </div>
    @endif
</x-layout>
