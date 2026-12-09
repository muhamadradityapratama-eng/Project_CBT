<?php

namespace App\Http\Controllers;

use App\Models\ArtikelKesehatan;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pemeriksaan;
use App\Models\Pengumuman;
use App\Models\PenilaianLayanan;
use App\Models\PetugasUks;
use App\Models\Rujukan;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $months = collect(range(5, 0))->map(function (int $monthsAgo): array {
            $month = now()->startOfMonth()->subMonths($monthsAgo);

            return [
                'label' => $month->translatedFormat('M'),
                'count' => Kunjungan::query()->whereBetween('tanggal_kunjungan', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->count(),
            ];
        });

        $maximumVisits = max(1, (int) $months->max('count'));
        $months = $months->map(fn (array $month): array => [...$month, 'height' => max(8, (int) round(($month['count'] / $maximumVisits) * 100))]);

        return view('dashboard.index', [
            'stats' => [
                ['label' => 'Siswa terdaftar', 'value' => Siswa::query()->count(), 'note' => 'Data siswa aktif'],
                ['label' => 'Kunjungan hari ini', 'value' => Kunjungan::query()->whereDate('tanggal_kunjungan', today())->count(), 'note' => 'Layanan UKS hari ini'],
                ['label' => 'Pemeriksaan', 'value' => Pemeriksaan::query()->whereDate('tanggal_pemeriksaan', today())->count(), 'note' => 'Tercatat hari ini'],
                ['label' => 'Stok menipis', 'value' => Obat::query()->whereColumn('stok', '<=', 'stok_minimum')->count(), 'note' => 'Perlu ditinjau petugas'],
            ],
            'recentVisits' => Kunjungan::query()->with(['siswa.kelas', 'petugas'])->orderByDesc('tanggal_kunjungan')->limit(6)->get(),
            'lowStockMedicines' => Obat::query()->with('kategori')->whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->limit(4)->get(),
            'latestArticles' => ArtikelKesehatan::query()->where('status', 'terbit')->orderByDesc('tanggal_posting')->limit(3)->get(),
            'latestAnnouncements' => Pengumuman::query()->where('status', 'terbit')->orderByDesc('tanggal_posting')->limit(3)->get(),
            'visitsByMonth' => $months,
            'activeStaff' => PetugasUks::query()->count(),
            'pendingReferrals' => Rujukan::query()->whereIn('status', ['menunggu', 'diproses'])->count(),
        ]);
    }

    public function portal(): View|RedirectResponse
    {
        $pengguna = Auth::user();
        $siswa = Siswa::query()->with('kelas')->where('id_pengguna', $pengguna->getAuthIdentifier())->first();

        return view('dashboard.portal', [
            'siswa' => $siswa,
            'visits' => $siswa?->kunjungans()->with(['petugas', 'pemeriksaan', 'rujukan', 'penilaian'])->orderByDesc('tanggal_kunjungan')->limit(8)->get() ?? collect(),
            'announcements' => Pengumuman::query()->where('status', 'terbit')->orderByDesc('tanggal_posting')->limit(4)->get(),
            'articles' => ArtikelKesehatan::query()->where('status', 'terbit')->orderByDesc('tanggal_posting')->limit(4)->get(),
        ]);
    }

    public function rate(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $siswa = Siswa::query()->where('id_pengguna', Auth::id())->firstOrFail();
        abort_unless((int) $kunjungan->id_siswa === (int) $siswa->id_siswa, 404);
        abort_unless($kunjungan->status === 'selesai', 422);
        abort_if($kunjungan->penilaian()->exists(), 409);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:2000'],
        ]);

        PenilaianLayanan::query()->create([
            'id_siswa' => $siswa->id_siswa,
            'id_kunjungan' => $kunjungan->id_kunjungan,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'] ?? null,
            'tanggal_penilaian' => now(),
        ]);

        return back()->with('success', 'Terima kasih, penilaian layanan Anda sudah tersimpan.');
    }
}
