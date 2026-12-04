@props(['label', 'value', 'color' => 'primary', 'icon' => 'dashboard'])
@php
    $tints = [
        'primary' => 'bg-primary-50 text-primary-600',
        'blue' => 'bg-blue-50 text-blue-600',
        'success' => 'bg-success-50 text-success-600',
        'green' => 'bg-success-50 text-success-600',
        'warning' => 'bg-warning-50 text-warning-600',
        'yellow' => 'bg-warning-50 text-warning-600',
        'orange' => 'bg-orange-50 text-orange-600',
        'danger' => 'bg-danger-50 text-danger-600',
        'red' => 'bg-danger-50 text-danger-600',
        'purple' => 'bg-purple-50 text-purple-600',
        'teal' => 'bg-teal-50 text-teal-600',
        'indigo' => 'bg-primary-50 text-primary-600',
        'gray' => 'bg-slate-100 text-slate-500',
    ];
@endphp
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card hover:shadow-card-hover transition-shadow duration-150 p-3.5 sm:p-5 flex items-center justify-between gap-2 min-w-0">
    <div class="min-w-0">
        <div class="text-xs sm:text-sm text-ink-500 font-medium truncate">{{ $label }}</div>
        <div class="text-2xl sm:text-3xl font-bold text-ink-900 mt-1 tracking-tight">{{ $value }}</div>
    </div>
    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl {{ $tints[$color] ?? $tints['primary'] }} flex items-center justify-center shrink-0">
        <x-icon :name="$icon" class="w-5 h-5 sm:w-6 sm:h-6" />
    </div>
</div>
