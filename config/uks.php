<?php

use App\Models\ArtikelKesehatan;
use App\Models\KategoriObat;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\PemasukanObat;
use App\Models\Pemeriksaan;
use App\Models\Pengguna;
use App\Models\PenggunaanObat;
use App\Models\Pengumuman;
use App\Models\PenilaianLayanan;
use App\Models\PetugasUks;
use App\Models\Rujukan;
use App\Models\Siswa;

return [
    'resources' => [
        'kunjungan' => [
            'title' => 'Kunjungan UKS', 'singular' => 'kunjungan', 'model' => Kunjungan::class,
            'primary' => 'id_kunjungan', 'search' => ['keluhan', 'catatan'],
            'columns' => ['id_kunjungan' => 'ID', 'id_siswa' => 'Siswa', 'id_petugas' => 'Petugas', 'tanggal_kunjungan' => 'Waktu', 'status' => 'Status'],
            'fields' => [
                ['name' => 'id_siswa', 'label' => 'Siswa', 'type' => 'select', 'lookup' => [Siswa::class, 'id_siswa', 'nama'], 'rules' => ['required', 'exists:siswa,id_siswa']],
                ['name' => 'id_petugas', 'label' => 'Petugas UKS', 'type' => 'select', 'lookup' => [PetugasUks::class, 'id_petugas', 'nama_petugas'], 'rules' => ['required', 'exists:petugas_uks,id_petugas']],
                ['name' => 'tanggal_kunjungan', 'label' => 'Tanggal kunjungan', 'type' => 'datetime-local', 'rules' => ['required', 'date']],
                ['name' => 'keluhan', 'label' => 'Keluhan', 'type' => 'textarea', 'rules' => ['required', 'string']],
                ['name' => 'status', 'label' => 'Status', 'type' => 'choice', 'options' => ['menunggu' => 'Menunggu', 'diperiksa' => 'Diperiksa', 'dirujuk' => 'Dirujuk', 'selesai' => 'Selesai'], 'rules' => ['required', 'in:menunggu,diperiksa,dirujuk,selesai']],
                ['name' => 'catatan', 'label' => 'Catatan', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            ],
        ],
        'siswa' => [
            'title' => 'Data Siswa', 'singular' => 'siswa', 'model' => Siswa::class,
            'primary' => 'id_siswa', 'search' => ['nama', 'nis'],
            'columns' => ['nis' => 'NIS', 'nama' => 'Nama siswa', 'id_kelas' => 'Kelas', 'jenis_kelamin' => 'Jenis kelamin', 'no_telepon' => 'Telepon'],
            'fields' => [
                ['name' => 'id_pengguna', 'label' => 'Akun login siswa', 'type' => 'select', 'nullable' => true, 'lookup' => [Pengguna::class, 'id_pengguna', 'nama'], 'rules' => ['nullable', 'exists:pengguna,id_pengguna']],
                ['name' => 'id_kelas', 'label' => 'Kelas', 'type' => 'select', 'lookup' => [Kelas::class, 'id_kelas', 'nama_kelas'], 'rules' => ['required', 'exists:kelas,id_kelas']],
                ['name' => 'nis', 'label' => 'NIS', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'string', 'max:30']],
                ['name' => 'nama', 'label' => 'Nama lengkap', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
                ['name' => 'jenis_kelamin', 'label' => 'Jenis kelamin', 'type' => 'select', 'options' => ['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'], 'rules' => ['required', 'in:Laki-laki,Perempuan']],
                ['name' => 'tanggal_lahir', 'label' => 'Tanggal lahir', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'rules' => ['required', 'string']],
                ['name' => 'no_telepon', 'label' => 'Nomor telepon', 'type' => 'tel', 'rules' => ['nullable', 'string', 'max:20']],
            ],
        ],
        'kelas' => [
            'title' => 'Data Kelas', 'singular' => 'kelas', 'model' => Kelas::class,
            'primary' => 'id_kelas', 'search' => ['nama_kelas', 'jurusan', 'wali_kelas'],
            'columns' => ['nama_kelas' => 'Nama kelas', 'jurusan' => 'Jurusan', 'wali_kelas' => 'Wali kelas'],
            'fields' => [
                ['name' => 'nama_kelas', 'label' => 'Nama kelas', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
                ['name' => 'jurusan', 'label' => 'Jurusan', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
                ['name' => 'wali_kelas', 'label' => 'Wali kelas', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            ],
        ],
        'petugas' => [
            'title' => 'Petugas UKS', 'singular' => 'petugas', 'model' => PetugasUks::class,
            'primary' => 'id_petugas', 'search' => ['nama_petugas', 'jabatan'],
            'columns' => ['nama_petugas' => 'Nama petugas', 'jabatan' => 'Jabatan', 'no_telepon' => 'Nomor telepon'],
            'fields' => [
                ['name' => 'nama_petugas', 'label' => 'Nama petugas', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
                ['name' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
                ['name' => 'no_telepon', 'label' => 'Nomor telepon', 'type' => 'tel', 'rules' => ['nullable', 'string', 'max:20']],
            ],
        ],
        'pemeriksaan' => [
            'title' => 'Pemeriksaan', 'singular' => 'pemeriksaan', 'model' => Pemeriksaan::class,
            'primary' => 'id_pemeriksaan', 'search' => ['hasil_pemeriksaan', 'tindakan'],
            'columns' => ['id_kunjungan' => 'Kunjungan', 'id_petugas' => 'Petugas', 'tanggal_pemeriksaan' => 'Waktu', 'suhu_tubuh' => 'Suhu'],
            'fields' => [
                ['name' => 'id_kunjungan', 'label' => 'Kunjungan', 'type' => 'select', 'lookup' => [Kunjungan::class, 'id_kunjungan', 'id_kunjungan'], 'unique' => true, 'rules' => ['required', 'exists:kunjungan,id_kunjungan']],
                ['name' => 'id_petugas', 'label' => 'Petugas UKS', 'type' => 'select', 'lookup' => [PetugasUks::class, 'id_petugas', 'nama_petugas'], 'rules' => ['required', 'exists:petugas_uks,id_petugas']],
                ['name' => 'tanggal_pemeriksaan', 'label' => 'Tanggal pemeriksaan', 'type' => 'datetime-local', 'rules' => ['required', 'date']],
                ['name' => 'suhu_tubuh', 'label' => 'Suhu tubuh (derajat C)', 'type' => 'number', 'step' => '0.1', 'rules' => ['required', 'numeric', 'between:25,45']],
                ['name' => 'tekanan_darah', 'label' => 'Tekanan darah', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:20']],
                ['name' => 'hasil_pemeriksaan', 'label' => 'Hasil pemeriksaan', 'type' => 'textarea', 'rules' => ['required', 'string']],
                ['name' => 'tindakan', 'label' => 'Tindakan', 'type' => 'textarea', 'rules' => ['required', 'string']],
                ['name' => 'catatan', 'label' => 'Catatan', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            ],
        ],
        'rujukan' => [
            'title' => 'Rujukan', 'singular' => 'rujukan', 'model' => Rujukan::class,
            'primary' => 'id_rujukan', 'search' => ['instansi_tujuan', 'alasan'],
            'columns' => ['id_kunjungan' => 'Kunjungan', 'instansi_tujuan' => 'Instansi tujuan', 'tanggal_rujukan' => 'Tanggal', 'status' => 'Status'],
            'fields' => [
                ['name' => 'id_kunjungan', 'label' => 'Kunjungan', 'type' => 'select', 'lookup' => [Kunjungan::class, 'id_kunjungan', 'id_kunjungan'], 'unique' => true, 'rules' => ['required', 'exists:kunjungan,id_kunjungan']],
                ['name' => 'instansi_tujuan', 'label' => 'Instansi tujuan', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
                ['name' => 'alasan', 'label' => 'Alasan rujukan', 'type' => 'textarea', 'rules' => ['required', 'string']],
                ['name' => 'tanggal_rujukan', 'label' => 'Tanggal rujukan', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'status', 'label' => 'Status', 'type' => 'choice', 'options' => ['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai'], 'rules' => ['required', 'in:menunggu,diproses,selesai']],
            ],
        ],
        'penilaian' => [
            'title' => 'Penilaian Layanan', 'singular' => 'penilaian', 'model' => PenilaianLayanan::class,
            'primary' => 'id_penilaian', 'search' => ['komentar'],
            'columns' => ['id_siswa' => 'Siswa', 'id_kunjungan' => 'Kunjungan', 'rating' => 'Rating', 'tanggal_penilaian' => 'Tanggal'],
            'fields' => [
                ['name' => 'id_siswa', 'label' => 'Siswa', 'type' => 'select', 'lookup' => [Siswa::class, 'id_siswa', 'nama'], 'rules' => ['required', 'exists:siswa,id_siswa']],
                ['name' => 'id_kunjungan', 'label' => 'Kunjungan', 'type' => 'select', 'lookup' => [Kunjungan::class, 'id_kunjungan', 'id_kunjungan'], 'unique' => true, 'rules' => ['required', 'exists:kunjungan,id_kunjungan']],
                ['name' => 'rating', 'label' => 'Rating (1 sampai 5)', 'type' => 'number', 'step' => '1', 'rules' => ['required', 'integer', 'between:1,5']],
                ['name' => 'komentar', 'label' => 'Komentar', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
                ['name' => 'tanggal_penilaian', 'label' => 'Tanggal penilaian', 'type' => 'datetime-local', 'rules' => ['required', 'date']],
            ],
        ],
        'obat' => [
            'title' => 'Stok Obat', 'singular' => 'obat', 'model' => Obat::class,
            'primary' => 'id_obat', 'search' => ['nama_obat', 'satuan'],
            'columns' => ['nama_obat' => 'Nama obat', 'id_kategori' => 'Kategori', 'stok' => 'Stok', 'stok_minimum' => 'Batas minimum', 'tanggal_kadaluarsa' => 'Kedaluwarsa'],
            'fields' => [
                ['name' => 'id_kategori', 'label' => 'Kategori', 'type' => 'select', 'lookup' => [KategoriObat::class, 'id_kategori', 'nama_kategori'], 'rules' => ['required', 'exists:kategori_obat,id_kategori']],
                ['name' => 'nama_obat', 'label' => 'Nama obat', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
                ['name' => 'satuan', 'label' => 'Satuan', 'type' => 'text', 'rules' => ['required', 'string', 'max:50']],
                ['name' => 'stok', 'label' => 'Stok saat ini', 'type' => 'number', 'step' => '1', 'rules' => ['required', 'integer', 'min:0']],
                ['name' => 'stok_minimum', 'label' => 'Batas stok minimum', 'type' => 'number', 'step' => '1', 'rules' => ['required', 'integer', 'min:0']],
                ['name' => 'tanggal_kadaluarsa', 'label' => 'Tanggal kedaluwarsa', 'type' => 'date', 'rules' => ['nullable', 'date']],
            ],
        ],
        'kategori-obat' => [
            'title' => 'Kategori Obat', 'singular' => 'kategori', 'model' => KategoriObat::class,
            'primary' => 'id_kategori', 'search' => ['nama_kategori'],
            'columns' => ['nama_kategori' => 'Nama kategori'],
            'fields' => [['name' => 'nama_kategori', 'label' => 'Nama kategori', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'string', 'max:100']]],
        ],
        'pemasukan-obat' => [
            'title' => 'Pemasukan Obat', 'singular' => 'pemasukan', 'model' => PemasukanObat::class,
            'primary' => 'id_pemasukan', 'search' => ['sumber_pemasukan', 'keterangan'],
            'columns' => ['id_obat' => 'Obat', 'id_petugas' => 'Petugas', 'tanggal_pemasukan' => 'Tanggal', 'jumlah' => 'Jumlah', 'sumber_pemasukan' => 'Sumber'],
            'fields' => [
                ['name' => 'id_obat', 'label' => 'Obat', 'type' => 'select', 'lookup' => [Obat::class, 'id_obat', 'nama_obat'], 'rules' => ['required', 'exists:obat,id_obat']],
                ['name' => 'id_petugas', 'label' => 'Petugas UKS', 'type' => 'select', 'lookup' => [PetugasUks::class, 'id_petugas', 'nama_petugas'], 'rules' => ['required', 'exists:petugas_uks,id_petugas']],
                ['name' => 'tanggal_pemasukan', 'label' => 'Tanggal pemasukan', 'type' => 'date', 'rules' => ['required', 'date']],
                ['name' => 'jumlah', 'label' => 'Jumlah', 'type' => 'number', 'step' => '1', 'rules' => ['required', 'integer', 'min:1']],
                ['name' => 'sumber_pemasukan', 'label' => 'Sumber pemasukan', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
                ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            ],
        ],
        'penggunaan-obat' => [
            'title' => 'Penggunaan Obat', 'singular' => 'penggunaan', 'model' => PenggunaanObat::class,
            'primary' => 'id_penggunaan', 'search' => ['keterangan'],
            'columns' => ['id_pemeriksaan' => 'Pemeriksaan', 'id_obat' => 'Obat', 'jumlah' => 'Jumlah', 'tanggal_penggunaan' => 'Tanggal'],
            'fields' => [
                ['name' => 'id_pemeriksaan', 'label' => 'Pemeriksaan', 'type' => 'select', 'lookup' => [Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan'], 'rules' => ['required', 'exists:pemeriksaan,id_pemeriksaan']],
                ['name' => 'id_obat', 'label' => 'Obat', 'type' => 'select', 'lookup' => [Obat::class, 'id_obat', 'nama_obat'], 'rules' => ['required', 'exists:obat,id_obat']],
                ['name' => 'jumlah', 'label' => 'Jumlah', 'type' => 'number', 'step' => '1', 'rules' => ['required', 'integer', 'min:1']],
                ['name' => 'keterangan', 'label' => 'Keterangan', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
                ['name' => 'tanggal_penggunaan', 'label' => 'Tanggal penggunaan', 'type' => 'datetime-local', 'rules' => ['required', 'date']],
            ],
        ],
        'artikel' => [
            'title' => 'Artikel Kesehatan', 'singular' => 'artikel', 'model' => ArtikelKesehatan::class,
            'primary' => 'id_artikel', 'search' => ['judul', 'isi'],
            'columns' => ['judul' => 'Judul', 'tanggal_posting' => 'Tanggal terbit', 'status' => 'Status'],
            'fields' => [
                ['name' => 'judul', 'label' => 'Judul artikel', 'type' => 'text', 'rules' => ['required', 'string', 'max:200']],
                ['name' => 'isi', 'label' => 'Isi artikel', 'type' => 'textarea', 'rules' => ['required', 'string']],
                ['name' => 'tanggal_posting', 'label' => 'Tanggal posting', 'type' => 'datetime-local', 'rules' => ['required', 'date']],
                ['name' => 'gambar', 'label' => 'Path gambar (opsional)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
                ['name' => 'status', 'label' => 'Status', 'type' => 'choice', 'options' => ['draf' => 'Draf', 'terbit' => 'Terbit', 'arsip' => 'Arsip'], 'rules' => ['required', 'in:draf,terbit,arsip']],
            ],
        ],
        'pengumuman' => [
            'title' => 'Pengumuman', 'singular' => 'pengumuman', 'model' => Pengumuman::class,
            'primary' => 'id_pengumuman', 'search' => ['judul', 'isi'],
            'columns' => ['judul' => 'Judul', 'tanggal_posting' => 'Tanggal posting', 'status' => 'Status'],
            'fields' => [
                ['name' => 'judul', 'label' => 'Judul pengumuman', 'type' => 'text', 'rules' => ['required', 'string', 'max:200']],
                ['name' => 'isi', 'label' => 'Isi pengumuman', 'type' => 'textarea', 'rules' => ['required', 'string']],
                ['name' => 'tanggal_posting', 'label' => 'Tanggal posting', 'type' => 'datetime-local', 'rules' => ['required', 'date']],
                ['name' => 'status', 'label' => 'Status', 'type' => 'choice', 'options' => ['draf' => 'Draf', 'terbit' => 'Terbit', 'arsip' => 'Arsip'], 'rules' => ['required', 'in:draf,terbit,arsip']],
            ],
        ],
        'pengguna' => [
            'title' => 'Akun Pengguna', 'singular' => 'pengguna', 'model' => Pengguna::class,
            'primary' => 'id_pengguna', 'search' => ['nama', 'email'],
            'columns' => ['nama' => 'Nama', 'email' => 'Email', 'peran' => 'Peran', 'status' => 'Status'],
            'fields' => [
                ['name' => 'nama', 'label' => 'Nama lengkap', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'unique' => true, 'rules' => ['required', 'email', 'max:150']],
                ['name' => 'kata_sandi', 'label' => 'Kata sandi', 'type' => 'password', 'rules' => ['required', 'string', 'min:8', 'max:255']],
                ['name' => 'peran', 'label' => 'Peran', 'type' => 'select', 'options' => ['admin' => 'Administrator', 'petugas' => 'Petugas UKS', 'siswa' => 'Siswa'], 'rules' => ['required', 'in:admin,petugas,siswa']],
                ['name' => 'foto', 'label' => 'Path foto (opsional)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
                ['name' => 'status', 'label' => 'Status akun', 'type' => 'choice', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'], 'rules' => ['required', 'in:aktif,nonaktif']],
            ],
        ],
    ],
];
