<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGraduation extends Model
{
    use HasFactory;

    protected $fillable = [
        'locale',
        'course',
        'graduation_date',
        'updated_at'
    ];

    protected $guarded = [
        'id',
        'user_id',
        'created_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
