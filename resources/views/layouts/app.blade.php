<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary-subtle py-3 mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold fs-5" href="{{ route('home') }}">
            Perpustakaan
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <div class="d-lg-flex align-items-lg-center gap-2 gap-lg-4 ms-auto mt-3 mt-lg-0">
                <ul class="navbar-nav align-items-lg-center gap-1 gap-lg-3 mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link px-1 py-2 {{ request()->routeIs('home') ? 'active text-white' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-1 py-2 {{ request()->routeIs('koleksi') ? 'active text-white' : '' }}" href="{{ route('koleksi') }}">
                            Koleksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-1 py-2 {{ request()->routeIs('layanan') ? 'active text-white' : '' }}" href="{{ route('layanan') }}">
                            Layanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-1 py-2 {{ request()->routeIs('profil') ? 'active text-white' : '' }}" href="{{ route('profil') }}">
                            Profil Developer
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link px-1 py-2 {{ request()->routeIs('admin.buku.*') ? 'active text-white' : '' }}" href="{{ route('admin.buku.index') }}">
                                Kelola Data Buku
                            </a>
                        </li>
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <span class="text-secondary small">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm rounded-2 px-3">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light text-dark fw-medium btn-sm rounded-2 px-3">
                            Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali inputan kamu:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>