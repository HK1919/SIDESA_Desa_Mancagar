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

    @media (max-width: 767px) {
        .surat-form-card {
            padding: 20px 16px;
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
        <div class="row">
            <div class="col-md-8">
                <div class="surat-form-card">
                    <h2 style="font-size: 22px; font-weight: 800; color: #1b365d; margin: 0 0 6px;">
                        Formulir Pengajuan Surat Keterangan
                    </h2>
                    <p style="font-size: 13.5px; color: #475569; margin: 0 0 22px;">
                        Masukkan 16 digit NIK Anda agar biodata terisi otomatis dari basis data kependudukan Desa Mancagar.
                    </p>

                    @if (session('status'))
                        <div class="alert alert-success" style="border-radius: 8px;">
                            <i class="fa fa-check-circle"></i> {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" style="border-radius: 8px;">
                            <ul style="margin: 0; padding-left: 18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('suratsimpan') }}" method="POST" role="form" enctype="multipart/form-data">
                        @csrf

                        <div class="surat-step-title">
                            <i class="fa fa-id-card-o"></i> 1. Identitas Pemohon (Auto-fill NIK)
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group {{ $errors->has('nik') ? 'has-error' : '' }}">
                                    <label for="nik">Nomor Induk Kependudukan (NIK) <span class="text-danger">*</span></label>
                                    <input type="text" inputmode="numeric" name="nik" id="nik" maxlength="16" class="form-control"
                                           placeholder="Masukkan 16 digit NIK..." value="{{ old('nik') }}" required>
                                    <div id="nikStatus" class="nik-status-pill">Ketik 16 digit NIK untuk pencarian otomatis</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="no_kk">Nomor Kartu Keluarga (KK)</label>
                                    <input type="text" readonly name="no_kk" id="no_kk" class="form-control" placeholder="Terisi otomatis dari NIK" value="{{ old('no_kk') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" readonly name="nama" id="nama" class="form-control" placeholder="Terisi otomatis dari NIK" value="{{ old('nama') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <input type="text" readonly name="jenis_kelamin" id="jenis_kelamin" class="form-control" value="{{ old('jenis_kelamin') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tempat_lahir">Tempat Lahir</label>
                                    <input type="text" readonly name="tempat_lahir" id="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="text" readonly name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status_penduduk">Status Perkawinan</label>
                                    <input type="text" readonly name="status_penduduk" id="status_penduduk" class="form-control" value="{{ old('status_penduduk') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pekerjaan">Pekerjaan</label>
                                    <input type="text" readonly name="pekerjaan" id="pekerjaan" class="form-control" value="{{ old('pekerjaan') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dusun">Dusun</label>
                                    <input type="text" readonly name="dusun" id="dusun" class="form-control" value="{{ old('dusun') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="rt">RT</label>
                                    <input type="text" readonly name="rt" id="rt" class="form-control" value="{{ old('rt') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="rw">RW</label>
                                    <input type="text" readonly name="rw" id="rw" class="form-control" value="{{ old('rw') }}">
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

            <div class="col-md-4">
                <div class="surat-side-card">
                    <h4><i class="fa fa-info-circle" style="color: #b45309;"></i> Alur Layanan Surat</h4>
                    <ul class="surat-side-list">
                        <li><i class="fa fa-check-circle"></i><span>Ketik <strong>16 digit NIK</strong> agar data identitas terisi otomatis tanpa pengetikan ulang.</span></li>
                        <li><i class="fa fa-check-circle"></i><span>Pilih jenis surat (<strong>SKTM</strong>, <strong>SKU</strong>, atau <strong>Domisili</strong>) dan lengkapi keperluan serta nomor WhatsApp aktif.</span></li>
                        <li><i class="fa fa-check-circle"></i><span>Kasi Pelayanan akan memverifikasi permohonan pada jam kerja (Senin–Jumat, 08.00–15.00 WIB).</span></li>
                        <li><i class="fa fa-check-circle"></i><span>Konfirmasi pengambilan dokumen resmi akan dikirim ke nomor WhatsApp yang Anda daftarkan.</span></li>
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
    var fields = ['no_kk', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'status_penduduk', 'pekerjaan', 'dusun', 'rt', 'rw'];

    function clearFields() {
        fields.forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.value = '';
        });
    }

    var debounceTimer = null;
    if (nikInput) {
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
});
</script>
@endpush
