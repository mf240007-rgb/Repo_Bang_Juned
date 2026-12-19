<?php

namespace App\Services;

class GameEngineService
{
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

    /**
     * Hitung poin berdasarkan kebenaran jawaban, sisa waktu, dan streak.
     */
    public function calculateScore(
        bool $isCorrect,
        int $basePoints = 100,
        int $remainingTime = 0,
        int $currentStreak = 0
    ): int {
        if (!$isCorrect) {
            return 0;
        }

        $timeBonus = max(0, $remainingTime) * 2;
        $streakBonus = min($currentStreak, 5) * 20; // Maksimal bonus streak 100 poin

        return $basePoints + $timeBonus + $streakBonus;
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