<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function showForm($referral = null)
    {
        return view('auth.register', [
            'referral' => $referral
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'referral_code' => 'nullable|string'
        ]);

        // cari sponsor berdasarkan referral code
        $sponsor = null;
        if ($request->referral_code) {
            $sponsor = User::where('referral_code', $request->referral_code)->first();
        }

        $user = User::create([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password'      => Hash::make($data['password']),
            'referral_code' => strtoupper(substr(uniqid(), -6)),
            'sponsor_id'    => $sponsor ? $sponsor->id : null,
        ]);

        auth()->login($user);

        return redirect()->route('member.dashboard');
    }
}
