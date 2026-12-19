@extends('frontend.layouts.app')

@section('title', $article->title . ' - IESL WA')
@section('seo_title', $article->title)
@section('seo_description', Str::limit($article->summary ?? '', 160))
@section('seo_keywords', 'IESL WA news, ' . $article->title . ', engineering news, Sri Lankan engineers Australia')

@section('content')
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="container-custom relative z-10">
        <div class="max-w-4xl mx-auto text-center text-white">
            <span class="text-accent-300 text-sm">{{ $article->published_at ? $article->published_at->format('F d, Y') : '' }}</span>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-display font-bold mt-2 mb-4">{{ $article->title }}</h1>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                @if($article->featured_image)
                <div class="rounded-2xl overflow-hidden shadow-luxury mb-8">
                    <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-auto">
                </div>
                @endif
                <div class="prose prose-lg max-w-none">
                    {!! $article->content
                        ? \App\Support\RichTextSanitizer::clean($article->content)
                        : nl2br(e($article->summary)) !!}
                </div>

                <div class="mt-8 pt-8 border-t border-gray-200 flex items-center space-x-4">
                    <span class="text-gray-500">Share:</span>
                    <a href="https://facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="w-10 h-10 bg-blue-600 text-white rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}" target="_blank" class="w-10 h-10 bg-sky-500 text-white rounded-lg flex items-center justify-center hover:bg-sky-600 transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="https://linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank" class="w-10 h-10 bg-blue-700 text-white rounded-lg flex items-center justify-center hover:bg-blue-800 transition-colors"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div>
                <div class="card-luxury p-6 sticky top-24">
                    <h3 class="font-display font-bold text-lg mb-4">Recent News</h3>
                    <div class="space-y-4">
                        @foreach($recentNews ?? [] as $recent)
                        <a href="{{ route('news.show', $recent->slug) }}" class="block p-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <p class="text-xs text-gray-400 mb-1">{{ $recent->published_at ? $recent->published_at->format('M d, Y') : '' }}</p>
                            <h4 class="font-semibold text-gray-700 hover:text-brand-600">{{ Str::limit($recent->title, 50) }}</h4>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-8 bg-gray-50 border-t border-gray-100">
    <div class="container-custom text-center">
        <a href="{{ route('news.index') }}" class="text-brand-600 font-semibold hover:text-brand-700"><i class="fas fa-arrow-left mr-2" aria-hidden="true"></i>Back to All News</a>
    </div>
</section>

@endsection
