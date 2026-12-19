<?php

namespace Tests\Unit;

use App\Services\GameEngineService;
use PHPUnit\Framework\TestCase;

class GameEngineServiceTest extends TestCase
{
    private GameEngineService $engine;

    protected function setUp(): void
    {
        parent::setUp();
        $this->engine = new GameEngineService();
    }

    public function test_validate_answer_matches_case_and_extra_spaces(): void
    {
        $result = $this->engine->validateAnswer('  i   GO to   Campus  ', 'I go to campus');
        $this->assertTrue($result);
    }

    public function test_validate_answer_returns_false_for_empty_input(): void
    {
        $this->assertFalse($this->engine->validateAnswer('   ', 'Jadwal'));
    }

    public function test_validate_answer_returns_false_for_wrong_answer(): void
    {
        $this->assertFalse($this->engine->validateAnswer('Ruangan', 'Jadwal'));
    }

    public function test_calculate_score_includes_time_and_streak_bonus(): void
    {
        // base 100 + (10 * 2) + (3 * 20) = 180
        $score = $this->engine->calculateScore(true, 100, 10, 3);
        $this->assertSame(180, $score);
    }

    public function test_calculate_score_returns_zero_when_incorrect(): void
    {
        $score = $this->engine->calculateScore(false, 100, 15, 4);
        $this->assertSame(0, $score);
    }

    public function test_update_player_state_triggers_game_over_when_lives_reach_zero(): void
    {
        $correctState = $this->engine->updatePlayerState(3, 1, true);
        $this->assertSame(['lives' => 3, 'streak' => 2, 'status' => 'playing'], $correctState);

        $wrongState = $this->engine->updatePlayerState(1, 2, false);
        $this->assertSame(['lives' => 0, 'streak' => 0, 'status' => 'game_over'], $wrongState);
    }
}