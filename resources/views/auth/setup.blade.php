@extends('layouts.guest')

@section('title', 'Pengaturan awal')
@section('headline') Mulai dari<br>ruang sehat. @endsection

@section('content')
    <span class="eyebrow">PENGATURAN PERTAMA</span>
    <h2>Buat akun admin</h2>
    <p class="form-intro">Akun ini menjadi pengelola awal sistem UKS. Anda dapat menambah akun lain setelah masuk.</p>
    <form method="POST" action="{{ route('setup.store') }}" class="stack-form">
        @csrf
        <label class="field"><span>Nama lengkap</span><input type="text" name="nama" value="{{ old('nama') }}" autocomplete="name" required autofocus>@error('nama')<small class="field-error">{{ $message }}</small>@enderror</label>
        <label class="field"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<small class="field-error">{{ $message }}</small>@enderror</label>
        <label class="field"><span>Kata sandi</span><input type="password" name="password" autocomplete="new-password" required minlength="8">@error('password')<small class="field-error">{{ $message }}</small>@enderror</label>
        <label class="field"><span>Ulangi kata sandi</span><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="8"></label>
        <button class="button button--wide" type="submit">Buat akun admin <span aria-hidden="true">↗</span></button>
    </form>
@endsection
