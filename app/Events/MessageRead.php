<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

/**
 * MessageRead Event
 *
 * Broadcast when a user reads a message. This allows participants in
 * the conversation to update delivery/read indicators in real‑time.
 */
class MessageRead implements ShouldBroadcast
{
    use InteractsWithSockets;

    /**
     * ID of the message that was read.
     *
     * @var int
     */
    public $messageId;

    /**
     * ID of the user who read the message.
     *
     * @var int
     */
    public $userId;

    /**
     * Timestamp when the message was read (ISO string).
     *
     * @var string
     */
    public $seenAt;

    /**
     * ID of the conversation containing the message.
     *
     * @var int
     */
    public $conversationId;

    /**
     * Create a new event instance.
     *
     * @param int    $messageId
     * @param int    $userId
     * @param string $seenAt
     * @param int    $conversationId
     */
    public function __construct(int $messageId, int $userId, string $seenAt, int $conversationId)
    {
        $this->messageId      = $messageId;
        $this->userId         = $userId;
        $this->seenAt         = $seenAt;
        $this->conversationId = $conversationId;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): Channel
    {
        return new PrivateChannel('private-conversation.' . $this->conversationId);
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'message.read';
    }

    /**
     * Data to broadcast with the event.
     */
    public function broadcastWith(): array
    {
        return [
            'message_id' => $this->messageId,
            'user_id'    => $this->userId,
            'seen_at'    => $this->seenAt,
        ];
    }
}