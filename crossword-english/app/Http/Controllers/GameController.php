<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use App\Models\Level;
use App\Models\Question;
use App\Services\GameEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    private const QUESTIONS_PER_SESSION = 5;

    public function __construct(protected GameEngineService $engine) {}

    // Ambil daftar level untuk halaman utama
    public function levels()
    {
        return response()->json(Level::withCount('questions')->get());
    }

    // Ambil soal berdasarkan level
    public function questions(Level $level)
    {
        $questions = $level->questions()
            ->inRandomOrder()
            ->limit(self::QUESTIONS_PER_SESSION)
            ->get();

        if ($questions->count() < self::QUESTIONS_PER_SESSION) {
            return response()->json([
                'message' => 'Level ini membutuhkan minimal 5 soal sebelum bisa dimainkan.',
            ], 422);
        }

        $questions = $questions->map(function ($q) {
            return [
                'id' => $q->id,
                'type' => $q->type,
                'prompt_text' => $q->prompt_text,
                'options_json' => $q->options_json,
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
            $isCorrect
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
            'answers' => 'nullable|array|max:100',
            'answers.*.question_id' => 'required|integer|distinct|exists:questions,id',
            'answers.*.question_number' => 'required|integer|min:1|distinct',
            'answers.*.answer' => 'nullable|string|max:1000',
            'answers.*.remaining_time' => 'required|integer|min:0',
        ]);

        $student = $request->user() && ! $request->user()->is_teacher
            ? $request->user()
            : null;

        $level = Level::findOrFail($validated['level_id']);
        $answers = collect($validated['answers'] ?? []);
        $questions = Question::whereIn('id', $answers->pluck('question_id'))
            ->get()
            ->keyBy('id');

        if ($questions->count() !== $answers->count()) {
            throw ValidationException::withMessages([
                'answers' => 'Satu atau beberapa soal tidak ditemukan.',
            ]);
        }

        $orderedAnswers = $answers->sortBy('question_number')->values();
        $attempts = [];

        foreach ($orderedAnswers as $index => $answer) {
            $question = $questions->get($answer['question_id']);

            if ((int) $question->level_id !== (int) $level->id) {
                throw ValidationException::withMessages([
                    'answers' => 'Semua jawaban harus berasal dari level yang dimainkan.',
                ]);
            }

            if ((int) $answer['question_number'] !== $index + 1) {
                throw ValidationException::withMessages([
                    'answers' => 'Urutan nomor soal tidak valid.',
                ]);
            }

            if ((int) $answer['remaining_time'] > (int) $level->time_limit) {
                throw ValidationException::withMessages([
                    'answers' => 'Sisa waktu soal tidak valid.',
                ]);
            }

            $submittedAnswer = $answer['answer'] ?? '';
            $attempts[] = [
                'question_id' => $question->id,
                'question_number' => $answer['question_number'],
                'question_text' => $question->prompt_text,
                'submitted_answer' => $submittedAnswer,
                'correct_answer' => $question->correct_answer,
                'is_correct' => $this->engine->validateAnswer(
                    $submittedAnswer,
                    $question->correct_answer
                ),
                'time_spent_seconds' => (int) $level->time_limit - (int) $answer['remaining_time'],
            ];
        }

        $correctCount = count(array_filter($attempts, fn (array $attempt) => $attempt['is_correct']));

        $session = DB::transaction(function () use ($validated, $student, $attempts, $correctCount) {
            $session = GameSession::create([
                'player_name' => $student?->name ?? $validated['player_name'],
                'user_id' => $student?->id,
                'level_id' => $validated['level_id'],
                'score' => $validated['score'],
                'correct_count' => $attempts ? $correctCount : $validated['correct_count'],
                'status' => $validated['status'],
            ]);

            foreach ($attempts as $attempt) {
                $session->questionAttempts()->create($attempt);
            }

            return $session;
        });

        return response()->json([
            'message' => 'Skor berhasil disimpan',
            'data' => $session,
        ], 201);
    }

    public function studentReports()
    {
        $sessions = GameSession::with([
            'user:id,name',
            'level:id,title,difficulty',
            'questionAttempts',
        ])
            ->whereHas('user', fn ($query) => $query->where('is_teacher', false))
            ->orderByDesc('played_at')
            ->paginate(25);

        return response()->json($sessions);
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
