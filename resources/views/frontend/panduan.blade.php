@extends('constra_template.master')

@section('title')
    Panduan Penggunaan - SIDESA Desa Mancagar
@endsection

@push('styles')
<style>
    .panduan-section {
        padding: 55px 0 75px;
        background: #f8fafc;
    }

    .panduan-header {
        margin-bottom: 32px;
    }

    .panduan-kicker {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #b45309;
        margin-bottom: 8px;
    }

    .panduan-title {
        font-size: 28px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 10px;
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
        margin-bottom: 36px;
    }

    .panduan-shortcut-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #ffffff;
        color: #1b365d;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        transition: all 0.18s ease;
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
        gap: 24px;
        margin-bottom: 42px;
    }

    .panduan-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 26px 24px;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
        display: flex;
        flex-direction: column;
    }

    .panduan-card-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 18px;
    }

    .panduan-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #eff6ff;
        color: #1b365d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .panduan-card--amber .panduan-card-icon { background: #fef3c7; color: #b45309; }
    .panduan-card--green .panduan-card-icon { background: #dcfce7; color: #15803d; }
    .panduan-card--blue  .panduan-card-icon { background: #e0f2fe; color: #0369a1; }

    .panduan-card-head h3 {
        font-size: 17px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 2px;
    }

    .panduan-card-head span {
        font-size: 12px;
        color: #475569;
        font-weight: 600;
    }

    .panduan-steps {
        list-style: none;
        padding: 0;
        margin: 0 0 20px;
        flex: 1;
    }

    .panduan-steps li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 13.5px;
        color: #334155;
        line-height: 1.55;
    }

    .panduan-steps li:last-child {
        margin-bottom: 0;
    }

    .panduan-step-num {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #1b365d;
        font-size: 12px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .panduan-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #1b365d;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        align-self: flex-start;
        transition: all 0.18s ease;
    }

    .panduan-card-cta:hover {
        background: #1b365d;
        color: #ffffff;
        border-color: #1b365d;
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
            <h2 class="panduan-title">PANDUAN LAYANAN SIDESA MANCAGAR</h2>
            <p class="panduan-sub">
                Ikuti langkah ringkas di bawah ini untuk mendaftar akun warga, mengajukan surat keterangan secara daring, memesan produk lokal, serta mengakses materi pembelajaran masyarakat.
            </p>
        </div>

        {{-- Tombol Pintas ke Layanan --}}
        <div class="panduan-shortcuts">
            <a href="{{ route('register.user') }}" class="panduan-shortcut-btn">
                <i class="fa fa-user-plus"></i> Daftar Akun Warga
            </a>
            <a href="{{ route('surat') }}" class="panduan-shortcut-btn">
                <i class="fa fa-file-text-o"></i> Buat Surat Daring
            </a>
            <a href="{{ route('produk.index') }}" class="panduan-shortcut-btn">
                <i class="fa fa-shopping-bag"></i> Katalog Produk Desa
            </a>
            <a href="{{ route('elearning.index') }}" class="panduan-shortcut-btn">
                <i class="fa fa-graduation-cap"></i> Modul E-Learning
            </a>
        </div>

        {{-- 4 Panduan Langkah demi Langkah --}}
        <div class="panduan-grid">
            {{-- Panduan 1 --}}
            <div class="panduan-card">
                <div class="panduan-card-head">
                    <div class="panduan-card-icon"><i class="fa fa-user-plus"></i></div>
                    <div>
                        <h3>1. Registrasi &amp; Login Akun Warga</h3>
                        <span>Prasyarat pengajuan surat daring</span>
                    </div>
                </div>
                <ol class="panduan-steps">
                    <li><span class="panduan-step-num">1</span><span>Klik menu <strong>Masuk</strong> pada bilah navigasi atas, lalu pilih tautan <strong>Buat Akun Baru</strong> (<code>/register/user</code>).</span></li>
                    <li><span class="panduan-step-num">2</span><span>Isi nama lengkap, alamat email aktif, dan kata sandi (minimal 8 karakter), lalu simpan pendaftaran.</span></li>
                    <li><span class="panduan-step-num">3</span><span>Kembali ke halaman <strong>Login</strong>, masukkan email dan kata sandi, pilih peran <strong>User</strong>, kemudian klik <strong>Login</strong>.</span></li>
                    <li><span class="panduan-step-num">4</span><span>Sistem otomatis mengarahkan Anda langsung ke halaman formulir layanan surat daring.</span></li>
                </ol>
                <a href="{{ route('register.user') }}" class="panduan-card-cta">
                    Daftar Sekarang <i class="fa fa-arrow-right"></i>
                </a>
            </div>

            {{-- Panduan 2 --}}
            <div class="panduan-card panduan-card--amber">
                <div class="panduan-card-head">
                    <div class="panduan-card-icon"><i class="fa fa-file-text"></i></div>
                    <div>
                        <h3>2. Pengajuan Surat Daring (SKTM, SKU, SKD)</h3>
                        <span>Dilengkapi pencarian otomatis NIK</span>
                    </div>
                </div>
                <ol class="panduan-steps">
                    <li><span class="panduan-step-num">1</span><span>Setelah login, buka menu <strong>Pelayanan &rarr; Buat Surat</strong> (<code>/surat</code>).</span></li>
                    <li><span class="panduan-step-num">2</span><span>Ketik <strong>16 digit NIK</strong> Anda. Sistem akan menarik otomatis Nomor KK, Nama, TTL, pekerjaan, dan alamat RT/RW dari data penduduk desa.</span></li>
                    <li><span class="panduan-step-num">3</span><span>Pilih jenis surat (<strong>SKTM</strong>, <strong>SKU</strong>, atau <strong>Surat Domisili</strong>), isi keperluan permohonan serta nomor WhatsApp aktif, lalu kirim.</span></li>
                    <li><span class="panduan-step-num">4</span><span>Kasi Pelayanan akan memverifikasi berkas, menerbitkan surat PDF resmi, dan mengonfirmasi pengambilan melalui WhatsApp Anda.</span></li>
                </ol>
                <a href="{{ route('surat') }}" class="panduan-card-cta">
                    Buka Formulir Surat <i class="fa fa-arrow-right"></i>
                </a>
            </div>

            {{-- Panduan 3 --}}
            <div class="panduan-card panduan-card--green">
                <div class="panduan-card-head">
                    <div class="panduan-card-icon"><i class="fa fa-shopping-bag"></i></div>
                    <div>
                        <h3>3. Pemesanan Produk Desa via WhatsApp</h3>
                        <span>Tanpa perlu login, langsung terhubung penjual</span>
                    </div>
                </div>
                <ol class="panduan-steps">
                    <li><span class="panduan-step-num">1</span><span>Buka menu <strong>Produk</strong> (<code>/produk</code>) untuk melihat etalase UMKM dan produk olahan warga Desa Mancagar.</span></li>
                    <li><span class="panduan-step-num">2</span><span>Gunakan kotak pencarian atau tombol <strong>kategori cepat</strong> (Kerajinan, Pertanian, Makanan, Minuman) untuk menyaring produk.</span></li>
                    <li><span class="panduan-step-num">3</span><span>Klik <strong>Detail</strong> untuk membaca deskripsi, harga, dan stok yang tersedia.</span></li>
                    <li><span class="panduan-step-num">4</span><span>Tekan tombol <strong>Pesan WA</strong> agar langsung terhubung ke WhatsApp dengan pesan pemesanan yang sudah terisi otomatis.</span></li>
                </ol>
                <a href="{{ route('produk.index') }}" class="panduan-card-cta">
                    Jelajahi Produk Desa <i class="fa fa-arrow-right"></i>
                </a>
            </div>

            {{-- Panduan 4 --}}
            <div class="panduan-card panduan-card--blue">
                <div class="panduan-card-head">
                    <div class="panduan-card-icon"><i class="fa fa-comments"></i></div>
                    <div>
                        <h3>4. Akses E-Learning &amp; Chatbot FAQ 24 Jam</h3>
                        <span>Edukasi masyarakat &amp; tanya jawab otomatis</span>
                    </div>
                </div>
                <ol class="panduan-steps">
                    <li><span class="panduan-step-num">1</span><span>Buka menu <strong>E-Learning</strong> (<code>/e-learning</code>) untuk mempelajari materi <strong>Hidup Sehat (PHBS)</strong>, <strong>Pengolahan Sampah</strong>, dan <strong>Manajemen Keuangan</strong> secara gratis.</span></li>
                    <li><span class="panduan-step-num">2</span><span>Klik ikon <strong>Chatbot</strong> mengambang di sudut kanan bawah halaman kapan saja (aktif 24 jam).</span></li>
                    <li><span class="panduan-step-num">3</span><span>Ketik pertanyaan singkat seputar syarat surat, jam kantor, produk desa, atau berita terbaru, dan asisten virtual akan menjawab otomatis.</span></li>
                </ol>
                <a href="{{ route('elearning.index') }}" class="panduan-card-cta">
                    Buka Modul E-Learning <i class="fa fa-arrow-right"></i>
                </a>
            </div>
        </div>

        {{-- FAQ Ringkas (Accordion) --}}
        <div class="panduan-faq-panel">
            <div class="text-center" style="margin-bottom: 22px;">
                <div class="panduan-kicker">Pertanyaan Umum</div>
                <h3 class="panduan-title" style="font-size: 22px;">FAQ LAYANAN SIDESA</h3>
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
