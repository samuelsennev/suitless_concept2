<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'user_id',
        'forum_id',
        'created_at',
        'updated_at'
    ];

    public function forum(){
        return $this->belongsTo(Forum::class, 'forum_id', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // public function likes(){
    //     return $this->hasMany(Like::class, 'post_id', 'id');
    // }

    public function comments(){
        return $this->hasMany(Comment::class, 'post_id', 'id');
    }

    public function paginated_comments(){
        return $this->comments()->paginate(3);
    }
}