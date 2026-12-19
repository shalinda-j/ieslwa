@extends('frontend.layouts.app')

@section('title', $announcement->title . ' - IESL WA Announcement')

@section('content')
<section class="bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 py-12 md:py-16">
    <div class="container-custom">
        <a href="{{ route('home') }}" class="text-white/70 hover:text-white text-sm inline-flex items-center mb-4">
            <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i> Back to Home
        </a>
        <div class="flex flex-wrap items-center gap-3 mb-3">
            <span class="badge
                @if($announcement->announcement_type === 'urgent') badge-danger
                @elseif($announcement->announcement_type === 'event') badge-purple
                @else badge-primary @endif">
                {{ ucfirst($announcement->announcement_type) }}
            </span>
            @if($announcement->priority === 'high')
            <span class="inline-flex items-center gap-1 text-xs font-semibold text-white bg-red-600/80 px-2 py-1 rounded-full">
                <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span> Urgent
            </span>
            @endif
        </div>
        <h1 class="text-3xl md:text-4xl font-display font-black text-white leading-tight">{{ $announcement->title }}</h1>
        <p class="text-white/70 text-sm mt-3">
            <i class="far fa-clock mr-1.5" aria-hidden="true"></i>
            Published {{ $announcement->created_at->format('d M Y') }}
            @if($announcement->end_date)
            &middot; Valid until {{ $announcement->end_date->format('d M Y') }}
            @endif
        </p>
    </div>
</section>

<section class="py-12 md:py-16 bg-white">
    <div class="container-custom max-w-3xl">
        <article class="prose prose-slate max-w-none">
            {!! \App\Support\RichTextSanitizer::clean($announcement->content) !!}
        </article>

        <div class="mt-10 pt-6 border-t border-gray-100 flex flex-wrap gap-3">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white px-6 py-3 rounded-xl font-semibold text-sm shadow-lg shadow-brand-600/20 transition-all hover:-translate-y-0.5">
                <i class="fas fa-home" aria-hidden="true"></i> Back to Home
            </a>
            <a href="{{ route('contact') }}"
               class="inline-flex items-center gap-2 border-2 border-brand-200 text-brand-700 hover:border-brand-500 hover:bg-brand-50 px-6 py-3 rounded-xl font-semibold text-sm transition-all">
                <i class="fas fa-envelope" aria-hidden="true"></i> Contact Us
            </a>
        </div>
    </div>
</section>
@endsection
