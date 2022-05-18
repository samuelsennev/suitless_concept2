<?php

namespace App\Events\Chat;

use App\Models\Chat\ChatRoom;
use App\Models\Message;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RemovedUser implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user_removed;
    public $message;
    public $chat_room;
    
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(User $user_removed, Message $message, ChatRoom $chat_room)
    {
        $this->user_removed = $user_removed;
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
        return 'RemovedUser';
    }

    public function broadcastWith()
    {
        return [
            'user_removed' => $this->user_removed,
            'message' => $this->message
        ];
    }
}
