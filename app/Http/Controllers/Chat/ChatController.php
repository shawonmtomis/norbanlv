<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Chat\Conversation;
use App\Models\Chat\ConversationParticipant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * ChatController
 *
 * Provides endpoints for listing and managing conversations. This controller
 * powers the chat interface by returning JSON data for the front‑end.
 */
class ChatController extends Controller
{
    /**
     * Display the chat UI.
     */
    public function index()
    {
        return view('chat.index');
    }

    /**
     * Return a list of conversations for the authenticated user.
     * Conversations are ordered by pinned_at descending and then by
     * latest message timestamp.
     */
    public function list(Request $request)
    {
        $user = $request->user();
        $conversations = Conversation::query()
            ->whereHas('participants', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with([
                // eager load participants and their user (id, full_name, username, photo)
                'participants.user:id,full_name,username,photo',
                // eager load the most recent message only
                'messages' => function ($q) {
                    $q->latest()->limit(1);
                },
            ])
            ->get()
            ->map(function (Conversation $conversation) use ($user) {
                // Determine participant record for the authenticated user
                $participant = $conversation->participants->firstWhere('user_id', $user->id);
                $lastMessage = $conversation->messages->first();
                // Determine display title and subtitle. For direct conversations, show the other user's name and avatar. For groups, use the conversation title and list of member names.
                $title    = $conversation->title;
                $photo    = $conversation->photo_path;
                $subtitle = null;
                if ($conversation->type === 'direct') {
                    // For direct conversations, find the other participant
                    $otherPart = $conversation->participants->firstWhere('user_id', '!=', $user->id);
                    if ($otherPart && $otherPart->user) {
                        $title = $otherPart->user->full_name;
                        $photo = $otherPart->user->photo;
                    }
                } else {
                    // For group/public conversations, build a subtitle of member names
                    $names = $conversation->participants->map(function ($p) use ($user) {
                        if ($p->user_id === $user->id) {
                            return 'You';
                        }
                        return $p->user ? $p->user->full_name : '';
                    })->filter()->values();
                    $subtitle = $names->implode(', ');
                }
                // Determine online status for direct conversations: if the other user is currently online
                $online = null;
                if ($conversation->type === 'direct') {
                    $other = $conversation->participants->firstWhere('user_id', '!=', $user->id);
                    if ($other && $other->user) {
                        $online = $other->user->status === 'online';
                    }
                }
                return [
                    'id'           => $conversation->id,
                    'type'         => $conversation->type,
                    'title'        => $title,
                    'photo_path'   => $photo,
                    'is_public'    => $conversation->is_public,
                    'subtitle'     => $subtitle,
                    'last_message' => $lastMessage ? [
                        'id'         => $lastMessage->id,
                        'body'       => $lastMessage->body,
                        'created_at' => $lastMessage->created_at,
                        'user_id'    => $lastMessage->user_id,
                    ] : null,
                    'pinned_at'    => optional($participant)->pinned_at,
                    'muted_until'  => optional($participant)->muted_until,
                    'archived_at'  => optional($participant)->archived_at,
                    'last_read_message_id' => optional($participant)->last_read_message_id,
                    'online'       => $online,
                ];
            })
            ->sort(function ($a, $b) {
                // Sort by pinned_at descending first. Pinned conversations come first.
                $aPinned = $a['pinned_at'] ? 1 : 0;
                $bPinned = $b['pinned_at'] ? 1 : 0;
                if ($aPinned !== $bPinned) {
                    return $bPinned <=> $aPinned;
                }
                // If both pinned or both not pinned, sort by last message timestamp (descending)
                $aTime = $a['last_message'] ? strtotime($a['last_message']['created_at']) : 0;
                $bTime = $b['last_message'] ? strtotime($b['last_message']['created_at']) : 0;
                return $bTime <=> $aTime;
            })
            ->values();
        return response()->json($conversations);
    }

    /**
     * Return a list of other users for starting a direct conversation.
     */
    public function users(Request $request)
    {
        $query = User::query();
        // exclude current user
        $query->where('id', '!=', $request->user()->id);
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        // select additional fields for mention suggestions (username and phone)
        $users = $query->select('id', 'full_name', 'username', 'photo', 'phone')->take(100)->get();
        return response()->json($users);
    }

    /**
     * Return a list of group conversations for the authenticated user.
     */
    public function groups(Request $request)
    {
        $user = $request->user();
        $conversations = Conversation::query()
            ->where('type', '!=', 'direct')
            ->whereHas('participants', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with('participants.user:id,full_name,photo')
            ->get();
        return response()->json($conversations);
    }

    /**
     * Update the authenticated user's chat status and custom status.
     *
     * Expects 'status' and optionally 'custom_status' in the request.
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'status'        => 'required|string',
            'custom_status' => 'nullable|string',
        ]);
        $user              = $request->user();
        $user->status      = $request->status;
        $user->custom_status = $request->custom_status;
        $user->last_seen   = now();
        $user->save();
        // Could broadcast a UserStatusUpdated event here
        return response()->json(['success' => true]);
    }

    /**
     * Create a direct conversation between the authenticated user and another user.
     *
     * Expects 'user_id' in the request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        $auth       = $request->user();
        $otherUserId = $request->input('user_id');
        // Check if a direct conversation already exists between these two users
        $conversation = Conversation::where('type', 'direct')
            ->whereHas('participants', function ($q) use ($auth) {
                $q->where('user_id', $auth->id);
            })
            ->whereHas('participants', function ($q) use ($otherUserId) {
                $q->where('user_id', $otherUserId);
            })
            ->first();
        if (!$conversation) {
            DB::transaction(function () use (&$conversation, $auth, $otherUserId) {
                $conversation = Conversation::create([
                    'type' => 'direct',
                ]);
                // Add both participants
                ConversationParticipant::create([
                    'conversation_id' => $conversation->id,
                    'user_id'         => $auth->id,
                    'role'            => 'owner',
                    'joined_at'       => now(),
                ]);
                ConversationParticipant::create([
                    'conversation_id' => $conversation->id,
                    'user_id'         => $otherUserId,
                    'role'            => 'member',
                    'joined_at'       => now(),
                ]);
            });
        }
        return response()->json(['conversation_id' => $conversation->id]);
    }

    /**
     * GET route to start or show a direct conversation. Creates one if it doesn't exist.
     */
    public function direct(Request $request, User $user)
    {
        // reuse store() logic
        $request->merge(['user_id' => $user->id]);
        return $this->store($request);
    }

    /**
     * Create a group or public conversation.
     *
     * Expects: title (required), user_ids (array of user IDs), type ('group' or 'public'), is_public (boolean optional).
     */
    public function createConversation(Request $request)
    {
        $request->validate([
            'title'     => 'required|string',
            'user_ids'  => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'type'      => 'required|in:group,public',
        ]);
        $auth = $request->user();
        $data = $request->only(['title', 'type']);
        $data['is_public'] = $request->type === 'public';
        $data['created_by'] = $auth->id;
        $conversation = Conversation::create($data);
        // Add creator as owner
        ConversationParticipant::create([
            'conversation_id' => $conversation->id,
            'user_id'         => $auth->id,
            'role'            => 'owner',
            'joined_at'       => now(),
        ]);
        // Attach other participants
        foreach ($request->user_ids as $participantId) {
            if ($participantId == $auth->id) {
                continue;
            }
            ConversationParticipant::create([
                'conversation_id' => $conversation->id,
                'user_id'         => $participantId,
                'role'            => 'member',
                'joined_at'       => now(),
            ]);
        }
        return response()->json(['conversation_id' => $conversation->id]);
    }

    /**
     * Update conversation title or other details.
     */
    public function updateConversation(Request $request, Conversation $conversation)
    {
        // Allow updating the title, description and optional photo
        $request->validate([
            'title'       => 'required|string',
            'description' => 'nullable|string',
            'photo'       => 'nullable|image|max:5120', // max 5MB for group photo
        ]);
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->first();
        // Only owners or admins can update group details
        if (!$participant || !in_array($participant->role, ['owner', 'admin'])) {
            abort(403, 'Unauthorized');
        }
        $conversation->title = $request->title;
        // Update description if provided
        if ($request->has('description')) {
            $conversation->description = $request->description;
        }
        // Handle photo upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            // store on public disk under a chat directory
            $path = $file->store('chat/conversations', 'public');
            // delete old photo if exists
            if ($conversation->photo_path) {
                \Storage::disk('public')->delete($conversation->photo_path);
            }
            $conversation->photo_path = $path;
        }
        $conversation->save();
        return response()->json(['success' => true]);
    }

    /**
     * Add a participant to a group conversation.
     */
    public function addParticipant(Request $request, Conversation $conversation)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->first();
        if (!$participant || !in_array($participant->role, ['owner', 'admin'])) {
            abort(403, 'Unauthorized');
        }
        // don't duplicate
        ConversationParticipant::firstOrCreate([
            'conversation_id' => $conversation->id,
            'user_id'         => $request->user_id,
        ], [
            'role'      => 'member',
            'joined_at' => now(),
        ]);
        return response()->json(['success' => true]);
    }

