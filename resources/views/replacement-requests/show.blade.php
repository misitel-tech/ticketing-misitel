<x-layout title="Replacement Request #{{ $replacementRequest->id }}">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{zoomImage:null}"
                @keydown.escape.window="zoomImage=null">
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
                    
                    @if ($replacementRequest->hasMultipleItems())
                        {{-- Multiple Items Display --}}
                        <div class="sm:col-span-2">
                            <dt class="text-slate-500 mb-3">Daftar Barang Diminta</dt>
                            <div class="space-y-4">
                                @foreach ($replacementRequest->items as $index => $item)
                                    <div class="border border-slate-200 rounded-lg p-4 bg-slate-50">
                                        <div class="flex items-start justify-between mb-2">
                                            <h4 class="font-medium text-slate-900">{{ $index + 1 }}. {{ $item->item_name }}</h4>
                                            <span class="text-sm text-slate-500">Qty: {{ $item->quantity }}</span>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            @if ($item->reference_image)
                                                <div>
                                                    <p class="text-xs text-slate-500 mb-1">Foto Referensi</p>
                                                    <img src="{{ $item->referenceImageUrl() }}" 
                                                         @click="zoomImage = '{{ $item->referenceImageUrl() }}'"
                                                         style="cursor: zoom-in;"
                                                         class="w-32 h-32 object-cover rounded-lg border border-slate-200 hover:opacity-90 transition"
                                                         alt="Reference image for {{ $item->item_name }}">
                                                </div>
                                            @endif
                                            
                                            @if ($item->reference_link)
                                                <div>
                                                    <p class="text-xs text-slate-500 mb-1">Link Referensi</p>
                                                    <a href="{{ $item->reference_link }}" target="_blank" 
                                                       class="text-primary-600 hover:underline break-all text-sm">
                                                        {{ $item->reference_link }}
                                                    </a>
                                                </div>
                                            @endif
                                            
                                            @if ($item->unit_cost)
                                                <div>
                                                    <p class="text-xs text-slate-500 mb-1">Harga Satuan</p>
                                                    <p class="font-medium">{{ $item->formattedUnitCost() }}</p>
                                                </div>
                                            @endif
                                            
                                            @if ($item->total_cost)
                                                <div>
                                                    <p class="text-xs text-slate-500 mb-1">Total Harga</p>
                                                    <p class="font-medium">{{ $item->formattedTotalCost() }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                
                                {{-- Total Summary --}}
                                <div class="border-t border-slate-300 pt-3 mt-4">
                                    <div class="flex justify-between items-center">
                                        <span class="font-medium text-slate-700">Total Keseluruhan:</span>
                                        <span class="font-bold text-lg text-slate-900">{{ $replacementRequest->formattedTotalCost() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">Total {{ $replacementRequest->totalQuantity() }} item</p>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Single Item Display (Legacy/Laptop) --}}
                        <div class="sm:col-span-2"><dt class="text-slate-500">Spesifikasi Diminta</dt><dd class="font-medium whitespace-pre-line">{{ $replacementRequest->proposed_spec }}</dd></div>

                        @if ($replacementRequest->reference_link)
                            <div class="sm:col-span-2">
                                <dt class="text-slate-500">Link Referensi</dt>
                                <dd class="font-medium"><a href="{{ $replacementRequest->reference_link }}" target="_blank" class="text-primary-600 hover:underline break-all">{{ $replacementRequest->reference_link }}</a></dd>
                            </div>
                        @endif
                    @endif
                </dl>

                @if ($replacementRequest->reference_image && !$replacementRequest->hasMultipleItems())
                    <div class="mt-4">
                        <p class="text-sm text-slate-500 mb-2">Foto Referensi</p>
                        <img src="{{ $replacementRequest->referenceImageUrl() }}"
                             @click="zoomImage = '{{ $replacementRequest->referenceImageUrl() }}'"
                             style="cursor: zoom-in";
                             class="w-48 h-48 object-cover rounded-lg border border-slate-200 hover:opacity-90 transition"
                             alt="Foto Referensi">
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
                    @if ($replacementRequest->hasMultipleItems())
                        <p class="text-xs text-slate-500 mb-3">Finalisasi harga untuk setiap item. User mungkin belum tahu harga pastinya.</p>
                        
                        @if ($replacementRequest->items->count() > 0)
                            <div class="space-y-4">
                                @foreach ($replacementRequest->items as $index => $item)
                                    <div class="border border-slate-200 rounded-lg p-4 bg-slate-50">
                                        <form method="POST" action="{{ route('replacement-request-items.update', $item) }}" class="space-y-3">
                                            @csrf @method('PATCH')
                                            
                                            <div class="flex items-center justify-between mb-2">
                                                <h4 class="font-medium text-slate-700">{{ $index + 1 }}. {{ $item->item_name }}</h4>
                                                <span class="text-sm text-slate-500">Qty: {{ $item->quantity }}</span>
                                            </div>
                                            
                                            <div class="grid grid-cols-2 gap-3">
                                                <x-input label="Harga Satuan (Rp)" name="unit_cost" type="number" min="0" step="0.01" 
                                                         value="{{ old('unit_cost', $item->unit_cost) }}" />
                                                <div class="flex items-end">
                                                    <div class="w-full">
                                                        <label class="block text-sm font-medium text-slate-700 mb-1">Total Harga</label>
                                                        <div class="px-3 py-2 bg-gray-100 rounded-lg text-sm text-gray-700">
                                                            {{ $item->formattedTotalCost() }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>     
                                            <x-button type="submit" variant="secondary" size="sm">Update Item</x-button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="flex justify-between items-center">
                                    <span class="font-medium text-blue-800">Grand Total:</span>
                                    <span class="font-bold text-blue-900">{{ $replacementRequest->formattedTotalCost() }}</span>
                                </div>
                            </div>
                        @endif
                        
                        {{-- Document settings --}}
                        <form method="POST" action="{{ route('replacement-requests.update-detail', $replacementRequest) }}" class="space-y-3 mt-6 pt-4 border-t">
                            @csrf @method('PATCH')
                            <h5 class="font-medium text-slate-700">Pengaturan Dokumen Form Request &amp; BA Kerusakan</h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <x-input label="Nomor Form Request (auto-generate)" name="document_number" placeholder="FR/2/FIN/MST/IX/2026" value="{{ old('document_number', $replacementRequest->document_number) }}" />
                                <x-input label="Nomor BA Kerusakan (auto-generate)" name="ba_kerusakan_document_number" placeholder="BAK/2/FIN/MST/IX/2026" value="{{ old('ba_kerusakan_document_number', $replacementRequest->ba_kerusakan_document_number) }}" />
                            </div>
                            <div class="grid grid-cols-1 {{ $replacementRequest->isLaptopReplacement() ? 'sm:grid-cols-2' : '' }} gap-3">
                                <x-input label="Nama IT di Tanda Tangan" name="it_signer_name" placeholder="{{ $replacementRequest->itReviewedBy->name ?? 'Nama IT' }}" value="{{ old('it_signer_name', $replacementRequest->it_signer_name) }}" />
                                @if ($replacementRequest->isLaptopReplacement())
                                    <x-input label="Nama Accounting (TTD BA Kerusakan Laptop)" name="accounting_signer_name" placeholder="Nama Staff/PIC Accounting" value="{{ old('accounting_signer_name', $replacementRequest->accounting_signer_name) }}" />
                                @endif
                            </div>
                            <x-textarea label="Kronologi Kerusakan (Khusus BA Kerusakan, opsional)" name="damage_chronology" rows="2" placeholder="Kosongkan jika ingin menggunakan keluhan tiket otomatis">{{ old('damage_chronology', $replacementRequest->damage_chronology) }}</x-textarea>
                            <x-button type="submit" variant="secondary">Update Dokumen</x-button>
                        </form>
                    @else
                        {{-- Single Item Edit (Legacy/Laptop) --}}
                        <p class="text-xs text-slate-500 mb-3">Finalisasi spek/jumlah kalau perlu, dan isi harga (user biasanya tidak tahu harganya). Ini yang dipakai di dokumen PDF.</p>
                        <form method="POST" action="{{ route('replacement-requests.update-detail', $replacementRequest) }}" class="space-y-3">
                            @csrf @method('PATCH')
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <x-input label="Nomor Form Request (auto-generate)" name="document_number" placeholder="FR/2/FIN/MST/IX/2026" value="{{ old('document_number', $replacementRequest->document_number) }}" />
                                <x-input label="Nomor BA Kerusakan (auto-generate)" name="ba_kerusakan_document_number" placeholder="BAK/2/FIN/MST/IX/2026" value="{{ old('ba_kerusakan_document_number', $replacementRequest->ba_kerusakan_document_number) }}" />
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <x-input label="Nama IT di Tanda Tangan" name="it_signer_name" placeholder="{{ $replacementRequest->itReviewedBy->name ?? 'Nama IT' }}" value="{{ old('it_signer_name', $replacementRequest->it_signer_name) }}" />
                                <x-input label="Nama Accounting (TTD BA Kerusakan Laptop)" name="accounting_signer_name" placeholder="Nama Staff/PIC Accounting" value="{{ old('accounting_signer_name', $replacementRequest->accounting_signer_name) }}" />
                            </div>
                            <x-textarea label="Kronologi Kerusakan (Khusus BA Kerusakan, opsional)" name="damage_chronology" rows="2" placeholder="Kosongkan jika ingin menggunakan keluhan tiket otomatis">{{ old('damage_chronology', $replacementRequest->damage_chronology) }}</x-textarea>
                            <x-textarea label="Kebutuhan Alat IT" name="proposed_spec" required rows="3">{{ old('proposed_spec', $replacementRequest->proposed_spec) }}</x-textarea>

                            <div class="grid grid-cols-2 gap-3">
                                <x-input label="Jumlah" name="jumlah" type="number" min="1" required value="{{ old('jumlah', $replacementRequest->jumlah ?? 1) }}" />
                                <x-input label="Harga Satuan (Rp)" name="estimated_replacement_cost" type="number" min="0" step="0.01" value="{{ old('estimated_replacement_cost', $replacementRequest->estimated_replacement_cost) }}" />
                            </div>
                            
                            <p class="text-xs text-slate-500">Total Harga: <span class="font-medium">Rp {{ number_format($replacementRequest->totalHarga(), 0, ',', '.') }}</span> (jumlah × harga satuan, otomatis)</p>
                            <x-button type="submit" variant="secondary">Simpan Detail</x-button>
                        </form>
                    @endif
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
                    <div class="mt-4 p-3 rounded-lg border border-red-200 bg-red-50 text-xs text-red-800 space-y-2">
                        <p class="font-semibold">❌ Dikembalikan Procurement (Perlu Revisi)</p>
                        @if ($replacementRequest->notes || $replacementRequest->it_review_notes)
                            <p class="whitespace-pre-line">{{ $replacementRequest->notes ?? $replacementRequest->it_review_notes }}</p>
                        @endif
                        @if (auth()->user()->isIt())
                            <p class="text-red-700 pt-1">Silakan edit detail/harga di sebelah kiri, lalu klik tombol di bawah untuk kirim ulang ke Procurement.</p>
                            <form method="POST" action="{{ route('replacement-requests.resubmit', $replacementRequest) }}" class="pt-1">
                                @csrf @method('PATCH')
                                <x-button type="submit" class="w-full text-xs">🔄 Kirim Ulang ke Procurement</x-button>
                            </form>
                        @endif
                    </div>
                @endif

                {{-- Alur GA (Pemotongan Gaji) & HR (Approval IM) khusus NBV > 0 --}}
                @if ($replacementRequest->deduction_status === 'pending_ga')
                    <div class="mt-4 p-3 rounded-lg border border-amber-200 bg-amber-50 text-xs text-amber-800 space-y-2">
                        <p class="font-semibold">⏳ Menunggu Keputusan GA (Pemotongan Gaji)</p>
                        <p>Aset masih memiliki Nilai Buku (NBV): <strong>Rp {{ number_format($replacementRequest->book_value_at_request, 0, ',', '.') }}</strong></p>
                        @if (auth()->user()->isGa())
                            <div class="grid grid-cols-2 gap-2 pt-2">
                                <form method="POST" action="{{ route('replacement-requests.ga-decision', $replacementRequest) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="no">
                                    <x-button type="submit" variant="secondary" class="w-full text-xs">Tidak Potong Gaji</x-button>
                                </form>
                                <form method="POST" action="{{ route('replacement-requests.ga-decision', $replacementRequest) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="yes">
                                    <x-button type="submit" class="w-full text-xs">Ya, Potong Gaji</x-button>
                                </form>
                            </div>
                        @endif
                    </div>
                 
                 @elseif ($replacementRequest->deduction_status === 'pending_user')
                    <div class="mt-4 p-3 rounded-lg border border-blue-200 bg-blue-50 text-xs text-blue-800 space-y-1">
                        <p class="font-semibold">⏳ Menunggu Persetujuan Pemotongan Gaji dari User</p>
                        <p>GA ({{ $replacementRequest->gaBy->name ?? '-' }}) memilih Potong Gaji (NBV: <strong>Rp {{ number_format($replacementRequest->book_value_at_request, 0, ',', '.') }}</strong>). Email konfirmasi telah dikirim ke User ({{ $replacementRequest->requestedBy->name ?? '-' }}).</p>
                    </div>
                @elseif ($replacementRequest->deduction_status === 'user_declined')
                    <div class="mt-4 p-3 rounded-lg border border-red-200 bg-red-50 text-xs text-red-800 space-y-2">
                        <p class="font-semibold">❌ User Menolak Pemotongan Gaji</p>
                        @if ($replacementRequest->notes)
                            <p><strong>Alasan User:</strong> {{ $replacementRequest->notes }}</p>
                        @endif

                        @if ($replacementRequest->status !== 'rejected')
                            @if (auth()->user()->isGa())
                                <form method="POST" action="{{ route('replacement-requests.ga-decision', $replacementRequest) }}" class="pt-2 border-t border-red-200">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="no">
                                    <p class="mb-2 text-red-700">Jika ada dispensasi dari manajemen, GA dapat mengubah keputusan:</p>
                                    <x-button type="submit" variant="secondary" class="w-full text-xs">Ubah ke Tidak Potong Gaji (Lanjut Replace)</x-button>
                                </form>
                            @endif

                            @if (auth()->user()->isIt())
                                <div class="pt-2 border-t border-red-200 space-y-2">
                                    <p class="text-red-700">Tindak lanjut IT untuk tiket ini:</p>
                                    <form method="POST" action="{{ route('replacement-requests.resolve-declined', $replacementRequest) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="repair">
                                        <x-button type="submit" variant="secondary" class="w-full text-xs">🔧 Batalkan Replace &amp; Kembali ke Perbaikan</x-button>
                                    </form>
                                    <form method="POST" action="{{ route('replacement-requests.resolve-declined', $replacementRequest) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="close">
                                        <x-button type="submit" variant="danger" class="w-full text-xs">🔒 Batalkan Replace &amp; Tutup Tiket</x-button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <p class="italic text-red-700 pt-1">Pengajuan Replacement ini telah dibatalkan oleh IT.</p>
                        @endif
                    </div>    
                    
                @elseif ($replacementRequest->deduction_status === 'pending_hr')
                    <div class="mt-4 p-3 rounded-lg border border-orange-200 bg-orange-50 text-xs text-orange-800 space-y-2">
                        <p class="font-semibold">⏳ Menunggu Approval IM Pemotongan Gaji (HR)</p>
                        <p>Diputuskan Potong Gaji oleh GA ({{ $replacementRequest->gaBy->name ?? '-' }}).</p>
                        @if (auth()->user()->isHr())
                            <form method="POST" action="{{ route('replacement-requests.hr-approve', $replacementRequest) }}" class="pt-2">
                                @csrf @method('PATCH')
                                <x-button type="submit" class="w-full text-xs">✅ Approve IM Pemotongan Gaji</x-button>
                            </form>
                        @endif
                    </div>
                @elseif ($replacementRequest->deduction_status === 'no_deduction')
                    <div class="mt-3 p-2.5 rounded-lg border border-emerald-200 bg-emerald-50 text-xs text-emerald-800">
                        ✓ <strong>GA: Tidak Potong Gaji</strong> ({{ $replacementRequest->gaBy->name ?? '-' }})
                    </div>
                @elseif ($replacementRequest->deduction_status === 'hr_approved')
                    <div class="mt-3 p-2.5 rounded-lg border border-emerald-200 bg-emerald-50 text-xs text-emerald-800">
                        ✓ <strong>HR Approved IM Pemotongan Gaji</strong> ({{ $replacementRequest->hrBy->name ?? '-' }})
                    </div>
                @endif

                {{-- Once approved: formal document + wait for physical purchase --}}
                @if ($replacementRequest->status === 'approved' && !$replacementRequest->isWaitingGaOrHr())
                    <div class="mt-4 space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Dokumen Form Request</p>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('replacement-requests.pdf.preview', $replacementRequest) }}" target="_blank">
                                <x-button variant="secondary" class="w-full text-xs">Preview FR</x-button>
                            </a>
                            <a href="{{ route('replacement-requests.pdf.download', $replacementRequest) }}">
                                <x-button variant="secondary" class="w-full text-xs">Download FR</x-button>
                            </a>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-t border-slate-100 space-y-2">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">BA Kerusakan</p>
                            <span class="text-[11px] px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-medium">
                                {{ $replacementRequest->isLaptopReplacement() ? 'Laptop (3 TTD)' : 'Part (TTD IT)' }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('replacement-requests.ba-kerusakan.preview', $replacementRequest) }}" target="_blank">
                                <x-button variant="secondary" class="w-full text-xs text-primary-700 bg-primary-50 border-primary-200 hover:bg-primary-100">Preview BA</x-button>
                            </a>
                            <a href="{{ route('replacement-requests.ba-kerusakan.download', $replacementRequest) }}">
                                <x-button variant="secondary" class="w-full text-xs">Download BA</x-button>
                            </a>
                        </div>
                    </div>

                  @if (! $replacementRequest->isProcurementApproved())
                      @if (auth()->user()->isProcurement())
                          <div class="mt-4 border-t border-slate-200 pt-4 space-y-4">
                              <form method="POST" action="{{ route('replacement-requests.procurement-approve', $replacementRequest) }}">
                                  @csrf @method('PATCH')
                                  <p class="text-sm text-slate-600 mb-3">Pastikan dokumen FR &amp; BA Kerusakan sudah sesuai, lalu klik Approve untuk memproses pembelian.</p>
                                  <x-button type="submit" class="w-full">✅ Approve Replacement</x-button>
                              </form>

                              <form method="POST" action="{{ route('replacement-requests.procurement-reject', $replacementRequest) }}" class="pt-3 border-t border-slate-200 space-y-2">
                                  @csrf @method('PATCH')
                                  <x-textarea label="Alasan Penolakan / Catatan Revisi" name="notes" required rows="3" placeholder="Tulis alasan jika pengajuan perlu direvisi IT..." />
                                  <x-button type="submit" variant="danger" class="w-full">❌ Reject &amp; Kembalikan ke IT</x-button>
                              </form>
                          </div>
                      @else
                          <div class="mt-4 p-3 rounded-lg border border-blue-200 bg-blue-50 text-xs text-blue-800">
                              ⏳ <strong>Menunggu Approval Procurement.</strong> Tombol "Barang Telah Diterima" akan muncul setelah Procurement menyetujui pengajuan ini.
                          </div>
                      @endif
                  @else
                      <div class="mt-4 p-2.5 rounded-lg border border-emerald-200 bg-emerald-50 text-xs text-emerald-800">
                          ✓ <strong>Approved by Procurement</strong> ({{ $replacementRequest->confirmedBy->name ?? '-' }} — {{ $replacementRequest->approved_at->format('d M Y, H:i') }})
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
                @endif  

                @if ($replacementRequest->status === 'purchased')
                    <div class="mt-4 space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Dokumen Form Request</p>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('replacement-requests.pdf.preview', $replacementRequest) }}" target="_blank">
                                <x-button variant="secondary" class="w-full text-xs">Preview FR</x-button>
                            </a>
                            <a href="{{ route('replacement-requests.pdf.download', $replacementRequest) }}">
                                <x-button variant="secondary" class="w-full text-xs">Download FR</x-button>
                            </a>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-t border-slate-100 space-y-2">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">BA Kerusakan</p>
                            <span class="text-[11px] px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-medium">
                                {{ $replacementRequest->isLaptopReplacement() ? 'Laptop (3 TTD)' : 'Part (TTD IT)' }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('replacement-requests.ba-kerusakan.preview', $replacementRequest) }}" target="_blank">
                                <x-button variant="secondary" class="w-full text-xs text-primary-700 bg-primary-50 border-primary-200 hover:bg-primary-100">Preview BA</x-button>
                            </a>
                            <a href="{{ route('replacement-requests.ba-kerusakan.download', $replacementRequest) }}">
                                <x-button variant="secondary" class="w-full text-xs">Download BA</x-button>
                            </a>
                        </div>
                    </div>
                @endif
            </x-card>
        </div>

        {{-- Modal Zoom Foto Referensi --}}
        <div x-show="zoomImage"
             x-transition.opacity
             @click="zoomImage = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4"
             style="display: none;">
            <button type="button" @click="zoomImage = null" class="absolute top-4 right-4 p-2 bg-black/50 hover:bg-black/70 rounded-lg text-white">
                ✕
            </button>
            <img :src="zoomImage" @click.stop class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl">
        </div>
    </div>
</x-layout>
