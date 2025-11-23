@extends('layouts.admin')
@section('title', 'Products')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Products</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr class="text-center">
            <th width="50">#</th>
            <th>Cover</th>
            <th>Name</th>
            <th>Price</th>
            <th>CV</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($products as $product)
        <tr class="text-center">
            <td>{{ $loop->iteration }}</td>
            <td>
                    @if($product->cover_image)
            <img src="{{ asset('storage/'.$product->cover_image) }}" width="50">
        @else
            <span class="text-muted">No image</span>
        @endif

            </td>
            <td class="text-start">{{ $product->name }}</td>

            {{-- PRICE with thousand separator + 2 decimals --}}
            <td>Rp {{ number_format($product->price, 2, ',', '.') }}</td>

            {{-- CV with thousand separator + 2 decimals --}}
            <td>{{ number_format($product->commissionable_value, 2, ',', '.') }}</td>

            <td>
                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.products.destroy', $product->id) }}"
                      method="POST"
                      style="display:inline-block"
                      onsubmit="return confirm('Delete this product?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center text-muted">No products found</td>
        </tr>
    @endforelse
    </tbody>
</table>
@endsection
