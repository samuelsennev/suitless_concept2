<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
    ];

    protected $guarded = [
        'id',
        'user_from',
        'user_to',
        'partnership_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_from' || 'user_to', 'id');
    }
}
