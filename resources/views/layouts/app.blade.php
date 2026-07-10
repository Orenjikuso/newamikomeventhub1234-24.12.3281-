<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - EventHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">EventHub</a>
        <div class="ms-auto">
            @guest
                <a class="btn btn-outline-dark" href="{{ route('login') }}">Login</a>
                <a class="btn btn-dark ms-2" href="{{ route('register') }}">Daftar</a>
            @else
                @if(Auth::user()->role === 'admin')
                    <a class="btn btn-outline-dark" href="{{ route('admin.dashboard') }}">Admin</a>
                @else
                    <a class="btn btn-outline-dark" href="{{ route('user.dashboard') }}">Dashboard</a>
                @endif
            @endguest
        </div>
    </div>
</nav>
<main class="py-4">
    @yield('content')
</main>
</body>
</html>
