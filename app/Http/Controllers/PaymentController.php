<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\CommissionService;

class PaymentController extends Controller
{
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');

        // Validasi signature Midtrans
        $signature = hash('sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if ($signature !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Mengambil id order asli tanpa prefix RDA-
        $orderId = str_replace('RDA-', '', $request->order_id);
        $order = Order::find($orderId);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Update status order berdasarkan status transaksi Midtrans
        if ($request->transaction_status === 'settlement') {

            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'completed'
            ]);

            // Jalankan komisi 3 level
            app(CommissionService::class)->distribute($order);
        }

        return response()->json(['success' => true]);
    }
}
