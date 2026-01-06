<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Laravel\Reverb\Loggers\Log;

class NewChatActivated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public int $chatId;
    public array $userIds;
    public int $senderId;

    public function __construct(int $chatId, array $userIds, int $senderId)
    {
        $this->chatId   = $chatId;
        $this->userIds  = $userIds;
        $this->senderId = $senderId;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return collect($this->userIds)
            ->filter(fn ($id) => $id !== $this->senderId)
            ->map(fn ($id) => new PrivateChannel("new-chat-activated.".$id))
            ->toArray();
    }

    public function broadcastAs(): string
    {
        return 'new.chat.activated';
    }

    public function broadcastWith(): array
    {
        return [
            'chat_id' => $this->chatId,
        ];
    }
}
