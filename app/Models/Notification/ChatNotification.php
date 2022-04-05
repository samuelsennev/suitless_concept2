<?php

namespace App\Models\Notification;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'content'
    ];

    protected $guarded = [
        'id',
        'user_from',
        'user_to',
    ];

    protected $table = 'chat_notifications';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_from' || 'user_to', 'id');
    }
}
