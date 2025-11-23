<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NetworkController extends Controller
{
    public function tree()
    {
        $user = Auth::user();

        $level1 = $user->downlines()->with(['downlines' => function ($q) {
            $q->with('downlines');
        }])->get();

        return view('member.network', compact('level1'));
    }
}
