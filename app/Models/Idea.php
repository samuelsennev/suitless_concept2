<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'showable',
        'created_at',
        'updated_at'
    ];

    protected $guarded = [
        'id',
        'user_id',
    ];

    public function author(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function join_requests(){
        return $this->hasMany(JoinRequest::class, 'idea_id', 'id');
    }
}
