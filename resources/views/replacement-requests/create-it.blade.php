<x-layout title="Replacement Request Form (IT) - {{ $ticket->ticket_number }}">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

            {{-- Formal letterhead --}}
            <div class="bg-primary-700 px-8 py-6 flex items-center gap-4">
                <div class="w-14 h-14 rounded-lg bg-white flex items-center justify-center font-bold text-primary-700 text-xl">
                    MSL
                </div>
                <div>
                    <p class="text-white font-bold text-lg tracking-wide">PT MISITEL</p>
                    <p class="text-primary-100 text-xs">Asset Replacement Request Form (IT Fill)</p>
                </div>
            </div>

            <div class="px-8 py-8">
                <div class="text-center mb-8">
                    <h1 class="text-lg font-bold text-slate-900 uppercase tracking-wide">Form Penggantian Aset (IT)</h1>
                    <p class="text-sm text-slate-500 mt-1">Ticket Reference: {{ $ticket->ticket_number }}</p>
                </div>

                {{-- Requester info (auto-filled, read-only) --}}
                <div class="grid grid-cols-2 gap-4 mb-6 text-sm border-b border-slate-200 pb-6">
                    <div>
                        <p class="text-slate-500">Nama Pemohon</p>
                        <p class="font-medium text-slate-800">{{ $ticket->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Departemen</p>
                        <p class="font-medium text-slate-800">{{ $ticket->user->department ?? '-' }} / {{ $ticket->user->division ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Aset Lama</p>
                        <p class="font-medium text-slate-800">{{ $ticket->asset->asset_name ?? '-' }} ({{ $ticket->asset->code_ga ?? $ticket->asset->asset_code ?? '-' }})</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Ditangani oleh IT</p>
                        <p class="font-medium text-slate-800">{{ auth()->user()->name }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('replacement-requests.store', $ticket) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    {{-- Item Type Selection --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Barang</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="flex items-center space-x-2 border rounded-lg p-3 cursor-pointer hover:border-primary-500">
                                <input type="radio" name="item_type" value="laptop" class="text-primary-600" checked>
                                <span class="text-sm font-medium">Laptop</span>
                            </label>
                            <label class="flex items-center space-x-2 border rounded-lg p-3 cursor-pointer hover:border-primary-500">
                                <input type="radio" name="item_type" value="peripheral" class="text-primary-600">
                                <span class="text-sm font-medium">Peripheral</span>
                                <span class="text-xs text-slate-500">(keyboard, mouse, RAM)</span>
                            </label>
                            <label class="flex items-center space-x-2 border rounded-lg p-3 cursor-pointer hover:border-primary-500">
                                <input type="radio" name="item_type" value="other" class="text-primary-600">
                                <span class="text-sm font-medium">Lainnya</span>
                            </label>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">
                            Laptop memerlukan approval, peripheral dan lainnya auto-approved langsung jadi PDF.
                        </p>
                    </div>

                    <x-textarea label="Tujuan / Alasan Permohonan" name="purpose" required rows="3"
                        placeholder="Jelaskan mengapa aset ini perlu diganti">{{ old('purpose') }}</x-textarea>

                    <x-textarea label="Spesifikasi Barang yang Diinginkan" name="proposed_spec" required rows="4"
                        placeholder="Contoh: Lenovo ThinkPad E14, RAM 16GB, SSD 512GB, Processor Intel Core i5">{{ old('proposed_spec') }}</x-textarea>

                    {{-- Vendor Information --}}
                    <div class="border-t border-slate-200 pt-5">
                        <h3 class="text-sm font-medium text-slate-700 mb-3">Informasi Vendor</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <x-input label="Nama Vendor" name="vendor_name" 
                                placeholder="Nama vendor supplier" value="{{ old('vendor_name') }}" />
                            <x-textarea label="Alamat Vendor" name="vendor_address" rows="2"
                                placeholder="Alamat lengkap vendor" value="{{ old('vendor_address') }}" />
                        </div>
                        <p class="text-xs text-slate-400 mt-1">
                            Informasi vendor akan digunakan untuk dokumen PDF. Jika vendor belum ada di database, bisa input manual.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Referensi (opsional)</label>
                        <input type="file" name="reference_image" accept="image/*" class="w-full text-sm rounded-lg border-slate-300">
                        <p class="text-xs text-slate-400 mt-1">Misal: screenshot dari toko online. Max 4MB.</p>
                        @error('reference_image')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <x-input label="Link Referensi Produk (opsional)" name="reference_link" type="url"
                        placeholder="https://..." value="{{ old('reference_link') }}" />

                    <div class="flex gap-3 pt-4 border-t border-slate-200">
                        <x-button type="submit">Buat Form Penggantian</x-button>
                        <a href="{{ route('tickets.show', $ticket) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>