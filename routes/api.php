<?php

use App\Http\Controllers\Api\ChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Versioned API routes for the IESL application.
| All routes are prefixed with /api/v1
|
*/

Route::prefix('v1')->name('api.v1.')->group(function () {

    // Chatbot API
    Route::post('/chat', [ChatController::class, 'sendMessage'])
        ->middleware('throttle:'.config('chatbot.per_ip_per_minute', 5).',1')
        ->name('chat.send');

    Route::get('/chat/history', [ChatController::class, 'getHistory'])
        ->middleware('throttle:30,1')
        ->name('chat.history');

    // Future API endpoints can be added here
    // Route::apiResource('events', EventApiController::class);
    // Route::apiResource('news', NewsApiController::class);
});
