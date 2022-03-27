<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'suggestion'
    ];

    protected $guarded = [
        'id',
        'user_from',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_from', 'id');
    }
}
