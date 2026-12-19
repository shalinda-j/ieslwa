@extends('admin.layouts.app')

@section('title', 'Message Details')
@section('page-title', 'Message Details')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <a href="{{ route('admin.contact.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-brand-600 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 w-fit">
        <i class="fas fa-arrow-left mr-2"></i> Back to List
    </a>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-start">
        <i class="fas fa-check-circle text-emerald-500 mt-0.5 mr-3"></i>
        <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start">
        <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-3"></i>
        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
    </div>
@endif

@push('scripts')
@if(session('focus_reply'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const replySection = document.querySelector('textarea[name="reply_message"]');
        if (replySection) {
            replySection.scrollIntoView({ behavior: 'smooth', block: 'center' });
            replySection.focus();
        }
    });
</script>
@endif
@endpush

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Message Content Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h2 class="text-lg font-display font-bold text-slate-800 flex items-center">
                    <i class="fas fa-envelope-open-text text-brand-500 mr-2"></i> Message Content
                </h2>
                <div>
                    @php
                        $statusClasses = [
                            'new' => 'bg-emerald-100 text-emerald-800',
                            'read' => 'bg-blue-100 text-blue-800',
                            'replied' => 'bg-purple-100 text-purple-800',
                        ];
                        $statusClass = $statusClasses[$submission->status] ?? 'bg-slate-100 text-slate-800';
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                        {{ ucfirst($submission->status) }}
                    </span>
                    @if(isset($submission->inquiry_type))
                     <span class="ml-2 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800">
                        {{ $submission->inquiry_type }}
                     </span>
                    @endif
                </div>
            </div>
            <div class="p-6 space-y-6">
                <!-- Data Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Subject</p>
                        <p class="text-base text-slate-800 font-medium">{{ $submission->subject }}</p>
                    </div>
                    <div>
                         <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">Date Received</p>
                         <p class="text-base text-slate-800 font-medium">{{ $submission->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-1">From</p>
                        <div class="flex items-center gap-2">
                            <span class="text-base text-slate-800 font-medium">{{ $submission->name }}</span>
                            <span class="text-slate-400">&bull;</span>
                            <a href="mailto:{{ $submission->email }}" class="text-brand-600 hover:text-brand-700 transition-colors font-medium">
                                {{ $submission->email }}
                            </a>
                        </div>
                        @if($submission->phone)
                            <div class="mt-2 flex items-center text-slate-600">
                                <i class="fas fa-phone text-slate-400 mr-2"></i>
                                <a href="tel:{{ $submission->phone }}" class="hover:text-brand-600 transition-colors">{{ $submission->phone }}</a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100">
                    <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">Message Body</p>
                    <div class="bg-slate-50 p-5 rounded-xl text-slate-700 whitespace-pre-line leading-relaxed border border-slate-100">
                        {{ $submission->message }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Reply Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <h2 class="text-lg font-display font-bold text-slate-800 flex items-center">
                    <i class="fas fa-reply text-emerald-500 mr-2"></i> Reply to Message
                </h2>
            </div>
            <div class="p-6">
                @if($submission->status === 'replied')
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                        <p class="text-sm font-medium text-blue-800">
                            This message has already been replied to on <span class="font-bold">{{ $submission->replied_at ? $submission->replied_at->format('M d, Y h:i A') : 'N/A' }}</span>.
                        </p>
                    </div>
                @endif

                <form action="{{ route('admin.contact.submissions.reply', $submission->id) }}" method="POST" class="space-y-4" x-data="{ loading: false }" @submit="loading = true">
                    @csrf
                    <div>
                        <label for="reply_message" class="block text-sm font-semibold text-slate-700 mb-2">Reply Message Content</label>
                        <div x-data="characterCounter(2000)">
                            <textarea name="reply_message" id="reply_message" rows="8" maxlength="2000" class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring focus:ring-brand-500/20 shadow-sm text-sm p-4 font-mono leading-relaxed" required>
Dear {{ $submission->name }},

Thank you for contacting {{ \App\Models\Setting::where('key', 'site_name')->value('value') ?? 'IESL WA' }}. Regarding your message:

...

Best regards,
The {{ \App\Models\Setting::where('key', 'site_name')->value('value') ?? 'IESL WA' }} Team
                            </textarea>
                            <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                                0/2000
                            </span>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-brand-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-700 focus:bg-brand-700 active:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm hover:shadow disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                            <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                            <i class="fas fa-paper-plane mr-2" x-show="!loading"></i>
                            <span x-show="!loading">Send Email Reply</span>
                            <span x-show="loading" style="display: none;">Sending...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Actions -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden sticky top-6">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                <h2 class="text-lg font-display font-bold text-slate-800 flex items-center">
                    <i class="fas fa-cog text-slate-500 mr-2"></i> Actions
                </h2>
            </div>
            <div class="p-6 space-y-4">

                <form action="{{ route('admin.contact.submissions.delete', $submission->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this message? This action is irreversible.');" x-data="{ deleteLoading: false }" @submit="deleteLoading = true">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-3 bg-white border border-red-200 rounded-xl font-semibold text-sm text-red-600 hover:bg-red-50 hover:border-red-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="deleteLoading">
                        <i class="fas fa-spinner fa-spin mr-2" x-show="deleteLoading" style="display: none;"></i>
                        <i class="fas fa-trash-alt mr-2" x-show="!deleteLoading"></i>
                        <span x-show="!deleteLoading">Delete Forever</span>
                        <span x-show="deleteLoading" style="display: none;">Deleting...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection