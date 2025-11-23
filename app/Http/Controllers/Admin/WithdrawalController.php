<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Services\WithdrawalService;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index()
    {
        return view('admin.withdrawals.index', [
            'withdrawals' => Withdrawal::latest()->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $service = new WithdrawalService();

        if ($request->status === 'Approved') {
            $service->approve($withdrawal, $request->transaction_id ?? 'ADMIN-MANUAL');
        }

        if ($request->status === 'Rejected') {
            $service->reject($withdrawal);
        }

        return back()->with('success', 'Withdrawal updated.');
    }
}
