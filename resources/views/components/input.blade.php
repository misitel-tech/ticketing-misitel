{{-- @props(['label' => null, 'name', 'type' => 'text', 'required' => false])
<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-ink-700 mb-1.5">
            {{ $label }} @if($required)<span class="text-danger-500">*</span>@endif
        </label>
    @endif
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
        {{ $attributes->merge(['class' => 'w-full rounded-lg border-slate-300 text-ink-800 placeholder:text-ink-400 focus:border-primary-500 focus:ring-primary-500 text-sm transition-colors duration-100 hover:border-slate-400']) }}
        @if($required) required @endif>
    @error($name)
        <p class="text-xs text-danger-600 mt-1.5 flex items-center gap-1"><x-icon name="x-circle" class="w-3.5 h-3.5" />{{ $message }}</p>
    @enderror
</div> --}}

@props([
    'label' => null,
    'name',
    'type' => 'text',
    'required' => false
])

<div>
    @if ($label)
        <label
            for="{{ $name }}"
            class="block text-sm font-medium text-ink-700 mb-1.5"
        >
            {{ $label }}

            @if($required)
                <span class="text-danger-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            @if($type === 'password')
                data-password-input
            @endif
            {{ $attributes->merge([
                'class' => 'w-full rounded-lg border-slate-300 text-ink-800 placeholder:text-ink-400 focus:border-primary-500 focus:ring-primary-500 text-sm transition-colors duration-100 hover:border-slate-400'
            ]) }}
            @if($required) required @endif
        >

        @if ($type === 'password')
            <button
                type="button"
                data-password-toggle
                aria-label="Show password"
                class="absolute inset-y-0 right-0 flex items-center px-3 text-black hover:text-slate-600"
            >
                <x-icon name="eye" class="w-5 h-5" />
            </button>
        @endif
    </div>

    @error($name)
        <p class="text-xs text-danger-600 mt-1.5 flex items-center gap-1">
            <x-icon name="x-circle" class="w-3.5 h-3.5" />
            {{ $message }}
        </p>
    @enderror
</div>
