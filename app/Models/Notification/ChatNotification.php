<?php

namespace App\Models\Notification;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_from',
        'user_to',
        'content',
        'readed'
    ];

    protected $table = 'chat_notifications';

    // protected static function booted()
    // {
    //     static::addGlobalScope('unreaded', function (Builder $builder) {
    //         $builder->where('readed', '=', 0);
    //     });
    // }

    public function userFrom(){
        return $this->belongsTo(User::class, 'user_from', 'id');
    }

    public function userTo(){
        return $this->belongsTo(User::class, 'user_to', 'id');
    }
}
