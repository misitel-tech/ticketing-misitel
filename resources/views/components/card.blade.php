@props(['title' => null, 'padding' => true])
<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-200/80 shadow-card']) }}>
    @if ($title)
        <div class="px-5 py-4 border-b border-slate-100 font-semibold text-ink-800 tracking-tight">{{ $title }}</div>
    @endif
    <div class="{{ $padding ? 'p-5' : '' }}">
        {{ $slot }}
    </div>
</div>
