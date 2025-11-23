@extends('layouts.app')

@section('content')
<h3>Wallet</h3>

<div class="card p-3 mb-4">
    <h4>Balance: Rp {{ number_format($wallet, 2) }}</h4>
</div>

<h4>Commission History</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Level</th>
            <th>Percentage</th>
            <th>Amount</th>
            <th>Order ID</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($commissions as $c)
        <tr>
            <td>{{ $c->level }}</td>
            <td>{{ $c->percentage }}%</td>
            <td>Rp {{ number_format($c->amount, 2) }}</td>
            <td>#{{ $c->source_order_id }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h4>Withdrawals</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Amount</th>
            <th>Status</th>
            <th>Reference</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($withdrawals as $w)
        <tr>
            <td>Rp {{ number_format($w->amount, 2) }}</td>
            <td>{{ $w->status }}</td>
            <td>{{ $w->transaction_id }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
