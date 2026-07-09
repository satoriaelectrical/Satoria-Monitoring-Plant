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

class AirHandlingUnitL2 implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private string $ahuChannel;
    private mixed $data;

    /**
     * Create a new event instance.
     */
    public function __construct($ahuChannel, $data)
    {
        $this->data = $data;
        $this->ahuChannel = $ahuChannel;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel("AirHandlingUnitL2"),
        ];
    }

    public function broadcastAs(): string
    {
        return $this->ahuChannel;
    }

    public function broadcastWith(): array
    {
        return $this->data;
    }
}
