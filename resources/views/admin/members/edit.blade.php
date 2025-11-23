@extends('admin.layout')

@section('title', 'Edit Member')

@section('content')
<h3 class="mb-3">Edit Member</h3>

@if (session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('admin.members.update', $member->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" value="{{ old('name', $member->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $member->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $member->phone) }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
