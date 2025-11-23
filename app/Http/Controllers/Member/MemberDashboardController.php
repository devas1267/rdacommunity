<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('member.dashboard', [
            'user' => $user,
            'wallet' => $user->wallet_balance,
            'totalDownlines' => $user->downlines()->count(),
        ]);
    }
}
