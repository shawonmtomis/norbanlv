<?php

use App\Http\Controllers\NChat\HeartbeatController;
use App\Http\Controllers\NChat\NChatController;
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


Route::middleware(['auth'])->prefix('nchat')->name('nchat.')->group(function () {
    Route::middleware('updateLastActivity')->group(function () {
        Route::get('/', [NChatController::class, 'index'])->name('index');
        Route::get('/users', [NChatController::class, 'users'])->name('users');
        Route::post('/create-new-chat', [NChatController::class, 'startNewChat'])->name('start.new.chat');
        Route::get('{chat_id}/open', [NChatController::class, 'openChat'])->name('open');
        Route::get('group-info/{chat_id}', [NChatController::class, 'groupInfo'])->name('group.info');
        Route::post('add-user-to-group', [NChatController::class, 'addUserToGroup'])->name('add.user.to.group');
        Route::post('update-chat-name', [NChatController::class, 'updateChatName'])->name('update.chat.name');
        Route::post('send-message/{chat_id}', [NChatController::class, 'sendMessage'])->name('send.message');
        Route::get('message/attachment/{attachment_id}', [NChatController::class, 'showAttachment'])->name('attachment.show');
        Route::post('toggle-message-reaction/{message_id}', [NChatController::class, 'toggleMessageReaction'])->name('toggle.message.reaction');
    });
    Route::get('chat-connected-users', [NChatController::class, 'chatConnectedUsers'])->name('connected.users');
});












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
        Route::post('/conversations/{conversation}/typing', [MessageController::class, 'handleTyping'])
            ->whereNumber('conversation');
        Route::patch('/messages/{message}', [MessageController::class, 'update']);
        Route::delete('/messages/{message}', [MessageController::class, 'destroy']);


        // Message reactions
        Route::post('/messages/{message}/reactions', [MessageController::class, 'addReaction']);
        Route::delete('/messages/{message}/reactions/{emoji}', [MessageController::class, 'removeReaction']);
        Route::get('/messages/{message}/reactions', [MessageController::class, 'getReactions']);

        // Message read receipts and status
        Route::post('/messages/{message}/read', [MessageController::class, 'markRead']);
        Route::get('/messages/{message}/reads', [MessageController::class, 'getReads']);
        Route::get('/messages/{message}/status', [MessageController::class, 'getMessageStatus']);

        // Message pinning
        Route::post('/messages/{message}/pin', [MessageController::class, 'pin']);
        Route::post('/messages/{message}/unpin', [MessageController::class, 'unpin']);
        Route::get('/conversations/{conversation}/pinned', [MessageController::class, 'pinnedMessages'])
            ->whereNumber('conversation');

        // Upload an attachment to a conversation.  This endpoint accepts a file
        // and optional caption and returns the newly created message with
        // attachment details.  Without this route the front‑end cannot send
        // files to the server.
        Route::post('/conversations/{conversation}/attachments', [MessageController::class, 'uploadAttachment'])
            ->whereNumber('conversation');

        // Star/unstar messages
        Route::post('/messages/{message}/star', [MessageController::class, 'star']);
        Route::delete('/messages/{message}/star', [MessageController::class, 'unstar']);
        Route::get('/messages/{message}/stars', [MessageController::class, 'getStars']);
        // Search messages within a conversation
        Route::get('/conversations/{conversation}/messages/search', [MessageController::class, 'search'])
            ->whereNumber('conversation');

        // Chat settings page
        Route::get('/settings', [ChatController::class, 'settings'])->name('settings');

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
    });
