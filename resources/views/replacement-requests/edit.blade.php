<x-layout title="Revise Replacement Request - {{ $ticket->ticket_number }}">
    <div class="max-w-3xl mx-auto">

        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <p class="font-medium text-red-800 mb-1">Permohonan Anda perlu direvisi</p>
            <p class="text-sm text-red-700">Catatan dari IT: {{ $replacementRequest->it_review_notes }}</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="bg-primary-700 px-8 py-6 flex items-center gap-4">
                <div class="w-14 h-14 rounded-lg bg-white flex items-center justify-center font-bold text-primary-700 text-xl">
                    MSL
                </div>
                <div>
                    <p class="text-white font-bold text-lg tracking-wide">PT MISITEL</p>
                    <p class="text-primary-100 text-xs">Asset Replacement Request Form (Revised)</p>
                </div>
            </div>

            <div class="px-8 py-8">
                <div class="text-center mb-8">
                    <h1 class="text-lg font-bold text-slate-900 uppercase tracking-wide">Surat Permohonan Penggantian Aset</h1>
                    <p class="text-sm text-slate-500 mt-1">Ticket Reference: {{ $ticket->ticket_number }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6 text-sm border-b border-slate-200 pb-6">
                    <div>
                        <p class="text-slate-500">Nama Pemohon</p>
                        <p class="font-medium text-slate-800">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Aset Lama</p>
                        <p class="font-medium text-slate-800">{{ $ticket->asset->asset_name ?? '-' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('replacement-requests.update', $replacementRequest) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <x-textarea label="Tujuan / Alasan Permohonan" name="purpose" required rows="3">{{ old('purpose', $replacementRequest->purpose) }}</x-textarea>

                    <x-textarea label="Spesifikasi Laptop yang Diinginkan" name="proposed_spec" required rows="4">{{ old('proposed_spec', $replacementRequest->proposed_spec) }}</x-textarea>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Referensi (opsional)</label>
                        @if ($replacementRequest->reference_image)
                            <img src="{{ $replacementRequest->referenceImageUrl() }}" class="w-32 h-32 object-cover rounded-lg mb-2 border border-slate-200">
                        @endif
                        <input type="file" name="reference_image" accept="image/*" class="w-full text-sm rounded-lg border-slate-300">
                        <p class="text-xs text-slate-400 mt-1">Kosongkan kalau tidak ingin ganti foto.</p>
                    </div>

                    <x-input label="Link Referensi Produk (opsional)" name="reference_link" type="url"
                        value="{{ old('reference_link', $replacementRequest->reference_link) }}" />

                    <div class="flex gap-3 pt-4 border-t border-slate-200">
                        <x-button type="submit">Submit Ulang</x-button>
                        <a href="{{ route('tickets.show', $ticket) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
