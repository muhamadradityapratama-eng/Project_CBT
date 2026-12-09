@extends('layouts.app')

@section('title', 'Ringkasan UKS')

@section('content')
    <section class="page-intro">
        <div>
            <span class="eyebrow">RUANG LAYANAN KESEHATAN SEKOLAH</span>
            <h1>UKS, lebih<br>tertata.</h1>
        </div>
        <div class="page-intro__aside">
            <p>Ringkasan layanan hari ini, catatan kunjungan siswa, dan persediaan obat UKS.</p>
            <a class="text-link" href="{{ route('records.create', 'kunjungan') }}">Catat kunjungan <span aria-hidden="true">↗</span></a>
        </div>
    </section>

    <section class="dark-panel" aria-label="Ringkasan layanan">
        <div class="dark-panel__lead">
            <span class="eyebrow" style="color:var(--caption)">PANEL LAYANAN <span style="color:var(--lime)">/</span> HARI INI</span>
            <h2>Perhatian kecil,<br>berarti besar.</h2>
            <p>Catat keluhan dengan rapi, lanjutkan pemeriksaan, dan pastikan obat yang diberikan tercatat pada kunjungan yang tepat.</p>
            <div class="dark-panel__meta"><strong>{{ $pendingReferrals }}</strong><span>rujukan menunggu tindak lanjut</span></div>
        </div>
        <div class="dark-panel__stats">
            <div class="dark-stat"><div class="dark-stat__value">{{ number_format($activeStaff) }}</div><div class="dark-stat__label">Petugas UKS terdaftar</div></div>
            <div class="dark-stat"><div class="dark-stat__value">{{ number_format($stats[1]['value']) }}</div><div class="dark-stat__label">Kunjungan hari ini</div></div>
            <div class="dark-stat"><div class="dark-stat__value">{{ number_format($stats[2]['value']) }}</div><div class="dark-stat__label">Pemeriksaan hari ini</div></div>
            <div class="dark-stat"><div class="dark-stat__value">{{ number_format($stats[3]['value']) }}</div><div class="dark-stat__label">Obat di batas minimum</div></div>
        </div>
    </section>

    <section class="stats-grid" aria-label="Statistik utama">
        @foreach ($stats as $stat)
            <article class="stat-item">
                <div class="stat-item__label">{{ $stat['label'] }}</div>
                <div class="stat-item__value">{{ number_format($stat['value']) }}</div>
                <div class="stat-item__note">{{ $stat['note'] }}</div>
            </article>
        @endforeach
    </section>

    <div class="content-grid">
        <section class="content-column">
            <div class="section-head section-head--compact">
                <div><p class="section-kicker">CATATAN TERBARU</p><h2 class="section-heading">Kunjungan</h2></div>
                <a class="section-head__link" href="{{ route('records.index', 'kunjungan') }}">Semua kunjungan ↗</a>
            </div>
            @if ($recentVisits->isEmpty())
                <div class="empty-state">Belum ada kunjungan tercatat. Mulai dengan mencatat kunjungan pertama.</div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Siswa</th><th>Waktu</th><th>Keluhan</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach ($recentVisits as $visit)
                            <tr>
                                <td class="primary-cell">{{ $visit->siswa?->nama ?? 'Siswa dihapus' }}<span class="secondary-line">{{ $visit->siswa?->kelas?->nama_kelas ?? '—' }}</span></td>
                                <td>{{ $visit->tanggal_kunjungan->format('d/m/Y') }}<span class="secondary-line">{{ $visit->tanggal_kunjungan->format('H:i') }}</span></td>
                                <td>{{ \Illuminate\Support\Str::limit($visit->keluhan, 34) }}</td>
                                <td><span class="status-pill status-pill--{{ $visit->status }}">{{ ucfirst($visit->status) }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="section-head section-head--compact" style="margin-top:54px">
                <div><p class="section-kicker">ENAM BULAN TERAKHIR</p><h2 class="section-heading">Ritme layanan</h2></div>
                <span class="section-head__link">Jumlah kunjungan</span>
            </div>
            <div class="chart-panel" role="img" aria-label="Grafik kunjungan enam bulan terakhir">
                @foreach ($visitsByMonth as $month)
                    <div class="chart-column">
                        <span class="chart-column__value">{{ $month['count'] }}</span>
                        <span class="chart-column__bar" style="height:{{ $month['height'] }}%"></span>
                        <span class="chart-column__label">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <aside class="content-column">
            <div class="section-head section-head--compact">
                <div><p class="section-kicker">PERLU DIPERHATIKAN</p><h2 class="section-heading">Stok obat</h2></div>
                <a class="section-head__link" href="{{ route('records.index', 'obat') }}">Kelola ↗</a>
            </div>
            @if ($lowStockMedicines->isEmpty())
                <div class="empty-state">Semua stok obat berada di atas batas minimum.</div>
            @else
                <ul class="stock-list">
                    @foreach ($lowStockMedicines as $medicine)
                        <li class="stock-item">
                            <div><div class="stock-item__name">{{ $medicine->nama_obat }}</div><div class="stock-item__meta">{{ $medicine->kategori?->nama_kategori ?? 'Tanpa kategori' }} · minimum {{ $medicine->stok_minimum }} {{ $medicine->satuan }}</div></div>
                            <span class="stock-count is-low">{{ $medicine->stok }}<small class="secondary-line">{{ $medicine->satuan }}</small></span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="section-head section-head--compact" style="margin-top:50px">
                <div><p class="section-kicker">PAPAN INFORMASI</p><h2 class="section-heading">Pengumuman</h2></div>
                <a class="section-head__link" href="{{ route('records.index', 'pengumuman') }}">Kelola ↗</a>
            </div>
            @forelse ($latestAnnouncements as $announcement)
                <article class="info-item"><div><div class="info-item__title">{{ $announcement->judul }}</div><div class="info-item__meta">{{ $announcement->tanggal_posting->format('d/m/Y') }}</div></div></article>
            @empty
                <div class="empty-state">Belum ada pengumuman yang diterbitkan.</div>
            @endforelse

            <div class="section-head section-head--compact" style="margin-top:46px">
                <div><p class="section-kicker">BACAAN SEHAT</p><h2 class="section-heading">Artikel</h2></div>
                <a class="section-head__link" href="{{ route('records.index', 'artikel') }}">Kelola ↗</a>
            </div>
            @forelse ($latestArticles as $article)
                <article class="info-item"><div><div class="info-item__title">{{ $article->judul }}</div><div class="info-item__meta">{{ $article->tanggal_posting->format('d/m/Y') }}</div></div></article>
            @empty
                <div class="empty-state">Belum ada artikel kesehatan yang diterbitkan.</div>
            @endforelse
        </aside>
    </div>
@endsection

