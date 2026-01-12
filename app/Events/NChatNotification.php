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
    public $message_id;
    public $message;
    public function __construct(array $chatNotification, $notificationType = 'general')
    {
        $this->chat_id = $chatNotification['chat_id'];
        $this->sender_id = isset($chatNotification['sender_id']) ? $chatNotification['sender_id'] : auth()->user()->id;
        $this->user_ids = isset($chatNotification['user_ids']) ? (array) $chatNotification['user_ids'] : [];
        $this->notification_type = $notificationType;
        if ($notificationType == 'updateMessage') {
            $this->message_id = $chatNotification['message_id'];
            $this->message = $chatNotification['message'];
        }
        if ($notificationType == 'deleteMessage') {
            $this->message_id = $chatNotification['message_id'];
        }
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return collect($this->user_ids)
            ->unique()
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
        if ($this->notification_type == 'updateMessage') {
            return [
                'chat_id' => $this->chat_id,
                'message_id' => $this->message_id,
                'message' => $this->message,
                'notification_type' => $this->notification_type,
            ];
        } elseif ($this->notification_type == 'deleteMessage') {
            return [
                'chat_id' => $this->chat_id,
                'message_id' => $this->message_id,
                'notification_type' => $this->notification_type,
            ];
        } else {
            return [
                'chat_id' => $this->chat_id,
                'notification_type' => $this->notification_type,
            ];
        }

    }
}
