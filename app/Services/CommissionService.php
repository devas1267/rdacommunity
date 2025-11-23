<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Commission;

class CommissionService
{
    // Konfigurasi komisi unilevel 3 level
    const LEVELS = [
        1 => 20,  // Level 1: 20%
        2 => 5,   // Level 2: 5%
        3 => 2,   // Level 3: 2%
    ];

    /**
     * Distribute commission up to 3 levels
     */
    public function distribute(Order $order)
    {
        $user = $order->user;
        $upline = $user->sponsor;
        $level = 1;

        while ($upline && $level <= 3) {

            $percentage = self::LEVELS[$level];
            $amount = ($order->total_amount * $percentage) / 100;

            // Save commission record
            Commission::create([
                'user_id'         => $upline->id,
                'source_order_id' => $order->id,
                'level'           => $level,
                'percentage'      => $percentage,
                'amount'          => $amount,
            ]);

            // Add to wallet balance
            $upline->increment('wallet_balance', $amount);

            // Move to next upline
            $upline = $upline->sponsor;
            $level++;
        }
    }
}
