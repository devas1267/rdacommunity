<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name', 'RDA Community') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
          
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">{{ config('app.name', 'RDA') }}</a>

        <ul class="navbar-nav ms-auto">
            @auth
                <li class="nav-item"><a href="{{ route('member.dashboard') }}" class="nav-link">Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('member.products') }}" class="nav-link">Products</a></li>
                <li class="nav-item"><a href="{{ route('member.wallet') }}" class="nav-link">Wallet</a></li>
                <li class="nav-item"><a href="{{ route('member.network') }}" class="nav-link">Network</a></li>
                <li class="nav-item">
                    <form action="/logout" method="post">@csrf <button class="btn btn-link nav-link">Logout</button></form>
                </li>
            @endauth
        </ul>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
