<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_question_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('question_number');
            $table->text('question_text');
            $table->text('submitted_answer')->nullable();
            $table->text('correct_answer');
            $table->boolean('is_correct');
            $table->unsignedInteger('time_spent_seconds');
            $table->timestamps();

            $table->unique(['game_session_id', 'question_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_question_attempts');
    }
};
