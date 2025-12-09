<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

/**
 * Event fired when a reaction is removed from a message.
 */
class MessageReactionRemoved implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public int $messageId;
    public int $userId;
    public string $emoji;
    public int $conversationId;

    public function __construct(int $messageId, int $userId, string $emoji, int $conversationId)
    {
        $this->messageId     = $messageId;
        $this->userId        = $userId;
        $this->emoji         = $emoji;
        $this->conversationId = $conversationId;
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('private-conversation.' . $this->conversationId);
    }

    public function broadcastAs(): string
    {
        return 'message.reaction.removed';
    }

    public function broadcastWith(): array
    {
        return [
            'message_id' => $this->messageId,
            'user_id'    => $this->userId,
            'emoji'      => $this->emoji,
        ];
    }
}
