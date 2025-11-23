<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('member.wallet', [
            'wallet' => $user->wallet_balance,
            'commissions' => $user->commissions()->latest()->get(),
            'withdrawals' => $user->withdrawals()->latest()->get(),
        ]);
    }
}
