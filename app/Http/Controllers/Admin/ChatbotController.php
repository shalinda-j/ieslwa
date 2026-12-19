<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotConversation;
use App\Services\ChatbotService;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    protected $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    /**
     * Display chatbot dashboard
     */
    public function index()
    {
        $stats = $this->chatbotService->getStatistics();
        $recentConversations = $stats['recent_conversations'];

        return view('admin.chatbot.index', compact('stats', 'recentConversations'));
    }

    /**
     * Update chatbot settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'boolean',
            'api_key' => 'nullable|string',
            'model' => 'required|in:gpt-3.5-turbo,gpt-4,gpt-4-turbo',
            'max_tokens' => 'required|integer|min:100|max:2000',
            'temperature' => 'required|numeric|min:0|max:1',
            'system_prompt' => 'nullable|string',
        ]);

        // Update .env file or settings table
        // For now, we'll use the Setting model
        \App\Models\Setting::set('chatbot_enabled', $request->has('enabled') ? '1' : '0', 'boolean', 'chatbot');

        if ($request->filled('api_key')) {
            \App\Models\Setting::set('openai_api_key', encrypt($validated['api_key']), 'text', 'chatbot');
        }

        \App\Models\Setting::set('openai_model', $validated['model'], 'text', 'chatbot');
        \App\Models\Setting::set('openai_max_tokens', $validated['max_tokens'], 'number', 'chatbot');
        \App\Models\Setting::set('openai_temperature', $validated['temperature'], 'number', 'chatbot');

        if ($request->filled('system_prompt')) {
            \App\Models\Setting::set('chatbot_system_prompt', $validated['system_prompt'], 'textarea', 'chatbot');
        }

        return redirect()->route('admin.chatbot.index')
            ->with('success', 'Chatbot settings updated successfully!');
    }

    /**
     * Get conversation history
     */
    public function history(Request $request)
    {
        $conversations = ChatbotConversation::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.chatbot.history', compact('conversations'));
    }
}
