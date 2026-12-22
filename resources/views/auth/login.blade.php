@extends('layouts.auth.app')

@section('title', 'Masuk - SIDESA Desa Mancagar')
@section('visual_eyebrow', 'Layanan Warga Desa Mancagar')
@section('visual_title', 'Ajukan & Unduh Surat Resmi Tanpa Perlu ke Kantor Desa')
@section('visual_subtitle', 'Masuk memakai 16 digit NIK terdaftar dan sandi bawaan (Tempat Lahir + Tanggal Lahir) untuk mengajukan surat bagi anggota 1 KK serta mengunduh PDF resmi berstempel desa dan QR verifikasi.')
@section('mobile_subtitle', 'Kec. Lebakwangi, Kab. Kuningan')

@section('visual_stepper')
    <div id="authStepperWrap" class="sidesa-auth-stepper" aria-label="Alur layanan SIDESA"></div>
@endsection

@push('styles')
<style>
    @media (min-width: 992px) {
        .sidesa-auth-shell {
            max-width: 1120px;
            height: min(620px, calc(100dvh - 36px));
            min-height: 560px;
            grid-template-columns: 1.05fr 1fr;
        }

        .sidesa-auth-visual {
            padding: 42px 42px;
        }

        .sidesa-auth-form-col {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .sidesa-auth-card {
            padding: 36px 46px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .sidesa-auth-card .card-title {
            font-size: 25px;
            margin-bottom: 6px;
        }

        .sidesa-auth-subtitle {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .sidesa-auth-card .form-label {
            font-size: 13.5px;
            margin-bottom: 6px;
        }

        .sidesa-auth-card .form-control,
        .sidesa-auth-card .form-select {
            height: 46px;
            font-size: 14.5px;
        }

        .sidesa-pw-toggle {
            top: 3px;
            width: 40px;
            height: 40px;
        }

        .btn-sidesa-primary {
            height: 46px;
            font-size: 15px;
        }
    }

    .auth-mode-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 12px;
        margin-bottom: 18px;
    }

    .auth-mode-tab {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 13.5px;
        font-weight: 700;
        padding: 10px 10px;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .auth-mode-tab.active {
        background: #ffffff;
        color: #1b365d;
        box-shadow: 0 2px 6px rgba(15, 29, 53, 0.08);
    }

    .auth-login-form {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .auth-login-form.d-none {
        display: none !important;
    }

    .auth-micro-hint {
        font-size: 12.5px;
        color: #64748b;
        margin-top: 6px;
        line-height: 1.45;
    }

    .auth-micro-hint strong {
        color: #b45309;
    }

    .auth-row-util {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin: 12px 0 16px;
        font-size: 13px;
    }

    .auth-text-btn {
        background: none;
        border: none;
        padding: 0;
        color: #1b365d;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        text-decoration: none;
    }

    .auth-text-btn:hover {
        color: #b45309;
        text-decoration: underline;
    }

    .modal .sidesa-pw-wrap .form-control {
        padding-right: 44px;
    }

    .modal .sidesa-pw-toggle {
        top: 50%;
        transform: translateY(-50%);
        height: 36px;
        width: 36px;
    }

    .auth-compact-footer {
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 13px;
        color: #64748b;
    }

    .auth-tip-box {
        margin-top: 14px;
        padding: 10px 12px;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        font-size: 12px;
        line-height: 1.5;
        color: #475569;
    }

    .auth-safe-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #475569;
    }

    .sidesa-auth-stepper {
        margin-top: 26px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 4px;
        position: relative;
        max-width: 410px;
    }

    .sidesa-auth-stepper::before {
        content: "";
        position: absolute;
        top: 9px;
        left: 16px;
        right: 16px;
        height: 2px;
        background: rgba(255, 255, 255, 0.22);
        z-index: 0;
    }

    .sidesa-step-item {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        flex: 1;
        gap: 6px;
    }

    .sidesa-step-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #1b365d;
        border: 2px solid #fbbf24;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 9px;
        font-weight: 800;
        color: #fbbf24;
    }

    .sidesa-step-item.is-first .sidesa-step-dot {
        background: #fbbf24;
        color: #10233f;
    }

    .sidesa-step-label {
        font-size: 11px;
        font-weight: 600;
        color: #e2e8f0;
        line-height: 1.25;
    }

    @media (max-width: 991px) {
        .auth-mode-tab {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .auth-text-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
        }

        .auth-row-util .form-check {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            gap: 8px;
        }

        .auth-row-util .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 0;
        }
    }
</style>
@endpush

@section('content')
    @php
        $initialMode = old('login_mode', request('tab') === 'staff' ? 'staff' : 'warga');
        if ($errors->has('email')) {
            $initialMode = 'staff';
        }
    @endphp

    <h2 class="card-title">Masuk ke SIDESA</h2>
    <p class="sidesa-auth-subtitle">Akses layanan surat warga atau panel pengelolaan Desa Mancagar.</p>

    @if (session('success'))
        <div class="alert alert-success py-2 px-3 mb-3" style="font-size: 12.5px; border-radius: 9px;">
            <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-info py-2 px-3 mb-3" style="font-size: 12.5px; border-radius: 9px;">
            <i class="fa fa-info-circle me-1"></i> {{ session('info') }}
        </div>
    @endif

    <div class="auth-mode-tabs" role="tablist" aria-label="Pilih mode masuk">
        <button type="button" class="auth-mode-tab {{ $initialMode === 'warga' ? 'active' : '' }}"
                data-auth-tab="warga" role="tab" aria-selected="{{ $initialMode === 'warga' ? 'true' : 'false' }}">
            <i class="fa fa-user me-1" aria-hidden="true"></i> Warga Desa
        </button>
        <button type="button" class="auth-mode-tab {{ $initialMode === 'staff' ? 'active' : '' }}"
                data-auth-tab="staff" role="tab" aria-selected="{{ $initialMode === 'staff' ? 'true' : 'false' }}">
            <i class="fa fa-shield me-1" aria-hidden="true"></i> Pengelola Desa
        </button>
    </div>

    {{-- Form Login Warga Desa (Ringkas 1 Layar) --}}
    <form id="formLoginWarga" method="POST" action="{{ route('login') }}" class="auth-login-form {{ $initialMode === 'warga' ? '' : 'd-none' }}">
        @csrf
        <input type="hidden" name="login_mode" value="warga">

        <div class="mb-3">
            <label for="nik" class="form-label">NIK (16 Digit)</label>
            <input id="nik" type="text" inputmode="numeric" maxlength="16"
                   class="form-control @error('nik') is-invalid @enderror"
                   name="nik" value="{{ old('nik') }}" placeholder="Masukkan 16 digit NIK terdaftar"
                   autocomplete="username" required autofocus>
            @error('nik')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="warga_password" class="form-label">Kata Sandi</label>
            <div class="sidesa-pw-wrap">
                <input id="warga_password" type="password"
                       class="form-control @if($initialMode === 'warga') @error('password') is-invalid @enderror @endif"
                       name="password" placeholder="Contoh: Kuningan11062004" autocomplete="current-password" required>
                <button type="button" class="sidesa-pw-toggle" data-pw-target="warga_password" aria-label="Tampilkan kata sandi">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
                @if($initialMode === 'warga')
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>
            <div class="auth-micro-hint">
                Sandi awal: <strong>Tempat Lahir + Tanggal Lahir</strong>
            </div>
        </div>

        <div class="auth-row-util">
            <div class="form-check m-0">
                <input class="form-check-input" type="checkbox" name="remember" id="rememberWarga" value="1">
                <label class="form-check-label text-muted" for="rememberWarga">Ingat saya</label>
            </div>
            <button type="button" class="auth-text-btn" data-bs-toggle="modal" data-bs-target="#modalLupaSandi">
                Lupa sandi?
            </button>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-sidesa-primary">
                <i class="fa fa-sign-in" aria-hidden="true"></i> Masuk
            </button>
        </div>

        <div class="auth-compact-footer">
            <span>NIK belum terdata? <a href="{{ route('register.user') }}" class="auth-text-btn">Ajukan Pendataan</a></span>
            <button type="button" class="auth-text-btn" data-bs-toggle="modal" data-bs-target="#modalCekSurat">
                <i class="fa fa-qrcode me-1" aria-hidden="true"></i>Cek Surat
            </button>
        </div>
    </form>

    {{-- Form Login Pengelola (Ringkas 1 Layar, Deteksi Peran Otomatis, Tanpa Remember Me) --}}
    <form id="formLoginStaff" method="POST" action="{{ route('login') }}" class="auth-login-form {{ $initialMode === 'staff' ? '' : 'd-none' }}">
        @csrf
        <input type="hidden" name="login_mode" value="staff">

        <div class="mb-3">
            <label for="email" class="form-label">Email Pengelola</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" placeholder="Masukkan email resmi pengelola" autocomplete="email" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-2">
            <label for="staff_password" class="form-label">Kata Sandi</label>
            <div class="sidesa-pw-wrap">
                <input id="staff_password" type="password"
                       class="form-control @if($initialMode === 'staff') @error('password') is-invalid @enderror @endif"
                       name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button type="button" class="sidesa-pw-toggle" data-pw-target="staff_password" aria-label="Tampilkan kata sandi">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                </button>
                @if($initialMode === 'staff')
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                @endif
            </div>
        </div>

        <div class="auth-row-util">
            <span class="auth-safe-pill">
                <i class="fa fa-lock" style="color: #b45309;" aria-hidden="true"></i>
                <span>Sesi aman: otomatis keluar 30 menit</span>
            </span>
            <button type="button" class="auth-text-btn" data-bs-toggle="modal" data-bs-target="#modalLupaSandiStaff">
                Lupa sandi?
            </button>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-sidesa-primary">
                <i class="fa fa-sign-in" aria-hidden="true"></i> Masuk Panel Pengelola
            </button>
        </div>

        <div class="auth-tip-box">
            <i class="fa fa-shield me-1" style="color: #1b365d;" aria-hidden="true"></i>
            Peran <strong>Admin Desa</strong> dan <strong>Karang Taruna</strong> dideteksi otomatis. Demi keamanan komputer kantor bersama, sesi pengelola tidak menyimpan opsi <em>Ingat saya</em>.
        </div>

        <div class="auth-compact-footer">
            <span>Khusus Admin Desa &amp; Karang Taruna</span>
            <button type="button" class="auth-text-btn" data-bs-toggle="modal" data-bs-target="#modalCekSurat">
                <i class="fa fa-qrcode me-1" aria-hidden="true"></i>Cek Surat
            </button>
        </div>
    </form>

    {{-- Modal Lupa Kata Sandi (Reset Mandiri via OTP WhatsApp + Fallback Admin Desa) --}}
    <div class="modal fade" id="modalLupaSandi" tabindex="-1" aria-labelledby="modalLupaSandiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="modal-header border-bottom-0 pb-1">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalLupaSandiLabel" style="color: #1b365d;">
                            <i class="fa fa-key me-1" style="color: #b45309;"></i> Reset Kata Sandi Warga
                        </h5>
                        <div class="small text-muted">Verifikasi identitas KK lalu terima kode OTP 6 digit di WhatsApp Anda.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-2" style="font-size: 13.5px; color: #334155;">
                    <div id="otpAlert" class="alert d-none py-2 px-3 mb-3" style="font-size: 12.5px; border-radius: 9px;"></div>

                    {{-- Langkah 1: Verifikasi NIK + 6 Digit No. KK + Tanggal Lahir --}}
                    <form id="formOtpStep1">
                        <div class="mb-2">
                            <label for="otpNik" class="form-label fw-semibold mb-1">NIK (16 Digit) <span class="text-danger">*</span></label>
                            <input type="text" inputmode="numeric" maxlength="16" id="otpNik" class="form-control" placeholder="Masukkan 16 digit NIK Anda" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="otpKk6" class="form-label fw-semibold mb-1">6 Digit Akhir No. KK <span class="text-danger">*</span></label>
                                <input type="text" inputmode="numeric" maxlength="6" id="otpKk6" class="form-control" placeholder="Contoh: 210001" required>
                            </div>
                            <div class="col-6">
                                <label for="otpDob" class="form-label fw-semibold mb-1">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" id="otpDob" class="form-control" required>
                            </div>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" id="btnSendOtp" class="btn btn-primary fw-semibold py-2" style="background: #1b365d; border-color: #1b365d; border-radius: 10px;">
                                <i class="fa fa-whatsapp me-1"></i> Kirim Kode OTP ke WhatsApp
                            </button>
                        </div>
                    </form>

                    {{-- Langkah 2: Input Kode OTP 6 Digit + Kata Sandi Baru --}}
                    <form id="formOtpStep2" class="d-none">
                        <div id="otpPhoneInfo" class="p-2 rounded mb-2 small" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;"></div>
                        <div id="otpDemoHint" class="d-none p-2 rounded mb-2 small" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e;"></div>

                        <div class="mb-2">
                            <label for="otpCode" class="form-label fw-semibold mb-1">Kode OTP (6 Digit) <span class="text-danger">*</span></label>
                            <input type="text" inputmode="numeric" maxlength="6" id="otpCode" class="form-control text-center fw-bold" style="letter-spacing: 6px; font-size: 18px;" placeholder="000000" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <label for="otpNewPass" class="form-label fw-semibold mb-1">Kata Sandi Baru <span class="text-danger">*</span></label>
                                <div class="sidesa-pw-wrap">
                                    <input type="password" id="otpNewPass" class="form-control" placeholder="Minimal 8 karakter" required>
                                    <button type="button" class="sidesa-pw-toggle" data-pw-target="otpNewPass" aria-label="Tampilkan kata sandi baru">
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label for="otpNewPassConfirm" class="form-label fw-semibold mb-1">Konfirmasi Sandi <span class="text-danger">*</span></label>
                                <div class="sidesa-pw-wrap">
                                    <input type="password" id="otpNewPassConfirm" class="form-control" placeholder="Ulangi sandi baru" required>
                                    <button type="button" class="sidesa-pw-toggle" data-pw-target="otpNewPassConfirm" aria-label="Tampilkan konfirmasi kata sandi">
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mb-3">
                            <button type="button" id="btnOtpBack" class="btn btn-outline-secondary btn-sm px-3">Kembali</button>
                            <button type="submit" id="btnVerifyOtp" class="btn btn-primary btn-sm fw-semibold flex-grow-1 py-2" style="background: #1b365d; border-color: #1b365d; border-radius: 9px;">
                                <i class="fa fa-check-circle me-1"></i> Verifikasi &amp; Simpan Sandi Baru
                            </button>
                        </div>
                    </form>

                    <div class="pt-2 border-top small text-muted" style="line-height: 1.55;">
                        <strong>Belum mendaftarkan WhatsApp di akun?</strong>
                        Hubungi <a href="{{ url('/kontak') }}" class="fw-semibold" style="color: #1b365d;">Kasi Pelayanan / Admin Desa</a> untuk reset manual ke sandi bawaan desa. Kata sandi tidak pernah dikirim lewat WhatsApp atau email.
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Lupa Kata Sandi Khusus Pengelola (Tautan Email 30 Menit + Eskalasi Berjenjang) --}}
    <div class="modal fade" id="modalLupaSandiStaff" tabindex="-1" aria-labelledby="modalLupaSandiStaffLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="modal-header border-bottom-0 pb-1">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalLupaSandiStaffLabel" style="color: #1b365d;">
                            <i class="fa fa-envelope-o me-1" style="color: #b45309;"></i> Reset Kata Sandi Pengelola
                        </h5>
                        <div class="small text-muted">Tautan untuk membuat kata sandi baru dikirim ke email pengelola terdaftar (berlaku 30 menit).</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-2" style="font-size: 13.5px; color: #334155;">
                    <div id="staffResetAlert" class="alert d-none py-2 px-3 mb-3" style="font-size: 12.5px; border-radius: 9px;"></div>
                    <div id="staffResetDemoBox" class="d-none p-2 rounded mb-3 small" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e;"></div>

                    <form id="formStaffResetEmail">
                        <div class="mb-3">
                            <label for="staffResetEmail" class="form-label fw-semibold mb-1">Email Pengelola Terdaftar <span class="text-danger">*</span></label>
                            <input type="email" id="staffResetEmail" class="form-control" placeholder="Masukkan email akun Admin Desa atau Karang Taruna" required>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" id="btnSendStaffReset" class="btn btn-primary fw-semibold py-2" style="background: #1b365d; border-color: #1b365d; border-radius: 10px;">
                                <i class="fa fa-paper-plane me-1"></i> Kirim Tautan Reset ke Email
                            </button>
                        </div>
                    </form>

                    <div class="pt-2 border-top small text-muted" style="line-height: 1.55;">
                        <strong>Tidak dapat mengakses email akun?</strong>
                        Pengurus Karang Taruna hubungi <strong>Admin Desa</strong>; Admin Desa hubungi <strong>Sekretaris Desa / Admin Utama</strong> untuk pemulihan manual. Kata sandi tidak pernah dikirim lewat email atau WhatsApp.
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Cek Keaslian Surat via Kode Verifikasi --}}
    <div class="modal fade" id="modalCekSurat" tabindex="-1" aria-labelledby="modalCekSuratLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalCekSuratLabel" style="color: #1b365d;">
                        <i class="fa fa-qrcode me-1" style="color: #b45309;"></i> Cek Keaslian Surat Desa
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formCekKodeSurat">
                    <div class="modal-body" style="font-size: 13.5px; color: #334155;">
                        <p class="mb-3">
                            Masukkan kode verifikasi yang tertera di pojok kiri bawah surat keterangan resmi Desa Mancagar.
                        </p>
                        <div class="mb-2">
                            <label for="inputKodeVerif" class="form-label fw-semibold">Kode Verifikasi Surat</label>
                            <input type="text" id="inputKodeVerif" class="form-control" placeholder="Contoh: MNC-AB12CD34EF56" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary px-3">Periksa Dokumen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('[data-auth-tab]');
    var formWarga = document.getElementById('formLoginWarga');
    var formStaff = document.getElementById('formLoginStaff');
    var nikInput = document.getElementById('nik');
    var formCekKode = document.getElementById('formCekKodeSurat');
    var visualEyebrow = document.getElementById('authVisualEyebrow');
    var visualTitle = document.getElementById('authVisualTitle');
    var visualSub = document.getElementById('authVisualSub');

    var panelCopy = {
        warga: {
            eyebrow: 'Layanan Warga Desa Mancagar',
            title: 'Ajukan & Unduh Surat Resmi Tanpa Perlu ke Kantor Desa',
            sub: 'Masuk memakai 16 digit NIK terdaftar dan sandi bawaan (Tempat Lahir + Tanggal Lahir) untuk mengajukan surat bagi anggota 1 KK serta mengunduh PDF resmi berstempel desa dan QR verifikasi.',
            steps: ['Masuk NIK', 'Ajukan Surat', 'Verifikasi', 'Notif WA', 'Cetak QR']
        },
        staff: {
            eyebrow: 'Panel Pengelolaan Desa',
            title: 'Kelola Administrasi, Publikasi, dan Layanan Warga',
            sub: 'Akses khusus Admin Desa dan Karang Taruna untuk memverifikasi permohonan surat, mendata warga baru, mengelola kependudukan, berita, agenda, katalog UMKM, serta modul E-Learning.',
            steps: ['Masuk Email', 'Tinjau Berkas', 'Setujui', 'Terbit QR & WA']
        }
    };

    var stepperWrap = document.getElementById('authStepperWrap');

    function applyPanelCopy(mode) {
        var copy = panelCopy[mode] || panelCopy.warga;
        if (visualEyebrow) visualEyebrow.textContent = copy.eyebrow;
        if (visualTitle) visualTitle.textContent = copy.title;
        if (visualSub) visualSub.textContent = copy.sub;
        if (stepperWrap && Array.isArray(copy.steps)) {
            stepperWrap.innerHTML = copy.steps.map(function (label, idx) {
                return '<div class="sidesa-step-item' + (idx === 0 ? ' is-first' : '') + '">'
                    + '<span class="sidesa-step-dot">' + (idx + 1) + '</span>'
                    + '<span class="sidesa-step-label">' + label + '</span>'
                    + '</div>';
            }).join('');
        }
    }

    if (nikInput) {
        nikInput.addEventListener('input', function () {
            var clean = nikInput.value.replace(/\D/g, '');
            if (clean !== nikInput.value) nikInput.value = clean;
        });
    }

    applyPanelCopy('{{ $initialMode }}');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var mode = tab.getAttribute('data-auth-tab');
            tabs.forEach(function (t) {
                var active = t === tab;
                t.classList.toggle('active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            if (formWarga) formWarga.classList.toggle('d-none', mode !== 'warga');
            if (formStaff) formStaff.classList.toggle('d-none', mode !== 'staff');
            applyPanelCopy(mode);
        });
    });

    if (formCekKode) {
        formCekKode.addEventListener('submit', function (e) {
            e.preventDefault();
            var kode = (document.getElementById('inputKodeVerif')?.value || '').trim();
            if (!kode) return;
            window.location.href = '/verifikasi-surat/' + encodeURIComponent(kode);
        });
    }

    // 2-Step WhatsApp OTP Password Reset Flow
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    var formOtp1 = document.getElementById('formOtpStep1');
    var formOtp2 = document.getElementById('formOtpStep2');
    var otpAlert = document.getElementById('otpAlert');
    var otpPhoneInfo = document.getElementById('otpPhoneInfo');
    var otpDemoHint = document.getElementById('otpDemoHint');
    var btnSendOtp = document.getElementById('btnSendOtp');
    var btnVerifyOtp = document.getElementById('btnVerifyOtp');
    var btnOtpBack = document.getElementById('btnOtpBack');
    var activeOtpNik = '';

    ['otpNik', 'otpKk6', 'otpCode'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', function () {
                var clean = el.value.replace(/\D/g, '');
                if (clean !== el.value) el.value = clean;
            });
        }
    });

    function showOtpAlert(msg, type) {
        if (!otpAlert) return;
        otpAlert.className = 'alert py-2 px-3 mb-3 alert-' + (type || 'info');
        otpAlert.textContent = msg;
    }

    function hideOtpAlert() {
        if (!otpAlert) return;
        otpAlert.className = 'alert d-none py-2 px-3 mb-3';
        otpAlert.textContent = '';
    }

    if (formOtp1) {
        formOtp1.addEventListener('submit', function (e) {
            e.preventDefault();
            hideOtpAlert();
            var nikVal = (document.getElementById('otpNik')?.value || '').trim();
            var kk6Val = (document.getElementById('otpKk6')?.value || '').trim();
            var dobVal = (document.getElementById('otpDob')?.value || '').trim();

            btnSendOtp.disabled = true;
            btnSendOtp.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Memverifikasi...';

            fetch(@json(route('warga.password.otp.send')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ nik: nikVal, kk_last6: kk6Val, tanggal_lahir: dobVal })
            })
            .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
            .then(function (result) {
                if (!result.ok || !result.data.success) {
                    var errMsg = result.data.message || (result.data.errors ? Object.values(result.data.errors)[0][0] : 'Gagal mengirim kode OTP.');
                    showOtpAlert(errMsg, 'danger');
                    return;
                }
                activeOtpNik = nikVal;
                formOtp1.classList.add('d-none');
                formOtp2.classList.remove('d-none');
                otpPhoneInfo.innerHTML = '<i class="fa fa-check-circle me-1"></i> Kode OTP 6 digit dikirim ke WhatsApp <strong>' + (result.data.masked_phone || '-') + '</strong> (berlaku ' + (result.data.expires_minutes || 10) + ' menit).';

                if (result.data.demo_otp) {
                    otpDemoHint.classList.remove('d-none');
                    otpDemoHint.innerHTML = '<strong>Mode Uji Lokal (FONNTE_TOKEN belum diisi):</strong> Gunakan kode OTP <code style="font-size: 14px;">' + result.data.demo_otp + '</code>';
                } else {
                    otpDemoHint.classList.add('d-none');
                }
            })
            .catch(function () {
                showOtpAlert('Terjadi gangguan koneksi. Coba beberapa saat lagi.', 'danger');
            })
            .finally(function () {
                btnSendOtp.disabled = false;
                btnSendOtp.innerHTML = '<i class="fa fa-whatsapp me-1"></i> Kirim Kode OTP ke WhatsApp';
            });
        });
    }

    if (btnOtpBack) {
        btnOtpBack.addEventListener('click', function () {
            hideOtpAlert();
            formOtp2.classList.add('d-none');
            formOtp1.classList.remove('d-none');
        });
    }

    if (formOtp2) {
        formOtp2.addEventListener('submit', function (e) {
            e.preventDefault();
            hideOtpAlert();
            var otpVal = (document.getElementById('otpCode')?.value || '').trim();
            var pwVal = document.getElementById('otpNewPass')?.value || '';
            var pwConfVal = document.getElementById('otpNewPassConfirm')?.value || '';

            btnVerifyOtp.disabled = true;
            btnVerifyOtp.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Menyimpan...';

            fetch(@json(route('warga.password.otp.verify')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    nik: activeOtpNik,
                    otp: otpVal,
                    new_password: pwVal,
                    new_password_confirmation: pwConfVal
                })
            })
            .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
            .then(function (result) {
                if (!result.ok || !result.data.success) {
                    var errMsg = result.data.message || (result.data.errors ? Object.values(result.data.errors)[0][0] : 'Gagal memverifikasi kode OTP.');
                    showOtpAlert(errMsg, 'danger');
                    return;
                }
                showOtpAlert(result.data.message || 'Kata sandi berhasil diperbarui!', 'success');
                formOtp2.reset();
                formOtp2.classList.add('d-none');
                formOtp1.classList.remove('d-none');
                if (nikInput && activeOtpNik) {
                    nikInput.value = activeOtpNik;
                }
            })
            .catch(function () {
                showOtpAlert('Terjadi gangguan koneksi. Coba beberapa saat lagi.', 'danger');
            })
            .finally(function () {
                btnVerifyOtp.disabled = false;
                btnVerifyOtp.innerHTML = '<i class="fa fa-check-circle me-1"></i> Verifikasi &amp; Simpan Sandi Baru';
            });
        });
    }

    // Staff Email Password Reset Flow (30-min token link + local test fallback)
    var formStaffReset = document.getElementById('formStaffResetEmail');
    var staffResetAlert = document.getElementById('staffResetAlert');
    var staffResetDemoBox = document.getElementById('staffResetDemoBox');
    var btnSendStaffReset = document.getElementById('btnSendStaffReset');

    if (formStaffReset) {
        formStaffReset.addEventListener('submit', function (e) {
            e.preventDefault();
            if (staffResetAlert) {
                staffResetAlert.className = 'alert d-none py-2 px-3 mb-3';
                staffResetAlert.textContent = '';
            }
            if (staffResetDemoBox) {
                staffResetDemoBox.className = 'd-none p-2 rounded mb-3 small';
                staffResetDemoBox.innerHTML = '';
            }

            var emailVal = (document.getElementById('staffResetEmail')?.value || '').trim();
            btnSendStaffReset.disabled = true;
            btnSendStaffReset.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Mengirim tautan...';

            fetch(@json(route('staff.password.email')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ email: emailVal })
            })
            .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
            .then(function (result) {
                if (!result.ok || !result.data.success) {
                    var errMsg = result.data.message || (result.data.errors ? Object.values(result.data.errors)[0][0] : 'Gagal mengirim tautan pemulihan.');
                    staffResetAlert.className = 'alert alert-danger py-2 px-3 mb-3';
                    staffResetAlert.textContent = errMsg;
                    return;
                }
                staffResetAlert.className = 'alert alert-success py-2 px-3 mb-3';
                staffResetAlert.textContent = result.data.message || 'Tautan pemulihan kata sandi telah dikirim ke email Anda.';

                if (result.data.demo_reset_url && staffResetDemoBox) {
                    staffResetDemoBox.classList.remove('d-none');
                    staffResetDemoBox.innerHTML = '<strong>Mode Uji Lokal (SMTP Gmail belum diisi di .env):</strong> '
                        + '<a href="' + result.data.demo_reset_url + '" class="fw-bold" style="color:#1b365d;text-decoration:underline;">Klik di sini untuk membuka tautan reset (berlaku 30 menit)</a>';
                }
            })
            .catch(function () {
                staffResetAlert.className = 'alert alert-danger py-2 px-3 mb-3';
                staffResetAlert.textContent = 'Terjadi gangguan koneksi. Coba beberapa saat lagi.';
            })
            .finally(function () {
                btnSendStaffReset.disabled = false;
                btnSendStaffReset.innerHTML = '<i class="fa fa-paper-plane me-1"></i> Kirim Tautan Reset ke Email';
            });
        });
    }
});
</script>
@endpush
