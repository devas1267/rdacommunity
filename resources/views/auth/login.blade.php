@extends('layouts.app')

@section('content')
<h3>Login</h3>

@if($errors->any())
<div class="alert alert-danger">
    Invalid credentials
</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
    </div>

    <button class="btn btn-success">Login</button>

    <div class="mt-3">
        <a href="{{ route('password.request') }}">Forgot password?</a>
    </div>
</form>
@endsection
