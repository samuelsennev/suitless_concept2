<?php

namespace App\Models\Notification;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'updated_at',
    ];

    protected $guarded = [
        'id',
        'post_id',
        'user_from',
        'type',
        'created_at',
        'user_to',
    ];

    public function userFrom(){
        return $this->belongsTo(User::class, 'user_from', 'id');
    }

    public function userTo(){
        return $this->belongsTo(User::class, 'user_to', 'id');
    }

    public function post(){
        return $this->belongsTo(Post::class, 'post_id', 'id');
    }
}
