@extends('frontend.layouts.app')

@section('title', $album->name . ' - Gallery - IESL WA')

@push('styles')
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0.31/dist/fancybox.css"
      integrity="sha384-kPPlFUTv5pDfb8JmcIDGDPhxzM4ZG0aIQ5/7vANkrD1Z7GR9e3k459LTa7fDCOX/"
      crossorigin="anonymous">

<style>
    .gallery-img-error::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
    }
    .gallery-img-error::before {
        content: '\f03e';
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
            <a href="{{ route('gallery.index') }}" class="inline-flex items-center text-white/80 hover:text-white mb-4 transition">
                <i class="fas fa-arrow-left mr-2"></i> Back to Gallery
            </a>
            <h1 class="text-4xl md:text-5xl font-display font-bold mt-2 mb-4">{{ $album->name }}</h1>
            @if($album->description)
            <p class="text-xl text-white/80 max-w-3xl mx-auto">{{ $album->description }}</p>
            @endif
            <p class="text-white/60 mt-4">{{ $images->total() }} photos • {{ $album->created_at->format('F Y') }}</p>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        @if($images->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($images as $index => $image)
            @php
                $url = $image->getImageUrl();
                $caption = $image->title ?: ($image->description ?: 'IESL WA gallery image');
            @endphp
            <a href="{{ $url }}"
                data-fancybox="album"
                data-caption="{{ $caption }}"
                class="block relative overflow-hidden rounded-xl group aspect-square shadow-md hover:shadow-xl transition-shadow bg-gradient-to-br from-gray-100 to-gray-200">
                <img src="{{ $url }}"
                    alt="{{ $caption }}"
                    width="500"
                    height="500"
                    loading="{{ $index < 8 ? 'eager' : 'lazy' }}"
                    decoding="async"
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                    onerror="this.parentElement.classList.add('gallery-img-error'); this.style.display='none';">
                <div class="absolute inset-0 bg-brand-900/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <i class="fas fa-expand text-white text-2xl" aria-hidden="true"></i>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $images->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
            <h3 class="font-display font-bold text-2xl text-gray-700">No Images Yet</h3>
            <p class="text-gray-500">This album is empty. Check back soon!</p>
            <a href="{{ route('gallery.index') }}" class="inline-flex items-center mt-6 text-brand-600 hover:text-brand-700 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i> Return to Gallery
            </a>
        </div>
        @endif
    </div>
</section>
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
