<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NChatReaction implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public $chat_id;
    public $message_id;
    public $reacted_by;
    public $reacted_user_name;
    public $reaction;
    public function __construct(array $reaction)
    {
        $this->chat_id = $reaction['chat_id'];
        $this->message_id = $reaction['message_id'];
        $this->reacted_by = $reaction['reacted_by'];
        $this->reacted_user_name = $reaction['reacted_user_name'];
        $this->reaction = $reaction['reaction'];
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('nchat-reaction.'.$this->chat_id),
        ];
    }
    public function broadcastAs(): string
    {
        return 'nchat.reacted';
    }

    public function broadcastWith(): array
    {
        return [
            'chat_id' => $this->chat_id,
            'message_id' => $this->message_id,
            'reacted_by' => $this->reacted_by,
            'reacted_user_name' => $this->reacted_user_name,
            'reaction' => $this->reaction,
        ];
    }
}
