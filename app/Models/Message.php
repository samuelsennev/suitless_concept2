<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
    ];

    protected $guarded = [
        'id',
        'user_from',
        'room_key',
        'partnership_id'
    ];

    protected $appends = [
        'user_from_data'
    ];

    protected function userFromData(): Attribute {
        return new Attribute(
            get: fn() => $this->user_from_data(),
        );
    }

    public function user_from_data(){
        $user_from = User::select(
            'id',
            'name',
            'profile_photo_path',
            'role',
            'last_seen'
        )->where(
            'id', '=', $this->user_from
        )->first();

        // dd($this->user_from);

        return $user_from;
    }

    public function chat_room(){
        return $this->belongsTo(ChatRoom::class, 'room_key', 'key');
    }
}
