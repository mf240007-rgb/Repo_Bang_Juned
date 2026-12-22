<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateTeacherCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_teacher_with_a_hashed_password(): void
    {
        $this->artisan('teacher:create')
            ->expectsQuestion('Nama guru', 'New Teacher')
            ->expectsQuestion('Kata sandi (minimal 12 karakter)', 'a-very-secure-password')
            ->expectsQuestion('Ulangi kata sandi', 'a-very-secure-password')
            ->expectsOutputToContain('Akun guru New Teacher berhasil dibuat.')
            ->assertExitCode(0);

        $teacher = User::where('name', 'New Teacher')->firstOrFail();

        $this->assertTrue($teacher->is_teacher);
        $this->assertNull($teacher->email);
        $this->assertNotSame('a-very-secure-password', $teacher->password);
        $this->assertTrue(Hash::check('a-very-secure-password', $teacher->password));
    }

    public function test_it_rejects_a_password_shorter_than_twelve_characters(): void
    {
        $this->artisan('teacher:create')
            ->expectsQuestion('Nama guru', 'Short Password Teacher')
            ->expectsQuestion('Kata sandi (minimal 12 karakter)', 'short')
            ->expectsQuestion('Ulangi kata sandi', 'short')
            ->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['name' => 'Short Password Teacher']);
    }

    public function test_it_rejects_password_confirmation_that_does_not_match(): void
    {
        $this->artisan('teacher:create')
            ->expectsQuestion('Nama guru', 'Mismatched Password Teacher')
            ->expectsQuestion('Kata sandi (minimal 12 karakter)', 'a-very-secure-password')
            ->expectsQuestion('Ulangi kata sandi', 'a-different-password')
            ->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['name' => 'Mismatched Password Teacher']);
    }

    public function test_it_rejects_a_duplicate_teacher_name(): void
    {
        User::create([
            'name' => 'Existing Teacher',
            'password' => 'existing-secure-password',
            'is_teacher' => true,
        ]);

        $this->artisan('teacher:create')
            ->expectsQuestion('Nama guru', 'Existing Teacher')
            ->expectsQuestion('Kata sandi (minimal 12 karakter)', 'a-very-secure-password')
            ->expectsQuestion('Ulangi kata sandi', 'a-very-secure-password')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'name' => 'Existing Teacher',
            'is_teacher' => true,
        ]);
    }
}
