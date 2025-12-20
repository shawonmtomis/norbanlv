<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Chat\ChatController;
use App\Http\Controllers\Chat\MessageController;

/*
|--------------------------------------------------------------------------
| Chat Web Routes
|--------------------------------------------------------------------------
|
| This file defines the web routes for the chat module. These routes are
| grouped under the "chat" prefix and require user authentication.
|
*/
Route::middleware(['auth'])
    ->prefix('chat')
    ->name('chat.')
    ->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::get('/conversations', [ChatController::class, 'list'])->name('conversations');
        // Fetch list of other users for starting new conversations. Place this BEFORE
        // any catch-all conversation routes to prevent '/users' from matching the
        // '/conversations/{conversation}' pattern.
        Route::get('/users', [ChatController::class, 'users'])->name('users');

        // Fetch list of group conversations for the authenticated user
        Route::get('/groups', [ChatController::class, 'groups'])->name('groups');

        // Conversation detail and messages routes. Restrict the conversation
        // parameter to numeric IDs to avoid conflict with '/users' or '/groups'.
        // Note: there is no separate show controller method defined; all conversation
        // data is retrieved via the messages and list APIs.  The following route
        // has been removed to prevent calls to an undefined controller method.
        Route::get('/conversations/{conversation}/messages', [MessageController::class, 'paginate'])
            ->whereNumber('conversation');
        Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])
            ->whereNumber('conversation');
        Route::patch('/messages/{message}', [MessageController::class, 'update']);
        Route::delete('/messages/{message}', [MessageController::class, 'destroy']);

        // Pinning and unpinning conversations
        Route::post('/conversations/{conversation}/pin', [ChatController::class, 'pin'])
            ->whereNumber('conversation');
        Route::post('/conversations/{conversation}/unpin', [ChatController::class, 'unpin'])
            ->whereNumber('conversation');

        // Message reactions
        Route::post('/messages/{message}/reactions', [MessageController::class, 'addReaction']);
        Route::delete('/messages/{message}/reactions/{emoji}', [MessageController::class, 'removeReaction']);
        Route::get('/messages/{message}/reactions', [MessageController::class, 'getReactions']);

        // Star/unstar messages
        Route::post('/messages/{message}/star', [MessageController::class, 'star']);
        Route::delete('/messages/{message}/star', [MessageController::class, 'unstar']);
        Route::get('/messages/{message}/stars', [MessageController::class, 'getStars']);
        // Search messages within a conversation
        Route::get('/conversations/{conversation}/messages/search', [MessageController::class, 'search'])
            ->whereNumber('conversation');

        // Duplicate '/users' and '/groups' routes removed. These are defined above to
        // avoid conflicts with conversation routes.

        // Update authenticated user's status
        Route::post('/status', [ChatController::class, 'updateStatus'])->name('status');

        // Update authenticated user's chat theme
        Route::post('/theme', [ChatController::class, 'setTheme'])->name('theme');

        // Create a direct conversation
        Route::post('/conversations/direct', [ChatController::class, 'store'])->name('conversations.direct');

        // GET route to start or show a direct conversation.  This allows users
        // to click a link and have the conversation created and opened without
        // relying solely on JavaScript.
        Route::get('/direct/{user}', [ChatController::class, 'direct'])->name('direct');
        // Create a group or public conversation
        Route::post('/conversations', [ChatController::class, 'createConversation'])->name('conversations.create');
        // Update group/public conversation (rename)
        Route::put('/conversations/{conversation}', [ChatController::class, 'updateConversation'])->name('conversations.update')
            ->whereNumber('conversation');
        // Add/remove participants
        Route::post('/conversations/{conversation}/participants', [ChatController::class, 'addParticipant'])->name('conversations.participants.add')
            ->whereNumber('conversation');
        Route::delete('/conversations/{conversation}/participants/{participant}', [ChatController::class, 'removeParticipant'])->name('conversations.participants.remove')
            ->whereNumber('conversation');
            
        // Typing indicator
        Route::post('/conversations/{conversation}/typing', [MessageController::class, 'typing'])->name('conversations.typing')
            ->whereNumber('conversation');
            
        // File upload
        Route::post('/conversations/{conversation}/upload', [MessageController::class, 'uploadFile'])->name('conversations.upload')
            ->whereNumber('conversation');
    });