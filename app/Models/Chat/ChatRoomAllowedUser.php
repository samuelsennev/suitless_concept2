<?php

namespace App\Models\Chat;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoomAllowedUser extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
        'room_key',
        'user_host',
        'created_at',
    ];

    public function chatRoom(){
        return $this->belongsTo(ChatRoom::class, 'room_key', 'key');
    }

    public function allowedUsers(){
        return $this->hasMany(User::class, 'id', 'user_allowed');
    }
}
