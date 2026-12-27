<?php

declare(strict_types=1);

namespace App\Services\Risk;

use App\Contracts\RiskScoreCalculator;
use App\Models\Member;

class HccCalculator implements RiskScoreCalculator
{
    private const BASE_SCORE = 0.35;

    public function calculate(Member $member): float
    {
        return self::BASE_SCORE;
    }
}
