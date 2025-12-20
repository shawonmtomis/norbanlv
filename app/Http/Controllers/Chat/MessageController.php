<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Chat\Conversation;
use App\Models\Chat\ConversationParticipant;
use App\Models\Chat\Message;
use App\Models\Chat\MessageReaction;
use App\Models\Chat\MessageStar;
use App\Models\Chat\Mention;
use App\Models\Chat\Attachment;
use App\Models\Chat\MessageRead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * MessageController
 *
 * Handles CRUD operations for messages within a conversation, including
 * reactions, starring and searching.
 */
class MessageController extends Controller
{
    /**
     * Paginate messages for a conversation.
     */
    public function paginate(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation, $request->user());
        // default 25 messages per page
        $limit = (int) ($request->input('limit', 25));
        $messages = Message::with([
                'user:id,full_name,photo',
                'attachments',
                'reactions',
                'stars',
                // eager load read receipts so we can show delivery/read status
                'reads',
                // eager load mentions so the frontend can linkify user mentions
                'mentions',
                // eager load parent message and its user and attachments for reply preview
                'parent:id,user_id,body',
                'parent.user:id,full_name,photo',
                'parent.attachments',
            ])
            ->where('conversation_id', $conversation->id)
            ->orderByDesc('created_at')
            ->paginate($limit);
        return response()->json($messages);
    }

    /**
     * Store a new message in the conversation.
     */
    public function store(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation, $request->user());
        $request->validate([
            'body'            => 'nullable|string',
            'type'            => 'string|in:text,image,file,voice,system',
            'parent_id'       => 'nullable|exists:messages,id',
            'forwarded_from_id' => 'nullable|exists:messages,id',
            // attachments handled separately
        ]);
        $type = $request->input('type', 'text');
        if ($type === 'text' && empty($request->body)) {
            return response()->json(['error' => 'Message body required for text messages'], 422);
        }
        $user    = $request->user();
        $message = null;
        DB::transaction(function () use ($conversation, $user, $request, &$message, &$type) {
            $body        = $request->input('body');
            $parentId    = $request->input('parent_id');
            $forwardFrom = $request->input('forwarded_from_id');
            // If forwarding from another message and no new body provided, copy the original body and type
            if ($forwardFrom) {
                $original = Message::with('attachments')->find($forwardFrom);
                if ($original) {
                    if (empty($body)) {
                        $body = $original->body;
                    }
                    // If client did not send a type, inherit the type from original
                    if ($request->input('type') === null) {
                        $type = $original->type;
                    }
                }
            }
            $message = Message::create([
                'conversation_id'   => $conversation->id,
                'user_id'           => $user->id,
                'body'              => $body,
                'type'              => $type,
                'parent_id'         => $parentId,
                'forwarded_from_id' => $forwardFrom,
            ]);
            // If forwarding, copy attachments from original message
            if ($forwardFrom) {
                $original = $original ?? Message::with('attachments')->find($forwardFrom);
                if ($original && $original->attachments) {
                    foreach ($original->attachments as $att) {
                        Attachment::create([
                            'message_id'  => $message->id,
                            'user_id'     => $user->id,
                            'disk'        => $att->disk,
                            'path_or_url' => $att->path_or_url,
                            'mime'        => $att->mime,
                            'size'        => $att->size,
                            'meta'        => $att->meta,
                        ]);
                    }
                }
            }
            // Process mentions
            $this->extractMentions($message);
            // Attachments upload handled in uploadAttachment()
        });
        // broadcast message sent event
        event(new \App\Events\MessageSent($message));
        // Load relations including mentions for the response
        return response()->json($message->load([
            'user:id,full_name,photo',
            'reactions',
            'stars',
            'attachments',
            'mentions',
            'parent:id,user_id,body',
            'parent.user:id,full_name,photo',
        ]));
    }

    /**
     * Update an existing message (edit).
     */
    public function update(Request $request, Message $message)
    {
        $request->validate([
            'body' => 'required|string',
        ]);
        // Only allow editing by sender
        if ($message->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }
        $message->body     = $request->body;
        $message->edited_at = now();
        $message->save();
        // broadcast event
        event(new \App\Events\MessageUpdated($message));
        return response()->json(['success' => true]);
    }

    /**
     * Delete a message (for everyone).
     */
    public function destroy(Request $request, Message $message)
    {
        // Only allow deletion by sender or conversation owner
        $user = $request->user();
        if ($message->user_id !== $user->id) {
            $participant = ConversationParticipant::where('conversation_id', $message->conversation_id)
                ->where('user_id', $user->id)
                ->first();
            if (!$participant || $participant->role !== 'owner') {
                abort(403, 'Unauthorized');
            }
        }
        $message->deleted_for_all_at = now();
        $message->save();
        event(new \App\Events\MessageDeleted($message));
        return response()->json(['success' => true]);
    }

    /**
     * Add a reaction to a message.
     */
    public function addReaction(Request $request, Message $message)
    {
        $request->validate([
            'emoji' => 'required|string',
        ]);
        $user     = $request->user();
        // Only allow a single reaction per user on a message.  Update existing reaction if present
        $reaction = MessageReaction::updateOrCreate(
            ['message_id' => $message->id, 'user_id' => $user->id],
            ['emoji' => $request->emoji]
        );
        event(new \App\Events\MessageReactionAdded($reaction));
        return response()->json(['success' => true]);
    }

    /**
     * Remove a reaction from a message.
     */
    public function removeReaction(Request $request, Message $message, $emoji)
    {
        $user    = $request->user();
        // Attempt to delete the reaction for this user/emoji.  Track whether
        // anything was actually removed so the front‑end can determine
        // whether to subsequently add the reaction instead of toggling it.
        $deleted = MessageReaction::where('message_id', $message->id)
            ->where('user_id', $user->id)
            ->where('emoji', $emoji)
            ->delete();
        if ($deleted) {
            // broadcast reaction removal event
            event(new \App\Events\MessageReactionRemoved($message->id, $user->id, $emoji, $message->conversation_id));
        }
        return response()->json([
            'success' => true,
            'deleted' => (bool) $deleted,
        ]);
    }

    /**
     * Get reactions summary for a message.
     */
    public function getReactions(Request $request, Message $message)
    {
        $reactions = MessageReaction::where('message_id', $message->id)
            ->select('emoji', DB::raw('count(*) as count'))
            ->groupBy('emoji')
            ->get();
        return response()->json($reactions);
    }

    /**
     * Star a message for the authenticated user.
     */
    public function star(Request $request, Message $message)
    {
        $user = $request->user();
        MessageStar::firstOrCreate([
            'message_id' => $message->id,
            'user_id'    => $user->id,
        ]);
        return response()->json(['success' => true]);
    }

    /**
     * Unstar a message for the authenticated user.
     */
    public function unstar(Request $request, Message $message)
    {
        $user = $request->user();
        MessageStar::where('message_id', $message->id)
            ->where('user_id', $user->id)
            ->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Upload an attachment to a conversation.  Accepts a file and optional caption
     * and creates a new message with the attachment.  Returns the message
     * with its relations loaded so the front‑end can render it immediately.
     */
    public function uploadAttachment(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation, $request->user());
        $request->validate([
            'file' => 'required|file|max:51200', // up to 50MB
            'body' => 'nullable|string',
        ]);
        $user = $request->user();
        $file = $request->file('file');
        // Determine message type based on file mime
        $mime = $file->getMimeType();
        $type = 'file';
        if (strpos($mime, 'image/') === 0) {
            $type = 'image';
        } elseif (strpos($mime, 'audio/') === 0) {
            $type = 'voice';
        }
        $caption = $request->input('body');
        $message = null;
        DB::transaction(function () use (&$message, $conversation, $user, $file, $type, $caption) {
            $message = Message::create([
                'conversation_id'  => $conversation->id,
                'user_id'          => $user->id,
                'body'             => $caption,
                'type'             => $type,
            ]);
            // Store file on public disk under chat directory
            $path = $file->store("chat/{$conversation->id}", 'public');
            Attachment::create([
                'message_id'  => $message->id,
                'user_id'     => $user->id,
                'disk'        => 'public',
                'path_or_url' => $path,
                'mime'        => $file->getMimeType(),
                'size'        => $file->getSize(),
                'meta'        => null,
            ]);
            // Extract mentions from caption
            if ($caption) {
                $this->extractMentions($message);
            }
        });
        // Broadcast event
        event(new \App\Events\MessageSent($message));
        // Return message with relations loaded
        return response()->json($message->load([
            'user:id,full_name,photo',
            'attachments',
            'reactions',
            'stars',
            'mentions',
            'parent:id,user_id,body',
            'parent.user:id,full_name,photo',
        ]));
    }

    /**
     * Get a list of users who starred a message.
     */
    public function getStars(Request $request, Message $message)
    {
        $stars = MessageStar::where('message_id', $message->id)
            ->with('user:id,full_name,photo')
            ->get();
        return response()->json($stars);
    }

    /**
     * Mark a message as read by the authenticated user.
     * Creates or updates a MessageRead record and updates the participant's
     * last_read_message_id if this message is more recent.
     */
    public function markRead(Request $request, Message $message)
    {
        $user = $request->user();
        // Do not mark your own messages as read
        if ($message->user_id === $user->id) {
            return response()->json(['success' => true]);
        }
        // Create or update the read record
        MessageRead::updateOrCreate(
            ['message_id' => $message->id, 'user_id' => $user->id],
            ['seen_at' => now()]
        );
        // Update last_read_message_id on the conversation participant if this
        // message is newer than the current last_read_message_id
        $participant = ConversationParticipant::where('conversation_id', $message->conversation_id)
            ->where('user_id', $user->id)
            ->first();
        if ($participant && (!$participant->last_read_message_id || $participant->last_read_message_id < $message->id)) {
            $participant->last_read_message_id = $message->id;
            $participant->save();
        }
        // Broadcast a read event so other participants' UIs can update
        // their delivery/read indicators in real‑time. We pass the
        // message ID, the reader's ID, a timestamp and the conversation ID.
        event(new \App\Events\MessageRead(
            $message->id,
            $user->id,
            now()->toDateTimeString(),
            $message->conversation_id
        ));
        return response()->json(['success' => true]);
    }

    /**
     * Return a list of users who have read a message along with the timestamps.
     */
    public function getReads(Request $request, Message $message)
    {
        $reads = MessageRead::where('message_id', $message->id)
            ->with('user:id,full_name,photo')
            ->orderBy('seen_at')
            ->get();
        return response()->json($reads);
    }
    
    /**
     * Get comprehensive message status including delivery and read stats for group messages.
     */
    public function getMessageStatus(Request $request, Message $message)
    {
        // Ensure the authenticated user is a participant or message sender
        $user = $request->user();
        $conversationId = $message->conversation_id;
        
        if ($message->user_id !== $user->id) {
            $isParticipant = ConversationParticipant::where('conversation_id', $conversationId)
                ->where('user_id', $user->id)
                ->exists();
            if (!$isParticipant) {
                abort(403, 'Unauthorized');
            }
        }
        
        // Get all participants in the conversation (excluding message sender)
        $participants = ConversationParticipant::with('user:id,full_name,photo')
            ->where('conversation_id', $conversationId)
            ->where('user_id', '!=', $message->user_id)
            ->get();
        
        // Get read receipts
        $reads = MessageRead::where('message_id', $message->id)
            ->with('user:id,full_name,photo')
            ->get()
            ->keyBy('user_id');
        
        // Build comprehensive status
        $status = [
            'message_id' => $message->id,
            'sent_at' => $message->created_at,
            'total_recipients' => $participants->count(),
            'read_count' => $reads->count(),
            'delivered_count' => $participants->count(), // Assume all delivered for now
            'recipients' => []
        ];
        
        foreach ($participants as $participant) {
            $userId = $participant->user_id;
            $read = $reads->get($userId);
            
            $status['recipients'][] = [
                'user' => $participant->user,
                'status' => $read ? 'read' : 'delivered',
                'timestamp' => $read ? $read->seen_at : $message->created_at,
                'read_at' => $read ? $read->seen_at : null
            ];
        }
        
        return response()->json($status);
    }

    /**
     * Pin a message in a conversation.  Only participants can pin messages.
     */
    public function pin(Request $request, Message $message)
    {
        // Ensure the authenticated user is a participant
        $user = $request->user();
        $conversationId = $message->conversation_id;
        $isParticipant = ConversationParticipant::where('conversation_id', $conversationId)
            ->where('user_id', $user->id)
            ->exists();
        if (!$isParticipant) {
            abort(403, 'Unauthorized');
        }
        $message->pinned_at = now();
        $message->pinned_by = $user->id;
        $message->save();
        return response()->json(['success' => true]);
    }

    /**
     * Unpin a message.
     */
    public function unpin(Request $request, Message $message)
    {
        $user = $request->user();
        // Only the user who pinned the message or a conversation owner can unpin
        $conversationId = $message->conversation_id;
        $participant    = ConversationParticipant::where('conversation_id', $conversationId)
            ->where('user_id', $user->id)
            ->first();
        if ($message->pinned_by != $user->id && (!$participant || $participant->role !== 'owner')) {
            abort(403, 'Unauthorized');
        }
        $message->pinned_at = null;
        $message->pinned_by = null;
        $message->save();
        return response()->json(['success' => true]);
    }

    /**
     * Return pinned messages for a conversation.
     */
    public function pinnedMessages(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation, $request->user());
        $messages = Message::with([
                'user:id,full_name,photo',
                'attachments',
                'reactions',
                'stars',
                'reads',
                // load mentions for pinned messages so mention links can be rendered
                'mentions',
                'parent:id,user_id,body',
                'parent.user:id,full_name,photo',
            ])
            ->where('conversation_id', $conversation->id)
            ->whereNotNull('pinned_at')
            ->orderByDesc('pinned_at')
            ->get();
        return response()->json($messages);
    }

    /**
     * Search messages within a conversation by keyword.
     */
    public function search(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation, $request->user());
        $query    = $request->input('q');
        $messages = Message::with('user:id,full_name,photo')
            ->where('conversation_id', $conversation->id)
            ->where('body', 'like', "%{$query}%")
            ->latest()
            ->limit(50)
            ->get();
        return response()->json($messages);
    }

    /**
     * Helper to ensure the user is a participant in the conversation.
     */
    protected function authorizeParticipant(Conversation $conversation, $user): void
    {
        $exists = $conversation->participants()->where('user_id', $user->id)->exists();
        if (!$exists) {
            abort(403, 'Unauthorized');
        }
    }

    /**
     * Extract mentions from the message body and store in the mentions table.
     * Supports patterns like @username and @style:123.
     */
    protected function extractMentions(Message $message): void
    {
        $body = $message->body;
        if (!$body) {
            return;
        }
        $pattern = '/@([A-Za-z0-9_\-:.]+)/u';
        preg_match_all($pattern, $body, $matches);
        foreach ($matches[1] as $token) {
            // Determine mention type and ID
            if (strpos($token, ':') !== false) {
                [$type, $id] = explode(':', $token, 2);
                Mention::create([
                    'message_id'     => $message->id,
                    'mentioned_type' => $type,
                    'mentioned_id'   => (int) $id,
                    'raw_token'      => '@' . $token,
                ]);
            } else {
                // Assume user mention based on username
                $userModel = \App\Models\User::where('username', $token)->first();
                if ($userModel) {
                    Mention::create([
                        'message_id'     => $message->id,
                        'mentioned_type' => 'user',
                        'mentioned_id'   => $userModel->id,
                        'raw_token'      => '@' . $token,
                    ]);
                }
            }
        }
    }

    /**
     * Handle typing indicator
     */
    public function typing(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation, $request->user());
        
        $user = $request->user();
        $isTyping = $request->boolean('typing', true);
        
        // Broadcast typing event to other participants
        broadcast(new \App\Events\UserTyping(
            $conversation->id,
            $user->id,
            $user->full_name,
            $isTyping
        ))->toOthers();
        
        return response()->json(['status' => 'success']);
    }

    /**
     * Upload file with preview
     */
    public function uploadFile(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation, $request->user());
        
        $request->validate([
            'file' => 'required|file|max:51200', // 50MB max (increased from 10MB)
            'caption' => 'nullable|string|max:1000'
        ]);
        
        $file = $request->file('file');
        $user = $request->user();
        
        // Store file
        $path = $file->store('chat_attachments', 'public');
        
        // Create message with attachment
        DB::transaction(function () use ($conversation, $user, $file, $path, $request, &$message) {
            $message = Message::create([
                'conversation_id' => $conversation->id,
                'user_id' => $user->id,
                'body' => $request->input('caption'),
                'type' => str_starts_with($file->getMimeType(), 'image/') ? 'image' : 'file'
            ]);
            
            // Create attachment
            Attachment::create([
                'message_id' => $message->id,
                'user_id' => $user->id,
                'disk' => 'public',
                'path_or_url' => $path,
                'mime' => $file->getMimeType(),
                'size' => $file->getSize(),
                'meta' => [
                    'original_name' => $file->getClientOriginalName(),
                    'extension' => $file->getClientOriginalExtension()
                ]
            ]);
        });
        
        return response()->json([
            'message' => $message->load(['user:id,full_name,photo', 'attachments']),
            'file_url' => asset('storage/' . $path)
        ]);
    }
}
