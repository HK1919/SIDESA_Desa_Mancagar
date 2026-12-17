@extends('layouts.auth.app')

@section('title', 'Masuk - SIDESA Desa Mancagar')
@section('visual_eyebrow', 'Sistem Informasi Desa')
@section('visual_title', 'Layanan Digital Desa dalam Satu Portal')
@section('visual_subtitle', 'Masuk untuk mengajukan layanan surat daring, mengelola data kependudukan, berita desa, agenda kegiatan, dan katalog UMKM Desa Mancagar.')
@section('mobile_subtitle', 'Kec. Lebakwangi, Kab. Kuningan')

@section('content')
    <h2 class="card-title">Masuk ke Akun</h2>
    <p class="sidesa-auth-subtitle">Silakan masukkan email, kata sandi, dan peran akun Anda untuk mengakses layanan.</p>

    @if (session('success'))
        <div class="alert alert-success" style="font-size: 13px; border-radius: 10px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                name="email" value="{{ old('email') }}" placeholder="contoh@email.com" autocomplete="email" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="sidesa-pw-wrap">
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button type="button" class="sidesa-pw-toggle" data-pw-target="password" aria-label="Tampilkan kata sandi">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="level" class="form-label">Peran Pengguna</label>
            <select id="level" name="level" class="form-select @error('level') is-invalid @enderror" required>
                <option value="">Pilih peran akun</option>
                <option value="user" {{ old('level') === 'user' ? 'selected' : '' }}>Warga (User)</option>
                <option value="karangtaruna" {{ old('level') === 'karangtaruna' ? 'selected' : '' }}>Karang Taruna</option>
                <option value="admin" {{ old('level') === 'admin' ? 'selected' : '' }}>Admin Desa</option>
            </select>
            @error('level')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-sidesa-primary">
                <i class="fa fa-sign-in" aria-hidden="true"></i> Masuk
            </button>
        </div>

        <div class="sidesa-auth-links">
            Belum punya akun warga? <a href="{{ route('register.user') }}">Buat Akun Baru</a>
        </div>
    </form>
@endsection
