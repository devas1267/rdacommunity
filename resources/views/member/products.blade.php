@extends('layouts.app')

@section('content')
<h3>Products</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>Rp {{ number_format($p->price, 2) }}</td>
            <td>
                <form method="POST" action="{{ route('member.checkout') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                    <input type="number" name="qty" class="form-control mb-2" value="1" min="1" style="width:85px;">
                    <button class="btn btn-success btn-sm">Checkout</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
