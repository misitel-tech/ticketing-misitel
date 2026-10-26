<x-layout title="Detail Permintaan Code Asset">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Detail Permintaan Code Asset</h2>
            <p class="text-slate-600 text-sm mt-1">Request #{{ $codeRequest->id }}</p>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: {{ $badgeColorMap[$codeRequest->statusBadgeColor()]['bg'] }}; color: {{ $badgeColorMap[$codeRequest->statusBadgeColor()]['text'] }};">
            {{ $codeRequest->statusLabel() }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Asset Information --}}
            <x-card>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">Informasi Asset</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-slate-600 font-semibold">Nama Asset</p>
                        <p class="text-slate-900 font-medium mt-1">{{ $codeRequest->asset_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600 font-semibold">Kategori</p>
                        <p class="text-slate-900 font-medium mt-1">{{ $codeRequest->category }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-slate-600 font-semibold">Serial Number</p>
                        <p class="text-slate-900 font-medium mt-1">{{ $codeRequest->serial_number ?? '-' }}</p>
                    </div>
                </div>
            </x-card>

            {{-- Recipient Information --}}
            <x-card>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">Penerima Asset</h3>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center text-primary-600 font-bold text-lg">
                        {{ substr($codeRequest->recipient->name, 0, 1) }}
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-slate-900">{{ $codeRequest->recipient->name }}</p>
                        <p class="text-sm text-slate-600 mt-1">{{ $codeRequest->recipient->email }}</p>
                        <p class="text-sm text-slate-600">{{ $codeRequest->recipient->department }} - {{ $codeRequest->recipient->division }}</p>
                    </div>
                </div>
            </x-card>

            {{-- Code GA Section --}}
            @if ($codeRequest->code_ga)
                <x-card class="border-2 border-green-200 bg-green-50">
                    <h3 class="text-lg font-semibold text-green-900 mb-4">✓ Code GA Generated</h3>
                    <div class="space-y-4">
                        <div class="p-4 bg-white rounded border-2 border-green-300">
                            <p class="text-xs text-slate-600 font-semibold uppercase mb-1">Unique Code</p>
                            <p class="text-3xl font-bold text-green-600 font-mono">{{ $codeRequest->code_ga }}</p>
                        </div>
                        <p class="text-sm text-green-800">Code ini siap untuk ditempel pada asset fisik. Kode ini unik dan tidak akan diulang.</p>
                    </div>
                </x-card>

                @if (!$codeRequest->bast)
                    <x-card class="border-2 border-blue-200 bg-blue-50">
                        <h3 class="text-lg font-semibold text-blue-900 mb-3">Langkah Selanjutnya: Buat BAST</h3>
                        <p class="text-sm text-blue-800 mb-4">Setelah code dihasilkan, buat Berita Acara Serah Terima (BAST) untuk penandatanganan.</p>
                        <a href="{{ route('bast.create', $codeRequest) }}" class="inline-block px-4 py-2 bg-blue-600 text-blue rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            Buat BAST
                        </a>
                    </x-card>
                @endif
            @endif

            {{-- BAST Status --}}
            @if ($codeRequest->bast)
                <x-card>
                    <h3 class="text-lg font-semibold text-slate-900 mb-4">Status BAST</h3>
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded border border-slate-200">
                        <div>
                            <p class="text-sm text-slate-600 font-semibold">Berita Acara Serah Terima</p>
                            <p class="text-slate-900 font-medium mt-1">{{ $codeRequest->bast->statusLabel() }}</p>
                        </div>
                        <a href="{{ route('bast.show', $codeRequest->bast) }}" class="px-3 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors text-sm font-medium">
                            Lihat BAST
                        </a>
                    </div>
                </x-card>
            @endif

            {{-- Notes --}}
            @if ($codeRequest->notes)
                <x-card>
                    <h3 class="text-lg font-semibold text-slate-900 mb-2">Catatan</h3>
                    <p class="text-slate-700 text-sm">{{ $codeRequest->notes }}</p>
                </x-card>
            @endif

            {{-- Timeline --}}
            <x-card>
                <h3 class="text-lg font-semibold text-slate-900 mb-4">Timeline</h3>
                <div class="space-y-4 text-sm">
                    <div class="flex gap-4">
                        <div>
                            <div class="w-2.5 h-2.5 bg-primary-500 rounded-full mt-1.5"></div>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900">Permintaan Dibuat</p>
                            <p class="text-slate-600">Oleh: {{ $codeRequest->requestedBy->name }}</p>
                            <p class="text-slate-500">{{ $codeRequest->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    @if ($codeRequest->approved_at)
                        <div class="flex gap-4">
                            <div>
                                <div class="w-2.5 h-2.5 bg-green-500 rounded-full mt-1.5"></div>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900">Permintaan Disetujui</p>
                                <p class="text-slate-600">Oleh: {{ $codeRequest->approvedBy->name }}</p>
                                <p class="text-slate-500">{{ $codeRequest->approved_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($codeRequest->code_ga)
                        <div class="flex gap-4">
                            <div>
                                <div class="w-2.5 h-2.5 bg-green-500 rounded-full mt-1.5"></div>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900">Code GA Dihasilkan</p>
                                <p class="text-slate-600">{{ $codeRequest->code_ga }}</p>
                                <p class="text-slate-500">{{ $codeRequest->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($codeRequest->status === 'completed')
                        <div class="flex gap-4">
                            <div>
                                <div class="w-2.5 h-2.5 bg-green-500 rounded-full mt-1.5"></div>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900">Proses Selesai</p>
                                <p class="text-slate-600">Asset telah terdaftar di sistem</p>
                                <p class="text-slate-500">{{ $codeRequest->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </x-card>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Status Progress --}}
            <x-card>
                <h4 class="font-semibold text-slate-900 mb-4 text-sm">Progress</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center text-white text-xs">✓</div>
                        <span>Permintaan Dibuat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full {{ $codeRequest->status === 'pending' ? 'border-2 border-orange-500' : 'bg-green-500' }} flex items-center justify-center text-white text-xs">
                            {{ $codeRequest->status !== 'pending' ? '✓' : '1' }}
                        </div>
                        <span>Code Generated</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full {{ in_array($codeRequest->status, ['pending', 'generated']) ? 'border-2 border-slate-300' : 'bg-green-500' }} flex items-center justify-center text-white text-xs">
                            {{ $codeRequest->status === 'completed' ? '✓' : '2' }}
                        </div>
                        <span>BAST & Signing</span>
                    </div>
                </div>
            </x-card>

            {{-- Quick Actions --}}
            @if (auth()->user()->isIt())
                <x-card>
                    <h4 class="font-semibold text-slate-900 mb-3 text-sm">Tindakan</h4>
                    <div class="space-y-2">
                        @if ($codeRequest->status === 'pending')
                            <form method="POST" action="{{ route('asset-code-requests.cancel', $codeRequest) }}" onsubmit="return confirm('Batalkan permintaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-3 py-2 text-sm text-center bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors font-medium">
                                    Batalkan
                                </button>
                            </form>
                        @endif
                    </div>
                </x-card>
            @endif

            {{-- GA Actions --}}
            @if (auth()->user()->isGa())
                <x-card>
                    <h4 class="font-semibold text-slate-900 mb-3 text-sm">Generate Code</h4>
                    <div class="space-y-2">
                        @if ($codeRequest->canGenerateCode())
                            <form method="POST" action="{{ route('asset-code-requests.generate-code', $codeRequest) }}" class="inline-block w-full">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="w-full px-3 py-2 text-sm text-center bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                    🔑 Generate Code GA
                                </button>
                            </form>
                        @endif
                    </div>
                </x-card>
            @endif

            {{-- Info Card --}}
            <x-card>
                <h4 class="font-semibold text-slate-900 mb-2 text-sm">Informasi Singkat</h4>
                <div class="text-xs space-y-2 text-slate-600">
                    <p><strong>Request ID:</strong> #{{ $codeRequest->id }}</p>
                    <p><strong>Status:</strong> {{ $codeRequest->statusLabel() }}</p>
                    <p><strong>Dibuat:</strong> {{ $codeRequest->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </x-card>
        </div>
    </div>
</x-layout>
