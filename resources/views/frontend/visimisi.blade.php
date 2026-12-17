@extends('constra_template.master')

@section('title')
    Visi dan Misi - Desa Mancagar
@endsection

@push('styles')
<style>
    .profil-section {
        padding: 55px 0 75px;
        background: #f8fafc;
    }

    .profil-header {
        margin-bottom: 36px;
    }

    .profil-kicker {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #b45309;
        margin-bottom: 8px;
    }

    .profil-title {
        font-size: 28px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 8px;
    }

    .profil-sub {
        font-size: 14px;
        color: #475569;
        max-width: 640px;
        margin: 0 auto;
    }

    .visi-hero-card {
        background: #1b365d;
        color: #ffffff;
        border-radius: 14px;
        padding: 36px 32px;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(27, 54, 93, 0.18);
        margin-bottom: 40px;
    }

    .visi-hero-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: #b45309;
    }

    .visi-badge {
        display: inline-block;
        background: rgba(217, 119, 6, 0.22);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.45);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 5px 16px;
        border-radius: 999px;
        margin-bottom: 16px;
    }

    .visi-quote {
        font-size: 22px;
        font-weight: 800;
        line-height: 1.5;
        color: #ffffff;
        margin: 0 auto;
        max-width: 820px;
    }

    .misi-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 46px;
    }

    .misi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .misi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }

    .misi-num {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #fef3c7;
        color: #b45309;
        font-size: 15px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .misi-text {
        font-size: 14.5px;
        color: #334155;
        line-height: 1.65;
        margin: 0;
    }

    .wilayah-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    .wilayah-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }

    .wilayah-stat-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px 14px;
        text-align: center;
    }

    .wilayah-stat-val {
        font-size: 18px;
        font-weight: 800;
        color: #1b365d;
        margin-bottom: 4px;
    }

    .wilayah-stat-lbl {
        font-size: 12px;
        color: #475569;
        font-weight: 600;
    }

    .batas-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
    }

    .batas-card {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 14px 16px;
    }

    .batas-dir {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #b45309;
        margin-bottom: 4px;
    }

    .batas-val {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
    }

    @media (max-width: 991px) {
        .misi-grid { grid-template-columns: 1fr; }
        .wilayah-stats-grid,
        .batas-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 575px) {
        .visi-quote { font-size: 18px; }
        .wilayah-stats-grid,
        .batas-grid { grid-template-columns: 1fr; }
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
                        <h1 class="banner-title">Visi dan Misi</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li>Profil Desa</li>
                            <li class="active">Visi dan Misi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="text-visi" class="profil-section">
    <div class="container">
        <div class="profil-header text-center">
            <div class="profil-kicker">Arah Pembangunan Pemerintah Desa</div>
            <h2 class="profil-title">VISI DAN MISI DESA MANCAGAR</h2>
            <p class="profil-sub">
                Kecamatan Lebakwangi, Kabupaten Kuningan, Provinsi Jawa Barat
            </p>
        </div>

        {{-- Kartu Sorotan Visi --}}
        <div class="visi-hero-card">
            <div class="visi-badge"><i class="fa fa-bullseye"></i> Visi Desa Mancagar</div>
            <p class="visi-quote">
                &ldquo;TERWUJUDNYA DESA MANCAGAR YANG AGAMIS, JUJUR, SEJAHTERA, DAN BERBUDAYA&rdquo;
            </p>
        </div>

        {{-- Daftar 7 Misi --}}
        <div class="profil-header text-center" style="margin-bottom: 24px;">
            <div class="profil-kicker">Tujuh Pilar Program Kerja</div>
            <h3 class="profil-title" style="font-size: 22px;">MISI PEMERINTAH DESA MANCAGAR</h3>
        </div>

        @php
            $misiList = [
                'Membangun kehidupan bergotong royong secara aktif dalam segi keagamaan, sosial, dan budaya.',
                'Mewujudkan Pemerintahan Desa yang jujur dan berwibawa dengan pengambilan keputusan yang tepat dan bermanfaat.',
                'Memperbaiki profesionalitas dan kinerja seluruh Perangkat Desa.',
                'Membangun sarana dan prasarana desa yang memadai.',
                'Mewujudkan dan memajukan perekonomian untuk kesejahteraan masyarakat.',
                'Memperbaiki pelayanan kesehatan masyarakat desa secara menyeluruh.',
                'Mengedepankan musyawarah untuk mufakat dalam kehidupan sehari-hari baik dengan Pemerintahan Desa maupun masyarakat.',
            ];
        @endphp

        <div class="misi-grid">
            @foreach ($misiList as $idx => $misi)
                <div class="misi-card" @if ($loop->last && count($misiList) % 2 === 1) style="grid-column: 1 / -1;" @endif>
                    <div class="misi-num">{{ sprintf('%02d', $idx + 1) }}</div>
                    <p class="misi-text">{{ $misi }}</p>
                </div>
            @endforeach
        </div>

        {{-- Ringkasan Profil & Wilayah Desa Mancagar --}}
        <div class="wilayah-panel">
            <div class="text-center" style="margin-bottom: 24px;">
                <div class="profil-kicker">Gambaran Administratif</div>
                <h3 class="profil-title" style="font-size: 22px;">RINGKASAN PROFIL &amp; WILAYAH DESA MANCAGAR</h3>
                <p class="profil-sub">
                    Desa Mancagar berdiri sejak tahun 1733 hasil pemekaran wilayah Cinagara dan terletak di Kecamatan Lebakwangi, Kabupaten Kuningan.
                </p>
            </div>

            <div class="wilayah-stats-grid">
                <div class="wilayah-stat-box">
                    <div class="wilayah-stat-val">73,696 ha</div>
                    <div class="wilayah-stat-lbl">Luas Wilayah Desa</div>
                </div>
                <div class="wilayah-stat-box">
                    <div class="wilayah-stat-val">3 Dusun</div>
                    <div class="wilayah-stat-lbl">Dusun Pahing, Kliwon &amp; Manis</div>
                </div>
                <div class="wilayah-stat-box">
                    <div class="wilayah-stat-val">3 RW / 7 RT</div>
                    <div class="wilayah-stat-lbl">Pembagian Administratif</div>
                </div>
                <div class="wilayah-stat-box">
                    <div class="wilayah-stat-val">Lebakwangi</div>
                    <div class="wilayah-stat-lbl">Kecamatan, Kab. Kuningan</div>
                </div>
            </div>

            <h4 style="font-size: 14px; font-weight: 800; color: #1b365d; text-transform: uppercase; letter-spacing: 0.8px; margin: 0 0 12px;">
                <i class="fa fa-compass" style="color: #b45309;"></i> Batas Wilayah Desa Mancagar
            </h4>
            <div class="batas-grid">
                <div class="batas-card">
                    <div class="batas-dir">Sebelah Utara</div>
                    <div class="batas-val">Desa Lebakwangi &amp; Desa Mekarwangi</div>
                </div>
                <div class="batas-card">
                    <div class="batas-dir">Sebelah Selatan</div>
                    <div class="batas-val">Desa Cinagara</div>
                </div>
                <div class="batas-card">
                    <div class="batas-dir">Sebelah Timur</div>
                    <div class="batas-val">Desa Cineumbeuy &amp; Desa Cipetir</div>
                </div>
                <div class="batas-card">
                    <div class="batas-dir">Sebelah Barat</div>
                    <div class="batas-val">Desa Langseb</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
