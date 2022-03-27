<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FriendLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'status'
    ];

    protected $guarded = [
        'id',
        'user_from',
        'url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_from', 'id');
    }
}
