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

                    <input type="hidden" name="signature_method" value="canvas">
                    <input type="hidden" name="signature_canvas" id="signatureCanvas_input">

                    <!-- Signature Name -->
                     <div>
                        <label class = "block text-sm font-semibold text-slate-900 mb-2">
                            Nama Penandatangan TI
                        </label>
                        <input type="text" id="signature_name" name="signature_name" value="{{auth()->user()->name}}" class = "w-full px-3 py-2 border border-slate-300
                                    rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                    placeholder= "Nama Lengkap"
                                    required> @error('signature_name')
                                    <p class = "text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror   
                     </div>  
                     
                    <!-- QR CODE SIGNATURE BOX -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Pengesahan Tanda Tangan Digital (QR Code)</label>
                        
                        {{-- Kotak Awal Sebelum Diklik --}}
                        <div id="qrPlaceholder" class="p-6 border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 text-center">
                            <p class="text-sm text-slate-700 font-medium mb-1">Belum Ada Tanda Tangan Digital</p>
                            <p class="text-xs text-slate-500 mb-4">Klik tombol di bawah untuk membubuhkan QR Code Tanda Tangan resmi IT pada BAST ini</p>
                            <button type="button" onclick="generateQrSignature()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors text-sm font-semibold shadow-sm">
                                ✍️ Bubuhkan Tanda Tangan QR Digital
                            </button>
                        </div>

                        {{-- Kotak Hasil Setelah Diklik --}}
                        <div id="qrPreviewContainer" class="hidden p-5 border-2 border-green-400 rounded-xl bg-green-50/70 text-center">
                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full mb-3">
                                ✓ TANDA TANGAN DIGITAL TERVERIFIKASI
                            </span>
                            <canvas id="qrCanvas" class="mx-auto border-2 border-white shadow-md rounded-lg bg-white p-2"></canvas>
                            <p class="text-sm font-bold text-slate-900 mt-3" id="qrSignerLabel">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-600">IT Department • Siap disimpan ke dokumen BAST</p>
                        </div>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
    <script>
        function generateQrSignature() {
            const name = document.getElementById('signature_name').value.trim();
            if (!name) {
                alert('Silakan isi Nama Penandatangan terlebih dahulu.');
                return;
            }

            const qrText = `SAH - BAST: {{ $bast->document_number }} | Code GA: {{ $bast->code_ga }} | Diserahkan Oleh (IT): ${name} | Waktu: ${new Date().toLocaleString('id-ID')}`;

            const qr = new QRious({
                element: document.getElementById('qrCanvas'),
                value: qrText,
                size: 160,
                level: 'M'
            });

            document.getElementById('signatureCanvas_input').value = qr.toDataURL('image/png');
            document.getElementById('qrSignerLabel').textContent = name;
            document.getElementById('qrPlaceholder').classList.add('hidden');
            document.getElementById('qrPreviewContainer').classList.remove('hidden');
        }

        document.querySelector('form').addEventListener('submit', function(e) {
            if (!document.getElementById('signatureCanvas_input').value) {
                e.preventDefault();
                alert('Silakan klik tombol "Generate QR Tanda Tangan" terlebih dahulu sebelum menyimpan!');
            }
        });
    </script>
</x-layout>
