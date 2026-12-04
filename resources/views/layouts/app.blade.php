<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BookSwap — Платформа обміну книгами')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdf6f9; }
        .navbar-bookswap { background-color: #9d2b5b; }
        .btn-bookswap { background-color: #b8326a; border-color: #b8326a; color: #fff; }
        .btn-bookswap:hover { background-color: #9d2b5b; border-color: #9d2b5b; color: #fff; }
        .badge-tag { background-color: #f3d1e0; color: #7a1c44; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-bookswap mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">BookSwap</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('books.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('books.index') }}">Книги</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('categories.index') }}">Категорії</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tags.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('tags.index') }}">Теги</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('books.create') }}" class="btn btn-light btn-sm fw-semibold">+ Додати книгу</a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link text-info fw-semibold">{{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Вийти</button>
                            </form>
                        </li>
                    @endauth
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Увійти</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Реєстрація</a></li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>