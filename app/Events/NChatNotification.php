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
    public $user_id;
    public $notification_type;
    public function __construct(array $chatNotification, $notificationType = 'general')
    {
        $this->user_id = $chatNotification['user_id'];
        $this->chat_id = $chatNotification['chat_id'];
        $this->notification_type = $notificationType;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat-notification-user.'.$this->user_id),
        ];
    }


    public function broadcastAs(): string
    {
        return 'nchat.notification';
    }

    public function broadcastWith(): array
    {
        $data['notification_type'] = $this->notification_type;
        $data['user_id'] = $this->user_id;
        $data['chat_id'] = $this->chat_id;
        return $data;
    }
}
