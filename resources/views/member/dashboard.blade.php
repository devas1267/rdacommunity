@extends('layouts.app')

@section('content')
<h3>Member Dashboard</h3>

<div class="card p-3">
    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Referral Code:</strong> {{ $user->referral_code }}</p>
    <p><strong>Wallet Balance:</strong> Rp {{ number_format($wallet, 2) }}</p>
    <p><strong>Total Downlines:</strong> {{ $totalDownlines }}</p>
</div>
@endsection
