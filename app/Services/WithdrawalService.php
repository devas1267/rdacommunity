<?php

namespace App\Services;

use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class WithdrawalService
{
    /**
     * User request withdrawal
     */
    public function request(User $user, $amount)
    {
        if ($user->wallet_balance < $amount) {
            throw new \Exception("Insufficient wallet balance");
        }

        return DB::transaction(function () use ($user, $amount) {

            // Deduct balance
            $user->decrement('wallet_balance', $amount);

            // Create withdrawal record
            return Withdrawal::create([
                'user_id' => $user->id,
                'amount'  => $amount,
                'status'  => 'Pending',
            ]);
        });
    }

    /**
     * Admin approval
     */
    public function approve(Withdrawal $withdrawal, $transactionId)
    {
        $withdrawal->update([
            'status' => 'Approved',
            'transaction_id' => $transactionId,
        ]);
    }

    /**
     * Admin reject
     */
    public function reject(Withdrawal $withdrawal)
    {
        // Refund wallet
        $withdrawal->user->increment('wallet_balance', $withdrawal->amount);

        $withdrawal->update([
            'status' => 'Rejected',
        ]);
    }
}
