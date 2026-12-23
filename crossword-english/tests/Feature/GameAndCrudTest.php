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

    private function createStudent(): User
    {
        return User::create([
            'name' => 'Player',
            'password' => 'player-password',
            'is_teacher' => false,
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

        $this->assertDatabaseHas('questions', [
            'id' => $response->json('data.id'),
            'base_points' => 20,
        ]);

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

    public function test_guest_sees_login_choices_instead_of_the_game(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Login sebagai guru')
            ->assertSee('Login sebagai siswa')
            ->assertDontSee('lq-level-card')
            ->assertDontSee('id="tab-admin"')
            ->assertDontSee('id="question-form"')
            ->assertDontSee('id="view-admin"');
    }

    public function test_guest_must_log_in_before_using_game_endpoints(): void
    {
        $this->getJson('/game/levels')->assertUnauthorized();
        $this->postJson('/game/check-answer', [])->assertUnauthorized();
    }

    public function test_teacher_sees_question_management_tools(): void
    {
        $this->actingAs($this->createTeacher())
            ->get('/')
            ->assertOk()
            ->assertSee('Kelola Soal')
            ->assertSee('question-form')
            ->assertSee('Data Siswa')
            ->assertDontSee('id="tab-play"', false);
    }

    public function test_student_view_keeps_game_tabs_without_teacher_reports(): void
    {
        $this->actingAs($this->createStudent())
            ->get('/')
            ->assertOk()
            ->assertSee('id="tab-play"', false)
            ->assertDontSee('id="tab-student-reports"', false);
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

    public function test_teacher_registration_is_not_available_to_the_public(): void
    {
        $this->get('/teacher/register')->assertNotFound();

        $this->post('/teacher/register', [
            'name' => 'New Teacher',
            'password' => 'a-very-secure-password',
            'password_confirmation' => 'a-very-secure-password',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['name' => 'New Teacher']);
        $this->assertGuest();
    }

    public function test_teacher_login_has_no_public_registration_link(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Nama pengguna')
            ->assertSee('Hubungi pihak sekolah')
            ->assertDontSee('Buat akun guru')
            ->assertDontSee('teacher/register')
            ->assertDontSee('Email guru');
    }

    public function test_can_fetch_levels_and_questions_for_game(): void
    {
        $this->actingAs($this->createStudent());
        $level = $this->createLevel();
        foreach (range(1, 6) as $number) {
            Question::create([
                'level_id' => $level->id,
                'type' => 'scramble',
                'prompt_text' => "Susun kata {$number}",
                'correct_answer' => "Answer {$number}",
                'options_json' => ['Answer', (string) $number],
                'base_points' => 100,
            ]);
        }

        $this->getJson('/game/levels')
            ->assertStatus(200)
            ->assertJsonFragment(['title' => 'Daily Conversation']);

        $this->getJson("/game/levels/{$level->id}/questions")
            ->assertStatus(200)
            ->assertJsonCount(5, 'questions');
    }

    public function test_level_needs_at_least_five_questions_to_start_a_session(): void
    {
        $this->actingAs($this->createStudent());
        $level = $this->createLevel();
        foreach (range(1, 4) as $number) {
            Question::create([
                'level_id' => $level->id,
                'type' => 'vocab',
                'prompt_text' => "Question {$number}",
                'correct_answer' => "Answer {$number}",
            ]);
        }

        $this->getJson("/game/levels/{$level->id}/questions")
            ->assertStatus(422)
            ->assertJsonPath('message', 'Level ini membutuhkan minimal 5 soal sebelum bisa dimainkan.');
    }

    public function test_database_seeder_provides_playable_thematic_levels(): void
    {
        $this->actingAs($this->createStudent());
        $this->seed();

        $response = $this->getJson('/game/levels')
            ->assertOk()
            ->assertJsonCount(7);

        $this->assertDatabaseHas('levels', ['title' => 'Animals']);
        $this->assertDatabaseHas('levels', ['title' => 'Adjectives']);

        $this->assertTrue(
            Level::withCount('questions')
                ->get()
                ->every(fn (Level $level) => $level->questions_count >= 5)
        );
    }

    public function test_can_check_answer_via_game_endpoint(): void
    {
        $this->actingAs($this->createStudent());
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
                'points_earned' => 20,
                'lives' => 3,
                'streak' => 2,
                'status' => 'playing',
            ]);
    }

    public function test_can_finish_game_and_view_leaderboard(): void
    {
        $this->actingAs($this->createStudent());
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
            ->assertJsonFragment(['player_name' => 'Player', 'score' => 450]);
    }

    public function test_game_finish_saves_question_answers_for_teacher_reports(): void
    {
        $student = $this->createStudent();
        $level = $this->createLevel();
        $firstQuestion = Question::create([
            'level_id' => $level->id,
            'type' => 'vocab',
            'prompt_text' => 'Capital of France?',
            'correct_answer' => 'Paris',
            'base_points' => 100,
        ]);
        $secondQuestion = Question::create([
            'level_id' => $level->id,
            'type' => 'vocab',
            'prompt_text' => 'Capital of England?',
            'correct_answer' => 'London',
            'base_points' => 100,
        ]);

        $this->actingAs($student)
            ->postJson('/game/finish', [
                'level_id' => $level->id,
                'score' => 100,
                'correct_count' => 2,
                'status' => 'completed',
                'answers' => [
                    [
                        'question_id' => $firstQuestion->id,
                        'question_number' => 1,
                        'answer' => 'Paris',
                        'remaining_time' => 23,
                    ],
                    [
                        'question_id' => $secondQuestion->id,
                        'question_number' => 2,
                        'answer' => 'Not London',
                        'remaining_time' => 10,
                    ],
                ],
            ])
            ->assertCreated();

        $this->assertDatabaseHas('game_sessions', [
            'user_id' => $student->id,
            'correct_count' => 1,
        ]);
        $this->assertDatabaseHas('game_question_attempts', [
            'question_id' => $firstQuestion->id,
            'question_number' => 1,
            'is_correct' => true,
            'time_spent_seconds' => 7,
        ]);
        $this->assertDatabaseHas('game_question_attempts', [
            'question_id' => $secondQuestion->id,
            'question_number' => 2,
            'submitted_answer' => 'Not London',
            'correct_answer' => 'London',
            'is_correct' => false,
            'time_spent_seconds' => 20,
        ]);

        $this->actingAs($student)
            ->getJson('/game/student-reports')
            ->assertForbidden();

        $this->actingAs($this->createTeacher())
            ->getJson('/game/student-reports')
            ->assertOk()
            ->assertJsonPath('data.0.user.name', 'Player')
            ->assertJsonPath('data.0.level.difficulty', 'easy')
            ->assertJsonPath('data.0.correct_count', 1)
            ->assertJsonPath('data.0.question_attempts.0.is_correct', true)
            ->assertJsonPath('data.0.question_attempts.1.is_correct', false)
            ->assertJsonPath('data.0.question_attempts.1.time_spent_seconds', 20);
    }

    public function test_game_finish_rejects_answers_from_a_different_level(): void
    {
        $student = $this->createStudent();
        $level = $this->createLevel();
        $otherLevel = Level::create([
            'title' => 'Other Level',
            'description' => 'Other level for validation',
            'time_limit' => 30,
            'difficulty' => 'medium',
        ]);
        $question = Question::create([
            'level_id' => $otherLevel->id,
            'type' => 'vocab',
            'prompt_text' => 'Question from another level',
            'correct_answer' => 'Answer',
            'base_points' => 100,
        ]);

        $this->actingAs($student)
            ->postJson('/game/finish', [
                'level_id' => $level->id,
                'score' => 0,
                'correct_count' => 0,
                'status' => 'game_over',
                'answers' => [[
                    'question_id' => $question->id,
                    'question_number' => 1,
                    'answer' => 'Answer',
                    'remaining_time' => 20,
                ]],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('answers');

        $this->assertDatabaseCount('game_sessions', 0);
    }
}
