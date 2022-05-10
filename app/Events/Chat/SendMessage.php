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
    public $chat_room;
    
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Message $message, ChatRoom $chat_room)
    {
        $this->message = $message;
        $this->chat_room = $chat_room;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PresenceChannel('chat.room.' . $this->chat_room->key);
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
