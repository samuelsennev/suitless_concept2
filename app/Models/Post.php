<?php

namespace App\Models;

use App\Models\Notification\PostNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'updated_at'
    ];

    protected $guarded = [
        'id',
        'user_id',
        'forum_id',
        'idea_id',
        'created_at'
    ];

    public function forum(){
        return $this->belongsTo(Forum::class, 'forum_id', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function idea(){
        return $this->belongsTo(Idea::class, 'idea_id', 'id');
    }

    public function join_requests(){
        return $this->hasMany(JoinRequest::class, 'post_id', 'id');
    }

    public function notifications(){
        return $this->hasMany(PostNotification::class, 'post_id', 'id');
    }
        
}