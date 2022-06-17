<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'problem',
        'solution',
        'market',
        'monetizing',
        'dream_team',
        'showable',
        'created_at',
        'updated_at'
    ];

    protected $guarded = [
        'id',
        'user_id',
    ];

    protected $appends = [
        'is_incomplete'
    ];

    public function author(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function join_requests(){
        return $this->hasMany(JoinRequest::class, 'idea_id', 'id');
    }

    protected function isIncomplete(): Attribute {
        return new Attribute(
            get: fn() => $this->is_incomplete(),
        );
    }

    public function is_incomplete(){
        $secondary_info = [
            'problem' => $this->problem,
            'solution' => $this->solution,
            'market' => $this->market,
            'monetizing' => $this->monetizing,
            'dream_team' => $this->dream_team
        ];

        $null_fields = array_filter($secondary_info, function($info){
            return $info === null;
        });

        if(count($null_fields) > 0){
            return true;
        }

        return false;
    }
}
