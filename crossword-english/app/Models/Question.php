<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'level_id',
        'type',
        'prompt_text',
        'correct_answer',
        'options_json',
        'base_points',
    ];

    protected $casts = [
        'options_json' => 'array',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}