<?php

namespace App\Services;

class GameEngineService
{
    public const POINTS_PER_CORRECT_ANSWER = 20;

    /**
     * Normalisasi dan validasi jawaban pemain terhadap kunci jawaban.
     */
    public function validateAnswer(string $userAnswer, string $correctAnswer): bool
    {
        $normalizedUser = strtolower(preg_replace('/\s+/', ' ', trim($userAnswer)));
        $normalizedCorrect = strtolower(preg_replace('/\s+/', ' ', trim($correctAnswer)));

        if ($normalizedUser === '') {
            return false;
        }

        return $normalizedUser === $normalizedCorrect;
    }

    public function calculateScore(bool $isCorrect): int
    {
        return $isCorrect ? self::POINTS_PER_CORRECT_ANSWER : 0;
    }

    /**
     * Perbarui state permainan (nyawa, streak, status game_over / playing).
     */
    public function updatePlayerState(int $currentLives, int $currentStreak, bool $isCorrect): array
    {
        if ($isCorrect) {
            return [
                'lives' => $currentLives,
                'streak' => $currentStreak + 1,
                'status' => 'playing',
            ];
        }

        $newLives = max(0, $currentLives - 1);

        return [
            'lives' => $newLives,
            'streak' => 0,
            'status' => $newLives === 0 ? 'game_over' : 'playing',
        ];
    }
}