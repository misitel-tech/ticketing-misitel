<x-layout title="Lengkapi Data Aset">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('accounting.asset-requests.index') }}" class="text-blue-600 hover:underline text-sm">← Kembali</a>
            <h2 class="text-2xl font-bold text-slate-900 mt-2">
                @if($isEditing) Edit Data Aset (Diisi ulang) @else Lengkapi Data Aset @endif
            </h2>
            <p class="text-slate-600 text-sm mt-1">Ticket #{{ $assetDataRequest->ticket->ticket_number }} - {{ $assetDataRequest->asset->asset_name }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Info Panel -->
            <div class="lg:col-span-1">
                <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4 space-y-3">
                    <div>
                        <p class="text-xs text-blue-600 font-semibold uppercase">Ticket</p>
                        <p class="font-mono font-bold text-slate-900">{{ $assetDataRequest->ticket->ticket_number }}</p>
                    </div>
                    <hr class="border-blue-200">
                    <div>
                        <p class="text-xs text-blue-600 font-semibold uppercase">Aset</p>
                        <p class="font-medium text-slate-900">{{ $assetDataRequest->asset->asset_name }}</p>
                        <p class="font-mono text-sm text-slate-600">{{ $assetDataRequest->asset->code_ga }}</p>
                    </div>
                    <hr class="border-blue-200">
                    <div>
                        <p class="text-xs text-blue-600 font-semibold uppercase">Diminta Oleh</p>
                        <p class="font-medium text-slate-900">{{ $assetDataRequest->requestedBy->name }}</p>
                    </div>
                    <hr class="border-blue-200">
                    <div>
                        <p class="text-xs text-blue-600 font-semibold uppercase">Status</p>
                        <p class="font-medium">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $assetDataRequest->status === 'pending' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800' }}">
                                {{ $assetDataRequest->status === 'pending' ? 'Menunggu' : 'Selesai' }}
                            </span>
                        </p>
                    </div>
                    <hr class="border-blue-200">
                    <div>
                        <p class="text-xs text-blue-600 font-semibold uppercase">Tanggal Request</p>
                        <p class="text-sm text-slate-600">{{ $assetDataRequest->created_at->format('d F Y H:i') }}</p>
                        @if($isEditing)
                            <p class="text-xs text-slate-500 mt-1">Diedit: {{ $assetDataRequest->updated_at->format('d F Y H:i') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Form Panel -->
            <div class="lg:col-span-2">
                <div class="bg-white border-2 border-slate-300 rounded-lg p-6">
                    <form method="POST" action="{{ route('accounting.asset-requests.update', $assetDataRequest) }}">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <!-- Purchase Date -->
                            <div>
                                <label for="purchase_date" class="block text-sm font-semibold text-slate-900 mb-2">
                                    Tanggal Pembelian <span class="text-red-600">*</span>
                                </label>
                                <input type="date" 
                                       id="purchase_date"
                                       name="purchase_date"
                                       value="{{ old('purchase_date', $assetDataRequest->asset->purchase_date?->format('Y-m-d')) }}"
                                       required
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('purchase_date')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Warranty Date -->
                            <div>
                                <label for="warranty_date" class="block text-sm font-semibold text-slate-900 mb-2">
                                    Tanggal Akhir Garansi <span class="text-red-600">*</span>
                                </label>
                                <input type="date" 
                                       id="warranty_date"
                                       name="warranty_date"
                                       value="{{ old('warranty_date', $assetDataRequest->asset->warranty_end_date?->format('Y-m-d')) }}"
                                       required
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('warranty_date')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Purchase Price -->
                            <div>
                                <label for="purchase_price" class="block text-sm font-semibold text-slate-900 mb-2">
                                    Harga Pembelian (Rp) <span class="text-red-600">*</span>
                                </label>
                                <input type="number" 
                                       id="purchase_price"
                                       name="purchase_price"
                                       step="0.01"
                                       min="0"
                                       value="{{ old('purchase_price', $assetDataRequest->asset->purchase_price) }}"
                                       required
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="0">
                                <p class="text-xs text-slate-500 mt-1">Digunakan untuk perhitungan NBV (Net Book Value)</p>
                                @error('purchase_price')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Info Message -->
                            <div class="bg-green-50 border border-green-200 rounded p-3">
                                <p class="text-sm text-green-700">
                                    @if($isEditing)
                                        ✓ Data akan diperbarui. Tim IT tidak akan diberitahu ulang.
                                    @else
                                        ✓ Data ini akan disimpan ke aset dan Tim IT akan diberitahu untuk melanjutkan diagnosis.
                                    @endif
                                </p>
                            </div>

                            <!-- Buttons -->
                            <div class="flex gap-3 pt-4">
                                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                                    @if($isEditing) Perbarui Data @else Simpan & Kirim Notifikasi @endif
                                </button>
                                <a href="{{ route('accounting.asset-requests.index') }}" class="px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition font-medium">
                                    Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>
