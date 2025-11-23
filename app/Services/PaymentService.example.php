<?php

namespace App\Services;

use App\Models\Order;

class PaymentService
{
    /**
     * Create transaction (stub)
     * Replace with Midtrans/Xendit real code
     */
    public function createPayment(Order $order)
    {
        return [
            'status' => 'ok',
            'message' => 'Payment request stub (Midtrans/Xendit)',
            'order_id' => $order->id,
            'amount' => $order->total_amount,
        ];
    }

    /**
     * Handle webhook callback
     */
    public function handleCallback($payload)
    {
        $order = Order::find($payload['order_id']);

        if (!$order) {
            return false;
        }

        $order->update([
            'payment_status' => 'paid',
            'order_status'   => 'completed',
        ]);

        return $order;
    }
}
