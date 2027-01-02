<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

final class DateHelper
{
    public static function formatDate(CarbonInterface|string|null $date): ?string
    {
        if($date === null || $date === '')
        {
            return null;
        }

        return Carbon::parse($date)->format('m/d/Y');
    }
}
