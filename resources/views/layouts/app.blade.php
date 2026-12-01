<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem UKS')</title>
    <link rel="stylesheet" href="{{ asset('css/uks.css') }}">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand-mark" aria-hidden="true">UKS</span>
            <span>
                <strong>Unit Kesehatan</strong>
                <small>Sekolah</small>
            </span>
        </a>

        <span class="nav-label">Menu utama</span>
        <nav class="nav" aria-label="Navigasi utama">
            <a class="{{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                <span class="icon" aria-hidden="true">D</span>
                <span>Dashboard</span>
            </a>
            <a class="{{ request()->is('siswa*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">
                <span class="icon" aria-hidden="true">S</span>
                <span>Data Siswa</span>
            </a>
            <a class="{{ request()->is('obat*') ? 'active' : '' }}" href="{{ route('obat.index') }}">
                <span class="icon" aria-hidden="true">O</span>
                <span>Data Obat</span>
            </a>
            <a class="{{ request()->is('kunjungan*') ? 'active' : '' }}" href="{{ route('kunjungan.index') }}">
                <span class="icon" aria-hidden="true">K</span>
                <span>Kunjungan UKS</span>
            </a>
        </nav>

        <div class="sidebar-note">Pencatatan kesehatan sekolah</div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="page-heading">
                <p class="eyebrow">Unit Kesehatan Sekolah</p>
                <h1>@yield('title')</h1>
            </div>
            <div class="date-card">
                <span class="date-dot" aria-hidden="true"></span>
                <span id="current-date">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
            @endif

            @yield('content')

            <footer class="footer">Sistem Informasi UKS · Zona waktu WITA</footer>
        </div>
    </main>
</div>

<script>
    const currentDate = document.getElementById('current-date');

    if (currentDate) {
        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar',
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric',
        });

        const updateCurrentDate = () => {
            currentDate.textContent = dateFormatter.format(new Date());
        };

        updateCurrentDate();
        window.setInterval(updateCurrentDate, 60_000);
    }
</script>
</body>
</html>
