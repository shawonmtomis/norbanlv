<?php

use App\Http\Controllers\NChat\NChatController;
use Illuminate\Support\Facades\Route;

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
        Route::get('/json-chat-list', [NChatController::class, 'jsonChatList'])->name('json.chat.list');
        Route::get('/users', [NChatController::class, 'users'])->name('users');
        Route::post('/create-new-chat', [NChatController::class, 'startNewChat'])->name('start.new.chat');
        Route::get('{chat_id}/open', [NChatController::class, 'openChat'])->name('open');
        Route::get('contact/{chat_id}', [NChatController::class, 'chatContact'])->name('contact');
        Route::get('group-info/{chat_id}', [NChatController::class, 'groupInfo'])->name('group.info');
        Route::post('add-user-to-group', [NChatController::class, 'addUserToGroup'])->name('add.user.to.group');
        Route::post('update-chat-name', [NChatController::class, 'updateChatName'])->name('update.chat.name');
        Route::post('update-chat-info-image/{chat_id}', [NChatController::class, 'updateChatInfoImage'])->name('update.chat.info.image');
        Route::post('send-message/{chat_id}', [NChatController::class, 'sendMessage'])->name('send.message');
        Route::get('edit-message/{message_id}', [NChatController::class, 'editMessage'])->name('edit.message');
        Route::post('update-message/{message_id}', [NChatController::class, 'updateMessage'])->name('update.message');
        Route::get('delete-message/{message_id}', [NChatController::class, 'deleteMessage'])->name('delete.message');
        Route::get('message/attachment/{attachment_id}', [NChatController::class, 'showAttachment'])->name('attachment.show');
        Route::post('toggle-message-reaction/{message_id}', [NChatController::class, 'toggleMessageReaction'])->name('toggle.message.reaction');
        Route::get('toggle-pin/{chat_id}', [NChatController::class, 'toggleChatPin'])->name('toggle.pin');
        Route::get('toggle-message-pin/{message_id}', [NChatController::class, 'toggleMessagePin'])->name('toggle.message.pin');
        Route::get('/user-for-forward-message/{message_id}', [NChatController::class, 'userForForwardMessage'])->name('users.for.forward.message');
        Route::post('forward-message', [NChatController::class, 'forwardMessage'])->name('forward.message');
    });
    Route::get('read/{chat_id}', [NChatController::class, 'readChat'])->name('read');
    Route::get('read-by/{message_id}', [NChatController::class, 'messageReadBy'])->name('message.read.by');
    Route::get('chat-connected-users', [NChatController::class, 'chatConnectedUsers'])->name('connected.users');
});
