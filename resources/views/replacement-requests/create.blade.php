<x-layout title="Replacement Request Form - {{ $ticket->ticket_number }}">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

            {{-- Formal letterhead --}}
            <div class="bg-primary-700 px-8 py-6 flex items-center gap-4">
                {{-- TODO: replace this placeholder badge with the actual Misitel logo image,
                     e.g. <img src="{{ asset('images/misitel-logo.png') }}" class="h-12"> --}}
                <div class="w-14 h-14 rounded-lg bg-white flex items-center justify-center font-bold text-primary-700 text-xl">
                    MSL
                </div>
                <div>
                    <p class="text-white font-bold text-lg tracking-wide">PT MISITEL</p>
                    <p class="text-primary-100 text-xs">Asset Replacement Request Form</p>
                </div>
            </div>

            <div class="px-8 py-8">
                <div class="text-center mb-8">
                    <h1 class="text-lg font-bold text-slate-900 uppercase tracking-wide">Surat Permohonan Penggantian Aset</h1>
                    <p class="text-sm text-slate-500 mt-1">Ticket Reference: {{ $ticket->ticket_number }}</p>
                </div>

                {{-- Requester info (auto-filled, read-only) --}}
                <div class="grid grid-cols-2 gap-4 mb-6 text-sm border-b border-slate-200 pb-6">
                    <div>
                        <p class="text-slate-500">Nama Pemohon</p>
                        <p class="font-medium text-slate-800">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Departemen</p>
                        <p class="font-medium text-slate-800">{{ auth()->user()->department ?? '-' }} / {{ auth()->user()->division ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Aset Lama</p>
                        <p class="font-medium text-slate-800">{{ $ticket->asset->asset_name ?? '-' }} ({{ $ticket->asset->code_ga ?? $ticket->asset->asset_code ?? '-' }})</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Tanggal Pengajuan</p>
                        <p class="font-medium text-slate-800">{{ now()->format('d M Y') }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('replacement-requests.store', $ticket) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <x-textarea label="Tujuan / Alasan Permohonan" name="purpose" required rows="3"
                        placeholder="Jelaskan mengapa aset ini perlu diganti">{{ old('purpose') }}</x-textarea>

                    <x-textarea label="Spesifikasi Laptop yang Diinginkan" name="proposed_spec" required rows="4"
                        placeholder="Contoh: Lenovo ThinkPad E14, RAM 16GB, SSD 512GB, Processor Intel Core i5">{{ old('proposed_spec') }}</x-textarea>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Referensi (opsional)</label>
                        <input type="file" name="reference_image" accept="image/*" class="w-full text-sm rounded-lg border-slate-300">
                        <p class="text-xs text-slate-400 mt-1">Misal: screenshot dari toko online. Max 4MB.</p>
                        @error('reference_image')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <x-input label="Link Referensi Produk (opsional)" name="reference_link" type="url"
                        placeholder="https://..." value="{{ old('reference_link') }}" />

                    <div class="flex gap-3 pt-4 border-t border-slate-200">
                        <x-button type="submit">Submit Permohonan</x-button>
                        <a href="{{ route('tickets.show', $ticket) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
