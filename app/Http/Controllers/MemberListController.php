<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\View\View;

class MemberListController extends Controller
{
    public function __invoke(): View
    {
        $member = Member::query()
            ->with('tenant')
            ->withCount('encounters')
            ->withMax('encounters', 'service_date')
            ->orderBy('last_name')
            ->paginate(50);

        return View('members.index', ['members' => $member]);
    }
}
