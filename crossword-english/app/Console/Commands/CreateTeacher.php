<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateTeacher extends Command
{
    protected $signature = 'teacher:create';

    protected $description = 'Create a teacher account for managing the question bank';

    public function handle(): int
    {
        $name = $this->ask('Nama guru');
        $password = $this->secret('Kata sandi (minimal 12 karakter)');
        $passwordConfirmation = $this->secret('Ulangi kata sandi');

        $validator = Validator::make([
            'name' => $name,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'password' => $password,
            'is_teacher' => true,
        ]);

        $this->info("Akun guru {$name} berhasil dibuat.");

        return self::SUCCESS;
    }
}
