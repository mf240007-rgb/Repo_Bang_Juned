<?php

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Question;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $level1 = Level::create([
            'title' => 'Daily Conversation',
            'description' => 'Kosakata dan susunan kalimat percakapan sehari-hari.',
            'time_limit' => 30,
            'difficulty' => 'easy',
        ]);

        Question::create([
            'level_id' => $level1->id,
            'type' => 'scramble',
            'prompt_text' => 'Susun: Saya pergi ke kampus setiap pagi',
            'correct_answer' => 'I go to campus every morning',
            'options_json' => ['morning', 'go', 'every', 'I', 'campus', 'to'],
            'base_points' => 100,
        ]);

        Question::create([
            'level_id' => $level1->id,
            'type' => 'vocab',
            'prompt_text' => 'What is the Indonesian meaning of "Schedule"?',
            'correct_answer' => 'Jadwal',
            'options_json' => ['Jadwal', 'Tugas', 'Ruangan', 'Dosen'],
            'base_points' => 100,
        ]);

        Question::create([
            'level_id' => $level1->id,
            'type' => 'scramble',
            'prompt_text' => 'Susun: Dia sedang belajar bahasa Inggris',
            'correct_answer' => 'She is studying English',
            'options_json' => ['English', 'She', 'studying', 'is'],
            'base_points' => 100,
        ]);
    }
}