<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoomAllowedUser extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
        'room_key',
        'user_allowed',
        'created_at',
        'updated_at'
    ];

    protected $appends = [
        'chat_room'
    ];

    protected function chatRoom(): Attribute {
        return new Attribute(
            get: fn() => $this->chat_room(),
        );
    }

    public function chat_room(){
        return $this->belongsTo(ChatRoom::class, 'room_key', 'key');
    }
}
