<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_name',
        'user_id',
        'level_id',
        'score',
        'correct_count',
        'status',
        'played_at',
    ];

    protected $casts = [
        'played_at' => 'datetime',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function questionAttempts()
    {
        return $this->hasMany(GameQuestionAttempt::class)->orderBy('question_number');
    }
}
