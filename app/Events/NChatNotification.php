<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NChatNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public $chat_id;
    public $user_ids;
    public $sender_id;
    public $notification_type;
    public function __construct(array $chatNotification, $notificationType = 'general')
    {
        $this->chat_id = $chatNotification['chat_id'];
        $this->sender_id = isset($chatNotification['sender_id']) ? $chatNotification['sender_id'] : auth()->user()->id;
        $this->user_ids = isset($chatNotification['user_ids']) ? (array) $chatNotification['user_ids'] : [];
        $this->notification_type = $notificationType;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return collect($this->user_ids)
            ->filter(fn ($id) => $id != $this->sender_id)
            ->map(fn ($id) => new PrivateChannel('chat-notification-user.'.$id))
            ->toArray();
    }


    public function broadcastAs(): string
    {
        return 'nchat.notification';
    }

    public function broadcastWith(): array
    {
        return [
            'chat_id' => $this->chat_id,
        ];
    }
}
