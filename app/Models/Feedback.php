<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'experience',
        'about_finder',
        'about_partners',
        'finder_result',
        'about_chat',
        'recommendation',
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
