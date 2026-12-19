@extends('frontend.layouts.app')

@section('title', $page->title ?? 'Entry Requirements')

@section('content')
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-display font-bold mb-4">{{ $page->title ?? 'Entry Requirements' }}</h1>
            <p class="text-xl text-white/80 max-w-2xl mx-auto">Qualifications and criteria for IESL WA membership</p>
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto prose prose-lg">
            @if(isset($page) && $page->content)
                {!! \App\Support\RichTextSanitizer::clean($page->content) !!}
            @else
                <p>Content coming soon...</p>
            @endif
        </div>
    </div>
</section>
@endsection
