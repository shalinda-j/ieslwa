@extends('frontend.layouts.app')

@section('title', $page->meta_title ?? $page->title . ' - IESL WA')

@section('seo_description', $page->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $page->content)), 155))
@section('seo_keywords', $page->meta_keywords ?: ($page->title . ', IESL WA, engineering Western Australia'))

@section('content')
<!-- Page Header -->
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mt-2 mb-4">
                {{ $page->title }}
            </h1>
        </div>
    </div>
</section>

<!-- Page Content -->
<section class="section bg-white">
    <div class="container-custom">
        <div class="prose prose-lg max-w-4xl mx-auto">
            @if($page->featured_image)
                <img src="{{ asset('storage/' . $page->featured_image) }}" alt="{{ $page->title }}" class="w-full h-auto rounded-xl shadow-lg mb-8">
            @endif

            {!! \App\Support\RichTextSanitizer::clean($page->content) !!}
        </div>
    </div>
</section>
@endsection
