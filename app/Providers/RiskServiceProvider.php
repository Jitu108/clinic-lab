<?php

namespace App\Providers;

use App\Contracts\RiskScoreCalculator;
use App\Services\Risk\HccCalculator;
use Illuminate\Support\ServiceProvider;

class RiskServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(RiskScoreCalculator::class, HccCalculator::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
