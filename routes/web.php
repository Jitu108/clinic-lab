<?php

use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberListController;
use App\Http\Controllers\MemberRiskScoreController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/members', MemberListController::class)->name('members.index');
Route::get('members/{member}', [MemberController::class, 'show'])->name('member.show');
Route::get('members/{member}/risk-score', MemberRiskScoreController::class)->name('members.risk-score');
