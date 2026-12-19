<?php

namespace Tests\Feature;

use App\Models\Level;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameAndCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createLevel(): Level
    {
        return Level::create([
            'title' => 'Daily Conversation',
            'description' => 'Level pengujian',
            'time_limit' => 30,
            'difficulty' => 'easy',
        ]);
    }

    public function test_can_create_and_list_questions(): void
    {
        $level = $this->createLevel();

        $response = $this->postJson('/questions', [
            'level_id' => $level->id,
            'type' => 'vocab',
            'prompt_text' => 'What is "Book" in Indonesian?',
            'correct_answer' => 'Buku',
            'options_json' => ['Buku', 'Meja', 'Kursi', 'Pena'],
            'base_points' => 100,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.correct_answer', 'Buku');

        $this->getJson('/questions')
            ->assertStatus(200)
            ->assertJsonCount(1);
    }

    public function test_create_question_fails_validation_when_empty(): void
    {
        $this->postJson('/questions', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['level_id', 'type', 'prompt_text', 'correct_answer']);
    }

    public function test_can_show_update_and_delete_question(): void
    {
        $level = $this->createLevel();
        $question = Question::create([
            'level_id' => $level->id,
            'type' => 'vocab',
            'prompt_text' => 'Old prompt',
            'correct_answer' => 'Old answer',
            'base_points' => 100,
        ]);

        $this->getJson("/questions/{$question->id}")
            ->assertStatus(200)
            ->assertJsonPath('prompt_text', 'Old prompt');

        $this->putJson("/questions/{$question->id}", [
            'correct_answer' => 'New answer',
        ])->assertStatus(200)
            ->assertJsonPath('data.correct_answer', 'New answer');

        $this->deleteJson("/questions/{$question->id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('questions', ['id' => $question->id]);
    }

    public function test_can_fetch_levels_and_questions_for_game(): void
    {
        $level = $this->createLevel();
        Question::create([
            'level_id' => $level->id,
            'type' => 'scramble',
            'prompt_text' => 'Susun kata',
            'correct_answer' => 'I study English',
            'options_json' => ['English', 'I', 'study'],
            'base_points' => 100,
        ]);

        $this->getJson('/game/levels')
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'Daily Conversation']);

        $this->getJson("/game/levels/{$level->id}/questions")
            ->assertStatus(200)
            ->assertJsonCount(1, 'questions');
    }

    public function test_database_seeder_provides_playable_thematic_levels(): void
    {
        $this->seed();

        $response = $this->getJson('/game/levels')
            ->assertOk()
            ->assertJsonCount(7);

        $this->assertDatabaseHas('levels', ['title' => 'Animals']);
        $this->assertDatabaseHas('levels', ['title' => 'Adjectives']);

        $this->assertTrue(
            Level::withCount('questions')
                ->get()
                ->every(fn (Level $level) => $level->questions_count > 0)
        );
    }

    public function test_can_check_answer_via_game_endpoint(): void
    {
        $level = $this->createLevel();
        $question = Question::create([
            'level_id' => $level->id,
            'type' => 'vocab',
            'prompt_text' => 'Meaning of "Schedule"?',
            'correct_answer' => 'Jadwal',
            'base_points' => 100,
        ]);

        $this->postJson('/game/check-answer', [
            'question_id' => $question->id,
            'answer' => 'jadwal',
            'remaining_time' => 10,
            'current_lives' => 3,
            'current_streak' => 1,
        ])->assertStatus(200)
            ->assertJson([
                'is_correct' => true,
                'points_earned' => 140,
                'lives' => 3,
                'streak' => 2,
                'status' => 'playing',
            ]);
    }

    public function test_can_finish_game_and_view_leaderboard(): void
    {
        $level = $this->createLevel();

        $this->postJson('/game/finish', [
            'player_name' => 'Zahran',
            'level_id' => $level->id,
            'score' => 450,
            'correct_count' => 3,
            'status' => 'completed',
        ])->assertStatus(201);

        $this->getJson('/game/leaderboard')
            ->assertStatus(200)
            ->assertJsonFragment(['player_name' => 'Zahran', 'score' => 450]);
    }
}