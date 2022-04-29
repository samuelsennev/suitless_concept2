<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JoinRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'idea_id',
        'user_id',
        'created_at',
    ];

    protected $guarded = [
        'id',
        'post_id',
        'user_id',
        'created_at',
    ];

    // Criar os relacionamentos
    public function idea(){
        return $this->belongsTo(Idea::class, 'idea_id', 'id');
    }

    public function userFrom(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
