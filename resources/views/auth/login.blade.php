@extends('layouts.guest')

@section('title', 'Masuk')
@section('headline') Layanan UKS,<br>lebih tertata. @endsection

@section('content')
    <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
    <h2>Masuk ke akun</h2>
    <p class="form-intro">Gunakan email dan kata sandi akun sekolah Anda.</p>
    <form method="POST" action="{{ route('login.store') }}" class="stack-form">
        @csrf
        <label class="field"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="nama@sekolah.sch.id">@error('email')<small class="field-error">{{ $message }}</small>@enderror</label>
        <label class="field"><span>Kata sandi</span><input type="password" name="password" autocomplete="current-password" required placeholder="Masukkan kata sandi">@error('password')<small class="field-error">{{ $message }}</small>@enderror</label>
        <button class="button button--wide" type="submit">Masuk <span aria-hidden="true">↗</span></button>
    </form>
@endsection

