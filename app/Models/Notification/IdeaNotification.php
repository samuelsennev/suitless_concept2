<?php

namespace App\Models\Notification;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdeaNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'idea_id',
        'user_from',
        'user_to',
        'type',
        'readed',
        'created_at',
        'updated_at',
    ];

    public function userFrom(){
        return $this->belongsTo(User::class, 'user_from', 'id');
    }

    public function userTo(){
        return $this->belongsTo(User::class, 'user_to', 'id');
    }

    public function idea(){
        return $this->belongsTo(Idea::class, 'idea_id', 'id');
    }
}
