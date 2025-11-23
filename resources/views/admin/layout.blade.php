<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @include('admin.navbar') {{-- opsional --}}
    <div class="py-4">
        @yield('content')
    </div>
</body>
</html>
