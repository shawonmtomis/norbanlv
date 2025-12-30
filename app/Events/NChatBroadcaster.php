<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;


class NChatBroadcaster implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $viewContent;
    public $chat_id;
    public $chat_type;

    public function __construct(array $content, $broadcastType = null)
    {
        $this->message = $content["message"] ? $content["message"]->message : null;
        $this->chat_id = $content["message"] ? $content["message"]->chat_id : null;
        $this->chat_type = $broadcastType ?? $content["message"] ? $content["message"]->chat->type : null;
        $this->viewContent = $content["viewContent"] ?? null;
    }

    public function broadcastOn(): array
    {
        if ($this->chat_type == 'private') {
            return [
                new PrivateChannel('private-chat.'.$this->chat_id),
            ];
        } elseif ($this->chat_type == 'presence') {
            return [
                new PresenceChannel('presence-chat.'.$this->chat_id),
            ];
        } else {
            return [
                new Channel('public-chat'),
            ];
        }
    }


    public function broadcastAs(): string
    {
        return 'nchat.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'viewContent' => $this->viewContent,
        ];
    }
}
