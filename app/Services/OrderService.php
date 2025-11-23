<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create order + details
     */
    public function createOrder($userId, $items)
    {
        return DB::transaction(function () use ($userId, $items) {

            $total = 0;

            // Calculate total
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                $total += $product->price * $item['qty'];
            }

            // Create order
            $order = Order::create([
                'user_id'        => $userId,
                'total_amount'   => $total,
                'payment_status' => 'pending',
                'order_status'   => 'pending',
            ]);

            // Create order details
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);

                OrderDetail::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $item['qty'],
                    'subtotal'   => $product->price * $item['qty'],
                ]);
            }

            return $order;
        });
    }
}
