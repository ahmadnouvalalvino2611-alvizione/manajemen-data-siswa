
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · Manajemen Siswa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        if (localStorage.getItem('theme') === 'dark') document.documentElement.dataset.theme = 'dark';
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-shell">

<nav class="navbar navbar-expand-lg app-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
            <span>Manajemen<span class="brand-muted">Siswa</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi"><i class="bi bi-list"></i></button>

        <div class="collapse navbar-collapse" id="mainNavigation">
            <div class="navbar-nav ms-lg-5 me-auto gap-lg-2">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill me-2"></i>Dashboard</a>
                <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}"><i class="bi bi-people-fill me-2"></i>Data Siswa</a>
            </div>

            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <button class="btn theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" title="Mode gelap">
                    <i class="bi bi-moon-stars-fill"></i><span class="theme-label">Tema</span>
                </button>
                <div class="user-chip"><span class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span><span class="d-none d-sm-inline">{{ Auth::user()->name }}</span></div>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-logout" title="Keluar"><i class="bi bi-box-arrow-right"></i><span class="d-lg-none ms-2">Keluar</span></button></form>
            </div>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
