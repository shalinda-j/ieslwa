<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatbotConversation;
use App\Models\Setting;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function __construct(protected ChatbotService $chatbotService) {}

    /**
     * Handle chat message.
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'session_id' => 'nullable|string|max:64',
            'session_token' => 'nullable|string|max:1024',
        ]);

        if (! filter_var(Setting::get('chatbot_enabled', false), FILTER_VALIDATE_BOOL)) {
            return response()->json([
                'success' => false,
                'message' => 'Chatbot is currently unavailable.',
            ], 503);
        }

        $userId = auth()->id();
        $sessionId = $validated['session_id'] ?? Str::uuid()->toString();

        if (isset($validated['session_id']) && ! $this->validSessionToken(
            $validated['session_token'] ?? null,
            $sessionId,
            $userId
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid session credentials.',
            ], 403);
        }

        $limitResponse = $this->admitGlobalRequest();
        if ($limitResponse !== null) {
            return $limitResponse;
        }

        $sessionToken = $validated['session_token'] ?? $this->issueSessionToken($sessionId, $userId);

        try {
            $response = $this->chatbotService->chat($validated['message'], $sessionId, $userId);
            $response['session_id'] = $sessionId;
            $response['session_token'] = $sessionToken;

            return response()->json([
                'success' => true,
                'data' => $response,
            ]);
        } catch (\Throwable) {
            // Deliberately exclude exception messages: provider errors can echo credentials.
            Log::error('Chatbot request failed.', [
                'session_id' => $sessionId,
                'user_id' => $userId,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Sorry, I encountered an error. Please try again later.',
            ], 500);
        }
    }

    /**
     * Get conversation history.
     */
    public function getHistory(Request $request)
    {
        if (! filter_var(Setting::get('chatbot_enabled', false), FILTER_VALIDATE_BOOL)) {
            return response()->json([
                'success' => false,
                'message' => 'Chatbot is currently unavailable.',
            ], 503);
        }

        $sessionId = $request->input('session_id');

        if (! $sessionId) {
            return response()->json([
                'success' => false,
                'message' => 'Session ID is required',
            ], 400);
        }

        $request->validate([
            'session_id' => 'string|max:64',
        ]);

        $sessionToken = $request->header('X-Session-Token');
        if (! is_string($sessionToken)
            || strlen($sessionToken) > 1024
            || ! $this->validSessionToken($sessionToken, $sessionId, auth()->id())) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid session credentials.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => ChatbotConversation::getHistory($sessionId),
        ]);
    }

    private function issueSessionToken(string $sessionId, ?int $userId): string
    {
        return Crypt::encryptString(json_encode([
            'version' => 2,
            'session_id' => $sessionId,
            'owner' => $userId === null ? 'guest' : 'user:'.$userId,
            'expires_at' => now()->addDay()->timestamp,
        ], JSON_THROW_ON_ERROR));
    }

    private function admitGlobalRequest(): ?JsonResponse
    {
        $key = 'chatbot:global:'.now()->format('Y-m-d');
        $maximum = (int) config('chatbot.global_daily_requests', 1000);
        $secondsUntilTomorrow = max(1, now()->diffInSeconds(now()->addDay()->startOfDay()));

        try {
            $admitted = $maximum > 0 && RateLimiter::attempt(
                $key,
                $maximum,
                static fn () => true,
                $secondsUntilTomorrow
            );
        } catch (\Throwable) {
            return response()->json([
                'success' => false,
                'message' => 'Chatbot is currently unavailable.',
            ], 503);
        }

        if (! $admitted) {
            return response()->json([
                'success' => false,
                'message' => 'Daily chatbot request limit reached.',
            ], 429);
        }

        return null;
    }

    private function validSessionToken(?string $token, string $sessionId, ?int $userId): bool
    {
        if ($token === null || $token === '') {
            return false;
        }

        try {
            $payload = json_decode(Crypt::decryptString($token), true, flags: JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            return false;
        }

        $owner = $userId === null ? 'guest' : 'user:'.$userId;

        if (! is_array($payload)) {
            return false;
        }

        return ($payload['version'] ?? null) === 2
            && is_string($payload['session_id'] ?? null)
            && hash_equals($payload['session_id'], $sessionId)
            && is_string($payload['owner'] ?? null)
            && hash_equals($payload['owner'], $owner)
            && is_int($payload['expires_at'] ?? null)
            && $payload['expires_at'] > now()->timestamp;
    }
}
