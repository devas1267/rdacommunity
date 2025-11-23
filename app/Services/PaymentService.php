<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log; // ← BARIS INI WAJIB

class PaymentService
{
    public function __construct()
    {
        // Load config dari config/midtrans.php
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized', true);
        Config::$is3ds        = config('midtrans.is_3ds', true);

        // Fallback Testing Jika Key tidak terbaca
        if (!Config::$serverKey || str_contains(Config::$serverKey, 'xxxxx')) {
            // Optional: bisa dihapus setelah fix
            throw new Exception("Midtrans Server Key tidak terbaca. Pastikan .env sudah terisi dan jalankan: php artisan optimize:clear");
        }
    }

   public function createPayment(Order $order)
    {
        try {
            $params = [
                'transaction_details' => [
                    'order_id'     => 'RDA-' . $order->id,
                    'gross_amount' => (float) $order->total_amount,
                ],
                'customer_details' => [
                    'first_name'   => $order->user->name,
                    'email'        => $order->user->email,
                ],
                'item_details' => $order->details->map(function ($detail) {
                    return [
                        'id'       => $detail->product_id,
                        'price'    => (float) ($detail->subtotal / $detail->quantity),
                        'quantity' => (int) $detail->quantity,
                        'name'     => $detail->product->name,
                    ];
                })->toArray(),
            ];

            // Request Snap token
            $snapToken = Snap::getSnapToken($params);

            // Simpan snap token ke database
            $order->update([
                'snap_token' => $snapToken
            ]);

            return [
                'token' => $snapToken
            ];

        } catch (Exception $e) {
            // Tangani error Midtrans
            Log::error("Midtrans Snap Error: " . $e->getMessage());
            throw new Exception("Gagal membuat pembayaran Midtrans: " . $e->getMessage());
        }
    }
}
//         } catch (Exception $e) {

//     dd("MIDTRANS ERROR:", $e->getMessage());
    
//     logger()->error("Midtrans Snap Error: " . $e->getMessage());
// }
// try {
//     $snapToken = Snap::getSnapToken($params);

//     $order->update([
//         'snap_token' => $snapToken
//     ]);

//     return [
//         'token' => $snapToken
//     ];

// } catch (Exception $e) {

//     dd("MIDTRANS ERROR:", $e->getMessage());

//     logger()->error("Midtrans Snap Error: " . $e->getMessage());
// }


