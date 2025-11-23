<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class NetworkController extends Controller
{
    public function index()
    {
        $members = User::where('role', 'member')->paginate(20);
        return view('admin.network.index', compact('members'));
    }

    public function show($id)
    {
        $member = User::findOrFail($id);
        $children = User::where('upline_id', $member->id)->get();
        return view('admin.network.show', compact('member', 'children'));
    }
}
