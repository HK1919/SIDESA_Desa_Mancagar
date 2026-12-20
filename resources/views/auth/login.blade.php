@extends('layouts.auth.app')

@section('title', 'Masuk - SIDESA Desa Mancagar')
@section('visual_eyebrow', 'Layanan Warga Desa Mancagar')
@section('visual_title', 'Ajukan & Unduh Surat Resmi Tanpa Perlu ke Kantor Desa')
@section('visual_subtitle', 'Masuk memakai 16 digit NIK terdaftar dan sandi bawaan (Tempat Lahir + Tanggal Lahir) untuk mengajukan surat bagi anggota 1 KK serta mengunduh PDF resmi berstempel desa dan QR verifikasi.')
@section('mobile_subtitle', 'Kec. Lebakwangi, Kab. Kuningan')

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
</style>
@endpush

@section('content')
    @php
        $initialMode = old('login_mode', 'warga');
        if ($errors->has('email') || $errors->has('level')) {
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
            <i class="fa fa-id-card-o me-1" aria-hidden="true"></i> Warga Desa (NIK)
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

    {{-- Form Login Pengelola (Ringkas 1 Layar) --}}
    <form id="formLoginStaff" method="POST" action="{{ route('login') }}" class="auth-login-form {{ $initialMode === 'staff' ? '' : 'd-none' }}">
        @csrf
        <input type="hidden" name="login_mode" value="staff">

        <div class="mb-2">
            <label for="email" class="form-label">Email Pengelola</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" placeholder="admin@desa.go.id" autocomplete="email" required>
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

        <div class="mb-2">
            <label for="level" class="form-label">Peran Pengelola</label>
            <select id="level" name="level" class="form-select @error('level') is-invalid @enderror" required>
                <option value="">Pilih peran</option>
                <option value="admin" {{ old('level') === 'admin' ? 'selected' : '' }}>Admin Desa</option>
                <option value="karangtaruna" {{ old('level') === 'karangtaruna' ? 'selected' : '' }}>Karang Taruna</option>
            </select>
            @error('level')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-row-util">
            <div class="form-check m-0">
                <input class="form-check-input" type="checkbox" name="remember" id="rememberStaff" value="1">
                <label class="form-check-label text-muted" for="rememberStaff">Ingat saya</label>
            </div>
            <button type="button" class="auth-text-btn" data-bs-toggle="modal" data-bs-target="#modalLupaSandi">
                Lupa sandi?
            </button>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-sidesa-primary">
                <i class="fa fa-sign-in" aria-hidden="true"></i> Masuk Panel Pengelola
            </button>
        </div>

        <div class="auth-compact-footer">
            <span>Khusus Admin &amp; Karang Taruna</span>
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
                        <strong>Belum mendaftarkan WhatsApp di akun atau pengelola lupa sandi?</strong>
                        Hubungi <a href="{{ url('/kontak') }}" class="fw-semibold" style="color: #1b365d;">Kasi Pelayanan / Admin Desa</a> untuk reset manual ke sandi bawaan desa.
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
            sub: 'Masuk memakai 16 digit NIK terdaftar dan sandi bawaan (Tempat Lahir + Tanggal Lahir) untuk mengajukan surat bagi anggota 1 KK serta mengunduh PDF resmi berstempel desa dan QR verifikasi.'
        },
        staff: {
            eyebrow: 'Panel Pengelolaan Desa',
            title: 'Kelola Administrasi, Publikasi, dan Layanan Warga',
            sub: 'Akses khusus Admin Desa dan Karang Taruna untuk memverifikasi permohonan surat, mendata warga baru, mengelola kependudukan, berita, agenda, katalog UMKM, serta modul E-Learning.'
        }
    };

    function applyPanelCopy(mode) {
        var copy = panelCopy[mode] || panelCopy.warga;
        if (visualEyebrow) visualEyebrow.textContent = copy.eyebrow;
        if (visualTitle) visualTitle.textContent = copy.title;
        if (visualSub) visualSub.textContent = copy.sub;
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
});
</script>
@endpush
