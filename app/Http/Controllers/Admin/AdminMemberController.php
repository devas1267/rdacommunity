<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminMemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $members = User::when($search, function($query) use ($search) {
                $query->where('name', 'LIKE', "%$search%")
                      ->orWhere('email', 'LIKE', "%$search%");
            })
            ->orderBy('id', 'DESC')
            ->paginate(10)
            ->withQueryString();

        return view('admin.members.index', compact('members', 'search'));
    }

    public function edit($id)
    {
        if ($id == auth()->id()) {
            return back()->with('error', 'Akun admin yang sedang login tidak bisa diedit di sini.');
        }

        $member = User::findOrFail($id);
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        if ($id == auth()->id()) {
            return back()->with('error', 'Akun admin yang sedang login tidak bisa diupdate di sini.');
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20'
        ]);

        $member = User::findOrFail($id);
        $member->update($request->only('name', 'email', 'phone'));

        return redirect()->route('admin.members.index')
            ->with('success', 'Data member berhasil diperbarui');
    }

    public function destroy($id)
    {
        if ($id == auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun admin yang sedang login.');
        }

        $member = User::findOrFail($id);
        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', 'Member berhasil dihapus');
    }
}
