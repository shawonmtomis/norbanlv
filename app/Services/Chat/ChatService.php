<?php

namespace App\Services\Chat;

use App\Models\Chat\Chat;
use App\Models\Chat\ChatMessage;
use App\Models\Chat\ChatUser;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatService {

    public function initiateChat(array $userIds, User $user, string $chatType = 'private'): Chat
    {
        $userIds = array_unique($userIds);
        $authId  = $user->id;

        if (count($userIds) === 0) {
            abort(422, 'Select minimum 1 user for add to the group.');
        }

        // ============ PRIVATE CHAT If Exist (1 = 1) ==============
        if (count($userIds) === 1) {
            $existingChat = $this->findExistingPrivateChat($authId, $userIds[0]);
            if ($existingChat) {
                return $existingChat; // 👈 RETURN EXISTING
            }
        }

        // =========== Create New Chat If Not Existing ================
        return DB::transaction(function () use ($userIds, $user, $chatType) {

            $isGroup = count($userIds) > 1;

            $chat = Chat::create([
                'is_group'   => $isGroup,
                'type'       => $isGroup ? $chatType : 'private',
                'chat_name'  => $isGroup ? '' : null,
                'created_by' => $user->id,
            ]);

            // Prepare chat users
            $chatUsers = collect($userIds)->map(fn ($id) => [
                'chat_id' => $chat->id,
                'user_id' => $id,
                'status'  => 'approved',
                'role'    => 'member',
            ])->toArray();

            // Add owner
            $chatUsers[] = [
                'chat_id' => $chat->id,
                'user_id' => $user->id,
                'status'  => 'approved',
                'role'    => 'owner',
            ];

            ChatUser::insert($chatUsers);

            return $chat;
        });
    }

    private function findExistingPrivateChat(int $authId, int $otherUserId): ?Chat
    {
        return Chat::where('type', 'private')
            ->whereHas('users', fn ($q) =>
            $q->where('user_id', $authId)
            )
            ->whereHas('users', fn ($q) =>
            $q->where('user_id', $otherUserId)
            )
            ->whereDoesntHave('users', fn ($q) =>
            $q->whereNotIn('user_id', [$authId, $otherUserId])
            )
            ->first();
    }


    public function generateChatHistory($chatId): string
    {
        $chat = Chat::find($chatId);
        $view = view('nchat.component.chat-history.chat-history', ['chat' => $chat])->render();

        return $view;
    }



    // ============ Store Chat, Attachment ================
    public function storeMessage($request, $chatId)
    {
        $chat = Chat::find($chatId);

        if (!$chat) {
            abort(404, 'Chat not found.');
        }

        if (!$request->has('chat_message_files')) {
            $request->validate([
                'message' => 'required',
            ], [
                'message.required' => 'Message is required.',
            ]);
        }

        $message = new ChatMessage();
        $message->message = $request->message;
        $message->chat_id = $chat->id;
        $message->user_id = $request->user()->id;
        $message->type = $request->type ?? 'text';
        $message->reply_to_message_id = $request->reply_to_message_id;
        $message->save();

        if ($request->has('chat_message_files')) {
            $this->storeAttachment($request, $message);
        }

        return $message;

    }
    protected function storeAttachment($request, $message)
    {
        if(!$message) {
            abort(404, 'Message not found');
        }

        $year = now()->year;
        $files = $request->file('chat_message_files');
        foreach ($files as $key => $file) {
            DB::beginTransaction();

            try {
                $path = $file->store('chat/'.$year.'/'.$message->chat_id, 'private');
                // 5️⃣ Store attachment
                $message->attachments()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                    'disk' => 'private',
                ]);
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();
            }
        }
        return true;
    }

}
