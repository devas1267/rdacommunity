@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Dashboard Admin</h1>
    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong></p>

    <div class="mt-4">
        <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
            Kelola Produk
        </a>
    </div>
</div>
@endsection
