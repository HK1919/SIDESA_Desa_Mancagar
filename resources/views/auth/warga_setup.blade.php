@extends('layouts.auth.app')

@section('title', 'Penyiapan Keamanan Akun Warga - SIDESA Desa Mancagar')
@section('visual_eyebrow', 'Keamanan Akun Warga')
@section('visual_title', 'Amankan Akun Anda Cukup 1 Kali Saja')
@section('visual_subtitle', 'Verifikasi 1 nomor WhatsApp aktif dan buat kata sandi pribadi baru agar akun Anda terlindungi dari penyalahgunaan KTP serta mudah dipulihkan kapan saja.')
@section('mobile_subtitle', 'Penyiapan Keamanan Akun Warga')

@section('back_link')
    <form id="formCancelWargaSetup" action="{{ route('warga.setup.cancel') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> Batalkan &amp; Kembali ke Beranda
        </button>
    </form>
@endsection

@push('styles')
<style>
    .setup-step-box {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
        background: #ffffff;
        margin-bottom: 14px;
    }

    .setup-step-box.is-done {
        border-color: #86efac;
        background: #f0fdf4;
    }

    .setup-step-box.is-locked {
        opacity: 0.6;
        background: #f8fafc;
    }

    .setup-step-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .setup-step-title {
        font-size: 14px;
        font-weight: 800;
        color: #1b365d;
        margin: 0;
    }
</style>
@endpush

