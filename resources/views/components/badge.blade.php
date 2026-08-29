@props(['color' => 'gray'])
@php
    $colors = [
        'gray' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
        'blue' => 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200',
        'yellow' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
        'indigo' => 'bg-primary-50 text-primary-700 ring-1 ring-inset ring-primary-200',
        'orange' => 'bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-200',
        'purple' => 'bg-purple-50 text-purple-700 ring-1 ring-inset ring-purple-200',
        'teal' => 'bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-200',
        'green' => 'bg-success-50 text-success-700 ring-1 ring-inset ring-success-100',
        'red' => 'bg-danger-50 text-danger-700 ring-1 ring-inset ring-danger-100',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap ' . ($colors[$color] ?? $colors['gray'])]) }}>
    {{ $slot }}
</span>
