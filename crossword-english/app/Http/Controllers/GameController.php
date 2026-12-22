<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use App\Models\Level;
use App\Models\Question;
use App\Services\GameEngineService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function __construct(protected GameEngineService $engine) {}

    // Ambil daftar level untuk halaman utama
    public function levels()
    {
        return response()->json(Level::withCount('questions')->get());
    }

    // Ambil soal berdasarkan level
    public function questions(Level $level)
    {
        $questions = $level->questions()->inRandomOrder()->get()->map(function ($q) {
            return [
                'id' => $q->id,
                'type' => $q->type,
                'prompt_text' => $q->prompt_text,
                'options_json' => $q->options_json,
                'base_points' => $q->base_points,
            ];
        });

        return response()->json([
            'level' => $level,
            'questions' => $questions,
        ]);
    }

    // Validasi jawaban pemain
    public function checkAnswer(Request $request)
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer' => 'nullable|string',
            'remaining_time' => 'required|integer|min:0',
            'current_lives' => 'required|integer|min:0',
            'current_streak' => 'required|integer|min:0',
        ]);

        $question = Question::findOrFail($validated['question_id']);
        $isCorrect = $this->engine->validateAnswer(
            $validated['answer'] ?? '',
            $question->correct_answer
        );

        $pointsEarned = $this->engine->calculateScore(
            $isCorrect,
            $question->base_points,
            $validated['remaining_time'],
            $validated['current_streak']
        );

        $state = $this->engine->updatePlayerState(
            $validated['current_lives'],
            $validated['current_streak'],
            $isCorrect
        );

        return response()->json([
            'is_correct' => $isCorrect,
            'correct_answer' => $question->correct_answer,
            'points_earned' => $pointsEarned,
            'lives' => $state['lives'],
            'streak' => $state['streak'],
            'status' => $state['status'],
        ]);
    }

    // Simpan hasil sesi permainan
    public function finish(Request $request)
    {
        $validated = $request->validate([
            'player_name' => [
                'nullable',
                'string',
                'max:100',
                Rule::requiredIf(! $request->user() || $request->user()->is_teacher),
            ],
            'level_id' => 'required|exists:levels,id',
            'score' => 'required|integer|min:0',
            'correct_count' => 'required|integer|min:0',
            'status' => 'required|in:completed,game_over',
        ]);

        $student = $request->user() && ! $request->user()->is_teacher
            ? $request->user()
            : null;

        $session = GameSession::create([
            ...$validated,
            'player_name' => $student?->name ?? $validated['player_name'],
            'user_id' => $student?->id,
        ]);

        return response()->json([
            'message' => 'Skor berhasil disimpan',
            'data' => $session,
        ], 201);
    }

    // Leaderboard 10 besar
    public function leaderboard()
    {
        $topScores = GameSession::with('level')
            ->orderByDesc('score')
            ->limit(10)
            ->get();

        return response()->json($topScores);
    }
}
