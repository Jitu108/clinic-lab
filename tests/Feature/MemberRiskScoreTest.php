<?php

declare(strict_types=1);

use App\Contracts\RiskScoreCalculator;
use App\Models\Member;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MemberRiskScoreTest extends TestCase
{
    use DatabaseTransactions;

    public function test_it_uses_whatever_calculator_the_container_provides(): void
    {
        $member = Member::create(['first_name' => 'Test', 'last_name' => 'Member']);

        $this->app->instance(RiskScoreCalculator::class, new class implements RiskScoreCalculator
        {
            #[Override]
            public function calculate(Member $member): float
            {
                return 9.99;
            }
        });

        $this->getJson(route('members.risk-score', $member))
            ->assertOk()
            ->assertJson(['risk_score' => 9.99]);
    }
}