@section('content')
    <h2 class="card-title">Penyiapan Akun Warga</h2>
    <p class="sidesa-auth-subtitle">
        Halo <strong>{{ $user->name }}</strong>, silakan lengkapi dua langkah pengamanan akun berikut sebelum mengakses layanan surat daring.
    </p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 12.5px; border-radius: 9px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="setupAlert" class="alert d-none py-2 px-3 mb-3" style="font-size: 12.5px; border-radius: 9px;"></div>

    {{-- Langkah 1: Verifikasi 1 Nomor WhatsApp --}}
    <div id="stepWaBox" class="setup-step-box {{ $waVerified ? 'is-done' : '' }}">
        <div class="setup-step-head">
            <h3 class="setup-step-title">1. Verifikasi Nomor WhatsApp Aktif</h3>
            <span id="waStatusBadge" class="badge {{ $waVerified ? 'text-bg-success' : 'text-bg-warning text-dark' }}">
                {{ $waVerified ? 'Terverifikasi' : 'Wajib 1x' }}
            </span>
        </div>

        @if($waVerified)
            <div class="small text-success fw-semibold">
                <i class="fa fa-check-circle me-1"></i> WhatsApp <strong>{{ $user->no_hp }}</strong> sudah terverifikasi.
            </div>
        @else
            <div id="waSendFormWrap">
                <p class="small text-muted mb-2" style="line-height: 1.45;">
                    Boleh memakai nomor WhatsApp pribadi atau anggota keluarga dalam 1 KK.
                </p>
                <div class="input-group mb-2">
                    <input type="tel" inputmode="tel" id="setupNoHp" class="form-control"
                           value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 081234567890" required>
                    <button type="button" id="btnSetupSendOtp" class="btn btn-primary fw-semibold px-3" style="background: #1b365d; border-color: #1b365d;">
                        Kirim OTP
                    </button>
                </div>
            </div>

            <div id="waVerifyFormWrap" class="d-none mt-2 pt-2 border-top">
                <div id="setupOtpInfo" class="small text-success mb-2"></div>
                <div id="setupOtpDemo" class="d-none p-2 rounded mb-2 small" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e;"></div>
                <div class="input-group">
                    <input type="text" inputmode="numeric" maxlength="6" id="setupOtpInput" class="form-control text-center fw-bold"
                           style="letter-spacing: 5px;" placeholder="6 digit OTP">
                    <button type="button" id="btnSetupVerifyOtp" class="btn btn-success fw-semibold px-3">
                        Verifikasi
                    </button>
                </div>
            </div>

            <div id="waVerifiedDoneMsg" class="d-none small text-success fw-semibold"></div>
        @endif
    </div>

    {{-- Langkah 2: Buat Kata Sandi Pribadi Baru --}}
    <div id="stepPwBox" class="setup-step-box {{ $waVerified ? '' : 'is-locked' }}">
        <div class="setup-step-head">
            <h3 class="setup-step-title">2. Buat Kata Sandi Pribadi Baru</h3>
            <span class="badge {{ $hasCustomPassword ? 'text-bg-success' : 'text-bg-secondary' }}">
                {{ $hasCustomPassword ? 'Selesai' : 'Min. 8 Karakter' }}
            </span>
        </div>

        <form id="formCompleteSetup" method="POST" action="{{ route('warga.setup.password') }}">
            @csrf
            <div class="mb-2">
                <label for="new_password" class="form-label">Kata Sandi Baru</label>
                <div class="sidesa-pw-wrap">
                    <input id="new_password" type="password" name="new_password" class="form-control"
                           placeholder="Buat sandi baru (minimal 8 karakter)" {{ $waVerified ? '' : 'disabled' }} required>
                    <button type="button" class="sidesa-pw-toggle" data-pw-target="new_password" aria-label="Tampilkan sandi">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="mb-3">
                <label for="new_password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                <div class="sidesa-pw-wrap">
                    <input id="new_password_confirmation" type="password" name="new_password_confirmation" class="form-control"
                           placeholder="Ulangi kata sandi baru" {{ $waVerified ? '' : 'disabled' }} required>
                    <button type="button" class="sidesa-pw-toggle" data-pw-target="new_password_confirmation" aria-label="Tampilkan konfirmasi sandi">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" id="btnFinishSetup" class="btn btn-sidesa-primary" {{ $waVerified ? '' : 'disabled' }}>
                    <i class="fa fa-check-circle" aria-hidden="true"></i> Simpan &amp; Masuk ke Layanan Surat
                </button>
            </div>
        </form>
    </div>

    <div class="text-center mt-2">
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none">
                <i class="fa fa-exchange me-1" aria-hidden="true"></i> Masuk dengan akun lain
            </button>
        </form>
    </div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var cancelForm = document.getElementById('formCancelWargaSetup');
    if (cancelForm) {
        document.querySelectorAll('[data-auth-home-link]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                cancelForm.submit();
            });
        });
    }

    var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    var setupAlert = document.getElementById('setupAlert');
    var inputHp = document.getElementById('setupNoHp');
    var inputOtp = document.getElementById('setupOtpInput');
    var btnSend = document.getElementById('btnSetupSendOtp');
    var btnVerify = document.getElementById('btnSetupVerifyOtp');
    var waSendWrap = document.getElementById('waSendFormWrap');
    var waVerifyWrap = document.getElementById('waVerifyFormWrap');
    var waDoneMsg = document.getElementById('waVerifiedDoneMsg');
    var otpInfo = document.getElementById('setupOtpInfo');
    var otpDemo = document.getElementById('setupOtpDemo');
    var stepWaBox = document.getElementById('stepWaBox');
    var waBadge = document.getElementById('waStatusBadge');
    var stepPwBox = document.getElementById('stepPwBox');
    var pw1 = document.getElementById('new_password');
    var pw2 = document.getElementById('new_password_confirmation');
    var btnFinish = document.getElementById('btnFinishSetup');

    function showMsg(msg, type) {
        if (!setupAlert) return;
        setupAlert.className = 'alert py-2 px-3 mb-3 alert-' + (type || 'info');
        setupAlert.textContent = msg;
    }

    function hideMsg() {
        if (!setupAlert) return;
        setupAlert.className = 'alert d-none py-2 px-3 mb-3';
    }

    [inputHp, inputOtp].forEach(function (el) {
        if (el) {
            el.addEventListener('input', function () {
                var clean = el.value.replace(/\D/g, '');
                if (clean !== el.value) el.value = clean;
            });
        }
    });

    if (btnSend) {
        btnSend.addEventListener('click', function () {
            hideMsg();
            var hp = (inputHp?.value || '').trim();
            if (hp.length < 9) {
                showMsg('Masukkan nomor WhatsApp aktif minimal 9 digit angka.', 'danger');
                return;
            }
            btnSend.disabled = true;
            btnSend.textContent = 'Mengirim...';

            fetch(@json(route('warga.setup.send-otp')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ no_hp: hp })
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    var m = res.data.message || (res.data.errors ? Object.values(res.data.errors)[0][0] : 'Gagal mengirim OTP.');
                    showMsg(m, 'danger');
                    return;
                }
                waVerifyWrap.classList.remove('d-none');
                otpInfo.innerHTML = '<i class="fa fa-whatsapp me-1"></i> OTP 6 digit dikirim ke <strong>' + (res.data.masked_phone || hp) + '</strong>.';
                if (res.data.demo_otp) {
                    otpDemo.classList.remove('d-none');
                    otpDemo.innerHTML = '<strong>Mode Uji Lokal:</strong> Kode OTP Anda <code style="font-size: 14px;">' + res.data.demo_otp + '</code>';
                } else {
                    otpDemo.classList.add('d-none');
                }
                if (inputOtp) inputOtp.focus();
            })
            .catch(function () {
                showMsg('Gangguan jaringan saat mengirim OTP.', 'danger');
            })
            .finally(function () {
                btnSend.disabled = false;
                btnSend.textContent = 'Kirim Ulang';
            });
        });
    }

    if (btnVerify) {
        btnVerify.addEventListener('click', function () {
            hideMsg();
            var otp = (inputOtp?.value || '').trim();
            if (otp.length !== 6) {
                showMsg('Masukkan tepat 6 digit kode OTP.', 'danger');
                return;
            }
            btnVerify.disabled = true;
            btnVerify.textContent = 'Cek...';

            fetch(@json(route('warga.setup.verify-otp')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ otp: otp })
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    var m = res.data.message || (res.data.errors ? Object.values(res.data.errors)[0][0] : 'Kode OTP salah.');
                    showMsg(m, 'danger');
                    return;
                }

                if (res.data.redirect_url) {
                    window.location.href = res.data.redirect_url;
                    return;
                }

                stepWaBox.classList.add('is-done');
                waBadge.className = 'badge text-bg-success';
                waBadge.textContent = 'Terverifikasi';
                waSendWrap.classList.add('d-none');
                waVerifyWrap.classList.add('d-none');
                waDoneMsg.classList.remove('d-none');
                waDoneMsg.innerHTML = '<i class="fa fa-check-circle me-1"></i> WhatsApp <strong>' + res.data.no_hp + '</strong> berhasil diverifikasi!';

                // Buka Langkah 2: Buat Sandi Pribadi
                stepPwBox.classList.remove('is-locked');
                if (pw1) { pw1.disabled = false; pw1.focus(); }
                if (pw2) pw2.disabled = false;
                if (btnFinish) btnFinish.disabled = false;
                showMsg('Nomor WhatsApp terverifikasi! Sekarang buat kata sandi pribadi Anda di Langkah 2.', 'success');
            })
            .catch(function () {
                showMsg('Gangguan jaringan saat memverifikasi OTP.', 'danger');
            })
            .finally(function () {
                btnVerify.disabled = false;
                btnVerify.textContent = 'Verifikasi';
            });
        });
    }
});
</script>
@endpush
