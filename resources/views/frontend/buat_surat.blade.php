@extends('constra_template.master')

@section('title')
    Pelayanan Surat Daring - SIDESA Desa Mancagar
@endsection

@push('styles')
<style>
    .surat-section {
        padding: 50px 0 75px;
        background: #f8fafc;
    }

    .surat-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px 30px;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
        margin-bottom: 24px;
    }

    .surat-step-title {
        font-size: 15px;
        font-weight: 800;
        color: #1b365d;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 10px;
        margin: 0 0 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .surat-step-title i {
        color: #b45309;
    }

    .surat-form-card label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .surat-form-card .form-control {
        height: 42px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        box-shadow: none;
        font-size: 13.5px;
        color: #0f172a;
    }

    .surat-form-card .form-control:focus {
        border-color: #1b365d;
    }

    .surat-form-card .form-control[readonly] {
        background-color: #f8fafc;
        color: #475569;
    }

    .nik-status-pill {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        margin-top: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
    }

    .nik-status-pill--ok {
        background: #dcfce7;
        color: #166534;
    }

    .nik-status-pill--err {
        background: #fee2e2;
        color: #991b1b;
    }

    .surat-submit-btn {
        background: #1b365d;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 12px 28px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.18s ease;
    }

    .surat-submit-btn:hover {
        background: #b45309;
        color: #ffffff;
    }

    .surat-side-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
        margin-bottom: 20px;
    }

    .surat-side-card h4 {
        font-size: 16px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 12px;
    }

    .surat-side-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .surat-side-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
        color: #475569;
        line-height: 1.55;
        margin-bottom: 10px;
    }

    .surat-side-list li i {
        color: #b45309;
        margin-top: 3px;
    }

    .surat-tabs-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
    }

    .surat-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 46px;
        padding: 10px 20px;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .surat-tab-btn:hover {
        border-color: #1b365d;
        color: #1b365d;
    }

    .surat-tab-btn.active {
        background: #1b365d;
        border-color: #1b365d;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(27, 54, 93, 0.18);
    }

    .surat-tab-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        padding: 0 7px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        background: #fef3c7;
        color: #92400e;
    }

    .surat-tab-btn.active .surat-tab-badge {
        background: #fbbf24;
        color: #1b365d;
    }

    .riwayat-item-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        background: #ffffff;
        margin-bottom: 14px;
        transition: border-color 0.15s ease;
    }

    .riwayat-item-card.is-approved {
        border-color: #a7f3d0;
        background: #fcfefd;
    }

    .riwayat-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .riwayat-status-pill.approve {
        background: #dcfce7;
        color: #166534;
    }

    .riwayat-status-pill.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .riwayat-status-pill.cancel {
        background: #fee2e2;
        color: #991b1b;
    }

    .riwayat-download-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 8px 16px;
        border-radius: 9px;
        background: #059669;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.15s ease;
    }

    .riwayat-download-btn:hover {
        background: #047857;
        color: #ffffff;
        text-decoration: none;
    }

    .riwayat-preview-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 8px 14px;
        border-radius: 9px;
        background: #ffffff;
        color: #1b365d;
        border: 1.5px solid #cbd5e1;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
    }

    .riwayat-preview-btn:hover {
        border-color: #1b365d;
        color: #1b365d;
        text-decoration: none;
    }

    .surat-pw-wrap {
        position: relative;
    }

    .surat-pw-wrap .form-control {
        padding-right: 44px;
    }

    .surat-pw-toggle {
        position: absolute;
        top: 50%;
        right: 4px;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border: none;
        background: transparent;
        color: #64748b;
        border-radius: 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .surat-pw-toggle:hover {
        color: #1b365d;
        background: rgba(27, 54, 93, 0.06);
    }

    @media (max-width: 767px) {
        .surat-form-card {
            padding: 20px 16px;
        }
        .surat-tab-btn {
            flex: 1 1 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div id="banner-area" class="banner-area" style="background-image:url({{ asset('constra/images/banner/satu.jpg') }})">
    <div class="banner-text">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="banner-heading">
                        <h1 class="banner-title">Pelayanan Surat Daring</h1>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item">Pelayanan</li>
                            <li class="breadcrumb-item active">Buat Surat</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="surat-section">
    <div class="container">
        @php
            $riwayatSurat = $riwayatSurat ?? collect();
            $approvedCount = $approvedCount ?? 0;
            $activeTab = $activeTab ?? 'ajukan';
            $isWargaAccount = $isWargaAccount ?? false;
            $myPenduduk = $myPenduduk ?? null;
            $anggotaKK = $anggotaKK ?? collect();
            if ($errors->has('current_password') || $errors->has('new_password')) {
                $activeTab = 'sandi';
            } elseif ($errors->any()) {
                $activeTab = 'ajukan';
            }
            $selectedNik = old('nik', $myPenduduk->nik ?? '');
            $initialPerson = $anggotaKK->firstWhere('nik', $selectedNik) ?? $myPenduduk;
        @endphp

        <div class="surat-tabs-bar" role="tablist" aria-label="Menu Pelayanan Surat">
            <button type="button" id="tabBtnAjukan" class="surat-tab-btn {{ $activeTab === 'ajukan' ? 'active' : '' }}"
                    role="tab" aria-selected="{{ $activeTab === 'ajukan' ? 'true' : 'false' }}" data-target="paneAjukan">
                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                Ajukan Surat Baru
            </button>
            <button type="button" id="tabBtnRiwayat" class="surat-tab-btn {{ $activeTab === 'riwayat' ? 'active' : '' }}"
                    role="tab" aria-selected="{{ $activeTab === 'riwayat' ? 'true' : 'false' }}" data-target="paneRiwayat">
                <i class="fa fa-folder-open-o" aria-hidden="true"></i>
                Riwayat &amp; Unduh Surat Saya
                <span class="surat-tab-badge">{{ $riwayatSurat->count() }}</span>
            </button>
            @if($isWargaAccount)
                <button type="button" id="tabBtnSandi" class="surat-tab-btn {{ $activeTab === 'sandi' ? 'active' : '' }}"
                        role="tab" aria-selected="{{ $activeTab === 'sandi' ? 'true' : 'false' }}" data-target="paneSandi">
                    <i class="fa fa-key" aria-hidden="true"></i>
                    Ubah Kata Sandi
                </button>
            @endif
        </div>

        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 10px;">
                <i class="fa fa-check-circle me-1"></i> {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <div id="paneAjukan" class="{{ $activeTab === 'ajukan' ? '' : 'd-none' }}">
                <div class="surat-form-card">
                    <h2 style="font-size: 22px; font-weight: 800; color: #1b365d; margin: 0 0 6px;">
                        Formulir Pengajuan Surat Keterangan
                    </h2>
                    <p style="font-size: 13.5px; color: #475569; margin: 0 0 22px;">
                        @if($isWargaAccount && $anggotaKK->count() > 0)
                            Pilih pemohon dari anggota keluarga dalam 1 Kartu Keluarga (KK) Anda. Biodata pemohon otomatis terisi dari basis data kependudukan Desa Mancagar.
                        @else
                            Masukkan 16 digit NIK agar biodata terisi otomatis dari basis data kependudukan Desa Mancagar.
                        @endif
                    </p>

                    @if ($errors->any() && !$errors->has('current_password') && !$errors->has('new_password'))
                        <div class="alert alert-danger" style="border-radius: 8px;">
                            <ul style="margin: 0; padding-left: 18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($isWargaAccount && $anggotaKK->isEmpty())
                        <div class="alert alert-warning" style="border-radius: 10px;">
                            <i class="fa fa-exclamation-triangle me-1"></i>
                            Akun Anda belum terhubung dengan NIK pada Data Penduduk Desa Mancagar. Silakan keluar lalu masuk kembali melalui tab <strong>Warga Desa (NIK)</strong>.
                        </div>
                    @endif

                    <form action="{{ route('suratsimpan') }}" method="POST" role="form" enctype="multipart/form-data">
                        @csrf

                        <div class="surat-step-title">
                            <i class="fa fa-id-card-o"></i> 1. Identitas Pemohon {{ $isWargaAccount ? '(Anggota 1 KK)' : '(Auto-fill NIK)' }}
                        </div>

                        @if($isWargaAccount && $anggotaKK->count() > 0)
                            <div class="mb-3 p-3 rounded" style="background: #f8fafc; border: 1px solid #dbeafe;">
                                <label for="pilihAnggotaKK" class="form-label mb-1" style="color: #1b365d;">
                                    <i class="fa fa-users me-1"></i> Pilih Anggota Keluarga (No. KK: {{ $myPenduduk->no_kk ?? '-' }})
                                </label>
                                <select id="pilihAnggotaKK" class="form-select">
                                    @foreach($anggotaKK as $anggota)
                                        <option value="{{ $anggota->nik }}"
                                                {{ $selectedNik === $anggota->nik ? 'selected' : '' }}>
                                            {{ $anggota->nama_lengkap }} ({{ $anggota->hubungan ?: 'Anggota KK' }}) - NIK: {{ $anggota->nik }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-1">
                                    Demi keamanan data warga, pengajuan surat hanya dapat dilakukan untuk diri sendiri atau anggota dalam 1 KK yang sama.
                                </small>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group {{ $errors->has('nik') ? 'has-error' : '' }}">
                                    <label for="nik">Nomor Induk Kependudukan (NIK) <span class="text-danger">*</span></label>
                                    <input type="text" inputmode="numeric" name="nik" id="nik" maxlength="16" class="form-control"
                                           placeholder="Masukkan 16 digit NIK..."
                                           value="{{ old('nik', $initialPerson->nik ?? '') }}"
                                           {{ $isWargaAccount ? 'readonly' : '' }} required>
                                    @if(!$isWargaAccount)
                                        <div id="nikStatus" class="nik-status-pill">Ketik 16 digit NIK untuk pencarian otomatis</div>
                                    @else
                                        <div id="nikStatus" class="nik-status-pill nik-status-pill--ok">Terverifikasi sebagai warga Desa Mancagar (1 KK)</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="no_kk">Nomor Kartu Keluarga (KK)</label>
                                    <input type="text" readonly name="no_kk" id="no_kk" class="form-control" placeholder="Terisi otomatis dari NIK" value="{{ old('no_kk', $initialPerson->no_kk ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" readonly name="nama" id="nama" class="form-control" placeholder="Terisi otomatis dari NIK" value="{{ old('nama', $initialPerson->nama_lengkap ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <input type="text" readonly name="jenis_kelamin" id="jenis_kelamin" class="form-control" value="{{ old('jenis_kelamin', $initialPerson->jenis_kelamin ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tempat_lahir">Tempat Lahir</label>
                                    <input type="text" readonly name="tempat_lahir" id="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $initialPerson->tempat_lahir ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="text" readonly name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $initialPerson->tanggal_lahir ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status_penduduk">Status Perkawinan</label>
                                    <input type="text" readonly name="status_penduduk" id="status_penduduk" class="form-control" value="{{ old('status_penduduk', $initialPerson->status ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pekerjaan">Pekerjaan</label>
                                    <input type="text" readonly name="pekerjaan" id="pekerjaan" class="form-control" value="{{ old('pekerjaan', $initialPerson->pekerjaan ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dusun">Dusun</label>
                                    <input type="text" readonly name="dusun" id="dusun" class="form-control" value="{{ old('dusun', $initialPerson->dusun ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="rt">RT</label>
                                    <input type="text" readonly name="rt" id="rt" class="form-control" value="{{ old('rt', $initialPerson->rt ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="rw">RW</label>
                                    <input type="text" readonly name="rw" id="rw" class="form-control" value="{{ old('rw', $initialPerson->rw ?? '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="surat-step-title" style="margin-top: 14px;">
                            <i class="fa fa-file-text-o"></i> 2. Detail Permohonan Surat
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group {{ $errors->has('pilihsurat') ? 'has-error' : '' }}">
                                    <label for="pilihsurat">Jenis Surat <span class="text-danger">*</span></label>
                                    <select name="pilihsurat" id="pilihsurat" class="form-select" required>
                                        <option value="">-- Pilih Jenis Surat --</option>
                                        <option value="Surat Keterangan Tidak Mampu" {{ old('pilihsurat') == 'Surat Keterangan Tidak Mampu' ? 'selected' : '' }}>Surat Keterangan Tidak Mampu (SKTM)</option>
                                        <option value="Surat Keterangan Usaha" {{ old('pilihsurat') == 'Surat Keterangan Usaha' ? 'selected' : '' }}>Surat Keterangan Usaha (SKU)</option>
                                        <option value="Surat Keterangan Domisili" {{ old('pilihsurat') == 'Surat Keterangan Domisili' ? 'selected' : '' }}>Surat Keterangan Domisili (SKD)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group {{ $errors->has('no_hp') ? 'has-error' : '' }}">
                                    <label for="no_hp">Nomor HP / WhatsApp Aktif <span class="text-danger">*</span></label>
                                    <input type="tel" inputmode="tel" name="no_hp" id="no_hp" class="form-control"
                                           placeholder="Contoh: 081234567890" value="{{ old('no_hp') }}" required>
                                </div>
                            </div>
                        </div>

                        <div id="syaratSKU" style="display: {{ old('pilihsurat') == 'Surat Keterangan Usaha' ? 'block' : 'none' }};">
                            <div class="form-group {{ $errors->has('bidang_usaha') ? 'has-error' : '' }}">
                                <label for="bidang_usaha">Bidang Usaha</label>
                                <input type="text" name="bidang_usaha" id="bidang_usaha" class="form-control"
                                       placeholder="Contoh: Pertanian, Warung Kelontong, Olahan UMKM" value="{{ old('bidang_usaha') }}">
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('permohonan') ? 'has-error' : '' }}">
                            <label for="permohonan">Deskripsi Keperluan Permohonan <span class="text-danger">*</span></label>
                            <textarea name="permohonan" id="permohonan" rows="3" class="form-control" style="height: auto;"
                                      placeholder="Contoh: Pengajuan beasiswa pendidikan atau persyaratan administrasi bank" required>{{ old('permohonan') }}</textarea>
                        </div>

                        <div class="text-end" style="margin-top: 22px;">
                            <button type="submit" class="surat-submit-btn">
                                <i class="fa fa-paper-plane"></i> Kirim Permohonan Surat
                            </button>
                        </div>
                    </form>
                </div>
                </div>

                <div id="paneRiwayat" class="{{ $activeTab === 'riwayat' ? '' : 'd-none' }}">
                    <div class="surat-form-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h2 style="font-size: 21px; font-weight: 800; color: #1b365d; margin: 0 0 4px;">
                                    Riwayat &amp; Unduh Surat Saya
                                </h2>
                                <p style="font-size: 13.5px; color: #475569; margin: 0;">
                                    Surat yang telah disetujui (Approve) otomatis dilengkapi tanda tangan Kepala Desa, stempel resmi desa, dan QR Code verifikasi keaslian.
                                </p>
                            </div>
                            @if($approvedCount > 0)
                                <span class="badge text-bg-success px-3 py-2" style="font-size: 12px; border-radius: 999px;">
                                    {{ $approvedCount }} Surat Siap Unduh
                                </span>
                            @endif
                        </div>

                        @forelse($riwayatSurat as $item)
                            @php
                                $st = $item['status'];
                                $pillClass = $st === 'Approve' ? 'approve' : ($st === 'Cancel' ? 'cancel' : 'pending');
                                $pillIcon = $st === 'Approve' ? 'fa-check-circle' : ($st === 'Cancel' ? 'fa-times-circle' : 'fa-clock-o');
                                $pillLabel = $st === 'Approve' ? 'Disetujui & Siap Cetak' : ($st === 'Cancel' ? 'Ditolak / Dibatalkan' : 'Menunggu Peninjauan');
                            @endphp
                            <div class="riwayat-item-card {{ $st === 'Approve' ? 'is-approved' : '' }}">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <span class="badge bg-light text-dark border me-1">{{ $item['short'] }}</span>
                                        <strong style="color: #1b365d; font-size: 15.5px;">{{ $item['label'] }}</strong>
                                    </div>
                                    <span class="riwayat-status-pill {{ $pillClass }}">
                                        <i class="fa {{ $pillIcon }}" aria-hidden="true"></i> {{ $pillLabel }}
                                    </span>
                                </div>

                                <div class="small text-muted mb-2 d-flex flex-wrap gap-3">
                                    <span><i class="fa fa-user me-1"></i> {{ $item['nama'] ?: '-' }}</span>
                                    <span>
                                        <i class="fa fa-calendar me-1"></i>
                                        Diajukan: {{ $item['created_at'] ? \Carbon\Carbon::parse($item['created_at'])->locale('id')->isoFormat('D MMM Y, HH:mm') : '-' }}
                                    </span>
                                    @if(!empty($item['nomor_surat']))
                                        <span class="text-dark fw-semibold">
                                            <i class="fa fa-hashtag me-1"></i> No: {{ $item['nomor_surat'] }}
                                        </span>
                                    @endif
                                </div>

                                <div style="font-size: 13.5px; color: #334155; margin-bottom: 10px;">
                                    <strong>Keperluan:</strong> {{ $item['permohonan'] ?: '-' }}
                                    @if(!empty($item['bidang_usaha']))
                                        <span class="d-block mt-1"><strong>Bidang Usaha:</strong> {{ $item['bidang_usaha'] }}</span>
                                    @endif
                                </div>

                                @if(!empty($item['catatan_admin']))
                                    <div class="small p-2 rounded mb-3" style="background: {{ $st === 'Cancel' ? '#fef2f2' : '#f8fafc' }}; border: 1px solid {{ $st === 'Cancel' ? '#fecaca' : '#e2e8f0' }}; color: {{ $st === 'Cancel' ? '#991b1b' : '#334155' }};">
                                        <strong>Catatan Admin:</strong> {{ $item['catatan_admin'] }}
                                    </div>
                                @endif

                                @if($st === 'Approve')
                                    <div class="d-flex flex-wrap align-items-center gap-2 pt-2 border-top">
                                        <a href="{{ route('surat.warga.unduh', ['jenis' => $item['jenis'], 'id' => $item['id'], 'mode' => 'download']) }}"
                                           class="riwayat-download-btn">
                                            <i class="fa fa-download" aria-hidden="true"></i> Unduh PDF Resmi
                                        </a>
                                        <a href="{{ route('surat.warga.unduh', ['jenis' => $item['jenis'], 'id' => $item['id']]) }}"
                                           target="_blank" rel="noopener" class="riwayat-preview-btn">
                                            <i class="fa fa-print" aria-hidden="true"></i> Lihat / Cetak
                                        </a>
                                        @if(!empty($item['verification_token']))
                                            <a href="{{ route('surat.verifikasi', ['token' => $item['verification_token']]) }}"
                                               target="_blank" rel="noopener" class="small text-muted ms-auto text-decoration-none">
                                                <i class="fa fa-qrcode me-1"></i> Cek Verifikasi ({{ $item['verification_token'] }})
                                            </a>
                                        @endif
                                    </div>
                                @elseif($st === 'Pending')
                                    <div class="small text-muted pt-2 border-top">
                                        <i class="fa fa-info-circle me-1 text-warning"></i>
                                        Tombol unduh PDF otomatis aktif setelah Kasi Pelayanan memverifikasi dan menyetujui permohonan Anda.
                                    </div>
                                @else
                                    <div class="small text-danger pt-2 border-top">
                                        <i class="fa fa-exclamation-circle me-1"></i>
                                        Silakan perbaiki data sesuai catatan admin lalu ajukan kembali pada tab <strong>Ajukan Surat Baru</strong>.
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-5 border rounded" style="background: #f8fafc; border-radius: 12px;">
                                <i class="fa fa-file-text-o fa-2x mb-2 text-muted" aria-hidden="true"></i>
                                <div class="fw-bold text-dark mb-1">Belum Ada Riwayat Pengajuan Surat</div>
                                <p class="small text-muted mb-3">Pengajuan SKTM, SKU, atau Surat Domisili yang Anda kirim akan muncul di sini.</p>
                                <button type="button" class="surat-submit-btn" id="btnSwitchToAjukan" style="padding: 9px 18px;">
                                    <i class="fa fa-plus me-1"></i> Buat Pengajuan Pertama
                                </button>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if($isWargaAccount)
                    <div id="paneSandi" class="{{ $activeTab === 'sandi' ? '' : 'd-none' }}">
                        <div class="surat-form-card mb-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <h2 style="font-size: 19px; font-weight: 800; color: #1b365d; margin: 0;">
                                    <i class="fa fa-whatsapp me-1" style="color: #15803d;"></i> WhatsApp Terverifikasi (OTP)
                                </h2>
                                @if(!empty(Auth::user()->wa_verified_at) && !empty(Auth::user()->no_hp))
                                    <span class="badge text-bg-success px-2 py-1">
                                        <i class="fa fa-check-circle me-1"></i> Terverifikasi: {{ Auth::user()->no_hp }}
                                    </span>
                                @endif
                            </div>
                            <p style="font-size: 13px; color: #475569; margin: 0 0 14px;">
                                Nomor WhatsApp ini digunakan untuk menerima kode OTP 6 digit bila suatu saat Anda lupa kata sandi. Perubahan nomor wajib diverifikasi ulang dengan kode OTP.
                            </p>

                            <div id="waUpdateAlert" class="alert d-none py-2 px-3 mb-2" style="font-size: 12.5px; border-radius: 9px;"></div>

                            <div class="row g-2 align-items-end">
                                <div class="col-md-8">
                                    <label for="waChangeInput">Ganti Nomor WhatsApp Aktif</label>
                                    <input type="tel" inputmode="tel" id="waChangeInput" class="form-control"
                                           value="{{ Auth::user()->no_hp }}" placeholder="Contoh: 081234567890">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" id="btnSendChangeWaOtp" class="surat-submit-btn w-100" style="padding: 10px 14px;">
                                        <i class="fa fa-whatsapp me-1"></i> Kirim OTP
                                    </button>
                                </div>
                            </div>

                            <div id="waChangeVerifyWrap" class="d-none mt-3 pt-3 border-top">
                                <div id="waChangeDemo" class="d-none p-2 rounded mb-2 small" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e;"></div>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-8">
                                        <label for="waChangeOtpInput">Masukkan Kode OTP 6 Digit</label>
                                        <input type="text" inputmode="numeric" maxlength="6" id="waChangeOtpInput" class="form-control text-center fw-bold" style="letter-spacing: 5px;" placeholder="000000">
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" id="btnVerifyChangeWaOtp" class="btn btn-success w-100 fw-bold" style="height: 42px; border-radius: 8px;">
                                            <i class="fa fa-check-circle me-1"></i> Verifikasi WA
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="surat-form-card">
                            <h2 style="font-size: 19px; font-weight: 800; color: #1b365d; margin: 0 0 6px;">
                                Ubah Kata Sandi Akun Warga
                            </h2>
                            <p style="font-size: 13px; color: #475569; margin: 0 0 18px;">
                                Perbarui kata sandi pribadi akun warga Anda kapan saja.
                            </p>

                            @if ($errors->has('current_password') || $errors->has('new_password'))
                                <div class="alert alert-danger" style="border-radius: 8px;">
                                    <ul style="margin: 0; padding-left: 18px;">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('surat.warga.password') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="current_password">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                                    <div class="surat-pw-wrap">
                                        <input type="password" id="current_password" name="current_password" class="form-control"
                                               placeholder="Masukkan kata sandi saat ini" required>
                                        <button type="button" class="surat-pw-toggle" data-surat-pw="current_password" aria-label="Tampilkan kata sandi saat ini">
                                            <i class="fa fa-eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="new_password">Kata Sandi Baru <span class="text-danger">*</span></label>
                                        <div class="surat-pw-wrap">
                                            <input type="password" id="new_password" name="new_password" class="form-control"
                                                   placeholder="Minimal 8 karakter" required>
                                            <button type="button" class="surat-pw-toggle" data-surat-pw="new_password" aria-label="Tampilkan kata sandi baru">
                                                <i class="fa fa-eye" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="new_password_confirmation">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                                        <div class="surat-pw-wrap">
                                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control"
                                                   placeholder="Ulangi kata sandi baru" required>
                                            <button type="button" class="surat-pw-toggle" data-surat-pw="new_password_confirmation" aria-label="Tampilkan konfirmasi kata sandi baru">
                                                <i class="fa fa-eye" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end mt-3">
                                    <button type="submit" class="surat-submit-btn">
                                        <i class="fa fa-save me-1"></i> Simpan Kata Sandi Baru
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4">
                <div class="surat-side-card">
                    <h4><i class="fa fa-info-circle" style="color: #b45309;"></i> Alur Layanan Surat</h4>
                    <ul class="surat-side-list">
                        <li><i class="fa fa-check-circle"></i><span>Ketik <strong>16 digit NIK</strong> agar data identitas terisi otomatis tanpa pengetikan ulang.</span></li>
                        <li><i class="fa fa-check-circle"></i><span>Pilih jenis surat (<strong>SKTM</strong>, <strong>SKU</strong>, atau <strong>Domisili</strong>) dan lengkapi keperluan serta nomor WhatsApp aktif.</span></li>
                        <li><i class="fa fa-check-circle"></i><span>Kasi Pelayanan akan memverifikasi permohonan pada jam kerja (Senin-Jumat, 08.00-15.00 WIB).</span></li>
                        <li><i class="fa fa-check-circle"></i><span>Setelah disetujui (<strong>Approve</strong>), unduh dan cetak PDF surat resmi lengkap dengan tanda tangan, stempel desa, serta QR verifikasi langsung dari tab <strong>Riwayat &amp; Unduh Surat Saya</strong>.</span></li>
                    </ul>
                    <a href="/panduan" class="agenda-view-all-btn" style="margin-top: 12px;">
                        Baca Panduan Lengkap <i class="fa fa-arrow-right"></i>
                    </a>
                </div>

                <div class="surat-side-card" style="border-top-color: #1b365d;">
                    <h4><i class="fa fa-question-circle" style="color: #1b365d;"></i> NIK Tidak Muncul?</h4>
                    <p style="font-size: 13px; color: #475569; line-height: 1.6; margin-bottom: 12px;">
                        Jika biodata tidak terisi otomatis setelah mengetik 16 digit NIK, silakan hubungi Kasi Pelayanan Kantor Desa Mancagar dengan membawa KTP &amp; KK untuk pemutakhiran data kependudukan.
                    </p>
                    <a href="/kontak" class="agenda-detail-btn">
                        <i class="fa fa-phone"></i> Hubungi Kantor Desa
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var nikInput = document.getElementById('nik');
    var statusEl = document.getElementById('nikStatus');
    var pilihSurat = document.getElementById('pilihsurat');
    var syaratSKU = document.getElementById('syaratSKU');
    var pilihAnggotaKK = document.getElementById('pilihAnggotaKK');
    var anggotaMap = @json($anggotaKK->keyBy('nik'));
    var fields = ['no_kk', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'status_penduduk', 'pekerjaan', 'dusun', 'rt', 'rw'];

    function fillPersonData(data) {
        if (!data) return;
        if (nikInput && data.nik) nikInput.value = data.nik;
        document.getElementById('no_kk').value = data.no_kk || '';
        document.getElementById('nama').value = data.nama_lengkap || '';
        document.getElementById('jenis_kelamin').value = data.jenis_kelamin || '';
        document.getElementById('tempat_lahir').value = data.tempat_lahir || '';
        document.getElementById('tanggal_lahir').value = data.tanggal_lahir || '';
        document.getElementById('status_penduduk').value = data.status || '';
        document.getElementById('pekerjaan').value = data.pekerjaan || '';
        document.getElementById('dusun').value = data.dusun || '';
        document.getElementById('rt').value = data.rt || '';
        document.getElementById('rw').value = data.rw || '';
    }

    if (pilihAnggotaKK) {
        pilihAnggotaKK.addEventListener('change', function () {
            var chosen = anggotaMap[pilihAnggotaKK.value];
            if (chosen) {
                fillPersonData(chosen);
                if (statusEl) {
                    statusEl.className = 'nik-status-pill nik-status-pill--ok';
                    statusEl.textContent = 'Data ' + (chosen.nama_lengkap || 'pemohon') + ' (1 KK) terisi otomatis.';
                }
            }
        });
    }

    function clearFields() {
        fields.forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.value = '';
        });
    }

    var debounceTimer = null;
    if (nikInput && !nikInput.readOnly) {
        nikInput.addEventListener('input', function () {
            var nik = nikInput.value.replace(/\D/g, '');
            if (nik !== nikInput.value) nikInput.value = nik;
            clearTimeout(debounceTimer);

            if (nik.length < 16) {
                clearFields();
                statusEl.className = 'nik-status-pill';
                statusEl.textContent = 'Ketik 16 digit NIK (' + nik.length + '/16)';
                return;
            }

            statusEl.className = 'nik-status-pill';
            statusEl.textContent = 'Mencari data penduduk...';

            debounceTimer = setTimeout(function () {
                fetch('/penduduk/' + encodeURIComponent(nik), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(function (res) { return res.ok ? res.json() : null; })
                .then(function (data) {
                    if (data && data.nama_lengkap) {
                        document.getElementById('no_kk').value = data.no_kk || '';
                        document.getElementById('nama').value = data.nama_lengkap || '';
                        document.getElementById('jenis_kelamin').value = data.jenis_kelamin || '';
                        document.getElementById('tempat_lahir').value = data.tempat_lahir || '';
                        document.getElementById('tanggal_lahir').value = data.tanggal_lahir || '';
                        document.getElementById('status_penduduk').value = data.status || '';
                        document.getElementById('pekerjaan').value = data.pekerjaan || '';
                        document.getElementById('dusun').value = data.dusun || '';
                        document.getElementById('rt').value = data.rt || '';
                        document.getElementById('rw').value = data.rw || '';
                        statusEl.className = 'nik-status-pill nik-status-pill--ok';
                        statusEl.textContent = 'Data penduduk ditemukan dan terisi otomatis.';
                    } else {
                        clearFields();
                        statusEl.className = 'nik-status-pill nik-status-pill--err';
                        statusEl.textContent = 'NIK tidak ditemukan di basis data penduduk desa.';
                    }
                })
                .catch(function () {
                    clearFields();
                    statusEl.className = 'nik-status-pill nik-status-pill--err';
                    statusEl.textContent = 'Gagal memeriksa NIK. Coba beberapa saat lagi.';
                });
            }, 250);
        });
    }

    if (pilihSurat && syaratSKU) {
        pilihSurat.addEventListener('change', function () {
            syaratSKU.style.display = pilihSurat.value === 'Surat Keterangan Usaha' ? 'block' : 'none';
        });
    }

    var tabButtons = document.querySelectorAll('.surat-tab-btn');
    var paneAjukan = document.getElementById('paneAjukan');
    var paneRiwayat = document.getElementById('paneRiwayat');
    var paneSandi = document.getElementById('paneSandi');
    var btnSwitchToAjukan = document.getElementById('btnSwitchToAjukan');

    function activateSuratTab(targetId) {
        tabButtons.forEach(function (btn) {
            var isMatch = btn.getAttribute('data-target') === targetId;
            btn.classList.toggle('active', isMatch);
            btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        });
        if (paneAjukan) paneAjukan.classList.toggle('d-none', targetId !== 'paneAjukan');
        if (paneRiwayat) paneRiwayat.classList.toggle('d-none', targetId !== 'paneRiwayat');
        if (paneSandi) paneSandi.classList.toggle('d-none', targetId !== 'paneSandi');
    }

    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activateSuratTab(btn.getAttribute('data-target'));
        });
    });

    if (btnSwitchToAjukan) {
        btnSwitchToAjukan.addEventListener('click', function () {
            activateSuratTab('paneAjukan');
        });
    }

    // Ganti & Verifikasi Nomor WhatsApp via OTP pada tab Ubah Kata Sandi
    var btnSendChangeWa = document.getElementById('btnSendChangeWaOtp');
    var btnVerifyChangeWa = document.getElementById('btnVerifyChangeWaOtp');
    var waChangeInput = document.getElementById('waChangeInput');
    var waChangeOtpInput = document.getElementById('waChangeOtpInput');
    var waChangeVerifyWrap = document.getElementById('waChangeVerifyWrap');
    var waChangeDemo = document.getElementById('waChangeDemo');
    var waUpdateAlert = document.getElementById('waUpdateAlert');
    var csrfMeta = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function showWaAlert(msg, type) {
        if (!waUpdateAlert) return;
        waUpdateAlert.className = 'alert py-2 px-3 mb-2 alert-' + (type || 'info');
        waUpdateAlert.textContent = msg;
    }

    if (btnSendChangeWa) {
        btnSendChangeWa.addEventListener('click', function () {
            var hp = (waChangeInput?.value || '').replace(/\D/g, '');
            if (hp.length < 9) {
                showWaAlert('Masukkan nomor WhatsApp aktif minimal 9 digit angka.', 'danger');
                return;
            }
            btnSendChangeWa.disabled = true;
            btnSendChangeWa.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Mengirim...';
            fetch(@json(route('warga.setup.send-otp')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfMeta },
                body: JSON.stringify({ no_hp: hp })
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    showWaAlert(res.data.message || 'Gagal mengirim OTP.', 'danger');
                    return;
                }
                showWaAlert(res.data.message || 'Kode OTP 6 digit telah dikirim ke WhatsApp Anda.', 'success');
                waChangeVerifyWrap.classList.remove('d-none');
                if (res.data.demo_otp) {
                    waChangeDemo.classList.remove('d-none');
                    waChangeDemo.innerHTML = '<strong>Mode Uji Lokal:</strong> Kode OTP <code style="font-size: 14px;">' + res.data.demo_otp + '</code>';
                } else {
                    waChangeDemo.classList.add('d-none');
                }
            })
            .catch(function () { showWaAlert('Gangguan jaringan saat mengirim OTP.', 'danger'); })
            .finally(function () {
                btnSendChangeWa.disabled = false;
                btnSendChangeWa.innerHTML = '<i class="fa fa-whatsapp me-1"></i> Kirim Ulang OTP';
            });
        });
    }

    if (btnVerifyChangeWa) {
        btnVerifyChangeWa.addEventListener('click', function () {
            var otp = (waChangeOtpInput?.value || '').replace(/\D/g, '');
            if (otp.length !== 6) {
                showWaAlert('Masukkan tepat 6 digit kode OTP.', 'danger');
                return;
            }
            btnVerifyChangeWa.disabled = true;
            fetch(@json(route('warga.setup.verify-otp')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfMeta },
                body: JSON.stringify({ otp: otp })
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.success) {
                    showWaAlert(res.data.message || 'Kode OTP tidak sesuai.', 'danger');
                    return;
                }
                window.location.href = @json(route('surat', ['tab' => 'sandi']));
            })
            .catch(function () { showWaAlert('Gangguan jaringan saat memverifikasi OTP.', 'danger'); })
            .finally(function () { btnVerifyChangeWa.disabled = false; });
        });
    }

    document.querySelectorAll('[data-surat-pw]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-surat-pw'));
            if (!input) return;
            var isPw = input.type === 'password';
            input.type = isPw ? 'text' : 'password';
            var icon = btn.querySelector('i');
            if (icon) icon.className = isPw ? 'fa fa-eye-slash' : 'fa fa-eye';
        });
    });
});
</script>
@endpush
