@props([
    'text' => '',          // the help text shown inside the popup (required)
    'title' => null,       // optional bold heading inside the popup
    'placement' => 'top',  // top | bottom | left | right  — where the popup appears
    'tone' => 'info',      // info (blue) | warn (amber)
    'pulse' => true,       // animated ring around the icon
])

{{--
    <x-help-tip> — a small circular "!" badge with an animated ring.
    Hovering the mouse over it (or focusing it with the keyboard, or tapping on
    mobile) opens a popup explaining how to use the nearby field/feature.

    Usage:
        <x-help-tip text="Only Published events appear on the public site." />
        <x-help-tip title="Feature" text="Shows this event on the home page." placement="right" tone="warn" :pulse="false" />

    Accessible: it is a real <button> with an aria-label; the popup has role="tooltip";
    it opens on hover AND keyboard focus, and closes on mouse-leave, blur, Esc, or outside click.
--}}

@php
    $toneRing = $tone === 'warn' ? 'bg-amber-400' : 'bg-blue-400';
    $toneBadge = $tone === 'warn'
        ? 'bg-amber-500 text-white ring-amber-200 focus:ring-amber-400'
        : 'bg-blue-600 text-white ring-blue-200 focus:ring-blue-400';

    $panelPos = [
        'top'    => 'bottom-full left-1/2 -translate-x-1/2 mb-2',
        'bottom' => 'top-full left-1/2 -translate-x-1/2 mt-2',
        'left'   => 'right-full top-1/2 -translate-y-1/2 mr-2',
        'right'  => 'left-full top-1/2 -translate-y-1/2 ml-2',
    ][$placement] ?? 'bottom-full left-1/2 -translate-x-1/2 mb-2';

    $ariaLabel = 'Help: ' . \Illuminate\Support\Str::limit(strip_tags($title ? $title . ' — ' . $text : $text), 80);
@endphp

<span x-data="{ open: false }" {{ $attributes->merge(['class' => 'relative inline-flex align-middle']) }}>
    <button type="button"
            @mouseenter="open = true"
            @mouseleave="open = false"
            @focus="open = true"
            @blur="open = false"
            @click.prevent.stop="open = !open"
            @click.outside="open = false"
            @keydown.escape.window="open = false"
            :aria-expanded="open ? 'true' : 'false'"
            aria-label="{{ $ariaLabel }}"
            class="relative inline-flex h-4 w-4 items-center justify-center rounded-full text-[10px] font-bold leading-none ring-1 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $toneBadge }}">
        @if($pulse)
            <span aria-hidden="true"
                  class="absolute inline-flex h-full w-full rounded-full {{ $toneRing }} opacity-60 motion-safe:animate-ping"></span>
        @endif
        <span class="relative">!</span>
    </button>

    <span x-show="open"
          x-cloak
          x-transition.opacity.duration.150ms
          role="tooltip"
          class="absolute z-50 w-56 max-w-xs rounded-lg bg-slate-900 px-3 py-2 text-left text-xs font-normal normal-case leading-relaxed text-slate-100 shadow-xl ring-1 ring-black/5 {{ $panelPos }}">
        @if($title)
            <span class="mb-0.5 block font-semibold text-white">{{ $title }}</span>
        @endif
        <span class="block">{{ $text }}</span>
    </span>
</span>
