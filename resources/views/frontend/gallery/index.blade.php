@extends('frontend.layouts.app')

@section('title', 'Photo Gallery - IESL WA')

@push('styles')
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0.31/dist/fancybox.css"
      integrity="sha384-kPPlFUTv5pDfb8JmcIDGDPhxzM4ZG0aIQ5/7vANkrD1Z7GR9e3k459LTa7fDCOX/"
      crossorigin="anonymous">

<style>
    /* If an image URL 404s, hide the broken icon and show a soft placeholder. */
    .gallery-img-error::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
    }
    .gallery-img-error::before {
        content: '\f03e'; /* fa-image */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #cbd5e1;
        z-index: 1;
    }
</style>
@endpush

@section('content')
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-display font-bold mt-2 mb-4">Photo Gallery</h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">Moments captured from our events and activities</p>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        <h2 class="section-title text-center mb-12">Recent Photos</h2>

        @if(($recentImages ?? collect())->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($recentImages as $index => $image)
            @php
                $url = $image->getImageUrl();
                $caption = $image->title ?: ($image->description ?: 'IESL WA gallery image');
            @endphp
            <a href="{{ $url }}"
               data-fancybox="gallery"
               data-caption="{{ $caption }}"
               class="block relative overflow-hidden rounded-xl group aspect-square bg-gradient-to-br from-gray-100 to-gray-200">
                <img src="{{ $url }}"
                     alt="{{ $caption }}"
                     width="600"
                     height="600"
                     loading="{{ $index < 4 ? 'eager' : 'lazy' }}"
                     decoding="async"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                     onerror="this.parentElement.classList.add('gallery-img-error'); this.style.display='none';">
                <div class="absolute inset-0 bg-brand-900/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <i class="fas fa-expand text-white text-2xl" aria-hidden="true"></i>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
            <h3 class="font-display font-bold text-2xl text-gray-700">No Images Yet</h3>
            <p class="text-gray-500">Check back soon for photos from our events!</p>
        </div>
        @endif
    </div>
</section>

@if(($albums ?? collect())->count() > 0)
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <h2 class="section-title text-center mb-12">Photo Albums</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($albums as $album)
            @php $coverUrl = $album->getCoverImageUrl(); @endphp
            <a href="{{ route('gallery.album', $album->id) }}" class="card hover-lift group block">
                <div class="relative overflow-hidden h-48 bg-gradient-to-br from-gray-100 to-gray-200">
                    @if($coverUrl)
                        <img src="{{ $coverUrl }}"
                             alt="{{ $album->name }}"
                             width="600"
                             height="384"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                             onerror="this.parentElement.classList.add('gallery-img-error'); this.style.display='none';">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center">
                            <i class="fas fa-images text-4xl text-white/50" aria-hidden="true"></i>
                        </div>
                    @endif
                    <div class="absolute bottom-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold shadow">
                        {{ $album->images_count ?? 0 }} photos
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-display font-bold text-xl group-hover:text-brand-600">{{ $album->name }}</h3>
                    <p class="text-gray-500 text-sm">{{ $album->created_at->format('M Y') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── VIDEO GALLERY ── --}}
@if(($videos ?? collect())->count() > 0)
<section class="section bg-white">
    <div class="container-custom">
        {{-- Section header --}}
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-red-50 text-red-600 px-4 py-1.5 rounded-full text-sm font-semibold mb-4">
                <i class="fab fa-youtube" aria-hidden="true"></i>
                Video Gallery
            </div>
            <h2 class="section-title">Videos</h2>
            <p class="text-gray-500 mt-3 max-w-2xl mx-auto">Watch recordings and highlights from our events and activities</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($videos as $video)
            <div class="group">
                {{-- Embed iframe --}}
                <div class="relative w-full rounded-2xl overflow-hidden shadow-md border border-gray-100"
                     style="padding-top: 56.25%;">{{-- 16:9 aspect ratio --}}
                    <iframe
                        src="{{ $video->getEmbedUrl() }}"
                        title="{{ e($video->title) }}"
                        class="absolute inset-0 w-full h-full"
                        frameborder="0"
                        loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
                {{-- Caption --}}
                <div class="mt-4 px-1">
                    <h3 class="font-display font-bold text-lg text-gray-900 group-hover:text-brand-600 transition-colors">
                        {{ $video->title }}
                    </h3>
                    @if($video->description)
                    <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $video->description }}</p>
                    @endif
                    <a href="https://www.youtube.com/watch?v={{ $video->youtube_id }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-red-500 hover:text-red-700 text-sm font-medium mt-2 transition-colors">
                        <i class="fab fa-youtube" aria-hidden="true"></i>
                        Watch on YouTube
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0.31/dist/fancybox.umd.js"
        integrity="sha384-mfITPNdkUxVtTV4zhg4SDrxOL/aZBoz/p9adHFmaCoLDa43yghU46m5oEkJzLsav"
        crossorigin="anonymous"
        defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Fancybox !== 'undefined') {
            Fancybox.bind('[data-fancybox]', {
                Toolbar: {
                    display: ['zoom', 'slideshow', 'fullscreen', 'download', 'close'],
                },
                Image: {
                    zoom: true,
                    fit: 'contain',
                    protected: false,
                },
            });
        }
    });
</script>
@endpush
