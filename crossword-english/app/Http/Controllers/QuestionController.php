<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Question;
use App\Services\GameEngineService;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    // READ: Tampilkan semua soal beserta levelnya
    public function index()
    {
        $questions = Question::with('level')->latest()->get();
        return response()->json($questions);
    }

    // CREATE: Tambah soal baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'level_id' => 'required|exists:levels,id',
            'type' => 'required|in:scramble,vocab',
            'prompt_text' => 'required|string',
            'correct_answer' => 'required|string',
            'options_json' => 'nullable|array',
        ]);

        $validated['base_points'] = GameEngineService::POINTS_PER_CORRECT_ANSWER;
        $question = Question::create($validated);

        return response()->json([
            'message' => 'Soal berhasil ditambahkan',
            'data' => $question,
        ], 201);
    }

    // READ: Detail satu soal
    public function show(Question $question)
    {
        return response()->json($question->load('level'));
    }

    // UPDATE: Ubah soal
    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'level_id' => 'sometimes|exists:levels,id',
            'type' => 'sometimes|in:scramble,vocab',
            'prompt_text' => 'sometimes|string',
            'correct_answer' => 'sometimes|string',
            'options_json' => 'nullable|array',
        ]);

        $validated['base_points'] = GameEngineService::POINTS_PER_CORRECT_ANSWER;
        $question->update($validated);

        return response()->json([
            'message' => 'Soal berhasil diperbarui',
            'data' => $question,
        ]);
    }

    // DELETE: Hapus soal
    public function destroy(Question $question)
    {
        $question->delete();

        return response()->json([
            'message' => 'Soal berhasil dihapus',
        ]);
    }
}