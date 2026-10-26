<x-layout title="Permintaan Code Asset">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Permintaan Code Asset</h2>
            <p class="text-slate-600 text-sm mt-1">Kelola permintaan kode unik untuk asset baru</p>
        </div>
        <a href="{{ route('asset-code-requests.create') }}" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium">
            + Buat Permintaan
        </a>
    </div>

    {{-- Filters --}}
    <div class="mb-6 flex gap-3">
        <a href="{{ route('asset-code-requests.index', ['status' => '']) }}" class="px-3 py-1 text-sm rounded-lg {{ !request('status') ? 'bg-primary-600 text-white' : 'bg-slate-200 text-slate-900' }}">
            Semua
        </a>
        @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'generated' => 'Generated', 'completed' => 'Completed'] as $key => $label)
            <a href="{{ route('asset-code-requests.index', ['status' => $key]) }}" class="px-3 py-1 text-sm rounded-lg {{ request('status') === $key ? 'bg-primary-600 text-white' : 'bg-slate-200 text-slate-900' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Table --}}
    <x-card>
        @if ($requests->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Asset</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Penerima</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Code GA</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Dibuat</th>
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
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center text-xs font-bold text-primary-600">
                                            {{ substr($request->recipient->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-slate-900">{{ $request->recipient->name }}</p>
                                            <p class="text-xs text-slate-600">{{ $request->recipient->department }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($request->code_ga)
                                        <span class="font-mono font-bold text-primary-600">{{ $request->code_ga }}</span>
                                    @else
                                        <span class="text-slate-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full" style="background-color: {{ $statusColorMap[$request->statusBadgeColor()]['bg'] }}; color: {{ $statusColorMap[$request->statusBadgeColor()]['text'] }};">
                                        {{ $request->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-600">
                                    {{ $request->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('asset-code-requests.show', $request) }}" class="text-primary-600 hover:underline text-sm font-medium">
                                        Lihat
                                    </a>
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
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-slate-900">Tidak ada permintaan</h3>
                <p class="mt-1 text-sm text-slate-600">Mulai buat permintaan code asset baru</p>
            </div>
        @endif
    </x-card>
</x-layout>
