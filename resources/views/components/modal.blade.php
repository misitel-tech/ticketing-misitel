@props(['id', 'title' => null])
<div x-data="{ open: false }" x-on:open-modal-{{ $id }}.window="open = true" x-on:keydown.escape.window="open = false">
    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-ink-950/50 backdrop-blur-[2px]" @click="open = false"></div>
        <div x-show="open" x-transition class="relative bg-white rounded-2xl shadow-panel border border-slate-200/60 w-full max-w-lg p-6" @click.stop>
            @if ($title)
                <h3 class="text-lg font-semibold text-ink-900 mb-4 tracking-tight">{{ $title }}</h3>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
