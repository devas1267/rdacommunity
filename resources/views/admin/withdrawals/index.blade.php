@extends('layouts.app')

@section('content')
<h3>Withdrawal Requests</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>User</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Transaction ID</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($withdrawals as $w)
        <tr>
            <td>{{ $w->user->name }}<br>{{ $w->user->email }}</td>
            <td>Rp {{ number_format($w->amount, 2) }}</td>
            <td>{{ $w->status }}</td>
            <td>{{ $w->transaction_id }}</td>
            <td>
                @if ($w->status === 'Pending')
                <form action="{{ route('withdrawals.update', $w->id) }}" method="post">
                    @csrf @method('PUT')

                    <input type="hidden" name="transaction_id" value="ADMIN-MANUAL">

                    <button name="status" value="Approved" class="btn btn-success btn-sm">Approve</button>
                    <button name="status" value="Rejected" class="btn btn-danger btn-sm">Reject</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
