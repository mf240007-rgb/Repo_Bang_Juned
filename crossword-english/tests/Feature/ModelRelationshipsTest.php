<?php

namespace Tests\Feature;

use App\Models\GameQuestionAttempt;
use App\Models\GameSession;
use App\Models\Level;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_game_question_attempt_belongs_to_its_session_and_question(): void
    {
        $level = Level::create([
            'title' => 'Daily Conversation',
            'description' => 'Test level',
            'time_limit' => 30,
            'difficulty' => 'easy',
        ]);
        $question = Question::create([
            'level_id' => $level->id,
            'type' => 'vocab',
            'prompt_text' => 'What is the English word for "buku"?',
            'correct_answer' => 'Book',
            'base_points' => 100,
        ]);
        $session = GameSession::create([
            'player_name' => 'Student',
            'level_id' => $level->id,
            'score' => 100,
            'correct_count' => 1,
            'status' => 'completed',
        ]);
        $attempt = $session->questionAttempts()->create([
            'question_id' => $question->id,
            'question_number' => 1,
            'question_text' => $question->prompt_text,
            'submitted_answer' => 'Book',
            'correct_answer' => 'Book',
            'is_correct' => true,
            'time_spent_seconds' => 8,
        ]);

        $this->assertSame($session->id, $attempt->gameSession->id);
        $this->assertSame($question->id, $attempt->question->id);
    }

    public function test_level_has_its_game_sessions(): void
    {
        $level = Level::create([
            'title' => 'Daily Conversation',
            'description' => 'Test level',
            'time_limit' => 30,
            'difficulty' => 'easy',
        ]);
        $session = $level->gameSessions()->create([
            'player_name' => 'Student',
            'score' => 100,
            'correct_count' => 1,
            'status' => 'completed',
        ]);

        $this->assertTrue($level->gameSessions->contains($session));
    }
}
