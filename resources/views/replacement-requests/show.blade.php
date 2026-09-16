<x-layout title="Replacement Request #{{ $replacementRequest->id }}">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            <x-card title="Formal Request Details">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-slate-500">Document Number</dt><dd class="font-medium">{{ $replacementRequest->documentNumber() }}</dd></div>
                    <div><dt class="text-slate-500">Ticket</dt><dd class="font-medium">
                        <a href="{{ route('tickets.show', $replacementRequest->ticket) }}" class="text-primary-600 hover:underline">{{ $replacementRequest->ticket->ticket_number }}</a>
                    </dd></div>
                    <div><dt class="text-slate-500">Requested By</dt><dd class="font-medium">{{ $replacementRequest->requestedBy->name }} ({{ $replacementRequest->requestedBy->department }})</dd></div>
                    <div><dt class="text-slate-500">Old Asset</dt><dd class="font-medium">{{ $replacementRequest->asset->asset_name ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Requested At</dt><dd class="font-medium">{{ $replacementRequest->created_at->format('d M Y, H:i') }}</dd></div>
                    <div><dt class="text-slate-500">Book Value (at request)</dt><dd class="font-medium">Rp {{ number_format($replacementRequest->book_value_at_request ?? 0, 0, ',', '.') }}</dd></div>
                    @if ($replacementRequest->estimated_replacement_cost)
                        <div><dt class="text-slate-500">Est. Replacement Cost</dt><dd class="font-medium">Rp {{ number_format($replacementRequest->estimated_replacement_cost, 0, ',', '.') }}</dd></div>
                    @endif

                    <div class="sm:col-span-2"><dt class="text-slate-500">Tujuan / Alasan</dt><dd class="font-medium whitespace-pre-line">{{ $replacementRequest->purpose ?? $replacementRequest->reason }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-slate-500">Spesifikasi Diminta</dt><dd class="font-medium whitespace-pre-line">{{ $replacementRequest->proposed_spec }}</dd></div>

                    @if ($replacementRequest->reference_link)
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500">Link Referensi</dt>
                            <dd class="font-medium"><a href="{{ $replacementRequest->reference_link }}" target="_blank" class="text-primary-600 hover:underline break-all">{{ $replacementRequest->reference_link }}</a></dd>
                        </div>
                    @endif
                </dl>

                @if ($replacementRequest->reference_image)
                    <div class="mt-4">
                        <p class="text-sm text-slate-500 mb-2">Foto Referensi</p>
                        <a href="{{ $replacementRequest->referenceImageUrl() }}" target="_blank">
                            <img src="{{ $replacementRequest->referenceImageUrl() }}" class="w-48 h-48 object-cover rounded-lg border border-slate-200">
                        </a>
                    </div>
                @endif
            </x-card>

            @if ($replacementRequest->itReviewedBy)
                <x-card title="IT Review">
                    <p class="text-sm">
                        <span class="font-medium">{{ $replacementRequest->status === 'needs_revision' ? 'Sent back for revision' : 'Approved' }}</span>
                        by {{ $replacementRequest->itReviewedBy->name }} on {{ $replacementRequest->it_reviewed_at->format('d M Y, H:i') }}
                    </p>
                    @if ($replacementRequest->it_review_notes)
                        <p class="text-sm text-slate-500 mt-2">{{ $replacementRequest->it_review_notes }}</p>
                    @endif
                </x-card>
            @endif

            @if (auth()->user()->isIt() && $replacementRequest->status !== 'purchased')
                <x-card title="Edit Detail Permintaan (IT)">
                    <p class="text-xs text-slate-500 mb-3">Finalisasi spek/jumlah kalau perlu, dan isi harga (user biasanya tidak tahu harganya). Ini yang dipakai di dokumen PDF.</p>
                    <form method="POST" action="{{ route('replacement-requests.update-detail', $replacementRequest) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <x-input label="Nomor Surat (kosongkan buat auto-generate)" name="document_number" placeholder="FR/2/FIN/MST/IX/2026" value="{{ old('document_number', $replacementRequest->document_number) }}" />
                        <x-input label="Nama IT di Tanda Tangan (kosongkan buat pakai nama akun IT)" name="it_signer_name" placeholder="{{ $replacementRequest->itReviewedBy->name ?? 'Nama IT' }}" value="{{ old('it_signer_name', $replacementRequest->it_signer_name) }}" />
                        <x-textarea label="Kebutuhan Alat IT" name="proposed_spec" required rows="3">{{ old('proposed_spec', $replacementRequest->proposed_spec) }}</x-textarea>
                        {{-- <div class="grid grid-cols-2 gap-3">
                            <x-input label="Jumlah" name="jumlah" type="number" min="1" required value="{{ old('jumlah', $replacementRequest->jumlah ?? 1) }}" />
                            <x-input label="Harga Satuan (Rp)" name="estimated_replacement_cost" type="number" min="0" step="0.01" value="{{ old('estimated_replacement_cost', $replacementRequest->estimated_replacement_cost) }}" />
                        </div> --}}

                        <div class="grid grid-cols-2 gap-3">
                            <x-input label="Jumlah" name="jumlah" type="number" min="1" required value="{{ old('jumlah', $replacementRequest->jumlah ?? 1) }}" />

                            <div x-data="{
                                    raw: '{{ old('estimated_replacement_cost', (int) $replacementRequest->estimated_replacement_cost) }}',
                                    get formatted() {
                                        return this.raw ? new Intl.NumberFormat('id-ID').format(this.raw) : '';
                                    },
                                    sync(e) {
                                        this.raw = e.target.value.replace(/\D/g, '');
                                        e.target.value = this.formatted;
                                    }
                                }">
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga Satuan (Rp)</label>
                                <input type="text" inputmode="numeric" placeholder="0" :value="formatted" @input="sync($event)"
                                    class="w-full rounded-lg border-slate-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                                <input type="hidden" name="estimated_replacement_cost" :value="raw">
                            </div>
                        </div>
                        
                        <p class="text-xs text-slate-500">Total Harga: <span class="font-medium">Rp {{ number_format($replacementRequest->totalHarga(), 0, ',', '.') }}</span> (jumlah × harga satuan, otomatis)</p>
                        <x-button type="submit" variant="secondary">Simpan Detail</x-button>
                    </form>
                </x-card>
            @endif

            @if ($replacementRequest->status === 'purchased')
                <x-card title="Replacement Completed">
                    <p class="text-sm text-slate-600">
                        New item confirmed received and handed over to {{ $replacementRequest->requestedBy->name }}
                        @if ($replacementRequest->confirmedBy)
                            <br><span class="text-slate-500">Confirmed by {{ $replacementRequest->confirmedBy->name }} on {{ $replacementRequest->approved_at->format('d M Y, H:i') }}</span>
                        @endif
                    </p>
                </x-card>
            @endif
        </div>

        <div class="space-y-6">
            <x-card title="Status">
                <x-badge :color="$replacementRequest->statusBadgeColor()">{{ $replacementRequest->statusLabel() }}</x-badge>

                {{-- IT reviews the spec — final approval, no Procurement stage --}}
                @if ($replacementRequest->status === 'pending_it_review' && auth()->user()->isIt())
                    <div class="mt-4 space-y-3">
                        <form method="POST" action="{{ route('replacement-requests.approve', $replacementRequest) }}">
                            @csrf @method('PATCH')
                            <x-button type="submit" class="w-full">Approve</x-button>
                        </form>
                        <form method="POST" action="{{ route('replacement-requests.request-revision', $replacementRequest) }}">
                            @csrf @method('PATCH')
                            <x-textarea label="Catatan revisi (wajib diisi)" name="it_review_notes" required rows="3" class="mb-2" />
                            <x-button type="submit" variant="danger" class="w-full">Kirim Balik untuk Revisi</x-button>
                        </form>
                    </div>
                @elseif ($replacementRequest->status === 'pending_it_review')
                    <p class="text-sm text-slate-400 mt-4">Waiting for IT to review the requested spec.</p>
                @endif

                @if ($replacementRequest->status === 'needs_revision')
                    <p class="text-sm text-slate-400 mt-4">Waiting for the requester to resubmit a revised request.</p>
                @endif

                {{-- Once approved: formal document + wait for physical purchase --}}
                @if ($replacementRequest->status === 'approved')
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('replacement-requests.pdf.preview', $replacementRequest) }}" target="_blank">
                            <x-button variant="secondary" class="w-full">Preview Form Request (PDF)</x-button>
                        </a>
                        <a href="{{ route('replacement-requests.pdf.download', $replacementRequest) }}">
                            <x-button variant="secondary" class="w-full">Download Form Request (PDF)</x-button>
                        </a>
                    </div>

                    @if (auth()->user()->isIt())
                        <form method="POST" action="{{ route('replacement-requests.confirm-received', $replacementRequest) }}" class="mt-4 border-t border-slate-200 pt-4">
                            @csrf @method('PATCH')
                            <p class="text-sm text-slate-600 mb-3">Konfirmasi bahwa barang pengganti sudah diterima dan diserahkan ke user.</p>
                            <x-button type="submit" class="w-full">Barang Telah Diterima</x-button>
                        </form>
                    @else
                        <p class="text-sm text-slate-400 mt-4">Waiting for IT to confirm the new unit has physically arrived.</p>
                    @endif
                @endif

                @if ($replacementRequest->status === 'purchased')
                    <div class="mt-4 space-y-2">
                        <a href="{{ route('replacement-requests.pdf.preview', $replacementRequest) }}" target="_blank">
                            <x-button variant="secondary" class="w-full">Preview Form Request (PDF)</x-button>
                        </a>
                        <a href="{{ route('replacement-requests.pdf.download', $replacementRequest) }}">
                            <x-button variant="secondary" class="w-full">Download Form Request (PDF)</x-button>
                        </a>
                    </div>
                @endif
            </x-card>
        </div>
    </div>
</x-layout>
