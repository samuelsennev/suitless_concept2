<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoomAllowedUser extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
        'room_id',
        'user_host',
        'created_at',
        'updated_at'
    ];

    public function chatRoom(){
        return $this->belongsTo(ChatRoom::class, 'room_id', 'id');
    }
}
