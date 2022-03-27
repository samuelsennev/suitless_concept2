<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserOccupationArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'area',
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
