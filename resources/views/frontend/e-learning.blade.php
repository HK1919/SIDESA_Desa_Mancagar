@extends('constra_template.master')

@section('title', 'E-Learning Masyarakat - Desa Mancagar')

@push('styles')
<style>
    .el-section {
        padding: 55px 0 75px;
        background: #f8fafc;
    }

    .el-hero-banner {
        background: #1b365d;
        color: #ffffff;
        border-radius: 14px;
        padding: 32px 34px;
        margin-bottom: 34px;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 10px 26px rgba(27, 54, 93, 0.16);
    }

    .el-hero-banner::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: #b45309;
    }

    .el-hero-badge {
        display: inline-block;
        background: rgba(217, 119, 6, 0.22);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.45);
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        padding: 4px 14px;
        border-radius: 999px;
        margin-bottom: 12px;
    }

    .el-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-bottom: 34px;
    }

    .el-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 24px 24px;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .el-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.11);
    }

    .el-card--green .el-card-icon { background: #dcfce7; color: #15803d; }
    .el-card--amber .el-card-icon { background: #fef3c7; color: #b45309; }

    .el-card-icon {
        width: 58px;
        height: 58px;
        border-radius: 14px;
        background: #eff6ff;
        color: #1b365d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 18px;
    }

    .el-card--green .el-card-icon { background: #dcfce7; color: #15803d; }
    .el-card--amber .el-card-icon { background: #fef3c7; color: #b45309; }

    .el-card-tag {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #475569;
        margin-bottom: 6px;
    }

    .el-card-title {
        font-size: 18px;
        font-weight: 800;
        color: #1b365d;
        line-height: 1.35;
        margin: 0 0 10px;
    }

    .el-card-desc {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.65;
        margin: 0 0 18px;
        flex: 1;
    }

    .el-card-meta {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 12.5px;
        color: #475569;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        margin-bottom: 16px;
    }

    .el-card-meta i {
        color: #b45309;
    }

    .el-card-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: #1b365d;
        color: #ffffff;
        border-radius: 8px;
        padding: 11px 16px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.18s ease;
    }

    .el-card-btn:hover {
        background: #b45309;
        color: #ffffff;
        text-decoration: none;
    }

    .el-bottom-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px 26px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    @media (max-width: 991px) {
        .el-grid {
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
                        <h1 class="banner-title">E-Learning Masyarakat</h1>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active">E-Learning</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="el-section">
    <div class="container">
        <div class="el-hero-banner">
            <div style="max-width: 720px;">
                <div class="el-hero-badge"><i class="fa fa-graduation-cap"></i> Pembelajaran Gratis 24 Jam</div>
                <h2 style="color: #ffffff; font-size: 25px; font-weight: 800; margin: 0 0 8px;">
                    Modul Edukasi Pemberdayaan Masyarakat Desa Mancagar
                </h2>
                <p style="color: #cbd5e1; font-size: 14px; line-height: 1.65; margin: 0;">
                    Akses gratis materi pelatihan Perilaku Hidup Bersih dan Sehat (PHBS), pengolahan limbah rumah tangga bernilai ekonomi, serta manajemen keuangan keluarga kapan saja tanpa perlu login.
                </p>
            </div>
            <div style="text-align: center; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14); border-radius: 12px; padding: 16px 24px;">
                <div style="font-size: 28px; font-weight: 800; color: #fbbf24; line-height: 1.1;">3 Modul</div>
                <div style="font-size: 12px; color: #e2e8f0; margin-top: 4px;">Akses Terbuka &amp; Gratis</div>
            </div>
        </div>

        <div class="el-grid">
            {{-- Modul 1: PHBS --}}
            <article class="el-card">
                <div class="el-card-icon"><i class="fa fa-heartbeat"></i></div>
                <div class="el-card-tag">Modul 01 · Kesehatan</div>
                <h3 class="el-card-title">Perilaku Hidup Bersih dan Sehat (PHBS)</h3>
                <p class="el-card-desc">
                    Pelajari 10 indikator PHBS tatanan rumah tangga, pencegahan penyakit berbasis lingkungan, dan kebiasaan sehat keluarga sehari-hari.
                </p>
                <div class="el-card-meta">
                    <span><i class="fa fa-clock-o"></i> 1–2 Jam</span>
                    <span><i class="fa fa-users"></i> Umum &amp; Kader</span>
                </div>
                <a href="{{ route('elearning.hidup-sehat') }}" class="el-card-btn">
                    Mulai Belajar <i class="fa fa-arrow-right"></i>
                </a>
            </article>

            {{-- Modul 2: Pengolahan Sampah --}}
            <article class="el-card el-card--green">
                <div class="el-card-icon"><i class="fa fa-recycle"></i></div>
                <div class="el-card-tag">Modul 02 · Lingkungan &amp; Ekonomi</div>
                <h3 class="el-card-title">Pengelolaan Sampah &amp; Limbah Rumah Tangga</h3>
                <p class="el-card-desc">
                    Panduan pemilahan sampah, pengolahan minyak jelantah menjadi lilin aromaterapi dan sabun alami, serta pembuatan kompos &amp; budidaya maggot BSF.
                </p>
                <div class="el-card-meta">
                    <span><i class="fa fa-clock-o"></i> 1–2 Jam</span>
                    <span><i class="fa fa-leaf"></i> Ramah Lingkungan</span>
                </div>
                <a href="{{ route('elearning.pengolahan-sampah') }}" class="el-card-btn">
                    Mulai Belajar <i class="fa fa-arrow-right"></i>
                </a>
            </article>

            {{-- Modul 3: Manajemen Keuangan --}}
            <article class="el-card el-card--amber">
                <div class="el-card-icon"><i class="fa fa-calculator"></i></div>
                <div class="el-card-tag">Modul 03 · Kewirausahaan</div>
                <h3 class="el-card-title">Manajemen Keuangan Rumah Tangga &amp; UMKM</h3>
                <p class="el-card-desc">
                    Teknik menyusun anggaran keluarga, mencatat pemasukan serta pengeluaran usaha mikro, dan merencanakan tabungan usaha warga desa.
                </p>
                <div class="el-card-meta">
                    <span><i class="fa fa-clock-o"></i> 1–2 Jam</span>
                    <span><i class="fa fa-line-chart"></i> Pelaku UMKM</span>
                </div>
                <a href="{{ route('elearning.manajemen-keuangan') }}" class="el-card-btn">
                    Mulai Belajar <i class="fa fa-arrow-right"></i>
                </a>
            </article>
        </div>

        <div class="el-bottom-box">
            <div>
                <h4 style="font-size: 16px; font-weight: 800; color: #1b365d; margin: 0 0 4px;">
                    Lihat Hasil Nyata Olahan Limbah &amp; UMKM Warga Desa Mancagar
                </h4>
                <p style="font-size: 13.5px; color: #475569; margin: 0;">
                    Lilin aromaterapi, sabun alami, pupuk kasgot BSF, dan produk lokal hasil pelatihan kini tersedia di Katalog Produk SIDESA.
                </p>
            </div>
            <a href="{{ route('produk.index') }}" class="agenda-detail-btn" style="padding: 10px 18px;">
                <i class="fa fa-shopping-bag"></i> Kunjungi Katalog Produk
            </a>
        </div>
    </div>
</section>
@endsection