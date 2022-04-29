<?php

namespace App\Models\Chat;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chatter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_from',
        'user_to',
        'status',
        'updated_at',
    ];

    protected $guarded = [
        'id',
        'created_at'
    ];

    public function userFrom(){
        return $this->belongsTo(User::class, 'user_from', 'id');
    }

    public function userTo(){
        return $this->belongsTo(User::class, 'user_to', 'id');
    }
}
