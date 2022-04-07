<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partnership extends Model
{
    use HasFactory;

    protected $fillable = [
        'status'
    ];

    protected $guarded = [
        'id',
        'user_from',
        'user_to'
    ];

    public function user_from()
    {
        return $this->belongsTo(User::class, 'user_from', 'id');
    }

    public function user_to()
    {
        return $this->belongsTo(User::class, 'user_to', 'id');
    }
}
