<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\CommissionService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected $orderService;
    protected $commissionService;
    protected $payment;

    public function __construct(
        OrderService $orderService,
        CommissionService $commissionService,
        PaymentService $payment
    ) {
        $this->orderService = $orderService;
        $this->commissionService = $commissionService;
        $this->payment = $payment;
    }

    public function products()
    {
        return view('member.products', [
            'products' => Product::all()
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'qty' => 'required|numeric|min:1'
        ]);

        $items = [
            [
                'product_id' => $request->product_id,
                'qty'        => $request->qty
            ]
        ];

        // Create pending order
        $order = $this->orderService->createOrder(Auth::id(), $items);

        // Request Snap Token from Midtrans
        $paymentData = $this->payment->createPayment($order);

        return view('member.payment', [
            'order'     => $order,
            'snapToken' => $paymentData['token']
        ]);
    }

    public function orders()
    {
        return view('member.orders', [
            'orders' => Auth::user()->orders()->latest()->get()
        ]);
    }
}
