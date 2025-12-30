<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Chat\ConversationParticipant;

/*
|--------------------------------------------------------------------------
| Chat Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

//Broadcast::channel('presence-conversation.{id}', function ($user, $id) {
//    return ConversationParticipant::where('conversation_id', $id)
//        ->where('user_id', $user->id)
//        ->exists();
//});
//
//Broadcast::channel('private-conversation.{id}', function ($user, $id) {
//    return ConversationParticipant::where('conversation_id', $id)
//        ->where('user_id', $user->id)
//        ->exists();
//});
//
//// Personal user channel for private notifications such as mentions.
//Broadcast::channel('user.{id}', function ($user, $id) {
//    // Only allow the user themselves to listen on their personal channel.
//    return (int) $user->id === (int) $id;
//});
