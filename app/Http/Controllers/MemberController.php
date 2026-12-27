<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\JsonResponse;

class MemberController extends Controller
{
    public function show(Member $member): JsonResponse
    {
        return response()-> json([
            'id' => $member->id,
            'name' => "{$member->first_name} {$member->last_name}"
        ]);
    }
}
