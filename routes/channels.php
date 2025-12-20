<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Chat conversation channels
Broadcast::channel('private-conversation.{conversationId}', function ($user, $conversationId) {
    // Check if user is participant in this conversation
    $conversation = \App\Models\Chat\Conversation::find($conversationId);
    if (!$conversation) {
        return false;
    }
    
    // Check if user is a participant
    return $conversation->participants()->where('user_id', $user->id)->exists();
});

// Global chat channel for notifications
Broadcast::channel('chat', function ($user) {
    return ['id' => $user->id, 'name' => $user->full_name];
});