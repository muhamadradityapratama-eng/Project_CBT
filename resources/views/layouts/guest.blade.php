<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · UKS Sehat</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/uks.css') }}?v=3">
</head>
<body class="auth-page">
    <a class="brand auth-brand" href="{{ route('home') }}"><span class="brand__mark">U</span><span class="brand__name">UKS<span>SEHAT</span></span></a>
    <main class="auth-shell">
        <div class="auth-intro">
            <span class="eyebrow">LAYANAN KESEHATAN SEKOLAH</span>
            <h1>@yield('headline')</h1>
            <p>Ruang sehat untuk pencatatan kunjungan, pemeriksaan, persediaan obat, dan informasi kesehatan sekolah.</p>
            <div class="auth-stamp"><span>UKS</span><span>TERDATA<br>TERJAGA</span></div>
        </div>
        <section class="auth-card">
            @if (session('info'))<div class="flash flash--info" role="status">{{ session('info') }}</div>@endif
            @yield('content')
        </section>
    </main>
    <footer class="auth-footer">UKS SEHAT <span>·</span> INFORMASI KESEHATAN SEKOLAH</footer>
</body>
</html>


