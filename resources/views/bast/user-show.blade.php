<x-layout title="BAST Document">
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">📋 BAST Document</h1>
                <p class="text-slate-600 mt-1">Berita Acara Serah Terima Asset</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-slate-600">Document #</p>
                <p class="text-xl font-mono font-bold text-slate-900">{{ $bast->document_number }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- BAST Form Card -->
            <x-card padding="false" class="mb-6">
                <!-- Document Header -->
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h2 class="text-lg font-semibold text-slate-900">Informasi Asset</h2>
                </div>

                <!-- Asset Details -->
                <div class="px-6 py-6 space-y-6">
                    <!-- Asset Identification -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-2 uppercase tracking-wide">Nama Asset</label>
                            <p class="text-sm font-semibold text-slate-900">{{ $bast->assetCodeRequest->asset_name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-2 uppercase tracking-wide">Code GA</label>
                            <p class="text-sm font-mono font-bold text-blue-700">{{ $bast->code_ga ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Asset Specs -->
                    <div class="bg-slate-50 p-4 rounded border border-slate-200">
                        <h3 class="text-sm font-semibold text-slate-900 mb-4">Spesifikasi Teknis</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-slate-600 uppercase tracking-wide">Merk</p>
                                <p class="text-sm font-medium text-slate-900">{{ $bast->asset_merk ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-600 uppercase tracking-wide">Tipe</p>
                                <p class="text-sm font-medium text-slate-900">{{ $bast->asset_type ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-600 uppercase tracking-wide">RAM</p>
                                <p class="text-sm font-medium text-slate-900">{{ $bast->asset_ram ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-600 uppercase tracking-wide">Storage</p>
                                <p class="text-sm font-medium text-slate-900">{{ $bast->asset_storage ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recipient Info -->
                    <div class="bg-blue-50 p-4 rounded border border-blue-200">
                        <h3 class="text-sm font-semibold text-blue-900 mb-3">Penerima Asset</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-blue-800">Nama:</span>
                                <span class="text-sm font-semibold text-blue-900">{{ $bast->recipient->name ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-blue-800">Departemen:</span>
                                <span class="text-sm font-semibold text-blue-900">{{ $bast->recipient->department ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-blue-800">Divisi:</span>
                                <span class="text-sm font-semibold text-blue-900">{{ $bast->recipient->division ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Signature Status -->
                    <div class="border-t border-slate-200 pt-6">
                        <h3 class="text-sm font-semibold text-slate-900 mb-4">Status Penandatanganan</h3>
                        <div class="space-y-3">
                            <!-- IT Signature -->
                            <div class="flex items-center justify-between p-3 bg-green-50 rounded border border-green-200">
                                <div>
                                    <p class="text-sm font-semibold text-green-900">IT Staff</p>
                                    @if ($bast->signed_by_it_at)
                                        <p class="text-xs text-green-700">Ditandatangani: {{ $bast->signed_by_it_at->format('d/m/Y H:i') }}</p>
                                        <p class="text-xs text-green-700">Oleh: {{ $bast->signed_by_it_name }}</p>
                                    @else
                                        <p class="text-xs text-green-600">Belum ditandatangani</p>
                                    @endif
                                </div>
                                <div class="text-2xl">
                                    @if ($bast->signed_by_it_at)
                                        ✓
                                    @else
                                        ⏳
                                    @endif
                                </div>
                            </div>

                            <!-- Recipient Signature -->
                            <div class="flex items-center justify-between p-3 @if($bast->signed_by_recipient_at) bg-green-50 border border-green-200 @else bg-yellow-50 border border-yellow-200 @endif rounded">
                                <div>
                                    <p class="@if($bast->signed_by_recipient_at) text-green-900 @else text-yellow-900 @endif text-sm font-semibold">Penerima Asset (Anda)</p>
                                    @if ($bast->signed_by_recipient_at)
                                        <p class="text-xs text-green-700">Ditandatangani: {{ $bast->signed_by_recipient_at->format('d/m/Y H:i') }}</p>
                                        <p class="text-xs text-green-700">Oleh: {{ $bast->signed_by_recipient_name }}</p>
                                    @else
                                        <p class="text-xs text-yellow-700">Menunggu tanda tangan Anda</p>
                                    @endif
                                </div>
                                <div class="text-2xl">
                                    @if ($bast->signed_by_recipient_at)
                                        ✓
                                    @else
                                        ⏳
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>

            <!-- Sign Form (if not yet signed) -->
            @if ($bast->status === 'pending_recipient_sign')
                <x-card padding="false" class="border-2 border-blue-300">
                    <div class="px-6 py-4 border-b border-blue-200 bg-blue-50">
                        <h2 class="text-lg font-semibold text-blue-900">✍️ Tanda Tangani BAST</h2>
                        <p class="text-sm text-blue-700 mt-1">Pilih metode tanda tangan dan submit untuk menyelesaikan proses</p>
                    </div>

                    <form method="POST" action="{{ route('bast.sign-recipient', $bast) }}" class="px-6 py-6 space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Signature Method Selection -->
                        <div>
                            <label class="text-sm font-semibold text-slate-900 mb-3 block">
                                Pilih Metode Tanda Tangan
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="relative flex items-center p-4 border-2 border-slate-200 rounded cursor-pointer hover:border-blue-300 transition-colors" 
                                       onclick="document.getElementById('method-typed').checked = true; toggleMethod();">
                                    <input type="radio" id="method-typed" name="signature_method" value="typed" checked class="mr-3">
                                    <div>
                                        <p class="font-medium text-slate-900">Ketik Nama</p>
                                        <p class="text-xs text-slate-600">Input teks langsung</p>
                                    </div>
                                </label>

                                <label class="relative flex items-center p-4 border-2 border-slate-200 rounded cursor-pointer hover:border-blue-300 transition-colors"
                                       onclick="document.getElementById('method-canvas').checked = true; toggleMethod();">
                                    <input type="radio" id="method-canvas" name="signature_method" value="canvas" class="mr-3">
                                    <div>
                                        <p class="font-medium text-slate-900">Tanda Tangan Digital</p>
                                        <p class="text-xs text-slate-600">Gambar di kanvas</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Signature Input (Typed) -->
                        <div id="typed-input-section">
                            <label class="text-sm font-medium text-slate-900 mb-2 block">
                                Nama Lengkap / Inisial
                            </label>
                            <input type="text" name="signature_name" 
                                   placeholder="Contoh: Achmad atau ACH"
                                   class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <p class="text-xs text-slate-500 mt-2">Masukkan nama lengkap atau inisial Anda</p>
                        </div>

                        <!-- Canvas Section (Hidden by default) -->
                        <div id="canvas-section" class="hidden">
                            <p class="text-sm font-medium text-slate-900 mb-3">Gambar Tanda Tangan Anda</p>
                            <div class="border-2 border-dashed border-slate-300 rounded-lg overflow-hidden bg-slate-50">
                                <canvas id="signature-canvas" 
                                        width="600" height="200" 
                                        class="w-full cursor-crosshair bg-white" 
                                        style="touch-action: none;"></canvas>
                            </div>
                            <input type="hidden" name="signature_canvas" id="signature-data">
                            <div class="flex gap-2 mt-3">
                                <button type="button" class="text-sm text-slate-600 hover:text-slate-900 underline"
                                        onclick="clearSignatureCanvas()">
                                    🗑️ Hapus Tanda Tangan
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex gap-3 pt-4 border-t border-slate-200">
                            <button type="submit" 
                                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                                ✓ Tandatangani & Submit
                            </button>
                            <a href="{{ route('bast.history') }}" 
                               class="px-6 py-3 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition-colors font-medium">
                                Batal
                            </a>
                        </div>
                    </form>
                </x-card>
            @else
                <x-card class="bg-green-50 border-2 border-green-200">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">✓</div>
                        <div>
                            <h3 class="text-lg font-semibold text-green-900">BAST Sudah Ditandatangani</h3>
                            @if ($bast->signed_by_recipient_at)
                                <p class="text-sm text-green-700">Dokumen ini telah selesai diproses pada {{ $bast->signed_by_recipient_at->format('d F Y H:i') }}</p>
                            @else
                                <p class="text-sm text-green-700">Dokumen telah ditandatangani oleh IT staff</p>
                            @endif
                        </div>
                    </div>
                </x-card>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Actions Card -->
            <x-card class="mb-6">
                <h3 class="text-sm font-semibold text-slate-900 mb-4">🔧 Aksi</h3>
                <div class="space-y-2">
                    <a href="{{ route('bast.download-pdf', $bast) }}" target="_blank"
                       class="block w-full px-4 py-2 text-sm text-center bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors font-medium">
                        📥 Download PDF
                    </a>
                    <a href="{{ route('bast.show', $bast) }}"
                       class="block w-full px-4 py-2 text-sm text-center bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium">
                        👁️ Lihat Detail
                    </a>
                    <a href="{{ route('bast.history') }}"
                       class="block w-full px-4 py-2 text-sm text-center bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200 transition-colors font-medium">
                        📋 Kembali ke Daftar
                    </a>
                </div>
            </x-card>

            <!-- Status Card -->
            <x-card class="bg-slate-50">
                <h3 class="text-sm font-semibold text-slate-900 mb-4">📊 Status</h3>
                <div class="space-y-3">
                    <div class="text-center">
                        @if ($bast->status === 'completed')
                            <x-badge color="green">✓ Selesai</x-badge>
                        @else
                            <x-badge color="yellow">⏳ Menunggu Signature</x-badge>
                        @endif
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</x-layout>

<script>
    let isDrawing = false;
    const canvas = document.getElementById('signature-canvas');
    const ctx = canvas?.getContext('2d');
    const dataInput = document.getElementById('signature-data');

    function toggleMethod() {
        const method = document.querySelector('input[name="signature_method"]:checked').value;
        const typedSection = document.getElementById('typed-input-section');
        const canvasSection = document.getElementById('canvas-section');
        const nameInput = document.querySelector('input[name="signature_name"]');

        if (method === 'typed') {
            typedSection.classList.remove('hidden');
            canvasSection.classList.add('hidden');
            nameInput.required = true;
        } else {
            typedSection.classList.add('hidden');
            canvasSection.classList.remove('hidden');
            nameInput.required = false;
        }
    }

    if (canvas) {
        canvas.addEventListener('pointerdown', (e) => {
            isDrawing = true;
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            ctx.beginPath();
            ctx.moveTo(
                (e.clientX - rect.left) * scaleX,
                (e.clientY - rect.top) * scaleY
            );
        });

        canvas.addEventListener('pointermove', (e) => {
            if (!isDrawing) return;
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            ctx.lineTo(
                (e.clientX - rect.left) * scaleX,
                (e.clientY - rect.top) * scaleY
            );
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.stroke();
        });

        canvas.addEventListener('pointerup', () => {
            isDrawing = false;
            if (dataInput) {
                dataInput.value = canvas.toDataURL('image/png');
            }
        });

        canvas.addEventListener('pointerleave', () => {
            isDrawing = false;
        });
    }

    function clearSignatureCanvas() {
        if (canvas && ctx) {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            if (dataInput) {
                dataInput.value = '';
            }
        }
    }

    // Form submission validation
    document.addEventListener('submit', function(e) {
        const method = document.querySelector('input[name="signature_method"]:checked').value;
        if (method === 'typed') {
            const nameInput = document.querySelector('input[name="signature_name"]');
            if (!nameInput.value.trim()) {
                e.preventDefault();
                alert('Harap masukkan nama Anda');
            }
        } else if (method === 'canvas') {
            if (!dataInput.value) {
                e.preventDefault();
                alert('Harap gambar tanda tangan Anda terlebih dahulu');
            }
        }
    });
</script>
