<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Ngobar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary">
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">Ngobar</a>
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex gap-3">
                    <a class="text-decoration-none" href="{{ route('rayon.index') }}">Rayon</a>
                    <a class="text-decoration-none" href="{{ route('rombel.index') }}">Rombel</a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm" type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </nav>
    <main class="container py-5">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
