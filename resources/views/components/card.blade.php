@props(['title' => null, 'padding' => true])
<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-gray-200 shadow-sm']) }}>
    @if ($title)
        <div class="px-5 py-4 border-b border-gray-100 font-semibold text-gray-800">{{ $title }}</div>
    @endif
    <div class="{{ $padding ? 'p-5' : '' }}">
        {{ $slot }}
    </div>
</div>
