@extends('admin.layouts.app')

@section('title', 'Chatbot conversation history')
@section('page-title', 'Conversation history')

@section('content')
<div class="max-w-6xl mx-auto">
    <a href="{{ route('admin.chatbot.index') }}" class="text-sm text-slate-500 hover:text-brand-600 inline-flex items-center gap-2 mb-4">
        <i class="fas fa-arrow-left"></i> Back to chatbot
    </a>

    <div class="admin-card">
        <div class="overflow-x-auto">
            @if($conversations->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-comments text-3xl text-slate-300"></i></div>
                    <h4 class="empty-state-title">No conversations</h4>
                    <p class="empty-state-desc">Once visitors start using the chatbot, their messages will appear here.</p>
                </div>
            @else
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>User</th>
                            <th>Message</th>
                            <th>Response</th>
                            <th class="text-right">Tokens</th>
                            <th>Model</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($conversations as $conv)
                            <tr class="align-top">
                                <td class="text-xs text-slate-500 whitespace-nowrap">{{ optional($conv->created_at)->format('M d, H:i') }}</td>
                                <td class="text-xs">
                                    @if($conv->user)
                                        <span class="font-semibold text-slate-700">{{ $conv->user->name }}</span><br>
                                        <span class="text-slate-400 font-mono">{{ $conv->user->email }}</span>
                                    @else
                                        <span class="text-slate-400">Anonymous</span><br>
                                        <span class="text-slate-400 font-mono text-[10px]">{{ Str::limit($conv->session_id, 12) }}</span>
                                    @endif
                                </td>
                                <td class="max-w-md">
                                    <p class="text-xs text-slate-700 whitespace-pre-wrap line-clamp-3">{{ $conv->message }}</p>
                                </td>
                                <td class="max-w-md">
                                    <p class="text-xs text-slate-600 whitespace-pre-wrap line-clamp-3">{{ $conv->response }}</p>
                                </td>
                                <td class="text-right text-xs text-slate-500 whitespace-nowrap">{{ number_format($conv->tokens_used ?? 0) }}</td>
                                <td class="text-xs text-slate-500 font-mono whitespace-nowrap">{{ $conv->model }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        @if($conversations->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $conversations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
