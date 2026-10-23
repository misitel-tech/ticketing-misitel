<x-layout title="Edit Ticket">
    <x-card>
        <form method="POST" action="{{ route('tickets.update', $ticket) }}" enctype="multipart/form-data" class="space-y-5 max-w-2xl"
            x-data="{
                assets: {{ Illuminate\Support\Js::from($assets->mapWithKeys(fn ($a) => [$a->id => [
                    'code_ga' => $a->code_ga,
                    'name' => $a->asset_name,
                    'ram' => $a->ram,
                    'storage' => $a->storage,
                    'category' => $a->category,
                    'status' => $a->status,
                ]])) }},
                assetId: '{{ old('asset_id', $ticket->asset_id) }}',
                get asset() { return this.assets[this.assetId] ?? null }
            }">
            @csrf
            @method('PUT')
            <x-input label="Title" name="title" required value="{{ old('title', $ticket->title) }}" />

            <div>
                <label for="asset_id" class="block text-sm font-medium text-slate-700 mb-1">Related Asset</label>
                <select name="asset_id" id="asset_id" x-model="assetId"
                    class="w-full rounded-lg border-slate-300 focus:border-primary-500 focus:ring-primary-500 text-sm">
                    <option value="">-- Select asset (optional) --</option>
                    @foreach ($assets as $asset)
                        <option value="{{ $asset->id }}" @selected(old('asset_id', $ticket->asset_id) == $asset->id)>
                            {{ $asset->code_ga }} &mdash; {{ $asset->ram ?? 'RAM' }}{{ $asset->storage ? ' ' . $asset->storage : '' }} ({{ $asset->asset_name }})
                            {{-- {{ $asset->code_ga }} &mdash; ({{ $asset->asset_name }}) --}}
                        </option>
                    @endforeach
                </select>
                @error('asset_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror

                {{-- Live preview of the selected asset's codeGA / brand, pulled from the dropdown above --}}
                <div x-show="asset" x-cloak class="mt-2 rounded-lg border border-primary-100 bg-primary-50 px-3 py-2.5 text-xs text-slate-700 grid grid-cols-2 gap-x-4 gap-y-1">
                    <div><span class="text-slate-500">Code GA:</span> <span class="font-semibold text-slate-900" x-text="asset?.code_ga"></span></div>
                    <div><span class="text-slate-500">RAM/Storage:</span> <span class="font-semibold text-slate-900" x-text="(asset?.ram || '-') + ' ' + (asset?.storage || '')"></span></div>
                    <div><span class="text-slate-500">Kategori:</span> <span class="font-medium text-slate-800" x-text="asset?.category || '-'"></span></div>
                    <div><span class="text-slate-500">Status:</span> <span class="font-medium text-slate-800" x-text="asset?.status"></span></div>
                </div>
            </div>

            <x-textarea label="Description" name="description" required rows="5">{{ old('description', $ticket->description) }}</x-textarea>

            <!-- Existing Attachments -->
            @if ($ticket->attachments->count())
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Current Attachments</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                        @foreach ($ticket->attachments as $attachment)
                            <div class="relative group border border-slate-200 rounded-lg p-3">
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0">
                                        @if ($attachment->isImage())
                                            <img src="{{ $attachment->url() }}" alt="{{ $attachment->file_name }}" class="w-16 h-16 object-cover rounded">
                                        @elseif ($attachment->isVideo())
                                            <div class="w-16 h-16 bg-slate-100 rounded flex items-center justify-center">
                                                <svg class="w-8 h-8 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-slate-900 truncate">{{ $attachment->file_name }}</p>
                                        <span 
                                            class="inline-block mt-1 px-2 py-0.5 text-xs font-medium rounded"
                                            :class="{{ $attachment->isVideo() ? "'bg-purple-100 text-purple-800'" : "'bg-blue-100 text-blue-800'" }}"
                                        >
                                            {{ $attachment->isVideo() ? 'Video' : 'Image' }}
                                        </span>
                                    </div>
                                    <a href="{{ $attachment->url() }}" target="_blank" class="text-primary-600 hover:text-primary-800 text-sm">
                                        View
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-slate-500">Note: Existing files cannot be removed via edit. To remove, contact IT support.</p>
                </div>
            @endif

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
                    Add New Photos / Videos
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
                            Maximum 10 new files
                        </p>
                    </div>
                </div>
                
                <!-- File Preview List -->
                <div x-show="files.length > 0" class="mt-4 space-y-2">
                    <p class="text-sm font-medium text-slate-700">
                        New Files to Upload (<span x-text="files.length"></span>/10)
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
                <x-button type="submit">Save Changes</x-button>
                <a href="{{ route('tickets.show', $ticket) }}"><x-button type="button" variant="secondary">Cancel</x-button></a>
            </div>
        </form>
    </x-card>
</x-layout>
