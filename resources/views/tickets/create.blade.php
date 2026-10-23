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
                currentUserBranch: {{ Illuminate\Support\Js::from(auth()->user()->branch_id ?? 'Unknown') }},
                assetId: '{{ old('asset_id') }}',
                manualAssetName: '{{ old('manual_asset_name') }}',
                manualCodeGa: '{{ old('manual_code_ga') }}',
                manualRam: '{{ old('manual_ram') }}',
                manualStorage: '{{ old('manual_storage') }}',
                manualSerialNumber: '{{ old('manual_serial_number') }}',
                manualNotes: '{{ old('manual_notes') }}',
                useManualAsset: {{ old('manual_asset_name') ? 'true' : 'false' }},
                showMoreDetails: false,
                codeGaExists: false,
                checkingCodeGa: false,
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
                    this.useManualAsset = false;
                    this.manualAssetName = '';
                    this.manualCodeGa = '';
                    this.manualRam = '';
                    this.manualStorage = '';
                    this.manualSerialNumber = '';
                    this.manualNotes = '';
                    this.showMoreDetails = false;
                    this.search = '';
                    this.open = false;
                },
                clearSelection() {
                    this.assetId = '';
                    this.useManualAsset = false;
                    this.manualAssetName = '';
                    this.manualCodeGa = '';
                    this.manualRam = '';
                    this.manualStorage = '';
                    this.manualSerialNumber = '';
                    this.manualNotes = '';
                    this.showMoreDetails = false;
                    this.search = '';
                    this.open = true;
                    $nextTick(() => $refs.searchInput?.focus());
                },
                selectManualAsset() {
                    this.assetId = '';
                    this.useManualAsset = true;
                    this.search = '';
                    this.open = false;
                    $nextTick(() => $refs.manualAssetInput?.focus());
                },
                async checkCodeGa() {
                    if (!this.manualCodeGa.trim()) {
                        this.codeGaExists = false;
                        return;
                    }
                    
                    this.checkingCodeGa = true;
                    try {
                        const response = await fetch('/api/check-code-ga?code=' + encodeURIComponent(this.manualCodeGa.trim()));
                        const data = await response.json();
                        this.codeGaExists = data.exists;
                    } catch (error) {
                        console.error('Error checking Code GA:', error);
                        this.codeGaExists = false;
                    } finally {
                        this.checkingCodeGa = false;
                    }
                }
            }">
            @csrf
            <x-input label="Title (Kendala)" name="title" required value="{{ old('title') }}" placeholder="Short summary of the issue" />

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Related Asset (Asset Anda)</label>

                <div class="relative" @click.outside="open = false">
                    <!-- Search input (shown when nothing selected yet) -->
                    <template x-if="!assetId && !useManualAsset">
                        <input type="text" x-ref="searchInput" x-model="search" @focus="open = true"
                            placeholder="Cari nama aset, Code GA, atau PIC..."
                            class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                    </template>

                    <!-- Selected asset chip (shown once picked) -->
                    <template x-if="assetId && !useManualAsset">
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

                    <!-- Manual asset input (shown when user selects manual option) -->
                    <template x-if="useManualAsset">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between rounded-lg border border-yellow-300 bg-yellow-50 px-3 py-2 text-sm">
                                <span class="text-yellow-800 font-medium">🔍 Aset belum terdaftar - akan dibuat pending verification</span>
                                <button type="button" @click="clearSelection()" class="text-yellow-600 hover:text-red-500 text-xs font-medium">
                                    ✕ Batal
                                </button>
                            </div>
                            
                            <!-- Required Fields -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Asset Name <span class="text-red-500">*</span></label>
                                    <input type="text" x-ref="manualAssetInput" x-model="manualAssetName"
                                        placeholder="Laptop Lenovo ThinkPad E14 warna hitam"
                                        class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm"
                                        required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Code GA <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <input type="text" x-model="manualCodeGa" @input.debounce.500ms="checkCodeGa()"
                                            placeholder="GA001234"
                                            class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm pr-8"
                                            :class="{ 'border-red-300 focus:border-red-500 focus:ring-red-500': codeGaExists }"
                                            required>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                                            <template x-if="checkingCodeGa">
                                                <svg class="animate-spin h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </template>
                                            <template x-if="!checkingCodeGa && codeGaExists">
                                                <span class="text-red-500 text-xs">✕</span>
                                            </template>
                                            <template x-if="!checkingCodeGa && manualCodeGa.trim() && !codeGaExists">
                                                <span class="text-green-500 text-xs">✓</span>
                                            </template>
                                        </div>
                                    </div>
                                    <template x-if="codeGaExists">
                                        <p class="text-xs text-red-600 mt-1">Code GA sudah ada di sistem</p>
                                    </template>
                                </div>
                            </div>

                            <!-- Location (Auto) -->
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Location</label>
                                <input type="text" :value="currentUserBranch" readonly
                                    class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm text-slate-600"
                                    placeholder="Auto-detected from your profile">
                            </div>

                            <!-- Show More Details Toggle -->
                            <div>
                                <button type="button" @click="showMoreDetails = !showMoreDetails"
                                    class="text-sm text-primary-600 hover:text-primary-800 font-medium flex items-center gap-1">
                                    <span x-text="showMoreDetails ? '▼ Hide Details' : '▶ Show More Details'"></span>
                                </button>
                            </div>

                            <!-- Optional Details -->
                            <div x-show="showMoreDetails" x-transition class="space-y-3 border-t border-slate-100 pt-3">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">RAM</label>
                                        <input type="text" x-model="manualRam"
                                            placeholder="8GB, 16GB"
                                            class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Storage</label>
                                        <input type="text" x-model="manualStorage"
                                            placeholder="256GB SSD, 1TB HDD"
                                            class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Serial Number</label>
                                    <input type="text" x-model="manualSerialNumber"
                                        placeholder="ABC123XYZ"
                                        class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Notes</label>
                                    <textarea x-model="manualNotes" rows="2"
                                        placeholder="Additional information about the asset"
                                        class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm"></textarea>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Dropdown results -->
                    <div x-show="open && !assetId && !useManualAsset" x-cloak"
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
                                        <template x-if="item.status === 'pending_verification'">
                                            <span class="text-xs bg-yellow-100 text-yellow-800 px-1.5 py-0.5 rounded ml-1">Belum diverifikasi IT</span>
                                        </template>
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
                                        <template x-if="item.status === 'pending_verification'">
                                            <span class="text-xs bg-yellow-100 text-yellow-800 px-1.5 py-0.5 rounded ml-1">Belum diverifikasi IT</span>
                                        </template>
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
                        <button type="button" @click="selectManualAsset()"
                            class="w-full text-left px-3 py-2 text-sm text-amber-700 bg-amber-50 border-t border-slate-100 hover:bg-amber-100 font-medium">
                            🔍 Aset saya tidak ada di daftar — buat aset baru (pending verification)
                        </button>
                    </div>
                </div>

                <input type="hidden" name="asset_id" :value="assetId">
                <input type="hidden" name="manual_asset_name" :value="useManualAsset ? manualAssetName : ''">
                <input type="hidden" name="manual_code_ga" :value="useManualAsset ? manualCodeGa : ''">
                <input type="hidden" name="manual_ram" :value="useManualAsset ? manualRam : ''">
                <input type="hidden" name="manual_storage" :value="useManualAsset ? manualStorage : ''">
                <input type="hidden" name="manual_serial_number" :value="useManualAsset ? manualSerialNumber : ''">
                <input type="hidden" name="manual_notes" :value="useManualAsset ? manualNotes : ''">
                @error('asset_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                @error('manual_asset_name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                @error('manual_code_ga')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                @error('manual_ram')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                @error('manual_storage')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                @error('manual_serial_number')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                @error('manual_notes')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-slate-400 mt-1">Tidak menemukan asetmu? Pilih opsi "Aset saya tidak ada di daftar" untuk membuat aset baru yang akan diverifikasi oleh IT.</p>

                <!-- Live preview of the selected asset -->
                <div x-show="asset" x-cloak class="mt-2 rounded-lg border border-primary-100 bg-primary-50 px-3 py-2.5 text-xs text-slate-700 grid grid-cols-2 gap-x-4 gap-y-1">
                    <div><span class="text-slate-500">Code GA:</span> <span class="font-semibold text-slate-900" x-text="asset?.code_ga"></span></div>
                    <div><span class="text-slate-500">RAM/Storage:</span> <span class="font-semibold text-slate-900" x-text="(asset?.ram || '-') + ' ' + (asset?.storage || '')"></span></div>
                    <div><span class="text-slate-500">Kategori:</span> <span class="font-medium text-slate-800" x-text="asset?.category || '-'"></span></div>
                    <div><span class="text-slate-500">Status:</span> <span class="font-medium text-slate-800" x-text="asset?.status"></span></div>
                </div>
            </div>

            <x-textarea label="Description (Kronologi Kerusakan)" name="description" required rows="5" placeholder="Describe the issue in detail">{{ old('description') }}</x-textarea>

            <!-- File Upload Section with Preview -->
            <div x-data="{
                files: [],
                isDragging: false,
                fileInput: null,
                
                init() {
                    this.fileInput = this.$refs.fileInput;
                },
                
                handleFiles(fileList) {
                    const newFiles = Array.from(fileList);
                    const validFiles = [];
                    
                    for (const file of newFiles) {
                        // Check file count limit
                        if (this.files.length + validFiles.length >= 10) {
                            alert('Maximum 10 files allowed');
                            break;
                        }
                        
                        // Check file type
                        const isImage = file.type.startsWith('image/');
                        const isVideo = file.type.startsWith('video/');
                        
                        if (!isImage && !isVideo) {
                            alert(`File ${file.name} is not an image or video`);
                            continue;
                        }
                        
                        // Check file size
                        const maxSize = isVideo ? 50 * 1024 * 1024 : 10 * 1024 * 1024; // 50MB video, 10MB image
                        if (file.size > maxSize) {
                            const type = isVideo ? 'Video' : 'Image';
                            const max = isVideo ? '50MB' : '10MB';
                            alert(`${file.name}: ${type} must not exceed ${max}`);
                            continue;
                        }
                        
                        // Add file with preview
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.files.push({
                                file: file,
                                name: file.name,
                                size: this.formatFileSize(file.size),
                                type: isVideo ? 'video' : 'image',
                                preview: isVideo ? null : e.target.result,
                            });
                        };
                        reader.readAsDataURL(file);
                        validFiles.push(file);
                    }
                    
                    this.updateFileInput();
                },
                
                removeFile(index) {
                    this.files.splice(index, 1);
                    this.updateFileInput();
                },
                
                updateFileInput() {
                    // Create a DataTransfer object to update the file input
                    const dataTransfer = new DataTransfer();
                    this.files.forEach(item => dataTransfer.items.add(item.file));
                    this.fileInput.files = dataTransfer.files;
                },
                
                formatFileSize(bytes) {
                    if (bytes === 0) return '0 Bytes';
                    const k = 1024;
                    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
                },
                
                handleDrop(e) {
                    this.isDragging = false;
                    this.handleFiles(e.dataTransfer.files);
                },
                
                triggerFileInput() {
                    this.fileInput.click();
                }
            }">
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Photos / Videos of the damage
                </label>
                
                <!-- Hidden file input -->
                <input 
                    type="file" 
                    x-ref="fileInput"
                    name="attachments[]" 
                    multiple 
                    accept="image/*,video/*"
                    @change="handleFiles($event.target.files)"
                    class="hidden"
                >
                
                <!-- Drag & Drop Area -->
                <div 
                    @click="triggerFileInput()"
                    @dragover.prevent="isDragging = true"
                    @dragleave.prevent="isDragging = false"
                    @drop.prevent="handleDrop($event)"
                    :class="isDragging ? 'border-primary-500 bg-primary-50' : 'border-slate-300 hover:border-slate-400'"
                    class="border-2 border-dashed rounded-lg p-8 text-center cursor-pointer transition-colors"
                >
                    <div class="space-y-2">
                        <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="text-sm text-slate-600">
                            <span class="font-semibold text-primary-600">Click to upload</span> or drag and drop
                        </div>
                        <p class="text-xs text-slate-500">
                            Images: JPG, PNG, WEBP, GIF (max 10MB) • Videos: MP4, MOV, AVI, WEBM (max 50MB)
                        </p>
                        <p class="text-xs text-slate-400">
                            Maximum 10 files total
                        </p>
                    </div>
                </div>
                
                <!-- File Preview List -->
                <div x-show="files.length > 0" class="mt-4 space-y-2">
                    <p class="text-sm font-medium text-slate-700">
                        Selected Files (<span x-text="files.length"></span>/10)
                    </p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <template x-for="(item, index) in files" :key="index">
                            <div class="relative group border border-slate-200 rounded-lg p-3 hover:border-slate-300 transition-colors">
                                <!-- Preview (Image or Video Icon) -->
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0">
                                        <template x-if="item.type === 'image'">
                                            <img :src="item.preview" :alt="item.name" class="w-16 h-16 object-cover rounded">
                                        </template>
                                        <template x-if="item.type === 'video'">
                                            <div class="w-16 h-16 bg-slate-100 rounded flex items-center justify-center">
                                                <svg class="w-8 h-8 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>
                                    
                                    <!-- File Info -->
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-slate-900 truncate" x-text="item.name"></p>
                                        <p class="text-xs text-slate-500" x-text="item.size"></p>
                                        <span 
                                            class="inline-block mt-1 px-2 py-0.5 text-xs font-medium rounded"
                                            :class="item.type === 'video' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'"
                                            x-text="item.type === 'video' ? 'Video' : 'Image'"
                                        ></span>
                                    </div>
                                    
                                    <!-- Remove Button -->
                                    <button 
                                        type="button"
                                        @click.stop="removeFile(index)"
                                        class="flex-shrink-0 text-slate-400 hover:text-red-600 transition-colors"
                                        title="Remove file"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                
                @error('attachments.*')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3">
                <x-button type="submit">Submit Ticket</x-button>
                <a href="{{ route('tickets.index') }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>