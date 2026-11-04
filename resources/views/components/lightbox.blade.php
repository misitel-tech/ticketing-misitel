{{-- Lightbox Modal Component for viewing attachments in a gallery format --}}
@props(['attachments'])

<div x-data="{
    isOpen: false,
    currentIndex: 0,
    items: {{ Illuminate\Support\Js::from($attachments->map(fn($a) => [
        'id' => $a->id,
        'url' => $a->url(),
        'name' => $a->file_name,
        'type' => $a->isImage() ? 'image' : ($a->isVideo() ? 'video' : 'file'),
        'mimeType' => $a->mimeType(),
    ])->values()) }},
    
    get current() {
        return this.items[this.currentIndex] || null;
    },
    
    get hasMultiple() {
        return this.items.length > 1;
    },
    
    open(index = 0) {
        this.currentIndex = Math.max(0, Math.min(index, this.items.length - 1));
        this.isOpen = true;
        document.body.style.overflow = 'hidden';
    },
    
    close() {
        this.isOpen = false;
        document.body.style.overflow = 'auto';
    },
    
    next() {
        this.currentIndex = (this.currentIndex + 1) % this.items.length;
    },
    
    prev() {
        this.currentIndex = (this.currentIndex - 1 + this.items.length) % this.items.length;
    },
    
    handleKeydown(e) {
        if (!this.isOpen) return;
        
        switch(e.key) {
            case 'Escape':
                this.close();
                break;
            case 'ArrowRight':
                e.preventDefault();
                this.next();
                break;
            case 'ArrowLeft':
                e.preventDefault();
                this.prev();
                break;
        }
    },
    
    touchStart: { x: 0, y: 0 },
    
    handleTouchStart(e) {
        this.touchStart = {
            x: e.touches[0].clientX,
            y: e.touches[0].clientY
        };
    },
    
    handleTouchEnd(e) {
        const touchEnd = {
            x: e.changedTouches[0].clientX,
            y: e.changedTouches[0].clientY
        };
        
        const deltaX = touchEnd.x - this.touchStart.x;
        const deltaY = touchEnd.y - this.touchStart.y;
        
        // Only consider horizontal swipes (at least 50px movement and more horizontal than vertical)
        if (Math.abs(deltaX) > 50 && Math.abs(deltaX) > Math.abs(deltaY)) {
            if (deltaX > 0) {
                this.prev(); // Swipe right = previous
            } else {
                this.next(); // Swipe left = next
            }
        }
    }
}" 
@keydown.window="handleKeydown($event)"
class="lightbox-container">

    <!-- Slot for trigger buttons (gallery thumbnails) -->
    <div class="lightbox-gallery">
        {{ $slot }}
    </div>

    <!-- Modal Backdrop & Content -->
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm"
         @click="close()"
         style="display: none;">
        
        <!-- Modal Content -->
        <div class="relative w-full h-full flex flex-col items-center justify-center p-4"
             @click.stop
             @touchstart="handleTouchStart($event)"
             @touchend="handleTouchEnd($event)">

            <!-- Close Button (Top Right) -->
            <button @click="close()"
                    class="absolute top-4 right-4 z-10 p-2 bg-black/50 hover:bg-black/70 rounded-lg transition-colors text-white"
                    title="Close (Esc)">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Main Image/Video Container -->
            <div class="relative w-full h-full max-w-4xl max-h-[calc(100vh-200px)] flex items-center justify-center">
                <template x-if="current?.type === 'image'">
                    <img :src="current.url" 
                         :alt="current.name"
                         class="max-w-full max-h-full object-contain select-none"
                         draggable="false">
                </template>

                <template x-if="current?.type === 'video'">
                    <video controls 
                           :src="current.url"
                           class="max-w-full max-h-full object-contain"
                           controlsList="nodownload">
                    </video>
                </template>

                <template x-if="current?.type === 'file'">
                    <div class="text-center">
                        <svg class="w-24 h-24 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-white text-lg font-medium">File tidak bisa di-preview</p>
                        <a :href="current.url" 
                           target="_blank"
                           class="text-primary-400 hover:text-primary-300 mt-4 inline-block">
                            Buka file
                        </a>
                    </div>
                </template>
            </div>

            <!-- Navigation Buttons (Left & Right) -->
            <template x-if="hasMultiple">
                <!-- Previous Button -->
                <button @click="prev()"
                        class="absolute left-4 top-1/2 -translate-y-1/2 p-2 bg-black/50 hover:bg-black/70 rounded-lg transition-colors text-white"
                        title="Previous (←)">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <!-- Next Button -->
                <button @click="next()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 p-2 bg-black/50 hover:bg-black/70 rounded-lg transition-colors text-white"
                        title="Next (→)">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </template>

            <!-- Bottom Info Bar -->
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4">
                <div class="flex items-center justify-between text-white">
                    <div class="flex-1">
                        <p class="font-medium truncate" x-text="current?.name"></p>
                        <p class="text-sm text-slate-300" x-text="`${currentIndex + 1} / ${items.length}`"></p>
                    </div>
                    
                    <!-- Thumbnail Indicators (if multiple) -->
                    <template x-if="hasMultiple">
                        <div class="flex gap-2 ml-4 overflow-x-auto max-w-[200px]">
                            <template x-for="(item, index) in items" :key="item.id">
                                <button @click.stop="open(index)"
                                        :class="{ 'ring-2 ring-primary-400': index === currentIndex }"
                                        class="flex-shrink-0 w-12 h-12 rounded border border-white/30 hover:border-white/50 transition-colors overflow-hidden">
                                    <template x-if="item.type === 'image'">
                                        <img :src="item.url" :alt="item.name" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="item.type === 'video'">
                                        <div class="w-full h-full bg-slate-800 flex items-center justify-center text-xs text-white">🎥</div>
                                    </template>
                                    <template x-if="item.type === 'file'">
                                        <div class="w-full h-full bg-slate-800 flex items-center justify-center text-xs text-white">📄</div>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>
