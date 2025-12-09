<?php

namespace App\Events;

use App\Models\Chat\MessageReaction;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

/**
 * Event fired when a reaction is added to a message.
 */
class MessageReactionAdded implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public MessageReaction $reaction;

    public function __construct(MessageReaction $reaction)
    {
        $this->reaction = $reaction->load('message', 'user:id,full_name,photo');
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('private-conversation.' . $this->reaction->message->conversation_id);
    }

    public function broadcastAs(): string
    {
        return 'message.reaction.added';
    }

    public function broadcastWith(): array
    {
        return [
            'message_id' => $this->reaction->message_id,
            'reaction'   => [
                'emoji'   => $this->reaction->emoji,
                'user_id' => $this->reaction->user_id,
                'user'    => $this->reaction->user,
            ],
        ];
    }
}
