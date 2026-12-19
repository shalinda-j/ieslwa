@extends('frontend.layouts.app')

@section('title', 'Cancel Membership Application')
@section('noindex', true)

@section('content')
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container-custom">
        <div class="max-w-xl mx-auto bg-white border border-gray-200 rounded-2xl shadow-sm p-6 md:p-8">
            <h1 class="text-2xl md:text-3xl font-display font-bold text-gray-900 mb-4">
                Cancel Membership Application
            </h1>
            <p class="text-gray-600 leading-relaxed mb-6">
                Please confirm that you want to cancel the membership application for
                <strong>{{ $application->applicant_name }}</strong>. This action cannot be undone from this link.
            </p>

            <form method="POST" action="{{ request()->fullUrl() }}">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-red-700 px-6 py-3 font-semibold text-white hover:bg-red-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2">
                        Confirm cancellation
                    </button>
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-gray-300 px-6 py-3 font-semibold text-gray-700 hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
                        Keep application
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection