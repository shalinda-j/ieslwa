@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl',
    'title' => null,
])

@php
$maxWidthClass = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
    '3xl' => 'sm:max-w-3xl',
    '4xl' => 'sm:max-w-4xl',
    'full' => 'sm:max-w-full',
][$maxWidth] ?? 'sm:max-w-2xl';

$titleId = $name . '-title';
@endphp

<div
    x-data="accessibleModal('{{ $name }}')"
    x-init="
        @if($show) isOpen = true @endif
        $watch('isOpen', value => {
            if (value) {
                document.body.classList.add('overflow-y-hidden');
                setTimeout(() => {
                    const firstFocusable = getFirstFocusable();
                    if (firstFocusable) firstFocusable.focus();
                }, 100);
            } else {
                document.body.classList.remove('overflow-y-hidden');
            }
        })
    "
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? open() : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? close() : null"
    x-on:keydown.escape.window="handleEscapeKey($event)"
    x-on:keydown.tab="handleTabKey($event)"
    x-show="isOpen"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $titleId }}"
    aria-hidden="{{ $show ? 'false' : 'true' }}"
    :aria-hidden="isOpen ? 'false' : 'true'"
    class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"
    style="display: {{ $show ? 'block' : 'none' }};"
>
    <!-- Overlay backdrop -->
    <div
        x-show="isOpen"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-500/75 modal-overlay"
        x-on:click="handleOverlayClick($event)"
        aria-hidden="true"
    ></div>

    <!-- Modal content -->
    <div
        x-show="isOpen"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidthClass }} sm:mx-auto"
        x-on:click.stop
        role="document"
    >
        @if($title)
        <h2 id="{{ $titleId }}" class="sr-only">{{ $title }}</h2>
        @endif
        {{ $slot }}
    </div>
</div>