@extends('layouts.app')

@section('content')
<h3>Order History</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>Rp {{ number_format($order->total_amount, 2) }}</td>
            <td>{{ $order->payment_status }}</td>
            <td>{{ $order->order_status }}</td>
            <td>{{ $order->created_at }}</td>
        </tr>
        @endforeach
    @endforeach
    </tbody>
</table>
@endsection
