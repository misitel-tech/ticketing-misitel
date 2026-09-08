<x-layout title="New Ticket">
    <x-card>
        <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="space-y-5 max-w-2xl"
            x-data="{
                assets: {{ Illuminate\Support\Js::from($assets->map(fn ($a) => [
                    'id' => $a->id,
                    'code_ga' => $a->code_ga,
                    'name' => $a->asset_name,
                    'ram' => $a->ram,
                    'storage' => $a->storage,
                    'category' => $a->category,
                    'status' => $a->status,
                    'pic_name' => $a->pic_name,
                ])->values()) }},
                currentUserName: {{ Illuminate\Support\Js::from(auth()->user()->name) }},
                assetId: '{{ old('asset_id') }}',
                search: '',
                open: false,
                get asset() {
                    return this.assets.find(a => String(a.id) === String(this.assetId)) ?? null;
                },
                get myAssets() {
                    if (this.search.trim()) return [];
                    return this.assets.filter(a =>
                        a.pic_name && a.pic_name.toLowerCase().trim() === this.currentUserName.toLowerCase().trim()
                    );
                },
                get otherAssets() {
                    const term = this.search.toLowerCase().trim();
                    const mineIds = this.myAssets.map(a => a.id);
                    if (!term) {
                        return this.assets.filter(a => !mineIds.includes(a.id));
                    }
                    return this.assets.filter(a =>
                        (a.name || '').toLowerCase().includes(term) ||
                        (a.code_ga || '').toLowerCase().includes(term) ||
                        (a.pic_name || '').toLowerCase().includes(term)
                    );
                },
                select(item) {
                    this.assetId = String(item.id);
                    this.search = '';
                    this.open = false;
                },
                clearSelection() {
                    this.assetId = '';
                    this.search = '';
                    this.open = true;
                    $nextTick(() => $refs.searchInput?.focus());
                }
            }">
            @csrf
            <x-input label="Title" name="title" required value="{{ old('title') }}" placeholder="Short summary of the issue" />

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Related Asset</label>

                <div class="relative" @click.outside="open = false">
                    <!-- Search input (shown when nothing selected yet) -->
                    <template x-if="!assetId">
                        <input type="text" x-ref="searchInput" x-model="search" @focus="open = true"
                            placeholder="Cari nama aset, Code GA, atau PIC..."
                            class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                    </template>

                    <!-- Selected asset chip (shown once picked) -->
                    <template x-if="assetId">
                        <div class="flex items-center justify-between rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm">
                            <span>
                                <span class="font-semibold text-slate-900" x-text="asset?.code_ga"></span>
                                <span class="text-slate-500"> &mdash; </span>
                                <span x-text="asset?.name"></span>
                            </span>
                            <button type="button" @click="clearSelection()" class="text-slate-400 hover:text-red-500 text-xs font-medium">
                                ✕ Ganti
                            </button>
                        </div>
                    </template>

                    <!-- Dropdown results -->
                    <div x-show="open && !assetId" x-cloak"
                        class="absolute z-20 mt-1 w-full bg-white border border-slate-200 rounded-lg shadow-lg max-h-72 overflow-y-auto">

                        <!-- "My assets" section -->
                        <template x-if="myAssets.length">
                            <div>
                                <div class="px-3 py-1.5 text-[11px] font-semibold text-primary-600 uppercase tracking-wide bg-primary-50">
                                    ⭐ Aset Anda
                                </div>
                                <template x-for="item in myAssets" :key="'my-' + item.id">
                                    <button type="button" @click="select(item)"
                                        class="w-full text-left px-3 py-2 text-sm hover:bg-slate-50 border-b border-slate-50 last:border-b-0">
                                        <span class="font-medium text-slate-900" x-text="item.code_ga"></span>
                                        <span class="text-slate-500"> &mdash; </span>
                                        <span x-text="item.name"></span>
                                        <span class="block text-xs text-slate-400" x-text="(item.ram || '') + ' ' + (item.storage || '')"></span>
                                    </button>
                                </template>
                            </div>
                        </template>

                        <!-- Search results / everything else -->
                        <template x-if="otherAssets.length">
                            <div>
                                <div class="px-3 py-1.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wide bg-slate-50" x-text="search ? 'Hasil Pencarian' : 'Semua Aset'"></div>
                                <template x-for="item in otherAssets" :key="item.id">
                                    <button type="button" @click="select(item)"
                                        class="w-full text-left px-3 py-2 text-sm hover:bg-slate-50 border-b border-slate-50 last:border-b-0">
                                        <span class="font-medium text-slate-900" x-text="item.code_ga"></span>
                                        <span class="text-slate-500"> &mdash; </span>
                                        <span x-text="item.name"></span>
                                        <span class="block text-xs text-slate-400" x-text="(item.pic_name ? 'PIC: ' + item.pic_name + ' · ' : '') + (item.ram || '') + ' ' + (item.storage || '')"></span>
                                    </button>
                                </template>
                            </div>
                        </template>

                        <!-- Empty state -->
                        <template x-if="!myAssets.length && !otherAssets.length">
                            <div class="px-3 py-4 text-sm text-slate-400 text-center">Tidak ada aset yang cocok.</div>
                        </template>

                        <!-- Fallback: asset not registered -->
                        <button type="button" @click="clearSelection(); open = false"
                            class="w-full text-left px-3 py-2 text-xs text-slate-400 border-t border-slate-100 hover:bg-slate-50">
                            Aset saya tidak ada di daftar ini — lanjutkan tanpa pilih aset
                        </button>
                    </div>
                </div>

                <input type="hidden" name="asset_id" :value="assetId">
                @error('asset_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-slate-400 mt-1">Tidak menemukan asetmu? Tidak masalah, boleh dikosongkan — IT akan bantu cek manual.</p>

                <!-- Live preview of the selected asset -->
                <div x-show="asset" x-cloak class="mt-2 rounded-lg border border-primary-100 bg-primary-50 px-3 py-2.5 text-xs text-slate-700 grid grid-cols-2 gap-x-4 gap-y-1">
                    <div><span class="text-slate-500">Code GA:</span> <span class="font-semibold text-slate-900" x-text="asset?.code_ga"></span></div>
                    <div><span class="text-slate-500">RAM/Storage:</span> <span class="font-semibold text-slate-900" x-text="(asset?.ram || '-') + ' ' + (asset?.storage || '')"></span></div>
                    <div><span class="text-slate-500">Kategori:</span> <span class="font-medium text-slate-800" x-text="asset?.category || '-'"></span></div>
                    <div><span class="text-slate-500">Status:</span> <span class="font-medium text-slate-800" x-text="asset?.status"></span></div>
                </div>
            </div>

            <x-select label="Priority" name="priority" required
                :options="['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent']"
                selected="medium" />

            <x-textarea label="Description" name="description" required rows="5" placeholder="Describe the issue in detail">{{ old('description') }}</x-textarea>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Photo(s) of the damage</label>
                <input type="file" name="photos[]" multiple accept="image/*" class="w-full text-sm rounded-lg border-slate-300">
                <p class="text-xs text-slate-400 mt-1">Up to 5 images, max 4MB each.</p>
                @error('photos.*')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3">
                <x-button type="submit">Submit Ticket</x-button>
                <a href="{{ route('tickets.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>