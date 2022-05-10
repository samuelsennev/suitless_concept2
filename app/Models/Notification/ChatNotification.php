<?php

namespace App\Models\Notification;

use App\Models\Chat\ChatRoom;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_from',
        'user_to',
        'room_key',
        'content',
        'readed'
    ];

    protected $table = 'chat_notifications';

    public function userFrom(){
        return $this->belongsTo(User::class, 'user_from', 'id');
    }

    public function userTo(){
        return $this->belongsTo(User::class, 'user_to', 'id');
    }

    public function chat_room(){
        return $this->belongsTo(ChatRoom::class, 'room_key', 'key');
    }
}
