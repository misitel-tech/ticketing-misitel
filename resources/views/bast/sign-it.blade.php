<x-layout title="Tanda Tangan IT - BAST">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Tanda Tangan BAST - Sebagai IT Staff</h2>
        <p class="text-slate-600 text-sm mt-1">Mohon tanda tangan untuk mengesahkan penerimaan asset</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2">
            <x-card>
                {{-- Asset Summary --}}
                <div class="mb-6 p-4 bg-slate-50 rounded-lg border border-slate-200">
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
                            <p class="text-slate-600">Penerima</p>
                            <p class="font-semibold text-slate-900">{{ $bast->recipient->name }}</p>
                        </div>
                        <div>
                            <p class="text-slate-600">Kategori</p>
                            <p class="font-semibold text-slate-900">{{ $bast->assetCodeRequest->category }}</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('bast.sign-it', $bast) }}" class="space-y-6">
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
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Nama Penandatangan</label>
                        <input type="text" name="signature_name" value="{{ auth()->user()->name }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama lengkap">
                        @error('signature_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Canvas Signature (Hidden by default) --}}
                    <div id="canvasContainer" class="hidden">
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Tanda Tangan Digital</label>
                        <div class="border-2 border-slate-300 rounded-lg overflow-hidden bg-white">
                            <canvas id="signatureCanvas" width="400" height="150" class="w-full border-b border-slate-300 bg-white cursor-crosshair"></canvas>
                        </div>
                        <div class="flex gap-2 mt-2">
                            <button type="button" onclick="clearSignature()" class="px-3 py-1 text-sm bg-slate-200 text-slate-900 rounded hover:bg-slate-300">
                                Hapus
                            </button>
                            <p class="text-xs text-slate-600 flex-1">Tanda tangan di atas, kemudian klik Lanjut</p>
                        </div>
                        <input type="hidden" name="signature_canvas" id="signatureCanvas_input">
                    </div>

                    {{-- Terms & Conditions --}}
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-800">
                        <p class="mb-2">Dengan menandatangani dokumen ini, saya menyatakan bahwa:</p>
                        <ul class="list-disc list-inside space-y-1 text-xs">
                            <li>Asset telah diterima dalam kondisi baik</li>
                            <li>Semua data asset sesuai dengan barang fisik</li>
                            <li>Siap diserahkan kepada penerima</li>
                        </ul>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium">
                            Simpan & Lanjut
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
                        <span class="inline-block w-2 h-2 bg-blue-500 rounded-full"></span>
                        <span class="font-medium">Tanda Tangan IT</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-slate-300 rounded-full"></span>
                        <span class="text-slate-500">Tanda Tangan Penerima</span>
                    </div>
                </div>
            </x-card>

            <x-card class="mt-4">
                <h4 class="font-semibold text-slate-900 mb-2 text-sm">Informasi Penerima</h4>
                <div class="text-sm space-y-2 text-slate-600">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $bast->recipient->name }}</p>
                        <p>{{ $bast->recipient->department ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ $bast->recipient->email }}</p>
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
