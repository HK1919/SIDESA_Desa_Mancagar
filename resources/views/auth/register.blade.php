@extends('layouts.auth.app')

@section('title', 'Daftar Pendataan Warga - SIDESA Desa Mancagar')
@section('visual_eyebrow', 'Pendataan Warga Baru')
@section('visual_title', 'Ajukan Pendataan Warga Desa Mancagar')
@section('visual_subtitle', 'Formulir ini khusus bagi warga asli Desa Mancagar yang NIK-nya belum masuk di Data Penduduk. Setelah diverifikasi Admin Desa, Anda dapat langsung masuk menggunakan NIK dan sandi bawaan desa.')
@section('mobile_subtitle', 'Khusus Warga Desa Mancagar Belum Terdata')

@section('content')
    <h2 class="card-title">Daftar / Pendataan Warga</h2>
    <p class="sidesa-auth-subtitle">
        Khusus warga Desa Mancagar yang NIK-nya belum tercatat di Data Penduduk (misalnya warga baru pindah atau baru memiliki KTP). Data akan diverifikasi oleh Admin Desa terlebih dahulu.
    </p>

    @if ($errors->any())
        <div class="alert alert-danger" style="font-size: 12.5px; border-radius: 10px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.user.submit') }}">
        @csrf

        <div class="row g-2 mb-2">
            <div class="col-sm-6">
                <label for="nik" class="form-label">NIK (16 Digit) <span class="text-danger">*</span></label>
                <input id="nik" type="text" inputmode="numeric" maxlength="16"
                       class="form-control @error('nik') is-invalid @enderror"
                       name="nik" value="{{ old('nik') }}" placeholder="16 digit NIK sesuai KTP" required autofocus>
            </div>
            <div class="col-sm-6">
                <label for="no_kk" class="form-label">Nomor KK (16 Digit) <span class="text-danger">*</span></label>
                <input id="no_kk" type="text" inputmode="numeric" maxlength="16"
                       class="form-control @error('no_kk') is-invalid @enderror"
                       name="no_kk" value="{{ old('no_kk') }}" placeholder="16 digit No. KK" required>
            </div>
        </div>

        <div class="mb-2">
            <label for="nama_lengkap" class="form-label">Nama Lengkap (sesuai KTP) <span class="text-danger">*</span></label>
            <input id="nama_lengkap" type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                   name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Nama lengkap sesuai KTP" required>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-sm-6">
                <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                <input id="tempat_lahir" type="text" class="form-control @error('tempat_lahir') is-invalid @enderror"
                       name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Contoh: Kuningan" required>
            </div>
            <div class="col-sm-6">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                <input id="tanggal_lahir" type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                       name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
            </div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-sm-6">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                    <option value="LK" {{ old('jenis_kelamin') === 'LK' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="col-sm-6">
                <label for="status_kawin" class="form-label">Status Perkawinan <span class="text-danger">*</span></label>
                <select id="status_kawin" name="status_kawin" class="form-select" required>
                    <option value="Belum Kawin" {{ old('status_kawin') === 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                    <option value="Kawin" {{ old('status_kawin') === 'Kawin' ? 'selected' : '' }}>Kawin</option>
                    <option value="Janda/Duda" {{ old('status_kawin') === 'Janda/Duda' ? 'selected' : '' }}>Cerai / Janda / Duda</option>
                </select>
            </div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-sm-6">
                <label for="hubungan" class="form-label">Status dalam KK <span class="text-danger">*</span></label>
                <select id="hubungan" name="hubungan" class="form-select" required>
                    <option value="Kpl. Keluarga" {{ old('hubungan') === 'Kpl. Keluarga' ? 'selected' : '' }}>Kepala Keluarga</option>
                    <option value="Istri" {{ old('hubungan') === 'Istri' ? 'selected' : '' }}>Istri</option>
                    <option value="Anak" {{ old('hubungan') === 'Anak' ? 'selected' : '' }}>Anak</option>
                    <option value="Orang Tua" {{ old('hubungan') === 'Orang Tua' ? 'selected' : '' }}>Orang Tua</option>
                    <option value="Famili Lain" {{ old('hubungan') === 'Famili Lain' ? 'selected' : '' }}>Famili Lain</option>
                </select>
            </div>
            <div class="col-sm-6">
                <label for="pekerjaan" class="form-label">Pekerjaan</label>
                <input id="pekerjaan" type="text" class="form-control"
                       name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="Contoh: Wiraswasta / Pelajar">
            </div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-6 col-sm-6">
                <label for="dusun" class="form-label">Dusun <span class="text-danger">*</span></label>
                <select id="dusun" name="dusun" class="form-select" required>
                    <option value="">Pilih Dusun</option>
                    <option value="Puhun" {{ old('dusun') === 'Puhun' ? 'selected' : '' }}>Dusun Puhun</option>
                    <option value="Pahing" {{ old('dusun') === 'Pahing' ? 'selected' : '' }}>Dusun Pahing</option>
                    <option value="Wage" {{ old('dusun') === 'Wage' ? 'selected' : '' }}>Dusun Wage</option>
                </select>
            </div>
            <div class="col-3 col-sm-3">
                <label for="rt" class="form-label">RT <span class="text-danger">*</span></label>
                <input id="rt" type="text" inputmode="numeric" maxlength="3" class="form-control"
                       name="rt" value="{{ old('rt') }}" placeholder="01" required>
            </div>
            <div class="col-3 col-sm-3">
                <label for="rw" class="form-label">RW <span class="text-danger">*</span></label>
                <input id="rw" type="text" inputmode="numeric" maxlength="3" class="form-control"
                       name="rw" value="{{ old('rw') }}" placeholder="01" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No. WhatsApp Aktif <span class="text-danger">*</span></label>
            <input id="no_hp" type="tel" inputmode="tel" class="form-control @error('no_hp') is-invalid @enderror"
                   name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required>
        </div>

        <div class="d-grid mt-3">
            <button type="submit" class="btn btn-sidesa-primary">
                <i class="fa fa-paper-plane" aria-hidden="true"></i> Kirim Pengajuan Pendataan
            </button>
        </div>

        <p class="text-muted text-center mt-2 mb-0" style="font-size: 12px; line-height: 1.45;">
            Setelah diverifikasi Admin Desa, Anda langsung dapat masuk memakai <strong>NIK</strong> dan sandi awal <strong>TempatLahir + DDMMYYYY</strong>.
        </p>

        <div class="sidesa-auth-links">
            <a href="{{ route('login') }}"><i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke halaman masuk</a>
        </div>
    </form>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    ['nik', 'no_kk', 'rt', 'rw'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', function () {
                var clean = el.value.replace(/\D/g, '');
                if (clean !== el.value) el.value = clean;
            });
        }
    });
});
</script>
@endpush
