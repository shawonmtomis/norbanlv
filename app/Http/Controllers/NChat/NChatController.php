<?php

namespace App\Http\Controllers\NChat;

use App\Events\BroadcastNotification;
use App\Events\NChatBroadcaster;
use App\Events\NChatNotification;
use App\Events\NChatReaction;
use App\Events\NewChatActivated;
use App\Http\Controllers\Controller;
use App\Models\Chat\Chat;
use App\Models\Chat\ChatContactPined;
use App\Models\Chat\ChatMessage;
use App\Models\Chat\ChatMessageAttachment;
use App\Models\Chat\ChatMessagePined;
use App\Models\Chat\ChatMessageReaction;
use App\Models\Chat\ChatMessageRead;
use App\Models\Chat\ChatUser;
use App\Models\User;
use App\Services\Chat\ChatService;
use Carbon\Carbon;
use http\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class NChatController extends Controller
{
    public function index(Request $request, ChatService $chatService)
    {
        $data['chats'] = $chatService->chatList();
        $data['isChatPage'] = true;
        return view('nchat.index', $data);
    }
    public function jsonChatList(Request $request, ChatService $chatService)
    {
        $chats = $chatService->chatList();

        $countUnread = $chats->map(function ($chat) {
            return $chat->unreadMessages->count();
        });
        $countUnread = $countUnread->sum();


        $viewContent = view('nchat.popup.nchat-popup-init-frame', ['chats' => $chats])->render();
        return response()->json([
            'status' => 'success',
            'viewContent' => $viewContent,
            'totalUnreadChatCount' => $countUnread,
        ]);
    }

    public function users(Request $request, ChatService $chatService)
    {
        $users = $chatService->userListForChat($request);

        $view = view('nchat.component.nchat-new-user-list', compact('users'))->render();
        return response()->json([
            'status' => 'success',
            'view' => $view,
            'data' => $users,
        ], 200);

    }

    //    ============ User List Already Chat Connected with this user ====================
    public function chatConnectedUsers(Request $request) {

        $items = Chat::whereHas('users', function ($q) {
            $q->where('user_id', auth()->id());
        })
            ->with(['users.user' => function ($q) {
                $q->where('id', '!=', auth()->id())
                    ->select(['id', 'last_activity_at']);
            }])
            ->get()
            ->flatMap(function ($chat) {
                return $chat->users
                    ->map(function ($chatUser) use ($chat) {
                        if (!$chatUser->user) {
                            return null;
                        }

                        return [
                            'chat_id' => $chat->id,
                            'user_id' => $chatUser->user->id,
                            'last_activity_at' => $chatUser->user->last_activity_at,
                            'is_online' => $chatUser->user->is_online,
                        ];
                    });
            })
            ->filter()
            ->values();


        return response()->json([
            'status' => 'success',
            'data' => $items,
        ]);

    }
    public function startNewChat(Request $request, ChatService $chatService) {

        $userIds = $request->user_id;
        $chatType = $request->chat_type ?? is_countable($userIds) && count($userIds) > 1 ? 'presence' : 'private';
        $chatName = $request->chat_name;
        $renderChat = $chatService->initiateChat($userIds, $request->user(), $chatType, $chatName);

        $generateChatContact = view('nchat.component.nchat-contact', ['chat' => $renderChat])->render();
        $generateChatHistory = view('nchat.component.chat-history.chat-history', ['openedChat' => $renderChat])->render();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $renderChat,
                'view' => $generateChatHistory,
                'chatContact' => $generateChatContact,
            ], 200);
        } else {
            return response()->json([
                'message' => 'Select minimum 1 user for start chatting'
            ], 422);
        }
    }

    public function updateChatName(Request $request)
    {
        $request->validate([
            'chat_name' => 'required',
        ]);
        $chat = Chat::find($request->chat_id);
        if (!$chat) {
            abort(404, 'Chat not found');
        }
        $chat->chat_name = $request->chat_name;
        $chat->save();
        return response()->json([
            'status' => 'success',
            'data' => $chat,
        ]);
    }
    public function updateChatInfoImage(Request $request, ChatService $chatService, $chat_id)
    {
        $chat = Chat::find($chat_id);
        if (!$chat) {
            abort(404, 'Chat not found');
        }
        $file = $chatService->storeChatGroupImage($request, $chat);
        $chat->save();
        return response()->json([
            'status' => 'success',
            'chat_id' => $chat->id,
            'image' => asset("storage/".$file),
        ]);
    }

    public function openChat(Request $request, $chatId)
    {
        $chat = Chat::with([
            'users.user.department',
            'users.user.factoryRelation',
            'users.user.designation',
            'messages.attachments',
            'messages.replyToAttachments.user',
            'messages.reactions',
            'messages.readUsers',
            'messages.replyToMessage.user',
            'messages.forwardedFrom',
            'messages.pinedMessage',
            'unreadMessages'
        ])->where('id', $chatId)->whereHas('users', function ($user) {
            $user->where('user_id', auth()->user()->id);
        })->first();


        if (!$chat) {
            return response()->json([
                'status' => 'error',
                'message' => 'Chat could not be found'
            ], 404);
        }


        $unreadMessage = $chat->unreadMessages;
        if (is_countable($unreadMessage) && count($unreadMessage) > 0) {
            $userIds = $unreadMessage->pluck('user_id')->toArray();
            foreach ($unreadMessage as $message) {
                $read = new ChatMessageRead();
                $read->chat_message_id = $message->id;
                $read->user_id = auth()->user()->id;
                $read->read_at = Carbon::now();
                $read->save();
            }

            $notification = [
                'chat_id' => $chatId,
                'sender_id' => auth()->user()->id,
                'user_ids' => $userIds,
            ];
            broadcast(new NChatNotification($notification, 'readMessage'))->toOthers();

            $chat->load(['unreadMessages']); // load again unread message
        }


        $generateChatHistory = view('nchat.component.chat-history.chat-history', ['openedChat' => $chat])->render();
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'chat_id' => $chat->id,
                'view' => $generateChatHistory,
                'countUnread' => is_countable($chat->unreadMessages) ? count($chat->unreadMessages): 0,
            ], 200);
        } else {
            return redirect()->route('nchat.index');
        }
    }


    public function chatContact(Request $request, $chat_id)
    {
        $chat = Chat::find($chat_id);
        if (!$chat) {
            abort(404, 'Chat not found');
        }

        $chatContact = view('nchat.component.nchat-contact', ['chat' => $chat])->render();
        return response()->json([
            'status' => 'success',
            'viewContent' => $chatContact,
        ]);
    }


    public function groupInfo(Request $request, $chatId)
    {
        $chat = Chat::with(['users', 'users.user'])->where('id', $chatId)->where('is_group', true)->first();
        if (!$chat) {
            abort(404, 'Chat could not be found');
        }

        $view = view('nchat.component.nchat-group-info', ['chatGroupInfo' => $chat])->render();

        return response()->json([
            'status' => 'success',
            'view' => $view,
        ]);

    }


    protected function addUserToGroup(Request $request)
    {
        $chat = $request->chat_id ? Chat::with('users')->find($request->chat_id) : null;

        $userIds = (array) $request->input('user_id', []);

        if (!$chat) {
            abort(404, 'No chat found or something went wrong');
        }
        if (count($userIds) === 0) {
            abort(422, 'Select minimum 1 user for add to the group.');
        }
        $newUserIdsArray = array_diff(
            $userIds,
            $chat->users->pluck('user_id')->toArray()
        );
        $chatUsers = collect($newUserIdsArray)->map(fn ($id) => [
            'chat_id' => $chat->id,
            'user_id' => $id,
            'status'  => 'approved',
            'role'    => 'member',
        ])->toArray();
        ChatUser::insert($chatUsers);
        $chat->is_group = true;
        $chat->type = 'presence';
        $chat->save();

        $totalUsers = Chat::find($chat->id)->users->count();

        $users = User::whereIn('id', $newUserIdsArray)->pluck('full_name')->toArray();
        $userNames = implode(', ', $users);

        // ============ Broadcast To New Added Users ==========
        broadcast(new NewChatActivated($chat->id, $userIds, auth()->id()));

        return response()->json([
            'status' => 'success',
            'chat_id' => $chat->id,
            'totalUsers' => $totalUsers,
            'usersNameList' => $userNames
        ], 200);
    }


    public function sendMessage(Request $request, ChatService $chatService, $chatId)
    {
        $message = $chatService->storeMessage($request, $chatId);
        // ======== Reload Message ===========
        $message = ChatMessage::with(['chat', 'chat.users', 'attachments'])->find($message->id);
        $view = view('nchat.component.chat-history.message', ['message' => $message])->render();

        // ====== Chat Message Broadcast ==========
        broadcast(new NChatBroadcaster(["message" => $message, "viewContent" => $view]))->toOthers();

        // ================ Chat Notification alert Broadcast ==================
        $chatUsersId = $message->chat->users->pluck('user_id')->toArray();
        $notification = [
            'chat_id' => $message->chat_id,
            'user_ids' => $chatUsersId
        ];
        broadcast(new NChatNotification($notification))->toOthers();

        return response()->json([
            'status' => 'success',
            'chat_id' => $message->chat_id,
            'view' => $view,
            'data' => $message,
        ], 200);
    }

    public function editMessage(Request $request, $message_id)
    {
        $message = ChatMessage::with(['chat', 'chat.users', 'attachments'])->where('id', $message_id)->where('user_id', $request->user()->id)->where('created_at', '>', Carbon::now()->subMinute(10))->first();
        if (!$message) {
            abort(404, 'Message not found');
        }
        $messageView = view('nchat.component.chat-history.chat-message-edit', ['message' => $message])->render();
        return response()->json([
            'status' => 'success',
            'messageId' => $message_id,
            'viewContent' => $messageView,
        ]);
    }

    public function updateMessage(Request $request, $message_id)
    {
        $request->validate([
            'message' => 'required',
        ]);

        $message = ChatMessage::where('id', $message_id)->where('user_id', $request->user()->id)->where('created_at', '>', Carbon::now()->subMinute(10))->first();
        if (!$message) {
            abort(404, 'Message not found or something went wrong');
        }

        $message->message = $request->message;
        $message->save();

        $userIds = $message->chat->users->pluck('user_id')->toArray();
        $userIds = array_diff($userIds, [$request->user()->id]);
        $notification = [
            'chat_id' => $message->chat->id,
            'message_id' => $message->id,
            'message' => $message->message,
            'sender_id' => $request->user()->id,
            'user_ids' => $userIds,
        ];
        broadcast(new NChatNotification($notification, 'updateMessage'))->toOthers();

        return response()->json([
            'status' => 'success',
            'message_id' => $message_id,
            'message' => $message->message,
        ]);
    }

    public function deleteMessage(Request $request, $message_id)
    {
        $message = ChatMessage::where('id', $message_id)->where('user_id', $request->user()->id)->where('created_at', '>', Carbon::now()->subMinute(10))->first();
        if (!$message) {
            abort(404, 'Message not found or something went wrong');
        }

        foreach ($message->attachments as $attachment) {
            $attachment->delete();
        }


        $notification = [
            'chat_id' => $message->chat->id,
            'message_id' => $message_id,
            'user_ids' => $message->chat->users->pluck('user_id')->toArray(),
        ];

        $message->delete();

        broadcast(new NChatNotification($notification, 'deleteMessage'))->toOthers();

        return response()->json([
            'status' => 'success',
            'message_id' => $message_id,
        ]);
    }

    public function userForForwardMessage(Request $request, $messageId, ChatService $chatService)
    {
        $message = ChatMessage::where('id', $messageId)
            ->whereHas('chat', function ($chat) {
                $chat->whereHas('users', function ($chatUser) {
                    $chatUser->where('user_id', auth()->id());
                });
            })
            ->with('chat')
            ->first();
        if (!$message) {
            abort(404, 'Message not found or something went wrong');
        }

        $currentChat = $message->chat;

        $users = $chatService->userListForChat($request);
        if (!$currentChat->is_group) {
            $rejectableUserIds = $currentChat->users->pluck('user_id')->toArray();
            $users = $users->whereNotIn('id', $rejectableUserIds)->values();
        }
        $userList = view('nchat.component.nchat-new-user-list', compact('users'))->render();

        $existingChatList = $chatService->chatList();
        $existingChatList = $existingChatList->reject(fn ($chat) => $chat->id === $currentChat->id)->values();
        $chatList = view('nchat.component.message-forward-contact-list', ['chats' => $existingChatList])->render();

        return response()->json([
            'status' => 'success',
            'chatListView' => $chatList,
            'userListView' => $userList,
        ]);
    }

    public function forwardMessage(Request $request, ChatService $chatService)
    {
        $request->validate([
            'message_id' => 'required',
        ]);

        $userIds = (array) $request->input('user_id', []);
        $userIds = array_diff($userIds, [auth()->user()->id]);

        $chatIds = (array) $request->input('chat_id', []);

        $message = ChatMessage::find($request->message_id);

        if (!$message) {
            abort(404, 'Message could not be found');
        }

        if (count($userIds) === 0 && count($chatIds) === 0) {
            abort(404, 'Could not found message forwarding destination');
        }

        // ============ Create New Chat By Single User =============
        $createdNewChats = [];
        foreach ($userIds as $userId) {
            $createdNewChats[] = $chatService->initiateChat([$userId], $request->user());
        }

        // =============== Get Old Existing Chats ==================
        $oldExistingChat = Chat::whereIn('id', $chatIds)->get();

        // =============== Merge & Make Unique ==================
        $finalChats = collect($createdNewChats)
            ->merge($oldExistingChat)
            ->unique('id')        // remove duplicate chats by ID
            ->sortByDesc('created_at') // newest first (optional)
            ->values();          // reset indexes

        if (is_countable($finalChats) && count($finalChats) > 0) {


            foreach ($finalChats as $chatForMessage) {
                $newMessage = new ChatMessage();
                $newMessage->message = $message->message;
                $newMessage->chat_id = $chatForMessage->id;
                $newMessage->user_id = $request->user()->id;
                $newMessage->type = $message->type ?? 'text';
                $newMessage->forwarded_from_message_id = $message->id;
                $newMessage->forwarded_from_user_id = auth()->user()->id;
                $newMessage->save();

                if (is_countable($message->attachments) && count($message->attachments) > 0) {
                    foreach ($message->attachments as $attachment) {
                        $newAttachment = new ChatMessageAttachment();
                        $newAttachment->chat_message_id = $newMessage->id;
                        $newAttachment->file_path = $attachment->file_path;
                        $newAttachment->file_name = $attachment->file_name;
                        $newAttachment->mime_type = $attachment->mime_type;
                        $newAttachment->disk = $attachment->disk;
                        $newAttachment->save();
                    }
                }

                // ====== Chat Message Broadcast ==========
                $viewMessage = view('nchat.component.chat-history.message', ['chat' => $chatForMessage, 'message' => $message])->render();
                broadcast(new NChatBroadcaster(["message" => $newMessage, "viewContent" => $viewMessage]))->toOthers();

                // =========== Notification ================
                $chatUsersId = $chatForMessage->users->pluck('user_id')->toArray();
                $notification = [
                    'chat_id' => $chatForMessage->id,
                    'user_ids' => $chatUsersId
                ];
                broadcast(new NChatNotification($notification))->toOthers();
            }


            $chatRenderedData = $finalChats->map(function ($chat) {
                return [
                    'chat_id' => $chat->id,
                    'chatContact' => view('nchat.component.nchat-contact', [
                        'chat' => $chat
                    ])->render(),
                    'chatHistory' => view('nchat.component.chat-history.chat-history', [
                        'openedChat' => $chat
                    ])->render(),
                ];
            })->values();

            return response()->json([
                'status' => 'success',
                'renderableChats' => $chatRenderedData,
            ], 200);
        } else {
            abort(500, 'Failed to forward message');
        }
    }

    public function toggleMessageReaction(Request $request, $message_id)
    {
        $request->validate([
            'reaction' => 'required|string|max:50',
        ]);

        $message = ChatMessage::find($message_id);
        $userId = auth()->id();

        if (!$message) {
            abort(404, 'Message could not be found');
        }

        $existing = ChatMessageReaction::where([
            'chat_message_id' => $message->id,
            'user_id' => $userId,
        ])->first();

        if (!$existing) {
            $reacted = new ChatMessageReaction();
            $reacted->chat_message_id = $message->id;
            $reacted->user_id = $userId;
            $reacted->reaction = $request->reaction;
            $reacted->save();
            $reaction = [
                'chat_id' => $message->chat->id,
                'message_id' => $message->id,
                'reacted_by' => $reacted->user_id,
                'reacted_user_name' => $reacted->user->full_name,
                'reaction' => $request->reaction,
            ];
            broadcast(new NChatReaction($reaction))->toOthers();
        } else {
            if ($existing->reaction === $request->reaction) {
                $existing->delete();
                $reacted = null;
            } else {
                $existing->reaction = $request->reaction;
                $existing->save();
                $reacted = $existing;
                $reaction = [
                    'chat_id' => $message->chat->id,
                    'message_id' => $message->id,
                    'reacted_by' => $reacted->user_id,
                    'reacted_user_name' => $reacted->user->full_name,
                    'reaction' => $request->reaction,
                ];
                broadcast(new NChatReaction($reaction))->toOthers();
            }
        }

        return response()->json([
            'status' => 'success',
            'user_id' => $userId,
            'reaction' => $reacted,
        ]);

    }

    public function toggleChatPin($chatId)
    {
        $userId = auth()->id();
        $chat = Chat::find($chatId);

        if (!$chat) {
            abort(404, 'Chat could not be found');
        }
        $pined = ChatContactPined::where('chat_id', $chatId)->where('pined_by', $userId)->first();
        if ($pined) {
            $pined->delete();
            return response()->json([
                'status' => 'success',
                'chat_id' => $chatId,
                'pined' => false,
            ], 200);
        } else {

            $alreadyPinedCount = ChatContactPined::where('pined_by', $userId)->count();
            if ($alreadyPinedCount >= 3) {
                abort(422, 'You can pined maximum 3 chats');
            }

            $pined = new ChatContactPined();
            $pined->chat_id = $chatId;
            $pined->pined_by = $userId;
            $pined->pined_at = Carbon::now();
            $pined->save();

            return response()->json([
                'status' => 'success',
                'chat_id' => $chatId,
                'pined' => true,
            ], 200);
        }

    }

    public function toggleMessagePin($messageId)
    {
        $userId = auth()->id();
        $message = ChatMessage::find($messageId);

        if (!$message) {
            abort(404, 'Message could not be found');
        }
        $pined = ChatMessagePined::where('chat_message_id', $messageId)->where('pined_by', $userId)->first();
        if ($pined) {
            $pined->delete();
            return response()->json([
                'status' => 'success',
                'pined_message_id' => $messageId,
                'pined' => false,
            ], 200);
        } else {
            $pined = new ChatMessagePined();
            $pined->chat_message_id = $messageId;
            $pined->pined_by = $userId;
            $pined->pined_at = Carbon::now();
            $pined->save();
            $view = view('nchat.component.chat-history.pined-message', ['pinedMessage' => $message])->render();

            $chat = Chat::with('messages')->whereHas('messages', function ($query) {
                $query->whereHas('pinedMessage');
            })->find($message->chat_id);

            $pinedMessagesIds =  $chat?->pinedMessages->pluck('id')->toArray() ?? [];

            if (count($pinedMessagesIds) > 5) {
                ChatMessagePined::whereIn('chat_message_id', $pinedMessagesIds)->limit(count($pinedMessagesIds) - 5)->delete();
            }
            return response()->json([
                'status' => 'success',
                'viewContent' => $view,
                'pined_message_id' => $messageId,
                'pined' => true,
            ], 200);
        }

    }


    public function readChat(Request $request, $chatId)
    {
        $chat = Chat::with('unreadMessages')->find($chatId);
        if (!$chat) {
            abort(404, 'Chat could not be found');
        }

        if (is_countable($chat->unreadMessages) && count($chat->unreadMessages) > 0) {
            foreach ($chat->unreadMessages as $unreadMessage) {
                $markRead = new ChatMessageRead();
                $markRead->chat_message_id = $unreadMessage->id;
                $markRead->user_id = auth()->id();
                $markRead->save();
            }
        }

        $userIds = $chat->unreadMessages->pluck('user_id')->toArray();
        $notification = [
            'chat_id' => $chatId,
            'sender_id' => auth()->user()->id,
            'user_ids' => $userIds,
        ];
        broadcast(new NChatNotification($notification, 'readMessage'))->toOthers();

        return response()->json([
            'status' => 'success',
        ]);
    }


    public function messageReadBy(Request $request, $messageId)
    {
        $message = ChatMessage::with(['chat', 'myMessageReadsBy.user.department', 'myMessageReadsBy.user.designation'])->find($messageId);

        $viewContent = view('nchat.component.chat-history.chat-message-read-users-modal', ['message' => $message])->render();

        return response()->json([
            'status' => 'success',
            'viewContent' => $viewContent
        ]);
    }



    public function showAttachment(Request $request, $attachment_id)
    {

        $attachment = ChatMessageAttachment::find($attachment_id);
        $disk = $attachment->disk ?? 'private';
        $path = $attachment->file_path;

        abort_if(!Storage::disk($disk)->exists($path), 404);

        // Preview images
        if (str_starts_with($attachment->mime_type, 'image/')) {
            return response()->file(
                Storage::disk($disk)->path($path),
                ['Cache-Control' => 'private, max-age=86400']
            );
        }

        // Download others
        return Storage::disk($disk)->download(
            $path,
            $attachment->file_name
        );
    }

}
