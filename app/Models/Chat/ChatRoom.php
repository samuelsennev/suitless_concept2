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
        'profile_photo_url'
    ];

    protected function defaultProfilePhotoUrl()
    {
        return asset('storage/profile-photos/default_no_gender.jpg');
    }

    public function allowedUsers(){
        return $this->hasMany(ChatRoomAllowedUser::class, 'room_key', 'key');
    }

    public function host(){
        return $this->belongsTo(User::class, 'user_host', 'id');
    }
}
