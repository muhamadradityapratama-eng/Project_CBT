<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'UKS Sehat') }}</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.gstatic.com/s/hostgrotesk/v5/co3BmWBnlCJ3U42vbbfdwMjZpFjm.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/uks.css') }}?v=2">
    <script src="{{ asset('js/uks.js') }}" defer></script>
</head>
<body>
    <header class="topbar" id="top-nav">
        <a class="brand" href="{{ route('home') }}" aria-label="UKS Sehat, beranda">
            <span class="brand__mark">U</span>
            <span class="brand__name">UKS<span>SEHAT</span></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Buka menu">
            <span></span><span></span>
        </button>
        <nav class="main-nav" id="main-navigation" aria-label="Navigasi utama">
            @if (auth()->user()->peran === 'siswa')
                <a class="nav-link {{ request()->routeIs('portal') ? 'is-active' : '' }}" href="{{ route('portal') }}">Beranda</a>
                <a class="nav-link" href="{{ route('portal') }}#kunjungan">Riwayat kunjungan</a>
                <a class="nav-link" href="{{ route('portal') }}#informasi">Informasi kesehatan</a>
            @else
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">Ringkasan</a>
                <a class="nav-link {{ request()->routeIs('records.index') && request()->route('resource') === 'kunjungan' ? 'is-active' : '' }}" href="{{ route('records.index', 'kunjungan') }}">Kunjungan</a>
                <a class="nav-link {{ request()->routeIs('records.index') && request()->route('resource') === 'siswa' ? 'is-active' : '' }}" href="{{ route('records.index', 'siswa') }}">Siswa</a>
                <a class="nav-link {{ request()->routeIs('records.index') && request()->route('resource') === 'obat' ? 'is-active' : '' }}" href="{{ route('records.index', 'obat') }}">Inventaris</a>
                <details class="nav-more">
                    <summary>Menu lainnya <span aria-hidden="true">⌄</span></summary>
                    <div class="nav-more__panel">
                        <span class="nav-more__label">LAYANAN</span>
                        <a href="{{ route('records.index', 'pemeriksaan') }}">Pemeriksaan</a>
                        <a href="{{ route('records.index', 'rujukan') }}">Rujukan</a>
                        <a href="{{ route('records.index', 'penilaian') }}">Penilaian layanan</a>
                        <span class="nav-more__label">DATA SEKOLAH</span>
                        <a href="{{ route('records.index', 'kelas') }}">Kelas</a>
                        <a href="{{ route('records.index', 'petugas') }}">Petugas UKS</a>
                        <span class="nav-more__label">OBAT</span>
                        <a href="{{ route('records.index', 'kategori-obat') }}">Kategori obat</a>
                        <a href="{{ route('records.index', 'pemasukan-obat') }}">Pemasukan obat</a>
                        <a href="{{ route('records.index', 'penggunaan-obat') }}">Penggunaan obat</a>
                        <span class="nav-more__label">PUBLIKASI</span>
                        <a href="{{ route('records.index', 'artikel') }}">Artikel kesehatan</a>
                        <a href="{{ route('records.index', 'pengumuman') }}">Pengumuman</a>
                        @if (auth()->user()->peran === 'admin')
                            <span class="nav-more__label">ADMINISTRASI</span>
                            <a href="{{ route('records.index', 'pengguna') }}">Akun pengguna</a>
                        @endif
                    </div>
                </details>
                <a class="button button--small nav-cta" href="{{ route('records.create', 'kunjungan') }}">+ Kunjungan baru</a>
            @endif
        </nav>
        <div class="account-menu">
            <span class="account-menu__name">{{ auth()->user()->nama }}</span>
            <span class="account-menu__role">{{ auth()->user()->peran === 'admin' ? 'ADMIN' : (auth()->user()->peran === 'petugas' ? 'PETUGAS UKS' : 'SISWA') }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit" aria-label="Keluar">Keluar <span aria-hidden="true">↗</span></button>
            </form>
        </div>
    </header>

    <main class="site-main">
        @if (session('info'))
            <div class="flash flash--info" role="status">{{ session('info') }}</div>
        @endif
        @if (session('success'))
            <div class="flash flash--success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash flash--error" role="alert">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer">
        <span>UKS SEHAT <span class="footer-dot">·</span> LAYANAN KESEHATAN SEKOLAH</span>
        <span>Data tersimpan dalam sistem sekolah</span>
    </footer>
</body>
</html>



