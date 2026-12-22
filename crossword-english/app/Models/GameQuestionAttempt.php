<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameQuestionAttempt extends Model
{
    protected $fillable = [
        'question_id',
        'question_number',
        'question_text',
        'submitted_answer',
        'correct_answer',
        'is_correct',
        'time_spent_seconds',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'time_spent_seconds' => 'integer',
        'question_number' => 'integer',
    ];

    public function gameSession()
    {
        return $this->belongsTo(GameSession::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
