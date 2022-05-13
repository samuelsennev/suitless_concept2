<?php

namespace App\Events\Notification;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SendNotifications implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private $message;
    private $data_assigned;
    private $user_from;
    private $user_to;
    private $chat_room;

    /* 
    Type = 1: idea notification
    Type = 2: chat notification
    Type = 3: partnership notification (request received or accepted)
    **/
    private $type;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($message, $data_assigned, $chat_room, User $user_from, User $user_to, $type)
    {
        $this->message = $message;
        $this->data_assigned = $data_assigned;
        $this->chat_room = $chat_room;
        $this->user_from = $user_from;
        $this->user_to = $user_to;
        $this->type = $type;
    }

    /** 
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('notification.channel.user.' . $this->user_to->id);
    }

    public function broadcastAs()
    {
        return 'SendNotification';
    }

    public function broadcastWith()
    {
        return [
            'message' => $this->message,
            'data_assigned' => $this->data_assigned,
            'chat_room' => $this->chat_room,
            'user_from_name' => $this->user_from->name,
            'user_from_profile_photo' => $this->user_from->profile_photo_url,
            'type' => $this->type,
        ];
    }
}
