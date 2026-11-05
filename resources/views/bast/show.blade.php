<x-layout title="Detail BAST">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Berita Acara Serah Terima</h2>
            <p class="text-slate-600 text-sm mt-1">No. Dokumen: <span class="font-mono font-bold">{{ $bast->document_number ?? $bast->code_ga }}</span></p>
        </div>
        <span class="px-4 py-2 rounded-full text-sm font-semibold" style="background-color: {{ $badgeColorMap[$bast->statusBadgeColor()]['bg'] }}; color: {{ $badgeColorMap[$bast->statusBadgeColor()]['text'] }};">
            {{ $bast->statusLabel() }}
        </span>
    </div>

    {{-- Action Buttons --}}
    <div class="mb-6 flex gap-2">
        <a href="/bast/{{ $bast->id }}/pdf" target="_blank" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition-colors font-medium text-sm flex items-center gap-2">
            📥 Download PDF
        </a>
        @if ($bast->status === 'draft' && auth()->user()->role === 'it')
            <a href="/bast/{{ $bast->id }}/edit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm flex items-center gap-2">
                ✏️ Edit
            </a>
            <form method="POST" action="/bast/{{ $bast->id }}/sign-it-start" class="inline" onsubmit="return confirm('Lanjut ke penandatanganan IT?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium text-sm flex items-center gap-2">
                    ✓ Lanjut ke Penandatanganan
                </button>
            </form>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content - BAST Form Display --}}
        <div class="lg:col-span-2">
            <x-card class="bg-white border-2 border-slate-300">
                {{-- Header dengan Logo --}}
                <div class="text-center border-b-2 border-slate-300 pb-4 mb-6">
                    <img src="{{ asset('images/logo_misitel.png') }}" alt="MISITEL" class="w-16 h-16 mx-auto mb-2">
                    <div class="text-2xl font-bold text-blue-600 mb-2">MISITEL</div>
                    <h1 class="text-xl font-bold text-slate-900">BERITA ACARA SERAH TERIMA</h1>
                    <p class="text-sm text-slate-600 mt-1">No. {{ $bast->document_number ?? $bast->code_ga }}</p>
                </div>

                {{-- Content --}}
                <div class="space-y-4 text-sm">
                    {{-- Intro --}}
                    <div class="text-justify leading-relaxed text-slate-800">
                        <p class="mb-3">Pada hari ini, Kamis tanggal {{ $bast->created_at->format('d F Y') }}, bertempat di Jakarta, kami yang bertanda tangan di bawah ini IT Department:</p>
                        <p>Dengan ini, menyerahkan {{ $bast->assetCodeRequest->category }} kepada Sdr. <strong>{{ $bast->recipient->name }}</strong> - berupa:</p>
                    </div>

                    {{-- Asset Details --}}
                    <div class="space-y-2 pl-4">
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">Nama perangkat</span>
                            <span class="font-mono">: {{ $bast->assetCodeRequest->asset_name }}</span>
                        </div>
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">Merk</span>
                            <span class="font-mono">: {{ $bast->asset_merk ?? '-' }}</span>
                        </div>
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">Type</span>
                            <span class="font-mono">: {{ $bast->asset_type ?? '-' }}</span>
                        </div>
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">Nomor Seri</span>
                            <span class="font-mono">: {{ $bast->assetCodeRequest->serial_number ?? '-' }}</span>
                        </div>
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">RAM</span>
                            <span class="font-mono">: {{ $bast->asset_ram ?? '-' }}</span>
                        </div>
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">Storage</span>
                            <span class="font-mono">: {{ $bast->asset_storage ?? '-' }}</span>
                        </div>
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">Warna</span>
                            <span class="font-mono">: {{ $bast->asset_color ?? '-' }}</span>
                        </div>
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">Peruntukan</span>
                            <span class="font-mono">: {{ $bast->asset_purpose ?? '-' }}</span>
                        </div>
                        <div class="grid gap-0 items-start" style="grid-template-columns: 0.5rem 8rem 1fr">
                            <span class="font-bold">-</span>
                            <span class="font-medium">No.Coding</span>
                            <span class="font-mono font-bold">: {{ $bast->asset_coding ?? $bast->code_ga }}</span>
                        </div>
                    </div>

                    {{-- Responsibility Text --}}
                    <div class="text-justify leading-relaxed text-slate-800 p-3 bg-slate-50 rounded border border-slate-200">
                        <p>Selanjutnya akan menjadi tanggung jawab ybs untuk menjaga, merawat barang inventaris kantor sebagaimana peruntukannya dan tidak terlepas dari tanggung jawab kerusakan dan kehilangan.</p>
                    </div>

                    {{-- Closing --}}
                    <div class="text-justify leading-relaxed text-slate-800">
                        <p>Demikian Berita Acara Serah Terima ini dibuat dan ditandatangani oleh kedua belah pihak.</p>
                    </div>

                    {{-- Date and Signatures --}}
                    <div class="mt-8 pt-6 border-t-2 border-slate-300">
                        <p class="text-sm font-medium mb-8">Jakarta, {{ $bast->created_at->format('d F Y') }}</p>

                        <div class="grid grid-cols-2 gap-8">
                                                        {{-- IT Signature --}}
                            <div class="text-center">
                                <p class="text-sm font-medium mb-4">Diserahkan Oleh,</p>
                                @if ($bast->signed_by_it_at)
                                    @if ($bast->signed_by_it_signature && str_starts_with($bast->signed_by_it_signature, 'data:image'))
                                        <img src="{{ $bast->signed_by_it_signature }}" alt="QR IT" class="w-24 h-24 mx-auto mb-2 border border-slate-200 rounded p-1 bg-white">
                                    @endif
                                    <p class="text-xs text-green-600 font-medium mb-1">✓ Ditandatangani</p>
                                    <p class="font-semibold">{{ $bast->signed_by_it_name }}</p>
                                    <p class="text-xs text-slate-600">{{ $bast->signed_by_it_at->format('d/m/Y H:i') }}</p>
                                @else
                                    <div class="w-24 h-24 mx-auto border-2 border-dashed border-slate-300 rounded flex items-center justify-center text-xs text-slate-400 mb-2">Belum TTD</div>
                                @endif
                                <p class="text-xs text-slate-600 mt-2">IT Department</p>
                            </div>

                            {{-- Recipient Signature --}}
                            <div class="text-center">
                                <p class="text-sm font-medium mb-4">Diterima Oleh,</p>
                                @if ($bast->signed_by_recipient_at)
                                    @if ($bast->signed_by_recipient_signature && str_starts_with($bast->signed_by_recipient_signature, 'data:image'))
                                        <img src="{{ $bast->signed_by_recipient_signature }}" alt="QR Penerima" class="w-24 h-24 mx-auto mb-2 border border-slate-200 rounded p-1 bg-white">
                                    @endif
                                    <p class="text-xs text-green-600 font-medium mb-1">✓ Ditandatangani</p>
                                    <p class="font-semibold">{{ $bast->signed_by_recipient_name }}</p>
                                    <p class="text-xs text-slate-600">{{ $bast->signed_by_recipient_at->format('d/m/Y H:i') }}</p>
                                @else
                                    <div class="w-24 h-24 mx-auto border-2 border-dashed border-slate-300 rounded flex items-center justify-center text-xs text-slate-400 mb-2">Belum TTD</div>
                                @endif
                                <p class="text-xs text-slate-600 mt-2">Divisi Penerima</p>
                            </div>
                    </div>
                </div>
            </div>
            </x-card>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            {{-- Status Card --}}
            <x-card>
                <h4 class="font-semibold text-slate-900 mb-4 text-sm">Status BAST</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center text-white text-xs">✓</div>
                        <span>Draft Dibuat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full {{ $bast->signed_by_it_at ? 'bg-green-500' : 'border-2 border-slate-300' }} flex items-center justify-center text-white text-xs">
                            {{ $bast->signed_by_it_at ? '✓' : '1' }}
                        </div>
                        <span>{{ $bast->signed_by_it_at ? '✓ IT Signed' : 'IT Signing' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full {{ $bast->signed_by_recipient_at ? 'bg-green-500' : 'border-2 border-slate-300' }} flex items-center justify-center text-white text-xs">
                            {{ $bast->signed_by_recipient_at ? '✓' : '2' }}
                        </div>
                        <span>{{ $bast->signed_by_recipient_at ? '✓ Recipient Signed' : 'Recipient Signing' }}</span>
                    </div>
                </div>
            </x-card>

            {{-- Info Card --}}
            <x-card>
                <h4 class="font-semibold text-slate-900 mb-3 text-sm">Informasi</h4>
                <div class="text-xs space-y-2 text-slate-600">
                    <div>
                        <p class="font-semibold text-slate-900">Penerima</p>
                        <p>{{ $bast->recipient->name }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Dibuat</p>
                        <p>{{ $bast->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</x-layout>
