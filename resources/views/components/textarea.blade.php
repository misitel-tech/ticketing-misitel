@props(['label' => null, 'name', 'rows' => 4, 'required' => false])
<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-ink-700 mb-1.5">
            {{ $label }} @if($required)<span class="text-danger-500">*</span>@endif
        </label>
    @endif
    <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}"
        {{ $attributes->merge(['class' => 'w-full rounded-lg border-slate-300 text-ink-800 placeholder:text-ink-400 focus:border-primary-500 focus:ring-primary-500 text-sm transition-colors duration-100 hover:border-slate-400']) }}
        @if($required) required @endif>{{ $slot }}</textarea>
    @error($name)
        <p class="text-xs text-danger-600 mt-1.5 flex items-center gap-1"><x-icon name="x-circle" class="w-3.5 h-3.5" />{{ $message }}</p>
    @enderror
</div>
