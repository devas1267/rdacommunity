<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - RDA Community | @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">RDA Admin</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold' : '' }}">
                       Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.products.index') }}"
                       class="nav-link {{ request()->routeIs('admin.products.*') ? 'active fw-bold' : '' }}">
                       Products
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.members.index') }}"
                       class="nav-link {{ request()->routeIs('admin.members.*') ? 'active fw-bold' : '' }}">
                       Members
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.wallet.index') }}"
                       class="nav-link {{ request()->routeIs('admin.wallet.*') ? 'active fw-bold' : '' }}">
                       Wallet
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.network.index') }}"
                       class="nav-link {{ request()->routeIs('admin.network.*') ? 'active fw-bold' : '' }}">
                       Network
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                {{-- LINK EDIT PROFILE ADMIN --}}
                <li class="nav-item">
                    <a href="{{ route('admin.profile.edit') }}"
                       class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active fw-bold' : '' }}">
                       Edit Profile
                    </a>
                </li>

                <li class="nav-item ms-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-danger">Logout</button>
                    </form>
                </li>
            </ul>

        </div>
    </div>
</nav>

<div class="container mb-5">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
