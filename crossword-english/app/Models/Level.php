<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'time_limit', 'difficulty'];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function gameSessions()
    {
        return $this->hasMany(GameSession::class);
    }
}