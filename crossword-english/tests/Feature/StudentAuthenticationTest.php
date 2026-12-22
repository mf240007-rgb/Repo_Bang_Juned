<?php

namespace Tests\Feature;

use App\Models\GameSession;
use App\Models\Level;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_login_and_logout(): void
    {
        $this->post(route('student.register.store'), [
            'name' => 'EnglishLearner',
            'password' => 'a-very-secure-password',
            'password_confirmation' => 'a-very-secure-password',
        ])->assertRedirect(route('home'));

        $student = User::where('name', 'EnglishLearner')->firstOrFail();
        $this->assertAuthenticatedAs($student);
        $this->assertFalse($student->is_teacher);
        $this->assertNull($student->email);

        $this->post(route('student.logout'))
            ->assertRedirect(route('student.login'));
        $this->assertGuest();

        $this->post(route('student.login.store'), [
            'name' => 'EnglishLearner',
            'password' => 'a-very-secure-password',
        ])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_student_registration_rejects_duplicate_names_and_weak_passwords(): void
    {
        User::create([
            'name' => 'Existing',
            'password' => 'a-very-secure-password',
            'is_teacher' => false,
        ]);

        $this->from(route('student.register'))
            ->post(route('student.register.store'), [
                'name' => 'Existing',
                'password' => 'short',
                'password_confirmation' => 'not-the-same',
            ])
            ->assertRedirect(route('student.register'))
            ->assertSessionHasErrors(['name', 'password']);

        $this->assertGuest();
    }

    public function test_student_login_rejects_teacher_accounts(): void
    {
        User::create([
            'name' => 'Teacher',
            'password' => 'a-very-secure-password',
            'is_teacher' => true,
        ]);

        $this->from(route('student.login'))
            ->post(route('student.login.store'), [
                'name' => 'Teacher',
                'password' => 'a-very-secure-password',
            ])
            ->assertRedirect(route('student.login'))
            ->assertSessionHasErrors('name');

        $this->assertGuest();
    }

    public function test_logged_in_student_scores_are_saved_to_their_account_name(): void
    {
        $student = User::create([
            'name' => 'EnglishLearner',
            'password' => 'a-very-secure-password',
            'is_teacher' => false,
        ]);
        $level = Level::create([
            'title' => 'Daily Conversation',
            'description' => 'Level pengujian',
            'time_limit' => 30,
            'difficulty' => 'easy',
        ]);

        $this->actingAs($student)
            ->postJson('/game/finish', [
                'player_name' => 'SomeoneElse',
                'level_id' => $level->id,
                'score' => 450,
                'correct_count' => 3,
                'status' => 'completed',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('game_sessions', [
            'player_name' => 'EnglishLearner',
            'user_id' => $student->id,
            'score' => 450,
        ]);

        $this->assertTrue($student->gameSessions()->exists());
        $this->assertInstanceOf(User::class, GameSession::firstOrFail()->user);
    }

    public function test_student_auth_pages_offer_account_registration_and_login(): void
    {
        $this->get(route('student.login'))
            ->assertOk()
            ->assertSee('Nama pengguna')
            ->assertSee(route('student.register'));

        $this->get(route('student.register'))
            ->assertOk()
            ->assertSee('Minimal 12 karakter')
            ->assertSee(route('student.login'));
    }

    public function test_database_seeder_can_be_run_more_than_once(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('levels', 7);
    }
}
