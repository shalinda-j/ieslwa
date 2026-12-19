{{--
    Centered tier label pill with a tier-coloured star icon (light/default theme).
    Expects: $tier (string key from Sponsor::TIER_META).
--}}
@php use App\Models\Sponsor; @endphp
<div class="flex justify-center">
    <span class="inline-flex items-center gap-2.5 px-5 py-2 rounded-full bg-white/80 backdrop-blur border border-gray-200 shadow-sm text-gray-800 text-sm md:text-base font-bold uppercase tracking-[0.12em]">
        <i class="fas fa-star {{ Sponsor::tierStar($tier) }}" aria-hidden="true"></i>
        {{ Sponsor::tierLabel($tier) }}
    </span>
</div>
