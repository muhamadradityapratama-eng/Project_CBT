@extends('layouts.app')

@section('title', 'Portal siswa')

@section('content')
    <section class="portal-banner">
        <div>
            <span class="eyebrow" style="color:var(--caption)">PORTAL KESEHATAN SISWA</span>
            <h1>Halo, {{ $siswa?->nama ?? auth()->user()->nama }}.</h1>
            @if ($siswa)
                <p>{{ $siswa->kelas?->nama_kelas ?? 'Kelas belum tercatat' }} · NIS {{ $siswa->nis }}</p>
            @else
                <p>Akun Anda belum dihubungkan ke data siswa. Hubungi petugas UKS untuk melengkapinya.</p>
            @endif
        </div>
        <span class="brand__mark" aria-hidden="true" style="width:64px;height:64px;font-size:36px">U</span>
    </section>

    <section class="portal-section" id="kunjungan">
        <div class="section-head section-head--compact">
            <div><p class="section-kicker">RIWAYAT LAYANAN</p><h2 class="section-heading">Kunjungan UKS</h2></div>
        </div>
        @if ($visits->isEmpty())
            <div class="empty-state">Belum ada kunjungan yang tercatat pada akun ini.</div>
        @else
            <div class="table-wrap">
                <table class="data-table"><thead><tr><th>Tanggal</th><th>Keluhan</th><th>Petugas</th><th>Status</th><th>Hasil dan penilaian</th></tr></thead><tbody>
                    @foreach ($visits as $visit)
                        <tr>
                            <td>{{ $visit->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                            <td>{{ $visit->keluhan }}</td>
                            <td>{{ $visit->petugas?->nama_petugas ?? '—' }}</td>
                            <td><span class="status-pill status-pill--{{ $visit->status }}">{{ ucfirst($visit->status) }}</span></td>
                            <td>
                                {{ $visit->pemeriksaan?->hasil_pemeriksaan ?? 'Belum diperiksa' }}
                                @if ($visit->status === 'selesai')
                                    <div class="rating-slot">
                                        @if ($visit->penilaian)
                                            <span class="secondary-line">Rating Anda: {{ $visit->penilaian->rating }}/5</span>
                                        @else
                                            <form class="rating-form" method="POST" action="{{ route('portal.rate', $visit->id_kunjungan) }}">
                                                @csrf
                                                <label><span>Nilai layanan</span>
                                                    <select name="rating" required><option value="">Pilih</option>@foreach (range(5, 1) as $score)<option value="{{ $score }}">{{ $score }} / 5</option>@endforeach</select>
                                                </label>
                                                <input name="komentar" type="text" maxlength="2000" placeholder="Komentar (opsional)" aria-label="Komentar penilaian">
                                                <button type="submit">Kirim</button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody></table>
            </div>
        @endif
    </section>

    <section class="portal-section" id="informasi">
        <div class="section-head section-head--compact"><div><p class="section-kicker">UNTUKMU</p><h2 class="section-heading">Informasi kesehatan</h2></div></div>
        <div class="portal-info">
            <div><p class="section-kicker">PENGUMUMAN</p>
                @forelse ($announcements as $announcement)
                    <article class="info-item"><div><h3 class="info-item__title">{{ $announcement->judul }}</h3><p class="info-item__meta">{{ $announcement->tanggal_posting->format('d/m/Y') }}</p><p>{{ \Illuminate\Support\Str::limit($announcement->isi, 160) }}</p></div></article>
                @empty <p class="empty-state">Belum ada pengumuman.</p> @endforelse
            </div>
            <div><p class="section-kicker">ARTIKEL KESEHATAN</p>
                @forelse ($articles as $article)
                    <article class="info-item"><div><h3 class="info-item__title">{{ $article->judul }}</h3><p class="info-item__meta">{{ $article->tanggal_posting->format('d/m/Y') }}</p><p>{{ \Illuminate\Support\Str::limit($article->isi, 160) }}</p></div></article>
                @empty <p class="empty-state">Belum ada artikel.</p> @endforelse
            </div>
        </div>
    </section>
@endsection
