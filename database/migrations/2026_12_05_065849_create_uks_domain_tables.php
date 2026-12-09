<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table): void {
            $table->id('id_pengguna');
            $table->string('nama', 150);
            $table->string('email', 150)->unique();
            $table->string('kata_sandi', 255);
            $table->enum('peran', ['admin', 'petugas', 'siswa']);
            $table->string('foto', 255)->nullable();
            $table->dateTime('terakhir_masuk')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        });

        Schema::create('artikel_kesehatan', function (Blueprint $table): void {
            $table->id('id_artikel');
            $table->string('judul', 200);
            $table->longText('isi');
            $table->dateTime('tanggal_posting');
            $table->string('gambar', 255)->nullable();
            $table->enum('status', ['draf', 'terbit', 'arsip'])->default('draf');
        });

        Schema::create('pengumuman', function (Blueprint $table): void {
            $table->id('id_pengumuman');
            $table->string('judul', 200);
            $table->longText('isi');
            $table->dateTime('tanggal_posting');
            $table->enum('status', ['draf', 'terbit', 'arsip'])->default('draf');
        });

        Schema::create('kelas', function (Blueprint $table): void {
            $table->id('id_kelas');
            $table->string('nama_kelas', 100);
            $table->string('jurusan', 100);
            $table->string('wali_kelas', 150);
        });

        Schema::create('petugas_uks', function (Blueprint $table): void {
            $table->id('id_petugas');
            $table->string('nama_petugas', 150);
            $table->string('jabatan', 100);
            $table->string('no_telepon', 20)->nullable();
        });

        Schema::create('siswa', function (Blueprint $table): void {
            $table->id('id_siswa');
            $table->foreignId('id_pengguna')->nullable()->unique()->constrained('pengguna', 'id_pengguna')->nullOnDelete();
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas')->restrictOnDelete();
            $table->string('nis', 30)->unique();
            $table->string('nama', 150);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('no_telepon', 20)->nullable();
        });

        Schema::create('kunjungan', function (Blueprint $table): void {
            $table->id('id_kunjungan');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->restrictOnDelete();
            $table->foreignId('id_petugas')->constrained('petugas_uks', 'id_petugas')->restrictOnDelete();
            $table->dateTime('tanggal_kunjungan');
            $table->text('keluhan');
            $table->enum('status', ['menunggu', 'diperiksa', 'dirujuk', 'selesai'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->index(['tanggal_kunjungan', 'status']);
        });

        Schema::create('pemeriksaan', function (Blueprint $table): void {
            $table->id('id_pemeriksaan');
            $table->foreignId('id_kunjungan')->unique()->constrained('kunjungan', 'id_kunjungan')->cascadeOnDelete();
            $table->foreignId('id_petugas')->constrained('petugas_uks', 'id_petugas')->restrictOnDelete();
            $table->dateTime('tanggal_pemeriksaan');
            $table->decimal('suhu_tubuh', 4, 1);
            $table->string('tekanan_darah', 20)->nullable();
            $table->text('hasil_pemeriksaan');
            $table->text('tindakan');
            $table->text('catatan')->nullable();
        });

        Schema::create('rujukan', function (Blueprint $table): void {
            $table->id('id_rujukan');
            $table->foreignId('id_kunjungan')->unique()->constrained('kunjungan', 'id_kunjungan')->cascadeOnDelete();
            $table->string('instansi_tujuan', 150);
            $table->text('alasan');
            $table->date('tanggal_rujukan');
            $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
        });

        Schema::create('penilaian_layanan', function (Blueprint $table): void {
            $table->id('id_penilaian');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->cascadeOnDelete();
            $table->foreignId('id_kunjungan')->unique()->constrained('kunjungan', 'id_kunjungan')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
            $table->dateTime('tanggal_penilaian');
        });

        Schema::create('kategori_obat', function (Blueprint $table): void {
            $table->id('id_kategori');
            $table->string('nama_kategori', 100)->unique();
        });

        Schema::create('obat', function (Blueprint $table): void {
            $table->id('id_obat');
            $table->foreignId('id_kategori')->constrained('kategori_obat', 'id_kategori')->restrictOnDelete();
            $table->string('nama_obat', 150);
            $table->string('satuan', 50);
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('stok_minimum')->default(0);
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->index(['stok', 'stok_minimum']);
        });

        Schema::create('pemasukan_obat', function (Blueprint $table): void {
            $table->id('id_pemasukan');
            $table->foreignId('id_obat')->constrained('obat', 'id_obat')->restrictOnDelete();
            $table->foreignId('id_petugas')->constrained('petugas_uks', 'id_petugas')->restrictOnDelete();
            $table->date('tanggal_pemasukan');
            $table->unsignedInteger('jumlah');
            $table->string('sumber_pemasukan', 150);
            $table->text('keterangan')->nullable();
        });

        Schema::create('penggunaan_obat', function (Blueprint $table): void {
            $table->id('id_penggunaan');
            $table->foreignId('id_pemeriksaan')->constrained('pemeriksaan', 'id_pemeriksaan')->cascadeOnDelete();
            $table->foreignId('id_obat')->constrained('obat', 'id_obat')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->text('keterangan')->nullable();
            $table->dateTime('tanggal_penggunaan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan_obat');
        Schema::dropIfExists('pemasukan_obat');
        Schema::dropIfExists('obat');
        Schema::dropIfExists('kategori_obat');
        Schema::dropIfExists('penilaian_layanan');
        Schema::dropIfExists('rujukan');
        Schema::dropIfExists('pemeriksaan');
        Schema::dropIfExists('kunjungan');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('petugas_uks');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('artikel_kesehatan');
        Schema::dropIfExists('pengguna');
    }
};
