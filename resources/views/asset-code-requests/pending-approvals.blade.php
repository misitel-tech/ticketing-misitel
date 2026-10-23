<x-layout title="Pending Code Requests">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Pending Code Requests</h2>
        <p class="text-slate-600 text-sm mt-1">Generate unique codes untuk asset yang baru diterima dari procurement</p>
    </div>

    {{-- Back Link --}}
    <div class="mb-6">
        <a href="{{ route('dashboard.ga') }}" class="text-sm text-primary-600 hover:underline">← Kembali ke Dashboard</a>
    </div>

    <x-card>
        @if ($requests->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Asset</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Penerima</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Diminta Oleh</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Waktu</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-slate-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $request->asset_name }}</p>
                                        <p class="text-xs text-slate-600">{{ $request->category }}</p>
                                        @if ($request->serial_number)
                                            <p class="text-xs text-slate-500">SN: {{ $request->serial_number }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $request->recipient->name }}</p>
                                        <p class="text-xs text-slate-600">{{ $request->recipient->department }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-sm text-slate-900">{{ $request->requestedBy->name }}</p>
                                    <p class="text-xs text-slate-600">{{ $request->requestedBy->department }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-sm text-slate-900">{{ $request->created_at->format('d/m/Y') }}</p>
                                    <p class="text-xs text-slate-600">{{ $request->created_at->diffForHumans() }}</p>
                                </td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('asset-code-requests.show', $request) }}" class="inline-block px-3 py-1 bg-slate-200 text-slate-700 rounded text-sm font-medium hover:bg-slate-300 transition-colors">
                                        Review
                                    </a>
                                    <form method="POST" action="{{ route('asset-code-requests.generate-code', $request) }}" class="inline-block" onsubmit="return confirm('Generate code untuk asset ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded text-sm font-medium hover:bg-blue-700 transition-colors">
                                            🔑 Generate Code
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $requests->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-slate-900">Tidak ada permintaan pending</h3>
                <p class="mt-1 text-sm text-slate-600">Semua permintaan code sudah diproses.</p>
            </div>
        @endif
    </x-card>
</x-layout>
