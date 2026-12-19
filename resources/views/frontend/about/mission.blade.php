@extends('frontend.layouts.app')

@section('title', 'Mission & Vision - IESL WA')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom relative z-10">
        <div class="text-center text-white">
            <span class="text-accent-300 font-semibold text-sm uppercase tracking-wider">Our Purpose</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-bold mt-2 mb-4">
                Mission & Vision
            </h1>
            <p class="text-xl text-white/80 max-w-3xl mx-auto">
                Guiding principles that drive our commitment to engineering excellence
            </p>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="section bg-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="animate-on-scroll">
                <div class="w-20 h-20 bg-gradient-to-br from-brand-500 to-brand-700 rounded-3xl flex items-center justify-center mb-6">
                    <i class="fas fa-bullseye text-4xl text-white"></i>
                </div>
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Mission</span>
                <h2 class="section-title mt-2 mb-6">
                    Advancing Engineering<br>
                    <span class="text-gray-900">Excellence</span>
                </h2>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    Our mission is to promote and advance the science and profession of engineering, to raise the character and status of engineers, and to promote the general interests and welfare of the engineering profession and its members.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <div class="w-6 h-6 bg-brand-500 rounded-full flex items-center justify-center mt-1 mr-3 shrink-0">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                        <span class="text-gray-600">Foster professional development and continuous learning</span>
                    </li>
                    <li class="flex items-start">
                        <div class="w-6 h-6 bg-brand-500 rounded-full flex items-center justify-center mt-1 mr-3 shrink-0">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                        <span class="text-gray-600">Promote ethical practices and professional standards</span>
                    </li>
                    <li class="flex items-start">
                        <div class="w-6 h-6 bg-brand-500 rounded-full flex items-center justify-center mt-1 mr-3 shrink-0">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                        <span class="text-gray-600">Build bridges between Sri Lankan engineers and Australian industry</span>
                    </li>
                    <li class="flex items-start">
                        <div class="w-6 h-6 bg-brand-500 rounded-full flex items-center justify-center mt-1 mr-3 shrink-0">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                        <span class="text-gray-600">Support career growth and professional networking</span>
                    </li>
                </ul>
            </div>
            <div class="card-luxury p-8 animate-on-scroll">
                <blockquote class="text-2xl font-display font-medium text-gray-700 leading-relaxed mb-6">
                    "Engineering is the art of directing the great sources of power in nature for the use and convenience of people."
                </blockquote>
                <p class="text-gray-500 font-medium">— Thomas Tredgold</p>
            </div>
        </div>
    </div>
</section>

<!-- Vision Section -->
<section class="section bg-gradient-to-br from-gray-50 to-white">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1 card-luxury p-8 animate-on-scroll">
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center p-6 bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="w-14 h-14 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-md">
                            <i class="fas fa-globe text-xl text-white"></i>
                        </div>
                        <p class="text-sm font-semibold text-gray-800">Global Recognition</p>
                    </div>
                    <div class="text-center p-6 bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="w-14 h-14 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-md">
                            <i class="fas fa-rocket text-xl text-white"></i>
                        </div>
                        <p class="text-sm font-semibold text-gray-800">Innovation Leader</p>
                    </div>
                    <div class="text-center p-6 bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="w-14 h-14 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-md">
                            <i class="fas fa-users text-xl text-white"></i>
                        </div>
                        <p class="text-sm font-semibold text-gray-800">Strong Community</p>
                    </div>
                    <div class="text-center p-6 bg-white rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="w-14 h-14 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-md">
                            <i class="fas fa-chart-line text-xl text-white"></i>
                        </div>
                        <p class="text-sm font-semibold text-gray-800">Continuous Growth</p>
                    </div>
                </div>
            </div>
            <div class="order-1 lg:order-2 animate-on-scroll">
                <div class="w-20 h-20 bg-gradient-to-br from-luxury-emerald to-luxury-teal rounded-3xl flex items-center justify-center mb-6">
                    <i class="fas fa-eye text-4xl text-white"></i>
                </div>
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Our Vision</span>
                <h2 class="section-title mt-2 mb-6">
                    Shaping the Future<br>
                    <span class="text-gray-900">of Engineering</span>
                </h2>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    We envision IESL WA as the leading professional body representing Sri Lankan engineers in Western Australia, recognized for our contribution to the engineering profession and Australian society.
                </p>
                <p class="text-gray-600 text-lg leading-relaxed">
                    Our vision encompasses creating a vibrant community where engineers can thrive, innovate, and make meaningful contributions to sustainable development and technological advancement.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Strategic Goals -->
<section class="section bg-white">
    <div class="container-custom">
        <div class="text-center mb-12 animate-on-scroll">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Looking Ahead</span>
            <h2 class="section-title mt-2 mb-4">{{ $page->title ?? 'Strategic Goals' }}</h2>
            <p class="section-subtitle max-w-2xl mx-auto">
                Our roadmap to achieving engineering excellence in Western Australia
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Goal 1 -->
            <div class="text-center animate-on-scroll card-luxury p-8 hover-lift">
                <div class="w-16 h-16 bg-gradient-to-br from-brand-500 to-brand-700 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <span class="text-2xl font-bold text-white">1</span>
                </div>
                <h3 class="font-display font-bold text-xl mb-3 text-gray-900">Expand Membership</h3>
                <p class="text-gray-600">
                    Grow our community to include more diverse engineering disciplines and experience levels
                </p>
            </div>

            <!-- Goal 2 -->
            <div class="text-center animate-on-scroll card-luxury p-8 hover-lift">
                <div class="w-16 h-16 bg-gradient-to-br from-brand-500 to-brand-700 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <span class="text-2xl font-bold text-white">2</span>
                </div>
                <h3 class="font-display font-bold text-xl mb-3 text-gray-900">Enhance Programs</h3>
                <p class="text-gray-600">
                    Develop more comprehensive professional development and networking opportunities
                </p>
            </div>

            <!-- Goal 3 -->
            <div class="text-center animate-on-scroll card-luxury p-8 hover-lift">
                <div class="w-16 h-16 bg-gradient-to-br from-brand-500 to-brand-700 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <span class="text-2xl font-bold text-white">3</span>
                </div>
                <h3 class="font-display font-bold text-xl mb-3 text-gray-900">Build Partnerships</h3>
                <p class="text-gray-600">
                    Establish stronger ties with industry, academia, and government organizations
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-gradient-royal relative overflow-hidden">
    <div class="absolute inset-0 bg-pattern-grid opacity-10"></div>
    <div class="container-custom text-center relative z-10">
        <div class="max-w-3xl mx-auto animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-display font-bold text-white mb-6">
                Be Part of Our Vision
            </h2>
            <p class="text-xl text-white/90 mb-8">
                Join us in shaping the future of engineering in Western Australia
            </p>
            <a href="{{ route('membership.apply') }}" class="btn btn-secondary text-lg px-8 py-4">
                <i class="fas fa-user-plus mr-2"></i>
                Join IESL WA
            </a>
        </div>
    </div>
</section>
@endsection

