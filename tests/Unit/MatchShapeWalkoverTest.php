<?php

namespace Tests\Unit;

use App\Services\Tournated\MatchShape;
use Tests\TestCase;

class MatchShapeWalkoverTest extends TestCase
{
    private function row(array $over = []): array
    {
        return array_merge([
            'match_id' => 1, 'status' => 'completed', 'winner_side' => 2, 'sets' => [],
            'is_bye' => false, 'is_walkover' => false, 'is_disqualified' => false,
            'updated_at' => '2026-12-12T13:00:00Z',
        ], $over);
    }

    public function test_completed_match_with_winner_and_no_score_is_a_walkover(): void
    {
        $this->assertTrue(MatchShape::fromApi($this->row())['is_walkover']);
    }

    public function test_played_match_is_not_a_walkover(): void
    {
        $m = MatchShape::fromApi($this->row(['sets' => [['side1' => 3, 'side2' => 9]]]));
        $this->assertFalse($m['is_walkover']);
    }

    public function test_unplayed_or_bye_or_disqualified_is_not_an_implied_walkover(): void
    {
        $this->assertFalse(MatchShape::fromApi($this->row(['status' => 'upcoming', 'winner_side' => null]))['is_walkover']);
        $this->assertFalse(MatchShape::fromApi($this->row(['is_bye' => true]))['is_walkover']);
        $this->assertFalse(MatchShape::fromApi($this->row(['is_disqualified' => true]))['is_walkover']);
    }

    public function test_explicit_api_flag_still_wins(): void
    {
        $this->assertTrue(MatchShape::fromApi($this->row(['is_walkover' => true, 'winner_side' => null, 'status' => 'upcoming']))['is_walkover']);
    }
}
