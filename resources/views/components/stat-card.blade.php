@props(['label', 'value', 'color' => 'blue', 'icon' => '📌'])
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex items-center justify-between">
    <div>
        <div class="text-sm text-gray-500">{{ $label }}</div>
        <div class="text-2xl font-bold text-gray-900 mt-1">{{ $value }}</div>
    </div>
    <div class="w-11 h-11 rounded-full bg-{{ $color }}-100 text-{{ $color }}-600 flex items-center justify-center text-xl">
        {{ $icon }}
    </div>
</div>
