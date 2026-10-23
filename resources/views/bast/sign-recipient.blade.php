<x-layout title="Tanda Tangan Penerima - BAST">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Tanda Tangan BAST - Sebagai Penerima</h2>
        <p class="text-slate-600 text-sm mt-1">Mohon tanda tangan untuk konfirmasi penerimaan asset</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2">
            <x-card>
                {{-- Asset Summary --}}
                <div class="mb-6 p-4 bg-green-50 rounded-lg border border-green-200">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-slate-600">Code GA</p>
                            <p class="font-bold text-lg text-slate-900">{{ $bast->code_ga }}</p>
                        </div>
                        <div>
                            <p class="text-slate-600">Asset</p>
                            <p class="font-semibold text-slate-900">{{ $bast->assetCodeRequest->asset_name }}</p>
                        </div>
                        <div>
                            <p class="text-slate-600">Kategori</p>
                            <p class="font-semibold text-slate-900">{{ $bast->assetCodeRequest->category }}</p>
                        </div>
                        <div>
                            <p class="text-slate-600">Serial Number</p>
                            <p class="font-semibold text-slate-900">{{ $bast->assetCodeRequest->serial_number ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                {{-- IT Signature Preview --}}
                <div class="mb-6 p-4 bg-slate-50 rounded-lg border border-slate-200">
                    <h4 class="font-semibold text-slate-900 mb-3 text-sm">✓ Sudah Ditandatangani IT</h4>
                    <div class="flex items-start gap-4">
                        <div>
                            @if ($bast->signed_by_it_signature && str_starts_with($bast->signed_by_it_signature, 'data:image'))
                                <img src="{{ $bast->signed_by_it_signature }}" alt="Tanda Tangan IT" class="w-32 h-20 border border-slate-300 rounded">
                            @else
                                <div class="w-32 h-20 border-2 border-dashed border-slate-300 rounded flex items-center justify-center text-sm text-slate-600">
                                    [Tanda Tangan]
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-slate-900">{{ $bast->signed_by_it_name }}</p>
                            <p class="text-sm text-slate-600">Ditandatangani: {{ $bast->signed_by_it_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Recipient Signature Form --}}
                <form method="POST" action="{{ route('bast.sign-recipient', $bast) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Signature Method Selection --}}
                    <div class="border-b pb-4">
                        <label class="block text-sm font-semibold text-slate-900 mb-3">Metode Tanda Tangan</label>
                        <div class="space-y-2">
                            <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-slate-50" onclick="setSignatureMethod('typed')">
                                <input type="radio" name="signature_method" value="typed" checked class="w-4 h-4">
                                <span class="text-sm font-medium">Ketik Nama</span>
                            </label>
                            <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-slate-50" onclick="setSignatureMethod('canvas')">
                                <input type="radio" name="signature_method" value="canvas" class="w-4 h-4">
                                <span class="text-sm font-medium">Tanda Tangan Digital</span>
                            </label>
                        </div>
                    </div>

                    {{-- Signature Name --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Nama Penerima</label>
                        <input type="text" name="signature_name" value="{{ $bast->recipient->name }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama lengkap">
                        @error('signature_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Canvas Signature (Hidden by default) --}}
                    <div id="canvasContainer" class="hidden">
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Tanda Tangan Digital</label>
                        <p class="text-sm text-slate-600 mb-3">Silakan tanda tangan di area berikut:</p>
                        <div class="border-2 border-slate-300 rounded-lg overflow-hidden bg-white">
                            <canvas id="signatureCanvas" width="400" height="150" class="w-full border-b border-slate-300 bg-white cursor-crosshair"></canvas>
                        </div>
                        <div class="flex gap-2 mt-2">
                            <button type="button" onclick="clearSignature()" class="px-3 py-1 text-sm bg-slate-200 text-slate-900 rounded hover:bg-slate-300">
                                Hapus
                            </button>
                            <p class="text-xs text-slate-600 flex-1">Tanda tangan di atas dengan mouse/touch</p>
                        </div>
                        <input type="hidden" name="signature_canvas" id="signatureCanvas_input">
                    </div>

                    {{-- Terms & Conditions --}}
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 text-sm text-amber-800">
                        <p class="mb-2 font-semibold">Dengan menandatangani dokumen ini, saya menyatakan:</p>
                        <ul class="list-disc list-inside space-y-1 text-xs">
                            <li>Telah menerima asset di atas dalam kondisi baik</li>
                            <li>Asset akan digunakan sesuai kebijakan perusahaan</li>
                            <li>Akan melaporkan kerusakan/masalah segera ke IT</li>
                            <li>Menjaga asset dengan baik selama penggunaan</li>
                        </ul>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium">
                            Selesaikan & Tanda Tangan
                        </button>
                        <a href="{{ route('bast.show', $bast) }}" class="px-4 py-2 bg-slate-200 text-slate-900 rounded-lg hover:bg-slate-300 transition-colors font-medium">
                            Batal
                        </a>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- Sidebar Info --}}
        <div>
            <x-card>
                <h4 class="font-semibold text-slate-900 mb-3">Status Proses</h4>
                <div class="text-sm space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                        <span>✓ Code Dihasilkan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                        <span>✓ BAST Dibuat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                        <span>✓ Tanda Tangan IT</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-blue-500 rounded-full"></span>
                        <span class="font-medium">Tanda Tangan Penerima</span>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-green-50 rounded border border-green-200 text-sm text-green-800">
                    <p class="font-semibold">Langkah Terakhir!</p>
                    <p class="text-xs mt-1">Setelah menandatangani, asset akan secara otomatis terdaftar di sistem.</p>
                </div>
            </x-card>

            <x-card class="mt-4">
                <h4 class="font-semibold text-slate-900 mb-2 text-sm">Informasi Asset</h4>
                <div class="text-sm space-y-2 text-slate-600">
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold">Code GA</p>
                        <p class="font-bold text-slate-900">{{ $bast->code_ga }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold">Asset</p>
                        <p class="font-semibold text-slate-900">{{ $bast->assetCodeRequest->asset_name }}</p>
                    </div>
                </div>
            </x-card>
        </div>
    </div>

    <script>
        let isDrawing = false;
        let canvas = document.getElementById('signatureCanvas');
        let ctx = canvas ? canvas.getContext('2d') : null;
        let canvasContainer = document.getElementById('canvasContainer');

        function setSignatureMethod(method) {
            if (method === 'canvas') {
                canvasContainer.classList.remove('hidden');
                initCanvas();
            } else {
                canvasContainer.classList.add('hidden');
            }
        }

        function initCanvas() {
            if (!canvas) return;
            
            canvas.addEventListener('mousedown', startDrawing);
            canvas.addEventListener('mousemove', draw);
            canvas.addEventListener('mouseup', stopDrawing);
            canvas.addEventListener('mouseout', stopDrawing);
        }

        function startDrawing(e) {
            isDrawing = true;
            const rect = canvas.getBoundingClientRect();
            ctx.beginPath();
            ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        }

        function draw(e) {
            if (!isDrawing) return;
            const rect = canvas.getBoundingClientRect();
            ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
            ctx.stroke();
        }

        function stopDrawing() {
            isDrawing = false;
            if (canvas) {
                document.getElementById('signatureCanvas_input').value = canvas.toDataURL('image/png');
            }
        }

        function clearSignature() {
            if (ctx) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
            document.getElementById('signatureCanvas_input').value = '';
        }
    </script>
</x-layout>
