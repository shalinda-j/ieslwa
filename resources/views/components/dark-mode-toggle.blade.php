@props([
    'size' => 'default', // 'sm', 'default', 'lg'
    'showLabel' => false,
    'variant' => 'icon', // 'icon', 'button', 'switch'
])

@php
    $sizeClasses = [
        'sm' => 'w-6 h-6',
        'default' => 'w-9 h-9',
        'lg' => 'w-10 h-10',
    ];

    $iconSizeClasses = [
        'sm' => 'text-xs',
        'default' => 'text-sm',
        'lg' => 'text-base',
    ];

    $baseClasses = 'flex items-center justify-center rounded-lg transition-all duration-300';
    $variantClasses = [
        'icon' => 'border border-gray-200 dark:border-brand-500 bg-gray-100 dark:bg-brand-900 text-gray-600 dark:text-brand-400 hover:text-brand-600 dark:hover:text-brand-300 hover:border-brand-300 dark:hover:border-brand-400 hover:bg-brand-50 dark:hover:bg-brand-800',
        'button' => 'px-3 py-2 rounded-lg bg-gray-100 dark:bg-brand-900 text-gray-600 dark:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-800 border border-gray-200 dark:border-brand-500 text-sm font-medium',
        'switch' => 'w-14 h-8 rounded-full bg-gray-200 dark:bg-brand-600 relative transition-colors duration-300',
    ];
@endphp

<button
    data-dark-mode-toggle
    type="button"
    aria-pressed="false"
    aria-label="Switch to dark mode"
    class="{{ $baseClasses }} {{ $sizeClasses[$size] }} {{ $variantClasses[$variant] }}"
>
    @if($variant === 'switch')
        <span class="absolute left-1 top-1 w-6 h-6 rounded-full bg-white shadow-md transition-transform duration-300 dark:translate-x-6"></span>
    @else
        <span class="dark-mode-icons relative flex items-center justify-center">
            <i class="fas fa-moon {{ $iconSizeClasses[$size] }} dark-mode-icon-moon transition-all duration-300" aria-hidden="true"></i>
            <i class="fas fa-sun {{ $iconSizeClasses[$size] }} dark-mode-icon-sun absolute opacity-0 scale-75 transition-all duration-300" aria-hidden="true"></i>
        </span>
        @if($showLabel)
            <span class="ml-2 text-sm font-medium dark-mode-label">Dark Mode</span>
        @endif
    @endif
</button>