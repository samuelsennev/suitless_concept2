<?php

namespace App\Events\Chat;

use App\Models\Chat\ChatRoom;
use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
// use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PresenceChannel;
// use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $room_key;
    
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Message $message, ChatRoom $room_key)
    {
        $this->message = $message;
        $this->room_key = $room_key;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PresenceChannel('chat.room.' . $this->room_key);
    }

    public function broadcastAs()
    {
        return 'SendMessage';
    }

    public function broadcastWith()
    {
        return [
            'message' => $this->message
        ];
    }
}
