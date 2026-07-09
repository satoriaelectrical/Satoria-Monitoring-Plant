<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class autoclaveBC implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    private $autoclaveChannel;
    private $data;
    /**
     * Create a new event instance.
     */
    public function __construct(string $autoclaveChannel,mixed $data)
    {
        $this->data = $data;
        $this->autoclaveChannel = $autoclaveChannel;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("autoclaveBC"),
        ];
    }

    public function broadcastAs(): string
    {
        return $this->autoclaveChannel;
    }

    public function broadcastWith(): array
    {
        return $this->data;
    }
}
