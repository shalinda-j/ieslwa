@extends('admin.layouts.app')

@section('title', 'Chatbot')
@section('page-title', 'Chatbot')

@php
    $enabled   = (bool) \App\Models\Setting::get('chatbot_enabled', false);
    $apiKey    = (string) \App\Models\Setting::get('openai_api_key', '');
    $model     = (string) \App\Models\Setting::get('openai_model', 'gpt-3.5-turbo');
    $maxTokens = (int) \App\Models\Setting::get('openai_max_tokens', 500);
    $temp      = (float) \App\Models\Setting::get('openai_temperature', 0.7);
    $prompt    = (string) \App\Models\Setting::get('chatbot_system_prompt', 'You are a helpful assistant for the Institution of Engineers Sri Lanka — Western Australia Chapter (IESL WA). Provide accurate professional information about membership, events, CPD, and engineering services.');
    $hasKey    = $apiKey !== '';
@endphp

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @php
            $cards = [
                ['Total conversations', number_format($stats['total_conversations']), 'fa-comments',     'brand'],
                ['Today',               number_format($stats['conversations_today']), 'fa-comment-dots','emerald'],
                ['Tokens used',         number_format($stats['total_tokens_used']),   'fa-coins',       'amber'],
                ['Status',              $enabled ? 'Enabled' : 'Disabled',            $enabled ? 'fa-check-circle' : 'fa-circle-pause', $enabled ? 'emerald' : 'slate'],
            ];
        @endphp
        @foreach($cards as [$label, $value, $icon, $color])
            <div class="admin-card p-5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-{{ $color }}-100 text-{{ $color }}-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas {{ $icon }}" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500 font-semibold">{{ $label }}</p>
                        <p class="text-xl font-display font-bold text-slate-800 leading-none mt-0.5">{{ $value }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        {{-- Settings --}}
        <div class="lg:col-span-3">
            <div class="admin-card p-6">
                <h3 class="admin-card-title mb-1">Settings</h3>
                <p class="text-xs text-slate-500 mb-4">Configuration for the OpenAI-powered chatbot. The API key is stored in the settings table.</p>

                @if(!$hasKey)
                    <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl mb-4 text-sm flex items-start gap-2">
                        <i class="fas fa-exclamation-triangle mt-0.5"></i>
                        <span>
                            <strong>No API key configured.</strong> The chatbot will not respond until you paste an OpenAI key below.
                            Get one at <a href="https://platform.openai.com/api-keys" target="_blank" rel="noopener" class="underline">platform.openai.com/api-keys</a>.
                        </span>
                    </div>
                @endif

                <form action="{{ route('admin.chatbot.update-settings') }}" method="POST" class="space-y-5">
                    @csrf

                    <label class="flex items-center gap-3 cursor-pointer p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <input type="checkbox" name="enabled" value="1" {{ $enabled ? 'checked' : '' }}
                               class="w-4 h-4 text-brand-600 border-slate-300 rounded focus:ring-brand-500">
                        <span>
                            <span class="text-sm font-semibold text-slate-700">Enable chatbot</span>
                            <span class="block text-xs text-slate-500">When enabled, the chat widget will respond on the public site.</span>
                        </span>
                    </label>

                    <div class="form-group">
                        <label class="form-label" for="api_key">OpenAI API key</label>
                        <input type="password" id="api_key" name="api_key"
                               class="form-input font-mono"
                               placeholder="{{ $hasKey ? 'sk-•••••• (leave blank to keep current)' : 'sk-…' }}"
                               autocomplete="off">
                        <p class="form-hint">Stored encrypted. Leave blank to keep the existing key.</p>
                        @error('api_key') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="form-group !mb-0">
                            <label class="form-label" for="model">Model</label>
                            <select name="model" id="model" class="form-select">
                                <option value="gpt-3.5-turbo" {{ $model === 'gpt-3.5-turbo' ? 'selected' : '' }}>gpt-3.5-turbo</option>
                                <option value="gpt-4"         {{ $model === 'gpt-4' ? 'selected' : '' }}>gpt-4</option>
                                <option value="gpt-4-turbo"   {{ $model === 'gpt-4-turbo' ? 'selected' : '' }}>gpt-4-turbo</option>
                            </select>
                        </div>
                        <div class="form-group !mb-0">
                            <label class="form-label" for="max_tokens">Max tokens</label>
                            <input type="number" name="max_tokens" id="max_tokens" min="100" max="2000" step="50"
                                   value="{{ $maxTokens }}" class="form-input">
                            <p class="form-hint">100–2000</p>
                        </div>
                        <div class="form-group !mb-0">
                            <label class="form-label" for="temperature">Temperature</label>
                            <input type="number" name="temperature" id="temperature" min="0" max="1" step="0.05"
                                   value="{{ $temp }}" class="form-input">
                            <p class="form-hint">0 = deterministic, 1 = creative</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="flex items-baseline justify-between gap-2 mb-1.5">
                            <label class="form-label !mb-0" for="system_prompt">System prompt</label>
                            <button type="button"
                                    onclick="document.getElementById('system_prompt').value=this.dataset.default;this.blur();"
                                    data-default="You are a helpful assistant for the Institution of Engineers Sri Lanka — Western Australia Chapter (IESL WA). Provide accurate, professional information about membership, events, CPD, and engineering services. Keep answers concise and on-topic; if you don't know the answer, say so and suggest contacting info@ieslwa.org."
                                    class="text-xs text-brand-600 hover:text-brand-700 hover:underline">
                                <i class="fas fa-rotate-left text-[10px]" aria-hidden="true"></i> Reset to default
                            </button>
                        </div>
                        <textarea name="system_prompt"
                                  id="system_prompt"
                                  rows="8"
                                  spellcheck="true"
                                  class="form-textarea w-full text-sm leading-relaxed"
                                  style="min-height: 180px; font-family: ui-sans-serif, system-ui, sans-serif;"
                                  placeholder="Describe how the chatbot should respond — its tone, scope, and what to do when it doesn't know an answer.">{{ $prompt }}</textarea>
                        <p class="form-hint">
                            <i class="fas fa-info-circle text-brand-400 mr-1" aria-hidden="true"></i>
                            Sets the chatbot's persona and rules. The model reads this as the very first instruction, before any user message. Mention "IESL WA" specifically so the bot stays on-topic.
                        </p>
                    </div>

                    <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                        <button type="submit" class="btn-admin-primary"><i class="fas fa-save"></i> Save settings</button>
                        <a href="{{ route('admin.chatbot.history') }}" class="btn-admin-secondary"><i class="fas fa-history"></i> View history</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Recent conversations --}}
        <div class="lg:col-span-2">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3 class="admin-card-title">Recent conversations</h3>
                    <a href="{{ route('admin.chatbot.history') }}" class="text-xs text-brand-600 hover:text-brand-700">See all →</a>
                </div>
                <div class="p-2 max-h-[560px] overflow-y-auto scrollbar-thin">
                    @forelse($recentConversations as $conv)
                        <div class="p-3 rounded-lg hover:bg-slate-50 transition border-b border-slate-100 last:border-0">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-xs font-semibold text-slate-700">{{ $conv->user->name ?? 'Anonymous' }}</span>
                                <span class="text-[10px] text-slate-400">{{ optional($conv->created_at)->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-slate-600 line-clamp-2 mb-1"><i class="fas fa-quote-left text-slate-300 text-[8px] mr-1"></i>{{ Str::limit($conv->message, 100) }}</p>
                            <p class="text-xs text-slate-500 line-clamp-2"><i class="fas fa-reply text-brand-400 text-[8px] mr-1"></i>{{ Str::limit($conv->response, 100) }}</p>
                        </div>
                    @empty
                        <div class="empty-state py-8">
                            <div class="empty-state-icon"><i class="fas fa-comments text-2xl text-slate-300"></i></div>
                            <p class="empty-state-desc">No conversations yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
