<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_from', 
        'user_to', 
        'content',
        'partnership_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_from' || 'user_to', 'id');
    }
}
