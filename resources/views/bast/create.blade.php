<x-layout title="Buat BAST">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Berita Acara Serah Terima (BAST)</h2>
        <p class="text-slate-600 text-sm mt-1">Isi formulir sesuai template BAST</p>
    </div>

    <div class="max-w-4xl mx-auto">
        {{-- Form Container - Mirip Kertas BAST --}}
        <x-card class="bg-white border-2 border-slate-300 shadow-lg">
            {{-- Header --}}
            <div class="text-center border-b-2 border-slate-300 pb-4 mb-6">
                <div class="text-3xl font-bold text-blue-600 mb-2">⬢ MISITEL</div>
                <h1 class="text-xl font-bold text-slate-900">BERITA ACARA SERAH TERIMA</h1>
                <p class="text-sm text-slate-600 mt-1">No. Dokumen: <span class="font-mono font-bold text-slate-900">{{ $codeRequest->code_ga }}</span></p>
            </div>

            {{-- Form Content --}}
            <form method="POST" action="/bast/store/{{ $codeRequest->id }}" class="space-y-6">
                @csrf

                {{-- Intro Text --}}
                <div class="text-sm text-justify leading-relaxed text-slate-800">
                    <p class="mb-3">Pada hari ini, <span class="font-semibold">Kamis</span> tanggal <span class="font-semibold">{{ now()->format('d F Y') }}</span>, bertempat di Jakarta, kami yang bertanda tangan di bawah ini IT Department:</p>
                    <p>Dengan ini, menyerahkan {{ $codeRequest->category }} kepada Sdr. <span class="font-semibold">{{ $codeRequest->recipient->name }}</span> - berupa:</p>
                </div>

                {{-- Asset Details Section --}}
                <div class="space-y-3 pl-4 text-sm">
                    {{-- Pre-filled --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium">Nama perangkat</label>
                            <div class="text-slate-900 font-semibold">{{ $codeRequest->asset_name }}</div>
                        </div>
                    </div>

                    {{-- Merk (fillable) --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium mb-1">Merk</label>
                            <input type="text" name="asset_merk" value="{{ old('asset_merk') }}" 
                                placeholder="Contoh: Lenovo, Dell, HP, etc."
                                class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('asset_merk') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Type (fillable) --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium mb-1">Type</label>
                            <input type="text" name="asset_type" value="{{ old('asset_type') }}" 
                                placeholder="Contoh: Laptop v14 G5 IRL, ThinkPad E14, etc."
                                class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('asset_type') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Serial Number (pre-filled) --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium">Nomor Seri</label>
                            <div class="text-slate-900 font-semibold">{{ $codeRequest->serial_number ?? '-' }}</div>
                        </div>
                    </div>

                    {{-- RAM (fillable) --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium mb-1">RAM</label>
                            <input type="text" name="asset_ram" value="{{ old('asset_ram') }}" 
                                placeholder="Contoh: 16GB, 8GB, 32GB, etc."
                                class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('asset_ram') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Storage (fillable) --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium mb-1">Storage</label>
                            <input type="text" name="asset_storage" value="{{ old('asset_storage') }}" 
                                placeholder="Contoh: 512GB SSD, 1TB HDD, 256GB NVMe, etc."
                                class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('asset_storage') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Warna (fillable) --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium mb-1">Warna</label>
                            <input type="text" name="asset_color" value="{{ old('asset_color') }}" 
                                placeholder="Contoh: Abu-Abu, Hitam, Silver, Gunmetal, etc."
                                class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('asset_color') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Peruntukan (editable, pre-filled with recipient name) --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium mb-1">Peruntukan</label>
                            <input type="text" name="asset_purpose" value="{{ old('asset_purpose', $codeRequest->recipient->name) }}" 
                                placeholder="Nama penerima asset"
                                class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('asset_purpose') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- No. Coding (editable) --}}
                    <div class="flex gap-4">
                        <span class="w-2 text-slate-900">-</span>
                        <div class="flex-1">
                            <label class="block text-slate-700 font-medium mb-1">No.Coding</label>
                            <input type="text" name="asset_coding" value="{{ old('asset_coding', $codeRequest->code_ga) }}" 
                                placeholder="Kode GA dari sistem"
                                class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                            @error('asset_coding') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- Responsibility Text --}}
                <div class="text-sm text-justify leading-relaxed text-slate-800 p-4 bg-slate-50 rounded border border-slate-200">
                    <p>Selanjutnya akan menjadi tanggung jawab ybs untuk menjaga, merawat barang inventaris kantor sebagaimana peruntukannya dan tidak terlepas dari tanggung jawab kerusakan dan kehilangan.</p>
                </div>

                {{-- Closing Text --}}
                <div class="text-sm text-slate-800 p-4 bg-slate-50 rounded border border-slate-200">
                    <p>Demikian Berita Acara Serah Terima ini dibuat dan ditandatangani oleh kedua belah pihak.</p>
                </div>

                {{-- Action Buttons --}}
                <div class="flex gap-3 pt-6 border-t-2 border-slate-200">
                    <button type="submit" class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-center">
                        💾 Simpan BAST
                    </button>
                    <a href="/asset-code-requests/{{ $codeRequest->id }}" class="flex-1 px-4 py-3 bg-slate-200 text-slate-900 rounded-lg hover:bg-slate-300 transition-colors font-medium text-center">
                        Batal
                    </a>
                </div>
            </form>
        </x-card>

        {{-- Info Box --}}
        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800">
            <p><strong>ℹ️ Petunjuk:</strong> Isi field yang kosong (Merk, Type, RAM, Storage, Warna). Field lainnya sudah otomatis terisi. Setelah klik "Simpan BAST", Anda bisa preview, edit, dan download dokumentnya.</p>
        </div>
    </div>
</x-layout>
