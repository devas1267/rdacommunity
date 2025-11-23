<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OrderService;

class OrderApiController extends Controller
{
    protected $order;

    public function __construct(OrderService $order)
    {
        $this->order = $order;
    }

    public function store(Request $request)
    {
        $order = $this->order->createOrder(
            $request->user()->id,
            $request->items
        );

        return response()->json([
            'status' => 'ok',
            'order' => $order,
        ]);
    }
}
