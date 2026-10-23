<x-layout title="Buat Permintaan Code Asset">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Buat Permintaan Code Asset</h2>
        <p class="text-slate-600 text-sm mt-1">Minta code unik untuk asset baru dari GA</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-card>
                <form method="POST" action="{{ route('asset-code-requests.store') }}" class="space-y-6">
                    @csrf

                    {{-- Asset Name --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Nama Asset</label>
                        <input type="text" name="asset_name" value="{{ old('asset_name') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Contoh: Laptop Lenovo ThinkPad E14">
                        @error('asset_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Kategori</label>
                        <select name="category" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Serial Number --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Serial Number (Opsional)</label>
                        <input type="text" name="serial_number" value="{{ old('serial_number') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nomor seri dari asset">
                        @error('serial_number')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Recipient --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Penerima Asset</label>
                        <select name="recipient_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                            <option value="">Pilih Penerima</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('recipient_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->department }})
                                </option>
                            @endforeach
                        </select>
                        @error('recipient_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 mb-2">Catatan (Opsional)</label>
                        <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Catatan kondisi atau informasi tambahan"></textarea>
                        @error('notes')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Terms --}}
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-800">
                        <p class="mb-2"><strong>Sebelum submit, pastikan:</strong></p>
                        <ul class="list-disc list-inside space-y-1 text-xs">
                            <li>Asset sudah diterima dari Procurement</li>
                            <li>Nama asset dan penerima sudah benar</li>
                            <li>Serial number sudah dicek di barang fisik</li>
                        </ul>
                    </div>

                    {{-- Submit --}}
                    <div class="flex gap-3 pt-4">
                        <button type="submit" class="flex-1 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium">
                            Buat Permintaan
                        </button>
                        <a href="{{ route('asset-code-requests.index') }}" class="px-4 py-2 bg-slate-200 text-slate-900 rounded-lg hover:bg-slate-300 transition-colors font-medium">
                            Batal
                        </a>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- Info Sidebar --}}
        <div>
            <x-card>
                <h4 class="font-semibold text-slate-900 mb-3">Alur Proses</h4>
                <div class="space-y-3 text-sm text-slate-600">
                    <div class="flex gap-3">
                        <div class="text-primary-600 font-bold">1</div>
                        <div>
                            <p class="font-semibold text-slate-900">Buat Permintaan</p>
                            <p class="text-xs">Anda submit data asset di form ini</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="text-primary-600 font-bold">2</div>
                        <div>
                            <p class="font-semibold text-slate-900">GA Review</p>
                            <p class="text-xs">GA mengecek dan approve permintaan</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="text-primary-600 font-bold">3</div>
                        <div>
                            <p class="font-semibold text-slate-900">Generate Code</p>
                            <p class="text-xs">GA generate unique code GA untuk asset</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="text-primary-600 font-bold">4</div>
                        <div>
                            <p class="font-semibold text-slate-900">BAST & Sign</p>
                            <p class="text-xs">Buat BAST & tandatangani dengan penerima</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="text-primary-600 font-bold">5</div>
                        <div>
                            <p class="font-semibold text-slate-900">Asset Registered</p>
                            <p class="text-xs">Asset otomatis masuk ke sistem</p>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card class="mt-4">
                <h4 class="font-semibold text-slate-900 mb-2 text-sm">Informasi</h4>
                <p class="text-xs text-slate-600">
                    Code yang dihasilkan akan unik untuk setiap asset dan tidak bisa diubah. Code ini akan ditempel pada barang fisik sebagai identitas asset.
                </p>
            </x-card>
        </div>
    </div>
</x-layout>
