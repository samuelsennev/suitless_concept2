<?php

namespace App\Models\Chat;

use App\Models\Message;
use App\Models\Notification\ChatNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Laravel\Jetstream\HasProfilePhoto;

class ChatRoom extends Model
{
    use HasFactory;
    use HasProfilePhoto;

    protected $fillable = [
        'user_host',
        'title',
        'description',
        'destroyed',
        'profile_photo_path',
        'updated_at',
    ];

    protected $guarded = [
        'id',
        'key',
        'created_at',
    ];

    protected $appends = [
        'allowed_users',
        'last_message',
        'profile_photo_url',
        'notification_counter'
    ];

    protected function allowedUsers(): Attribute {
        return new Attribute(
            get: fn() => $this->allowed_users(),
        );
    }

    public function allowed_users(){
        $host = User::select(
            'id',
            'name',
            'role',
            'last_seen'
        )->where(
            'id', $this->user_host
        )->get();

        $users_allowed = User::select(
            'users.id',
            'users.name',
            'role',
            'last_seen'
        )->join(
            'chat_room_allowed_users', 'users.id', 'chat_room_allowed_users.user_allowed'
        )->where(
            'chat_room_allowed_users.room_key', $this->key 
        )->get();

        $users = $host->merge($users_allowed);

        return $users;
    }

    protected function lastMessage(): Attribute {
        return new Attribute(
            get: fn() => $this->last_message(),
        );
    }

    public function last_message(){
        $last_message = Message::select(
            'messages.content',
            'messages.type',
            'users.name as user_from_name'
        )->join(
            'users', 'messages.user_from', '=', 'users.id'
        )->where(
            'messages.room_key', $this->key
        )->orderByDesc(
            'messages.created_at'
        )->first();

        return $last_message;
    }

    protected function notificationCounter(): Attribute {
        return new Attribute(
            get: fn() => $this->notification_counter(),
        );
    }

    public function notification_counter(){
        $notification_counter = ChatNotification::where(
            'room_key', $this->key
        )->where(
            'user_to', Auth::user()->id
        )->count();

        return $notification_counter;
    }

    protected function defaultProfilePhotoUrl()
    {
        return asset('storage/profile-photos/default_no_gender.jpg');
    }

    public function host(){
        return $this->belongsTo(User::class, 'user_host', 'id');
    }

    public function messages(){
        return $this->hasMany(Message::class, 'room_key', 'key');
    }
}
