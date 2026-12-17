@extends('layouts.auth.app')

@section('title', 'Daftar Akun Warga - SIDESA Desa Mancagar')
@section('visual_eyebrow', 'Registrasi Warga')
@section('visual_title', 'Ajukan Layanan Surat Desa Secara Daring')
@section('visual_subtitle', 'Daftarkan akun warga Anda untuk mengajukan SKTM, Surat Keterangan Usaha, dan Surat Domisili dengan lebih cepat melalui SIDESA Desa Mancagar.')
@section('mobile_subtitle', 'Registrasi Akun Layanan Surat Daring')

@section('content')
    <h2 class="card-title">Daftar Akun Warga</h2>
    <p class="sidesa-auth-subtitle">Buat akun warga untuk mengajukan SKTM, SKU, dan Surat Domisili secara daring.</p>

    <form method="POST" action="{{ route('register.user.submit') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" autocomplete="name" required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                name="email" value="{{ old('email') }}" placeholder="contoh@email.com" autocomplete="email" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="sidesa-pw-wrap">
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                <button type="button" class="sidesa-pw-toggle" data-pw-target="password" aria-label="Tampilkan kata sandi">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password-confirm" class="form-label">Konfirmasi Kata Sandi</label>
            <div class="sidesa-pw-wrap">
                <input id="password-confirm" type="password" class="form-control"
                    name="password_confirmation" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                <button type="button" class="sidesa-pw-toggle" data-pw-target="password-confirm" aria-label="Tampilkan konfirmasi kata sandi">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-sidesa-primary">
                <i class="fa fa-user-plus" aria-hidden="true"></i> Daftar Sekarang
            </button>
        </div>

        <div class="sidesa-auth-links">
            Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </form>
@endsection
