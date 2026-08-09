@props(['label' => null, 'name', 'rows' => 4, 'required' => false])
<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1">
            {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif
    <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}"
        {{ $attributes->merge(['class' => 'w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500 text-sm']) }}
        @if($required) required @endif>{{ $slot }}</textarea>
    @error($name)
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>
