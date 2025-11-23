@extends('layouts.app')

@section('content')
<h3>Register</h3>

<form method="POST" action="{{ route('register') }}">
    @csrf

    @if($referral)
        <div class="alert alert-info">
            Joining under sponsor referral: <strong>{{ $referral }}</strong>
        </div>
        <input type="hidden" name="referral_code" value="{{ $referral }}">
    @endif

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
        
    </div>

    <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    <button class="btn btn-primary">Register</button>
</form>
@endsection