    /**
     * Remove a participant from a group conversation.
     */
    public function removeParticipant(Request $request, Conversation $conversation, ConversationParticipant $participant)
    {
        $authPart = $conversation->participants()->where('user_id', $request->user()->id)->first();
        if (!$authPart || !in_array($authPart->role, ['owner', 'admin'])) {
            abort(403, 'Unauthorized');
        }
        if ($participant->conversation_id !== $conversation->id) {
            abort(404);
        }
        $participant->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Pin a conversation for the authenticated user.
     */
    public function pin(Request $request, Conversation $conversation)
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        $participant->pinned_at = now();
        $participant->save();
        return response()->json(['success' => true]);
    }

    /**
     * Unpin a conversation for the authenticated user.
     */
    public function unpin(Request $request, Conversation $conversation)
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        $participant->pinned_at = null;
        $participant->save();
        return response()->json(['success' => true]);
    }

    /**
     * Mark a conversation as unread for the authenticated user.
     * Sets the last_read_message_id to null so that all messages
     * appear as new/unread in the UI.
     */
    public function markUnread(Request $request, Conversation $conversation)
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        $participant->last_read_message_id = null;
        $participant->save();
        return response()->json(['success' => true]);
    }

    /**
     * Mute a conversation for the authenticated user.
     * Mutes indefinitely by setting muted_until far in the future.
     */
    public function mute(Request $request, Conversation $conversation)
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        // Mute for 100 years – effectively indefinite
        $participant->muted_until = now()->addYears(100);
        $participant->save();
        return response()->json(['success' => true]);
    }

    /**
     * Unmute a conversation for the authenticated user.
     */
    public function unmute(Request $request, Conversation $conversation)
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        $participant->muted_until = null;
        $participant->save();
        return response()->json(['success' => true]);
    }

    /**
     * Archive a conversation for the authenticated user.
     */
    public function archive(Request $request, Conversation $conversation)
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        $participant->archived_at = now();
        $participant->save();
        return response()->json(['success' => true]);
    }

    /**
     * Unarchive a conversation for the authenticated user.
     */
    public function unarchive(Request $request, Conversation $conversation)
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        $participant->archived_at = null;
        $participant->save();
        return response()->json(['success' => true]);
    }

    /**
     * Clear all messages in a conversation. Only allowed if the user is a participant.
     */
    public function clearMessages(Request $request, Conversation $conversation)
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        // Delete all messages belonging to the conversation
        \App\Models\Chat\Message::where('conversation_id', $conversation->id)->delete();
        // Reset last_read_message_id for all participants
        ConversationParticipant::where('conversation_id', $conversation->id)
            ->update(['last_read_message_id' => null]);
        return response()->json(['success' => true]);
    }

    /**
     * Delete a conversation entirely. This removes the conversation, its
     * participants and all messages. Only conversation owner can delete.
     */
    public function destroy(Request $request, Conversation $conversation)
    {
        // Only owner can delete
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->first();
        if (!$participant || $participant->role !== 'owner') {
            abort(403, 'Unauthorized');
        }
        $conversation->delete();
        return response()->json(['success' => true]);
    }

    /**
     * Update the authenticated user's chat theme.
     *
     * Expects a 'theme' string in the request.  Valid themes include
     * 'light', 'dark', 'blue', 'green' – but the validation is kept
     * deliberately loose here to allow future additions without code
     * changes.  The chosen theme is stored on the User model in the
     * `chat_theme` column and can be used by the front‑end to apply
     * different colour palettes.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function setTheme(Request $request)
    {
        $request->validate([
            'theme' => 'required|string',
        ]);
        $user = $request->user();
        // Persist the selected theme on the user record
        $user->chat_theme = $request->input('theme');
        $user->save();
        return response()->json(['success' => true]);
    }

    /**
     * Display chat settings page.
     *
     * Provides a simple interface for users to customise their chat experience.
     * Currently allows changing the theme and viewing pinned conversations.  Future
     * enhancements could include notification preferences and blocked users.
     */
    public function settings(Request $request)
    {
        $user = $request->user();
        // Get pinned conversations for the user to allow quick unpinning in the settings UI
        $pinned = Conversation::query()
            ->whereHas('participants', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->whereNotNull('pinned_at');
            })
            ->with('participants', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->get();
        return view('chat.settings', [
            'user'   => $user,
            'pinned' => $pinned,
        ]);
    }
}
