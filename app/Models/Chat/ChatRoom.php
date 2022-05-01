<?php

namespace App\Models\Chat;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_host',
        'title',
        'description',
        'image',
        'updated_at',
    ];

    protected $guarded = [
        'id',
        'created_at'
    ];

    public function host(){
        return $this->belongsTo(User::class, 'user_host', 'id');
    }

    public function allowedUsers(){
        return $this->hasMany(ChatRoomAllowedUser::class, 'room_key', 'key');
    }
}
