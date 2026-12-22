<?php

namespace Tests\Feature;

use App\Models\Level;
use App\Models\Question;
use App\Models\User;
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

    private function createTeacher(): User
    {
        return User::create([
            'name' => 'Teacher',
            'email' => 'teacher@example.test',
            'password' => 'secure-password',
            'is_teacher' => true,
        ]);
    }

    public function test_can_create_and_list_questions(): void
    {
        $this->actingAs($this->createTeacher());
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
        $this->actingAs($this->createTeacher());

        $this->postJson('/questions', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['level_id', 'type', 'prompt_text', 'correct_answer']);
    }

    public function test_can_show_update_and_delete_question(): void
    {
        $this->actingAs($this->createTeacher());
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

    public function test_question_crud_requires_a_teacher_login(): void
    {
        $this->getJson('/questions')->assertUnauthorized();

        $this->get('/questions')->assertRedirect(route('login'));
    }

    public function test_guest_can_play_without_seeing_teacher_controls(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Login Guru')
            ->assertDontSee('id="tab-admin"')
            ->assertDontSee('id="question-form"')
            ->assertDontSee('id="view-admin"');
    }

    public function test_teacher_sees_question_management_tools(): void
    {
        $this->actingAs($this->createTeacher())
            ->get('/')
            ->assertOk()
            ->assertSee('Kelola Soal')
            ->assertSee('question-form');
    }

    public function test_logged_in_player_cannot_access_question_crud(): void
    {
        $player = User::create([
            'name' => 'Player',
            'email' => 'player@example.test',
            'password' => 'player-password',
            'is_teacher' => false,
        ]);

        $this->actingAs($player)
            ->getJson('/questions')
            ->assertForbidden();
    }

    public function test_teacher_can_sign_in_and_sign_out(): void
    {
        $teacher = $this->createTeacher();

        $this->post(route('teacher.login.store'), [
            'name' => $teacher->name,
            'password' => 'secure-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($teacher);

        $this->post(route('teacher.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_player_account_cannot_sign_in_to_teacher_workspace(): void
    {
        User::create([
            'name' => 'Player',
            'email' => 'player@example.test',
            'password' => 'player-password',
            'is_teacher' => false,
        ]);

        $this->from(route('login'))
            ->post(route('teacher.login.store'), [
                'name' => 'Player',
                'password' => 'player-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('name');

        $this->assertGuest();
    }

    public function test_teacher_can_register_with_username_and_password_without_email(): void
    {
        $this->post(route('teacher.register.store'), [
            'name' => 'New Teacher',
            'password' => 'a-very-secure-password',
            'password_confirmation' => 'a-very-secure-password',
        ])->assertRedirect(route('home'));

        $teacher = User::where('name', 'New Teacher')->firstOrFail();

        $this->assertAuthenticatedAs($teacher);
        $this->assertTrue($teacher->is_teacher);
        $this->assertNull($teacher->email);
        $this->assertNotSame('a-very-secure-password', $teacher->password);
    }

    public function test_teacher_registration_rejects_duplicate_names_and_weak_passwords(): void
    {
        $this->createTeacher();

        $this->from(route('teacher.register'))
            ->post(route('teacher.register.store'), [
                'name' => 'Teacher',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertRedirect(route('teacher.register'))
            ->assertSessionHasErrors(['name', 'password']);

        $this->assertGuest();
    }

    public function test_login_and_registration_pages_use_username_instead_of_email(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Nama pengguna')
            ->assertSee(route('teacher.register'))
            ->assertDontSee('Email guru');

        $this->get(route('teacher.register'))
            ->assertOk()
            ->assertSee('Nama pengguna')
            ->assertSee('Ulangi kata sandi')
            ->assertDontSee('type="email"', false);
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
