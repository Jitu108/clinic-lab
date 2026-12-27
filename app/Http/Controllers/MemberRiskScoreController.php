<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\RiskScoreCalculator;
use App\Models\Member;
use Illuminate\Http\JsonResponse;

final class MemberRiskScoreController extends Controller
{
    public function __construct(private RiskScoreCalculator $calculator){}

    public function __invoke(Member $member)
    {
        return response()->json([
            'member_id' => $member->id,
            'risk_score' => $this->calculator->calculate($member)
        ]);
    }
}
