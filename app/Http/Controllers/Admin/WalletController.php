<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\User;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $wallets = Wallet::with('user')->latest()->paginate(20);
        return view('admin.wallet.index', compact('wallets'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.wallet.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'amount' => 'required|numeric',
        ]);

        Wallet::create([
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'type' => 'admin_topup'
        ]);

        return redirect()->route('admin.wallet.index')
            ->with('success', 'Saldo berhasil ditambahkan');
    }

    public function show($id)
    {
        $wallet = Wallet::with('user')->findOrFail($id);
        return view('admin.wallet.show', compact('wallet'));
    }

    public function edit($id)
    {
        $wallet = Wallet::findOrFail($id);
        return view('admin.wallet.edit', compact('wallet'));
    }

    public function update(Request $request, $id)
    {
        $wallet = Wallet::findOrFail($id);

        $request->validate([
            'amount' => 'required|numeric',
        ]);

        $wallet->update([
            'amount' => $request->amount
        ]);

        return redirect()->route('admin.wallet.index')
            ->with('success', 'Saldo berhasil diperbarui');
    }

    public function destroy($id)
    {
        Wallet::destroy($id);
        return redirect()->route('admin.wallet.index')
            ->with('success', 'Data wallet berhasil dihapus');
    }
}
