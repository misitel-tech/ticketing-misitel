@props(['type' => 'button', 'variant' => 'primary'])
@php
    $variants = [
        // Solid blue, clear shadow so it always pops off any background.
        'primary' => 'bg-primary-600 hover:bg-primary-700 active:bg-primary-800 text-white shadow-sm shadow-primary-900/10 border border-primary-600',

        // Was plain white-on-white. Now a filled slate chip with a real border
        // and shadow so it stays visible next to white cards/panels.
        'secondary' => 'bg-gray-100 hover:bg-gray-200 active:bg-gray-300 text-gray-700 border border-gray-300 shadow-sm',

        'danger' => 'bg-red-600 hover:bg-red-700 active:bg-red-800 text-white shadow-sm shadow-red-900/10 border border-red-600',

        'success' => 'bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white shadow-sm shadow-emerald-900/10 border border-emerald-600',

        'ghost' => 'bg-transparent hover:bg-gray-100 active:bg-gray-200 text-gray-600 border border-transparent',
    ];
@endphp
<button type="{{ $type }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-primary-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none active:scale-[0.98] ' . ($variants[$variant] ?? $variants['primary'])]) }}>
    {{ $slot }}
</button>
