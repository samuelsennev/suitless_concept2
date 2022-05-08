<?php

namespace App\Models\Chat;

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
        'profile_photo_path',
        'updated_at',
    ];

    protected $guarded = [
        'id',
        'key',
        'created_at',
    ];

    protected $appends = [
        'profile_photo_url',
        'allowed_users'
    ];

    protected function allowedUsers(): Attribute {
        return new Attribute(
            get: fn() => $this->allowed_users(),
        );
    }

    public function allowed_users(){
        $users = User::select(
            'users.id',
            'users.name', 
            'profile_photo_path',
            'last_seen'
        )->join(
            'chat_room_allowed_users', 'users.id', 'chat_room_allowed_users.user_allowed'
        )->limit(10)->get();

        return $users;
    }

    protected function defaultProfilePhotoUrl()
    {
        return asset('storage/profile-photos/default_no_gender.jpg');
    }

    public function host(){
        return $this->belongsTo(User::class, 'user_host', 'id');
    }
}
