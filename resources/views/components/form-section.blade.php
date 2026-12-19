@php
    $title = $title ?? '';
    $description = $description ?? null;
    $icon = $icon ?? null;
@endphp

<div class="mb-8">
    @if($title)
        <div class="flex items-center mb-4 pb-3 border-b border-gray-100">
            @if($icon)
                <div class="w-8 h-8 bg-brand-50 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas {{ $icon }} text-brand-600 text-sm" aria-hidden="true"></i>
                </div>
            @endif
            <div>
                <h3 class="font-display font-semibold text-lg text-gray-900">
                    {{ $title }}
                </h3>
                @if($description)
                    <p class="text-sm text-gray-500 mt-0.5">
                        {{ $description }}
                    </p>
                @endif
            </div>
        </div>
    @endif

    <div class="grid gap-5 {{ $columns ?? 'grid-cols-1 md:grid-cols-2' }}">
        {{ $slot }}
    </div>
</div>