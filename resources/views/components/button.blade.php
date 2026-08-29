@props(['type' => 'button', 'variant' => 'primary'])
@php
    $variants = [
        'primary' => 'bg-primary-600 hover:bg-primary-700 active:bg-primary-800 text-white shadow-sm shadow-primary-900/10 border border-primary-600',
        'secondary' => 'bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-ink-700 border border-slate-300 shadow-sm',
        'danger' => 'bg-danger-600 hover:bg-danger-700 active:bg-danger-800 text-white shadow-sm shadow-danger-900/10 border border-danger-600',
        'success' => 'bg-success-600 hover:bg-success-700 active:bg-success-800 text-white shadow-sm shadow-success-900/10 border border-success-600',
        'ghost' => 'bg-transparent hover:bg-slate-100 active:bg-slate-200 text-ink-600 border border-transparent',
    ];
@endphp
<button type="{{ $type }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none active:scale-[0.98] ' . ($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</button>
