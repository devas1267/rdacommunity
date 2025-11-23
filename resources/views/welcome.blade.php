@extends('layouts.app')

@section('content')
<div class="text-center p-5">
    <h1>Welcome to RDA Community</h1>
    <p>A simple MLM system using Laravel 12.</p>

    @guest
        <a href="/login" class="btn btn-primary">Login</a>
    @endguest

    @auth
        <a href="{{ route('member.dashboard') }}" class="btn btn-success">
            Go to Dashboard
        </a>
    @endauth
</div>
@endsection
