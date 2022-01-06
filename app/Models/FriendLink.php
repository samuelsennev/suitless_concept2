<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FriendLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_from',
        'link',
        'link_status'
    ];
}
