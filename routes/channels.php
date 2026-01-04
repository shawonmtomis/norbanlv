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

//Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//    return (int) $user->id === (int) $id;
//});
//
//// Chat conversation channels
//Broadcast::channel('private-conversation.{conversationId}', function ($user, $conversationId) {
//    // Check if user is participant in this conversation
//    $conversation = \App\Models\Chat\Conversation::find($conversationId);
//    if (!$conversation) {
//        return false;
//    }
//
//    // Check if user is a participant
//    return $conversation->participants()->where('user_id', $user->id)->exists();
//});

// Global chat channel for notifications
//Broadcast::channel('chat', function ($user) {
//    return ['id' => $user->id, 'name' => $user->full_name];
//});

Broadcast::channel('new-chat-activated.{user_id}', function ($user, $user_id) {
    return (int) $user->id === (int) $user_id;
});

Broadcast::channel('public-chat.', function ($user) {
   return auth()->check();
});

//============== Private Chat ================
Broadcast::channel('private-chat.{chat_id}', function ($user, $chat_id) {
    if (auth()->check()) {
        $chat = \App\Models\Chat\Chat::where('id', $chat_id)->where('type', 'private')
            ->with('users')
            ->first();
        $users = $chat && $chat->users ? $chat->users->pluck('user_id')->toArray() : [];
        if (is_countable($users) && count($users) > 0 && in_array(auth()->user()->id, $users)) {
            return true;
        }
        return false;
    }
    return false;
});
//============= Presence Chat ================
Broadcast::channel('presence-chat.{chat_id}', function ($user, $chat_id) {
    $chat = \App\Models\Chat\Chat::where('id', $chat_id)
        ->where('type', 'presence')
        ->whereHas('users', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->first();
    if (! $chat) {
        return false; // deny join
    }
    // allow join to presence data
    return [
        'id'   => $user->id,
        'name' => $user->name,
    ];
});

//============ Chat user For Notification ==================
Broadcast::channel('nchat-reaction.{chat_id}', function ($user, $chat_id) {
    if (auth()->check()) {
        $chat = \App\Models\Chat\Chat::where('id', $chat_id)->with('users')->first();
        $users = $chat && $chat->users ? $chat->users->pluck('user_id')->toArray() : [];
        if (is_countable($users) && count($users) > 0 && in_array(auth()->user()->id, $users)) {
            return true;
        }
        return false;
    }
    return false;
});

//============ Chat user For Notification ==================
Broadcast::channel('chat-notification-user.{user_id}', function ($user, $user_id) {
    return (int) $user->id === (int) $user_id;
});

//=========== Public Broadcasting ============
//Broadcast::channel('nchat-sent', function ($user) {
//    return auth()->check();
//});
//
//
////========= Notification Channel =================
//Broadcast::channel('broadcast-notification', function ($user) { // this
//    return auth()->check();
//});
//
//Broadcast::channel('user.{id}', function ($user, $id) {
//    return (int) $user->id === (int) $id;
//});
