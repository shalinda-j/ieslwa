<?php

namespace App\Services;

use App\Models\ChatbotConversation;
use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use OpenAI\Laravel\Facades\OpenAI;

class ChatbotService
{
    protected $model;

    protected $maxTokens;

    protected $temperature;

    protected $systemPrompt;

    public function __construct()
    {
        $this->model = Setting::get('openai_model') ?: config('services.openai.model', 'gpt-3.5-turbo');
        $this->maxTokens = (int) (Setting::get('openai_max_tokens') ?: config('services.openai.max_tokens', 500));
        $this->temperature = (float) (Setting::get('openai_temperature') ?? config('services.openai.temperature', 0.7));
        $this->systemPrompt = Setting::get('chatbot_system_prompt')
            ?: 'You are a helpful assistant for the Institution of Engineers Sri Lanka — Western Australia Chapter (IESL WA). Provide accurate professional information about membership, events, CPD, and engineering services.';

        $storedKey = Setting::get('openai_api_key');
        if ($storedKey) {
            try {
                $decrypted = decrypt((string) $storedKey);
            } catch (\Throwable) {
                try {
                    $decrypted = Crypt::decryptString((string) $storedKey);
                } catch (\Throwable) {
                    $decrypted = (string) $storedKey;
                }
            }

            config(['openai.api_key' => $decrypted]);
        }
    }

    /**
     * Send message to chatbot and get response
     */
    public function chat($message, $sessionId, $userId = null)
    {
        // Get conversation history
        $history = ChatbotConversation::getHistory($sessionId, 5);

        // Build messages array for OpenAI
        $messages = [
            [
                'role' => 'system',
                'content' => $this->systemPrompt,
            ],
        ];

        // Add conversation history
        foreach ($history as $conv) {
            $messages[] = ['role' => 'user', 'content' => $conv->message];
            $messages[] = ['role' => 'assistant', 'content' => $conv->response];
        }

        // Add current message
        $messages[] = ['role' => 'user', 'content' => $message];

        try {
            $result = OpenAI::chat()->create([
                'model' => $this->model,
                'messages' => $messages,
                'max_tokens' => $this->maxTokens,
                'temperature' => $this->temperature,
            ]);

            $response = $result->choices[0]->message->content;
            $tokensUsed = $result->usage->totalTokens;

            // Save conversation
            ChatbotConversation::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'message' => $message,
                'response' => $response,
                'model' => $this->model,
                'tokens_used' => $tokensUsed,
            ]);

            return [
                'response' => $response,
                'tokens_used' => $tokensUsed,
                'session_id' => $sessionId,
            ];
        } catch (\Exception $e) {
            // Log detailed error for debugging, throw generic error for client
            \Illuminate\Support\Facades\Log::error('OpenAI API error: '.$e->getMessage(), [
                'model' => $this->model,
                'session_id' => $sessionId,
            ]);
            throw new \Exception('Chatbot service temporarily unavailable');
        }
    }

    /**
     * Get chatbot statistics
     */
    public function getStatistics()
    {
        return [
            'total_conversations' => ChatbotConversation::count(),
            'total_tokens_used' => ChatbotConversation::sum('tokens_used'),
            'conversations_today' => ChatbotConversation::whereDate('created_at', today())->count(),
            'recent_conversations' => ChatbotConversation::with('user')->latest()->limit(20)->get(),
        ];
    }

    /**
     * Clear old conversations (older than 30 days)
     */
    public function clearOldConversations()
    {
        return ChatbotConversation::where('created_at', '<', now()->subDays(30))->delete();
    }
}
