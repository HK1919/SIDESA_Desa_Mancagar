@extends('layouts.auth.app')

@section('title', 'Buat Kata Sandi Baru - SIDESA Desa Mancagar')
@section('visual_eyebrow', 'Pemulihan Akun Pengelola')
@section('visual_title', 'Atur Ulang Kata Sandi Pengelola SIDESA')
@section('visual_subtitle', 'Gunakan kata sandi baru minimal 8 karakter yang kuat dan mudah Anda ingat. Tautan pemulihan ini hanya berlaku satu kali selama 30 menit.')
@section('mobile_subtitle', 'Pemulihan Kata Sandi Pengelola')

@section('content')
    <h2 class="card-title">Buat Kata Sandi Baru</h2>
    <p class="sidesa-auth-subtitle">Masukkan kata sandi baru untuk akun pengelola Desa Mancagar Anda.</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 13px; border-radius: 9px;">
            <i class="fa fa-exclamation-circle me-1"></i> {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('staff.password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="reset_email" class="form-label">Email Pengelola</label>
            <input id="reset_email" type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ $email ?? old('email') }}"
                   required autocomplete="email" autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="reset_password" class="form-label">Kata Sandi Baru</label>
            <div class="sidesa-pw-wrap">
                <input id="reset_password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" placeholder="Minimal 8 karakter"
                       required autocomplete="new-password">
                <button type="button" class="sidesa-pw-toggle" data-pw-target="reset_password" aria-label="Tampilkan kata sandi baru">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="reset_password_confirm" class="form-label">Konfirmasi Kata Sandi Baru</label>
            <div class="sidesa-pw-wrap">
                <input id="reset_password_confirm" type="password"
                       class="form-control"
                       name="password_confirmation" placeholder="Ulangi kata sandi baru"
                       required autocomplete="new-password">
                <button type="button" class="sidesa-pw-toggle" data-pw-target="reset_password_confirm" aria-label="Tampilkan konfirmasi kata sandi">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-sidesa-primary">
                <i class="fa fa-check-circle" aria-hidden="true"></i> Simpan Kata Sandi Baru
            </button>
        </div>

        <div class="sidesa-auth-links mt-2">
            <a href="{{ url('/login?tab=staff') }}"><i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke Halaman Masuk Pengelola</a>
        </div>
    </form>
@endsection
