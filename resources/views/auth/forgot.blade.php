@extends('layouts.app')

@section('content')
<h3>Forgot Password</h3>

@if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <button class="btn btn-primary">Send Reset Link</button>
</form>
@endsection
