@extends('constra_template.master')

@section('title')
    Panduan Penggunaan - SIDESA Desa Mancagar
@endsection

@push('styles')
<style>
    .panduan-section {
        padding: 52px 0 74px;
        background: #f8fafc;
    }

    .panduan-header {
        margin-bottom: 28px;
    }

    .panduan-kicker {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #b45309;
        margin-bottom: 6px;
    }

    .panduan-title {
        font-size: clamp(1.4rem, 2.3vw, 1.8rem);
        font-weight: 800;
        color: #1b365d;
        letter-spacing: -0.02em;
        margin: 0 0 8px;
        text-transform: none;
    }

    .panduan-sub {
        font-size: 14px;
        color: #475569;
        max-width: 660px;
        margin: 0 auto;
    }

    .panduan-shortcuts {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-bottom: 34px;
    }

    .panduan-shortcut-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #ffffff;
        color: #1b365d;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.16s ease;
    }

    .panduan-shortcut-btn:hover {
        background: #1b365d;
        color: #ffffff;
        border-color: #1b365d;
        text-decoration: none;
    }

    .panduan-shortcut-btn i {
        color: #b45309;
    }

    .panduan-shortcut-btn:hover i {
        color: #fbbf24;
    }

    .panduan-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
        margin-bottom: 38px;
    }

    .panduan-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #cbd5e1;
        border-radius: 14px;
        padding: 26px 26px 24px;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
        display: flex;
        flex-direction: column;
    }

    .panduan-card--primary {
        border-top-color: #1b365d;
    }

    .panduan-card-head {
        padding-bottom: 14px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .panduan-card-index {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #b45309;
        margin-bottom: 5px;
    }

    .panduan-card-head h3 {
        font-size: 17.5px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 3px;
        line-height: 1.3;
    }

    .panduan-card-head span.panduan-card-note {
        font-size: 12.5px;
        color: #475569;
        font-weight: 500;
    }

    .panduan-steps {
        list-style: none;
        padding: 0;
        margin: 0 0 20px;
        flex: 1;
    }

    .panduan-steps li {
        display: flex;
        align-items: baseline;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px dashed #f1f5f9;
        font-size: 13.5px;
        color: #334155;
        line-height: 1.6;
    }

    .panduan-steps li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .panduan-step-num {
        font-size: 12px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        color: #b45309;
        min-width: 22px;
        flex-shrink: 0;
    }

    .panduan-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 13.5px;
        font-weight: 700;
        color: #1b365d;
        padding: 6px 0 0;
        text-decoration: none;
        align-self: flex-start;
        transition: color 0.16s ease, gap 0.16s ease;
    }

    .panduan-card-cta:hover {
        color: #b45309;
        gap: 10px;
        text-decoration: none;
    }

    /* FAQ Accordion */
    .panduan-faq-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 28px 30px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    .faq-item {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 12px;
        overflow: hidden;
    }

    .faq-item:last-child {
        margin-bottom: 0;
    }

    .faq-btn {
        width: 100%;
        background: #f8fafc;
        border: none;
        padding: 15px 18px;
        text-align: left;
        font-size: 14.5px;
        font-weight: 700;
        color: #1b365d;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        cursor: pointer;
    }

    .faq-btn:hover {
        background: #eff6ff;
    }

    .faq-icon {
        transition: transform 0.2s ease;
        color: #b45309;
    }

    .faq-item.is-open .faq-icon {
        transform: rotate(180deg);
    }

    .faq-answer {
        display: none;
        padding: 14px 18px 16px;
        font-size: 13.5px;
        color: #475569;
        line-height: 1.7;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
    }

    .faq-item.is-open .faq-answer {
        display: block;
    }

    @media (max-width: 991px) {
        .panduan-grid {
            grid-template-columns: 1fr;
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
                        <h1 class="banner-title">Panduan Layanan</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li class="active">Panduan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="panduan-section">
    <div class="container">
        <div class="panduan-header text-center">
            <div class="panduan-kicker">Petunjuk Penggunaan Portal</div>
            <h2 class="panduan-title">Panduan Layanan SIDESA Mancagar</h2>
            <p class="panduan-sub">
                Ikuti langkah ringkas di bawah ini untuk mengakses akun warga, mengajukan surat keterangan secara daring, memesan produk lokal, serta membuka materi pembelajaran masyarakat.
            </p>
        </div>

        {{-- Tombol Pintas ke Layanan --}}
        <div class="panduan-shortcuts">
            <a href="{{ route('register.user') }}" class="panduan-shortcut-btn">
                <i class="fa fa-user-plus" aria-hidden="true"></i> Daftar Akun Warga
            </a>
            <a href="{{ route('surat') }}" class="panduan-shortcut-btn">
                <i class="fa fa-file-text-o" aria-hidden="true"></i> Buat Surat Daring
            </a>
            <a href="{{ route('produk.index') }}" class="panduan-shortcut-btn">
                <i class="fa fa-shopping-bag" aria-hidden="true"></i> Katalog Produk Desa
            </a>
            <a href="{{ route('elearning.index') }}" class="panduan-shortcut-btn">
                <i class="fa fa-graduation-cap" aria-hidden="true"></i> Modul E-Learning
            </a>
        </div>

        {{-- 4 Panduan Langkah demi Langkah --}}
        <div class="panduan-grid">
            {{-- Panduan 1 --}}
            <div class="panduan-card panduan-card--primary">
                <div class="panduan-card-head">
                    <span class="panduan-card-index">Alur 01</span>
                    <h3>Aktivasi &amp; Login Akun Warga</h3>
                    <span class="panduan-card-note">Menggunakan NIK yang tercatat di data penduduk desa</span>
                </div>
                <ol class="panduan-steps">
                    <li><span class="panduan-step-num">01</span><span>Klik menu <strong>Masuk</strong> pada bilah navigasi atas, lalu masukkan <strong>16 digit NIK</strong> dan kata sandi akun Anda pada tab <strong>Warga Desa</strong>.</span></li>
                    <li><span class="panduan-step-num">02</span><span>Jika belum terdaftar di data kependudukan desa, pilih <strong>Daftar Akun Warga</strong> untuk mengajukan verifikasi identitas ke Admin Desa.</span></li>
                    <li><span class="panduan-step-num">03</span><span>Pada login pertama, lengkapi verifikasi <strong>nomor WhatsApp (OTP 6 digit)</strong> dan buat kata sandi pribadi agar akun aman.</span></li>
                    <li><span class="panduan-step-num">04</span><span>Setelah aktif, sistem mengarahkan Anda langsung ke halaman layanan surat daring.</span></li>
                </ol>
                <a href="{{ route('login') }}" class="panduan-card-cta">
                    Masuk ke Portal Warga <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            {{-- Panduan 2 --}}
            <div class="panduan-card panduan-card--primary">
                <div class="panduan-card-head">
                    <span class="panduan-card-index">Alur 02</span>
                    <h3>Pengajuan Surat Daring (SKTM, SKU, SKD)</h3>
                    <span class="panduan-card-note">Terintegrasi pencarian otomatis NIK dan verifikasi QR</span>
                </div>
                <ol class="panduan-steps">
                    <li><span class="panduan-step-num">01</span><span>Setelah login, buka menu <strong>Layanan &rarr; Buat Surat</strong>.</span></li>
                    <li><span class="panduan-step-num">02</span><span>Masukkan <strong>16 digit NIK</strong>. Sistem otomatis menampilkan Nomor KK, Nama, TTL, pekerjaan, dan alamat RT/RW dari data penduduk desa.</span></li>
                    <li><span class="panduan-step-num">03</span><span>Pilih jenis surat (<strong>SKTM</strong>, <strong>SKU</strong>, atau <strong>Surat Domisili</strong>), isi keperluan permohonan serta nomor WhatsApp aktif, lalu kirim.</span></li>
                    <li><span class="panduan-step-num">04</span><span>Setelah disetujui Admin Desa, notifikasi terkirim ke WhatsApp Anda dan surat PDF resmi bertanda tangan serta QR Code dapat langsung diunduh dan dicetak mandiri.</span></li>
                </ol>
                <a href="{{ route('surat') }}" class="panduan-card-cta">
                    Buka Formulir Surat <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            {{-- Panduan 3 --}}
            <div class="panduan-card">
                <div class="panduan-card-head">
                    <span class="panduan-card-index">Alur 03</span>
                    <h3>Pemesanan Produk Desa via WhatsApp</h3>
                    <span class="panduan-card-note">Terbuka tanpa login, langsung terhubung dengan penjual</span>
                </div>
                <ol class="panduan-steps">
                    <li><span class="panduan-step-num">01</span><span>Buka menu <strong>Produk</strong> untuk melihat etalase UMKM dan produk olahan warga Desa Mancagar.</span></li>
                    <li><span class="panduan-step-num">02</span><span>Gunakan kotak pencarian atau filter kategori (Kerajinan, Pertanian, Makanan, Minuman, Jasa) untuk menyaring produk.</span></li>
                    <li><span class="panduan-step-num">03</span><span>Klik <strong>Detail</strong> untuk melihat deskripsi lengkap, harga, dan ketersediaan stok.</span></li>
                    <li><span class="panduan-step-num">04</span><span>Tekan tombol <strong>Pesan WA</strong> agar langsung terhubung ke WhatsApp dengan format pesan pemesanan otomatis.</span></li>
                </ol>
                <a href="{{ route('produk.index') }}" class="panduan-card-cta">
                    Jelajahi Produk Desa <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            {{-- Panduan 4 --}}
            <div class="panduan-card">
                <div class="panduan-card-head">
                    <span class="panduan-card-index">Alur 04</span>
                    <h3>Akses E-Learning &amp; Chatbot FAQ 24 Jam</h3>
                    <span class="panduan-card-note">Materi edukasi masyarakat dan asisten informasi otomatis</span>
                </div>
                <ol class="panduan-steps">
                    <li><span class="panduan-step-num">01</span><span>Buka menu <strong>E-Learning</strong> untuk mempelajari materi <strong>Hidup Sehat (PHBS)</strong>, <strong>Pengolahan Sampah</strong>, dan <strong>Manajemen Keuangan</strong> beserta kuis interaktifnya.</span></li>
                    <li><span class="panduan-step-num">02</span><span>Klik ikon <strong>Chatbot</strong> di sudut kanan bawah halaman kapan saja untuk menanyakan informasi layanan desa.</span></li>
                    <li><span class="panduan-step-num">03</span><span>Ketik pertanyaan singkat seputar syarat surat, jam kantor, produk desa, atau berita terbaru untuk memperoleh jawaban otomatis.</span></li>
                </ol>
                <a href="{{ route('elearning.index') }}" class="panduan-card-cta">
                    Buka Modul E-Learning <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- FAQ Ringkas (Accordion) --}}
        <div class="panduan-faq-panel">
            <div class="text-center" style="margin-bottom: 22px;">
                <div class="panduan-kicker">Pertanyaan Umum</div>
                <h3 class="panduan-title" style="font-size: 21px;">FAQ Layanan SIDESA</h3>
            </div>

            @php
                $faqs = [
                    [
                        'q' => 'Apa yang harus dilakukan jika NIK saya tidak otomatis terisi saat mengajukan surat?',
                        'a' => 'Pastikan Anda mengetik 16 digit NIK dengan benar tanpa spasi dan sudah dalam keadaan login. Jika data tetap tidak ditemukan, kemungkinan data kependudukan Anda belum terdaftar atau perlu diperbarui pada basis data desa. Silakan hubungi Kasi Pelayanan di Kantor Desa Mancagar dengan membawa KTP dan KK asli.',
                    ],
                    [
                        'q' => 'Apakah warga yang sedang merantau di luar kota bisa mengajukan surat lewat SIDESA?',
                        'a' => 'Bisa. Tahap pengajuan formulir dapat dilakukan dari mana saja dan kapan saja melalui portal SIDESA. Setelah Kasi Pelayanan memverifikasi dan menyetujui surat, konfirmasi akan dikirimkan ke nomor WhatsApp yang Anda cantumkan pada formulir.',
                    ],
                    [
                        'q' => 'Apakah layanan informasi publik, katalog produk, dan e-learning memerlukan login?',
                        'a' => 'Tidak. Seluruh halaman profil desa, infografis kependudukan, berita, agenda, galeri, katalog produk, modul e-learning, serta widget chatbot FAQ dapat diakses langsung oleh masyarakat umum tanpa perlu login. Login hanya diperlukan saat mengajukan surat keterangan.',
                    ],
                    [
                        'q' => 'Berapa lama proses verifikasi permohonan surat setelah dikirim?',
                        'a' => 'Permohonan surat yang masuk akan langsung memunculkan notifikasi pada dasbor admin desa dan diproses pada hari serta jam kerja kantor desa (Senin–Jumat pukul 08.00–15.00 WIB).',
                    ],
                    [
                        'q' => 'Apakah warga bisa memasarkan produk UMKM miliknya di Katalog Produk SIDESA?',
                        'a' => 'Ya. Pelaku UMKM dan kelompok masyarakat Desa Mancagar dapat menghubungi perangkat desa atau pengurus Koperasi Desa Merah Putih untuk mendaftarkan foto, harga, deskripsi, dan nomor WhatsApp produk agar ditayangkan melalui panel admin SIDESA.',
                    ],
                ];
            @endphp

            @foreach ($faqs as $idx => $faq)
                <div class="faq-item {{ $idx === 0 ? 'is-open' : '' }}">
                    <button type="button" class="faq-btn" data-faq-toggle>
                        <span>{{ $faq['q'] }}</span>
                        <i class="fa fa-chevron-down faq-icon"></i>
                    </button>
                    <div class="faq-answer">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-faq-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('.faq-item');
            if (!item) return;
            var isOpen = item.classList.contains('is-open');
            document.querySelectorAll('.faq-item').forEach(function (el) {
                el.classList.remove('is-open');
            });
            if (!isOpen) {
                item.classList.add('is-open');
            }
        });
    });
});
</script>
@endpush
