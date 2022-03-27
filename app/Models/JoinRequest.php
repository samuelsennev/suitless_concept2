<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JoinRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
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
    public function post(){
        return $this->belongsTo(Post::class, 'post_id', 'id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
