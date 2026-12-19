@extends('super-admin.layouts.app')

@section('title', 'Site Status')
@section('page-title', 'Site Status &amp; Maintenance')

@section('content')

@php
    $on = ($settings['maintenance_mode_enabled'] ?? '0') === '1';
    $title   = $settings['maintenance_title']   ?? "We'll Be Right Back";
    $message = $settings['maintenance_message'] ?? '';
@endphp

<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-display font-bold text-slate-800">Site Status &amp; Maintenance</h2>
        <p class="text-slate-500 text-sm mt-1">Take the public website offline for a branded "Under Construction" page. Admins &amp; Super Admins always stay logged in.</p>
    </div>
    <a href="{{ route('home') }}?maintenance_preview=1" target="_blank" rel="noopener"
       class="hidden sm:inline-flex items-center px-4 py-2.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 text-sm font-medium border border-slate-200 transition">
        <i class="fas fa-eye mr-2"></i> Preview Page
    </a>
</div>

{{-- Tabs --}}
<div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200">
    <a href="{{ route('super-admin.settings.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700 border-b-2 border-transparent -mb-px">
        <i class="fas fa-envelope mr-1.5"></i> Email / SMTP
    </a>
    <a href="{{ route('super-admin.seo.index') }}"
       class="px-4 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700 border-b-2 border-transparent -mb-px">
        <i class="fas fa-magnifying-glass-chart mr-1.5"></i> SEO &amp; Discoverability
    </a>
    <a href="{{ route('super-admin.site-status.index') }}"
       class="px-4 py-2.5 text-sm font-semibold {{ $on ? 'text-red-600' : 'text-slate-800' }} border-b-2 {{ $on ? 'border-red-500' : 'border-slate-800' }} -mb-px">
        <i class="fas fa-tools mr-1.5"></i> Site Status
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- LEFT — Maintenance form --}}
    <div class="lg:col-span-2 space-y-6" x-data="{ on: {{ $on ? 'true' : 'false' }} }">
        <form method="POST" action="{{ route('super-admin.site-status.update') }}">
            @csrf
            @method('PUT')

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            {{-- Live status banner --}}
            <div class="rounded-xl p-5 border mb-6 flex items-center gap-4 transition-colors"
                 :class="on ? 'bg-red-50 border-red-200' : 'bg-emerald-50 border-emerald-200'">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0"
                     :class="on ? 'bg-red-100' : 'bg-emerald-100'">
                    <i class="fas text-xl" :class="on ? 'fa-tools text-red-600' : 'fa-circle-check text-emerald-600'"></i>
                </div>
                <div class="flex-1">
                    <p class="font-display font-bold text-sm"
                       :class="on ? 'text-red-800' : 'text-emerald-800'"
                       x-text="on ? 'Maintenance Mode is ON' : 'Website is LIVE'"></p>
                    <p class="text-xs mt-0.5"
                       :class="on ? 'text-red-600' : 'text-emerald-700'"
                       x-text="on ? 'Public visitors see the Under Construction page right now.' : 'The public website is online and accessible to everyone.'"></p>
                </div>
            </div>

            {{-- The toggle --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                    <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                        <i class="fas fa-power-off text-red-600 text-sm"></i>
                    </div>
                    <h3 class="font-display font-bold text-slate-800">Maintenance Mode</h3>
                </div>

                <div class="flex items-center justify-between">
                    <div class="pr-4">
                        <p class="text-sm font-semibold text-slate-700">Take the public site offline</p>
                        <p class="text-xs text-slate-500 mt-1">When ON, every public page returns a branded "Under Construction" page (HTTP 503). Admins and Super Admins are never affected.</p>
                    </div>
                    <input type="hidden" name="maintenance_mode_enabled" :value="on ? 1 : 0">
                    <button type="button" @click="on = !on" role="switch" :aria-checked="on.toString()"
                            class="relative inline-flex h-7 w-12 flex-shrink-0 items-center rounded-full transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                            :class="on ? 'bg-red-600' : 'bg-slate-300'">
                        <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform duration-200"
                              :class="on ? 'translate-x-6' : 'translate-x-1'"></span>
                    </button>
                </div>
            </div>

            {{-- Page content editors --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                    <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                        <i class="fas fa-pen-to-square text-red-600 text-sm"></i>
                    </div>
                    <h3 class="font-display font-bold text-slate-800">Maintenance Page Content</h3>
                </div>

                <div class="space-y-5">
                    <div>
                        <label for="maintenance_title" class="block text-sm font-medium text-slate-700 mb-1.5">Headline</label>
                        <input type="text" id="maintenance_title" name="maintenance_title"
                               value="{{ old('maintenance_title', $title) }}" maxlength="120"
                               placeholder="We'll Be Right Back"
                               class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition">
                    </div>
                    <div>
                        <label for="maintenance_message" class="block text-sm font-medium text-slate-700 mb-1.5">Message to visitors</label>
                        <textarea id="maintenance_message" name="maintenance_message" rows="4" maxlength="1000"
                                  placeholder="Tell visitors why the site is down and when it'll be back."
                                  class="w-full px-3 py-2.5 border border-slate-200 rounded-lg text-sm text-slate-700 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition resize-y">{{ old('maintenance_message', $message) }}</textarea>
                        <p class="mt-1.5 text-xs text-slate-400">Shown under the headline on the Under Construction page. Leave the toggle OFF to keep these as saved defaults without taking the site down.</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-red-600/20 hover:shadow-red-600/30 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    <i class="fas fa-save mr-2"></i> Save Site Status
                </button>
            </div>
        </form>
    </div>

    {{-- RIGHT — Info & safety --}}
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-4 pb-4 border-b border-slate-100">
                <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-circle-info text-slate-500 text-sm"></i>
                </div>
                <h3 class="font-display font-bold text-slate-800">How It Works</h3>
            </div>
            <ul class="space-y-3 text-xs text-slate-600">
                <li class="flex gap-2"><i class="fas fa-check text-emerald-500 mt-0.5"></i><span><b>Public visitors</b> see the branded Under Construction page (503) on every route.</span></li>
                <li class="flex gap-2"><i class="fas fa-check text-emerald-500 mt-0.5"></i><span><b>Admins &amp; Super Admins</b> keep full access to the panels and can preview the live site.</span></li>
                <li class="flex gap-2"><i class="fas fa-check text-emerald-500 mt-0.5"></i><span><b>SEO-safe</b> — returns HTTP 503 so Google knows it's temporary (no ranking penalty).</span></li>
                <li class="flex gap-2"><i class="fas fa-check text-emerald-500 mt-0.5"></i><span><b>Never locks you out</b> — the control panel &amp; login always stay reachable.</span></li>
            </ul>
        </div>

        <div class="rounded-xl p-5 border" style="background:#fffbeb;border-color:#fcd34d;">
            <div class="flex gap-3">
                <i class="fas fa-triangle-exclamation text-amber-500 mt-0.5"></i>
                <div>
                    <p class="text-sm font-semibold text-amber-800">Don't forget to turn it off</p>
                    <p class="text-xs text-amber-700 mt-1">A red "MAINTENANCE ON" badge stays visible in the sidebar while this is active, as a reminder.</p>
                </div>
            </div>
        </div>

        <a href="{{ route('home') }}?maintenance_preview=1" target="_blank" rel="noopener"
           class="block bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-red-300 transition group">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-eye text-red-600 text-sm"></i>
                </div>
                <h3 class="font-display font-bold text-slate-800">Preview</h3>
            </div>
            <p class="text-xs text-slate-500 mb-3">See exactly what visitors will see — opens the Under Construction page in a new tab without taking the site down.</p>
            <span class="text-sm font-semibold text-red-600 group-hover:text-red-700">Open preview <i class="fas fa-arrow-right ml-1 text-xs"></i></span>
        </a>
    </div>
</div>

@endsection
