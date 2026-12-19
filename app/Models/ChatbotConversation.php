<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotConversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'message',
        'response',
        'model',
        'tokens_used',
    ];

    protected $casts = [
        'tokens_used' => 'integer',
    ];

    public function setSessionIdAttribute(string $value): void
    {
        if (mb_strlen($value) > 64) {
            throw new \InvalidArgumentException('Session ID may not exceed 64 characters.');
        }

        $this->attributes['session_id'] = $value;
    }

    /**
     * Get the user for this conversation
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for session
     */
    public function scopeSession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    /**
     * Scope for user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Get total tokens used in a session
     */
    public static function sessionTokens($sessionId)
    {
        return self::where('session_id', $sessionId)->sum('tokens_used');
    }

    /**
     * Get conversation history for a session
     */
    public static function getHistory($sessionId, $limit = 10)
    {
        return self::where('session_id', $sessionId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();
    }
}
