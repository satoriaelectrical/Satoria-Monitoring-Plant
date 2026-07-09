<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class visualInspectL2BC implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $messages;

    public array $channel;

    public function __construct(array $messages, $channel)
    {
        $this->messages = $messages;
        $this->channel = [$channel];
    }

    public function broadcastOn(): array
    {
        return $this->channel;
    }

    public function broadcastWith(): array
    {
        return [
            'messages' => $this->messages,
            'date' => now()->format('d/m/y H:i:s'),
        ];
    }
}
