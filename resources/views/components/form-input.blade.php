@php
    $type = $type ?? 'text';
    $id = $id ?? $name;
    $label = $label ?? ucfirst($name);
    $required = $required ?? false;
    $maxLength = $maxLength ?? null;
    $placeholder = $placeholder ?? '';
    $helpText = $helpText ?? null;
    $autocomplete = $autocomplete ?? $name;
    $value = $value ?? old($name, '');
@endphp

<div class="mb-5">
    <label for="{{ $id }}" class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
        @if($required)
            <span class="text-red-500" aria-label="required field">*</span>
        @else
            <span class="text-gray-400 text-xs">(optional)</span>
        @endif
    </label>

    @if($maxLength)
        <div x-data="characterCounter({{ $maxLength }})">
            <input
                type="{{ $type }}"
                id="{{ $id }}"
                name="{{ $name }}"
                value="{{ $value }}"
                {{ $required ? 'required aria-required="true"' : '' }}
                {{ $maxLength ? "maxlength=\"$maxLength\"" : '' }}
                placeholder="{{ $placeholder }}"
                autocomplete="{{ $autocomplete }}"
                class="w-full px-4 py-3 rounded-lg border border-gray-200
                       bg-white text-gray-900
                       focus:ring-2 focus:ring-brand-500 focus:border-brand-500
                       transition placeholder:text-gray-400
                       @error($name) border-red-500 @enderror"
                @enderror($name) aria-invalid="true" @enderror

                @if($slot) {{ $slot }} @endif
            >
            <span class="char-counter text-xs mt-1 block" :class="getCounterClass()">
                {{ strlen($value) }}/{{ $maxLength }}
            </span>
        </div>
    @else
        <input
            type="{{ $type }}"
            id="{{ $id }}"
            name="{{ $name }}"
            value="{{ $value }}"
            {{ $required ? 'required aria-required="true"' : '' }}
            placeholder="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}"
            class="w-full px-4 py-3 rounded-lg border border-gray-200
                   bg-white text-gray-900
                   focus:ring-2 focus:ring-brand-500 focus:border-brand-500
                   transition placeholder:text-gray-400
                   @error($name) border-red-500 @enderror"
            @enderror($name) aria-invalid="true" @enderror

            @if($slot) {{ $slot }} @endif
        >
    @endif

    @if($helpText)
        <p id="{{ $id }}-help" class="text-xs text-gray-500 mt-1">
            {{ $helpText }}
        </p>
    @endif

    @error($name)
        <p class="text-red-500 text-sm mt-1" role="alert">
            {{ $message }}
        </p>
    @enderror
</div>