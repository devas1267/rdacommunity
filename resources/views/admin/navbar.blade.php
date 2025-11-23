<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/admin/dashboard') }}">Admin Panel</a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="{{ url('/admin/members') }}">Members</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ url('/admin/settings') }}">Settings</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="{{ url('/logout') }}">Logout</a></li>
        </ul>
    </div>
</nav>
