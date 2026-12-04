<!DOCTYPE html>
<html lang="id">
<head>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Katalog Lampu')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <form action="{{ route('admin.logout') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger">
        Logout
    </button>
</form>

<nav class="navbar">
    <a href="{{ route('lamp.index') }}" class="logo">
        LUMINA<span>.</span>
    </a>

    <div class="nav-links">
        <a href="{{ route('lamp.index') }}">Beranda</a>
        <a href="{{ route('lamp.index') }}">Katalog</a>
        <a href="{{ route('lamp.create') }}">Tambah Lampu</a>
        <a href="{{ route('lamp.compare') }}">Perbandingan</a>
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

<footer>
    <p>© {{ date('Y') }} LUMINA. Katalog Lampu.</p>
</footer>

</body>
</html>