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
                        <p class="text-slate-500">Tanggal Pengajuan</p>
                        <p class="font-medium text-slate-800">{{ now()->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Diisi oleh (IT)</p>
                        <p class="font-medium text-slate-800">{{ auth()->user()->name }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('replacement-requests.store', $ticket) }}" enctype="multipart/form-data" class="space-y-5"
                      x-data="replacementRequestForm()">
                    @csrf

                    <div class="grid grid-cols-2 gap-4">
                        <x-select label="Jenis Permintaan" name="request_type" required
                            :options="['laptop' => 'Laptop', 'barang' => 'Barang Lainnya (Keyboard, RAM, dll)']"
                            selected="laptop" 
                            x-model="requestType" />

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Perlu Tanda Tangan Approval?</label>
                            <label class="flex items-center gap-2 mt-2.5 text-sm text-slate-700">
                                <input type="checkbox" name="requires_signature" value="1"
                                    {{ old('requires_signature', true) ? 'checked' : '' }}
                                    class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                Ya, perlu tanda tangan/approval di dokumen
                            </label>
                            <p class="text-xs text-slate-400 mt-1">Uncheck kalau ini permintaan barang kecil yang tidak perlu approval berjenjang.</p>
                        </div>
                    </div>

                    <x-textarea label="Tujuan / Alasan Permohonan" name="purpose" required rows="3"
                        placeholder="Jelaskan mengapa aset ini perlu diganti">{{ old('purpose') }}</x-textarea>

                    {{-- Single Item Form (Laptop) --}}
                    <div x-show="requestType === 'laptop'" x-transition.opacity>
                        <x-textarea label="Spesifikasi / Kebutuhan Alat IT" name="proposed_spec" rows="4"
                            placeholder="Contoh: Lenovo ThinkPad E14, RAM 16GB, SSD 512GB, Processor Intel Core i5">{{ old('proposed_spec') }}</x-textarea>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Foto Referensi (opsional)</label>
                            <input type="file" name="reference_image" accept="image/*" class="w-full text-sm rounded-lg border-slate-300">
                            <p class="text-xs text-slate-400 mt-1">Misal: screenshot dari toko online. Max 4MB.</p>
                            @error('reference_image')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <x-input label="Link Referensi Produk (opsional)" name="reference_link" type="url"
                            placeholder="https://..." value="{{ old('reference_link') }}" />
                    </div>

                    {{-- Multiple Items Form (Barang) --}}
                    <div x-show="requestType === 'barang'" x-transition.opacity class="space-y-4">
                        <input type="hidden" name="has_multiple_items" :value="requestType === 'barang' ? '1' : '0'">
                        
                        <div class="border border-slate-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-medium text-slate-700">Daftar Barang yang Diminta</h3>
                                <button type="button" @click="addItem()" 
                                        class="text-xs bg-primary-50 text-primary-700 px-3 py-1.5 rounded-md hover:bg-primary-100 transition-colors">
                                    + Tambah Barang
                                </button>
                            </div>

                            <!-- Barang items cuma render kalau requestType barang DAN ada items -->
                            <template x-if="requestType === 'barang'">
                                <div>
                                    <div x-show="items.length === 0" class="text-center py-8 text-slate-500">
                                        <p class="text-sm">Belum ada barang yang ditambahkan.</p>
                                        <button type="button" @click="addItem()" 
                                                class="mt-2 text-sm bg-primary-100 text-primary-700 px-4 py-2 rounded-md hover:bg-primary-200 transition-colors">
                                            Tambah Barang Pertama
                                        </button>
                                    </div>

                                    <div x-show="items.length > 0" class="space-y-4">
                                        <template x-for="(item, index) in items" :key="index">
                                            <div class="border border-slate-100 rounded-lg p-4 bg-slate-50">
                                                <div class="flex items-start justify-between mb-3">
                                                    <span class="text-sm font-medium text-slate-700" x-text="'Barang ' + (index + 1)"></span>
                                                    <button type="button" @click="removeItem(index)" x-show="items.length > 1"
                                                            class="text-red-500 hover:text-red-700 text-sm">
                                                        Hapus
                                                    </button>
                                                </div>

                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                                                        <input type="text" x-model="item.name" :name="'items[' + index + '][name]'" 
                                                               placeholder="Contoh: Keyboard Mechanical, RAM DDR4 16GB"
                                                               class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah <span class="text-red-500">*</span></label>
                                                        <input type="number" x-model.number="item.quantity" :name="'items[' + index + '][quantity]'" 
                                                               min="1" placeholder="1"
                                                               class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga Satuan (Rp)</label>
                                                        <input type="number" x-model.number="item.unit_cost" :name="'items[' + index + '][unit_cost]'" 
                                                               min="0" step="0.01" placeholder="0"
                                                               class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Referensi (opsional)</label>
                                                        <input type="file" :name="'items[' + index + '][image]'" accept="image/*" 
                                                               class="w-full text-sm rounded-lg border-slate-300">
                                                        <p class="text-xs text-slate-400 mt-1">Max 4MB per file</p>
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-slate-700 mb-1">Link Referensi (opsional)</label>
                                                        <input type="url" x-model="item.link" :name="'items[' + index + '][link]'" 
                                                               placeholder="https://..."
                                                               class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                                    </div>
                                                </div>

                                                <div class="mt-3 p-2 bg-blue-50 rounded-lg" x-show="item.quantity && item.unit_cost">
                                                    <p class="text-xs text-blue-700">
                                                        <span class="font-medium">Total untuk item ini:</span>
                                                        <span x-text="'Rp ' + (parseInt(item.quantity || 0) * parseFloat(item.unit_cost || 0)).toLocaleString('id-ID')"></span>
                                                    </p>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <div x-show="items.length > 0" class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span class="text-sm font-medium text-blue-800">Summary</span>
                                        </div>
                                        <div class="mt-2 text-sm text-blue-700">
                                            <div class="flex justify-between">
                                                <span>Total Barang:</span>
                                                <span x-text="totalItems() + ' item'"></span>
                                            </div>
                                            <div class="flex justify-between font-semibold">
                                                <span>Total Harga:</span>
                                                <span x-text="'Rp ' + totalCost().toLocaleString('id-ID')"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-4 border-t border-slate-200">
                        <x-button type="submit">Submit Permohonan</x-button>
                        <a href="{{ route('tickets.show', $ticket) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
                    </div>
                </form>

                <script>
                    function replacementRequestForm() {
                        return {
                            requestType: 'laptop',
                            items: [], // Start dengan kosong

                            init() {
                                // Set initial state berdasarkan requestType
                                this.updateItemsBasedOnRequestType();
                                
                                // Watch untuk perubahan requestType
                                this.$watch('requestType', (value) => {
                                    this.updateItemsBasedOnRequestType();
                                });
                            },

                            updateItemsBasedOnRequestType() {
                                if (this.requestType === 'laptop') {
                                    this.items = [];
                                } else if (this.requestType === 'barang') {
                                    if (this.items.length === 0) {
                                        this.items = [{ name: '', quantity: 1, unit_cost: 0, link: '' }];
                                    }
                                }
                            },

                            addItem() {
                                if (this.requestType === 'barang') {
                                    this.items.push({ name: '', quantity: 1, unit_cost: 0, link: '' });
                                }
                            },

                            removeItem(index) {
                                if (this.items.length > 1) {
                                    this.items.splice(index, 1);
                                }
                            },

                            totalItems() {
                                return this.items.reduce((total, item) => total + (parseInt(item.quantity) || 0), 0);
                            },

                            totalCost() {
                                return this.items.reduce((total, item) => {
                                    const qty = parseInt(item.quantity) || 0;
                                    const cost = parseFloat(item.unit_cost) || 0;
                                    return total + (qty * cost);
                                }, 0);
                            }
                        }
                    }

                    // Handle form validation dynamically
                    document.addEventListener('DOMContentLoaded', function() {
                        const form = document.querySelector('form[x-data="replacementRequestForm()"]');
                        const proposedSpecField = document.querySelector('textarea[name="proposed_spec"]');
                        
                        if (form && proposedSpecField) {
                            form.addEventListener('submit', function(e) {
                                const requestType = document.querySelector('select[name="request_type"]').value;
                                console.log('Form submit - requestType:', requestType);
                                
                                if (requestType === 'laptop') {
                                    proposedSpecField.setAttribute('required', 'required');
                                    if (!proposedSpecField.value.trim()) {
                                        e.preventDefault();
                                        proposedSpecField.focus();
                                        alert('Spesifikasi / Kebutuhan Alat IT wajib diisi untuk request laptop');
                                        return false;
                                    }
                                } else {
                                    proposedSpecField.removeAttribute('required');
                                }
                            });
                        }
                    });
                </script>
            </div>
        </div>
    </div>
</x-layout>
