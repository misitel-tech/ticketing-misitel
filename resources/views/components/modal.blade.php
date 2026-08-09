@props(['id', 'title' => null])
<div x-data="{ open: false }" x-on:open-modal-{{ $id }}.window="open = true" x-on:keydown.escape.window="open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/40" @click="open = false"></div>
        <div class="relative bg-white rounded-xl shadow-lg w-full max-w-lg p-6" @click.stop>
            @if ($title)
                <h3 class="text-lg font-semibold mb-4">{{ $title }}</h3>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
