@php
    $text = $text ?? 'Save';
    $loadingText = $loadingText ?? 'Saving...';
    $icon = $icon ?? 'fa-save';
    $loadingIcon = $loadingIcon ?? 'fa-spinner fa-spin';
    $variant = $variant ?? 'primary'; // primary, secondary, danger
    $size = $size ?? 'default'; // sm, default, lg
    $fullWidth = $fullWidth ?? false;
@endphp

<button
    type="submit"
    x-data="{ loading: false }"
    @click="loading = true"
    :disabled="loading"
    @if($fullWidth) class="w-full" @endif
    class="
        @if($fullWidth) w-full @endif
        inline-flex items-center justify-center
        font-semibold rounded-lg
        transition-all duration-200
        focus:ring-2 focus:ring-offset-2
        disabled:opacity-50 disabled:cursor-not-allowed

        @if($size === 'sm') px-3 py-2 text-sm @endif
        @if($size === 'default') px-5 py-3 text-sm @endif
        @if($size === 'lg') px-6 py-4 text-base @endif

        @if($variant === 'primary')
            bg-brand-600 hover:bg-brand-700 text-white
            focus:ring-brand-500
        @elseif($variant === 'secondary')
            bg-gray-100 hover:bg-gray-200 text-gray-800:bg-gray-600
            focus:ring-gray-400
        @elseif($variant === 'danger')
            bg-red-600 hover:bg-red-700 text-white
            focus:ring-red-500
        @endif
    "
>

    <!-- Loading Icon -->
    <i class="fas {{ $loadingIcon }} mr-2" x-show="loading" style="display: none;" aria-hidden="true"></i>

    <!-- Normal Icon -->
    <i class="fas {{ $icon }} mr-2" x-show="!loading" aria-hidden="true"></i>

    <!-- Normal Text -->
    <span x-show="!loading">{{ $text }}</span>

    <!-- Loading Text -->
    <span x-show="loading" style="display: none;">{{ $loadingText }}</span>

</button>