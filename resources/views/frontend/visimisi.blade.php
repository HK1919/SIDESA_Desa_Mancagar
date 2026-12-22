@extends('constra_template.master')

@section('title')
    Visi dan Misi - Desa Mancagar
@endsection

@push('styles')
<style>
    .profil-section {
        padding: 52px 0 74px;
        background: #f8fafc;
    }

    .profil-header {
        margin-bottom: 30px;
    }

    .profil-kicker {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #b45309;
        margin-bottom: 6px;
    }

    .profil-title {
        font-size: clamp(1.4rem, 2.3vw, 1.8rem);
        font-weight: 800;
        color: #1b365d;
        letter-spacing: -0.02em;
        margin: 0 0 8px;
        text-transform: none;
    }

    .profil-sub {
        font-size: 14px;
        color: #475569;
        max-width: 640px;
        margin: 0 auto;
    }

    .visi-statement-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #1b365d;
        border-radius: 14px;
        padding: 36px 34px 34px;
        text-align: center;
        margin-bottom: 36px;
        box-shadow: 0 2px 12px rgba(15, 29, 53, 0.04);
    }

    .visi-label {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #b45309;
        margin-bottom: 14px;
    }

    .visi-quote {
        font-size: clamp(1.3rem, 2.4vw, 1.75rem);
        font-weight: 800;
        line-height: 1.45;
        letter-spacing: -0.015em;
        color: #1b365d;
        margin: 0 auto;
        max-width: 780px;
    }

    .visi-rule {
        width: 56px;
        height: 3px;
        background: #b45309;
        border-radius: 2px;
        margin: 20px auto 0;
    }

    .misi-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 30px 32px;
        margin-bottom: 36px;
        box-shadow: 0 2px 12px rgba(15, 29, 53, 0.04);
    }

    .misi-panel-head {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 18px;
        margin-bottom: 8px;
        border-bottom: 1px solid #e2e8f0;
    }

    .misi-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        column-gap: 32px;
    }

    .misi-row {
        display: flex;
        align-items: baseline;
        gap: 14px;
        padding: 16px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .misi-row:last-child {
        border-bottom: none;
    }

    .misi-num {
        flex-shrink: 0;
        font-size: 13px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        color: #b45309;
        min-width: 24px;
    }

    .misi-text {
        font-size: 14.5px;
        color: #334155;
        line-height: 1.7;
        margin: 0;
    }

    .wilayah-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 30px 32px;
        box-shadow: 0 2px 12px rgba(15, 29, 53, 0.04);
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
        border-radius: 10px;
        padding: 16px 14px;
        text-align: center;
    }

    .wilayah-stat-val {
        font-size: 18px;
        font-weight: 800;
        color: #1b365d;
        margin-bottom: 4px;
        font-variant-numeric: tabular-nums;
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
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 2px solid #b45309;
        border-radius: 10px;
        padding: 14px 16px;
    }

    .batas-dir {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #b45309;
        margin-bottom: 4px;
    }

    .batas-val {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
    }

    @media (max-width: 991px) {
        .misi-list { grid-template-columns: 1fr; }
        .wilayah-stats-grid,
        .batas-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 575px) {
        .visi-statement-card,
        .misi-panel,
        .wilayah-panel { padding: 24px 20px; }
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
            <h2 class="profil-title">Visi dan Misi Desa Mancagar</h2>
            <p class="profil-sub">
                Kecamatan Lebakwangi, Kabupaten Kuningan, Provinsi Jawa Barat
            </p>
        </div>

        {{-- Pernyataan Visi --}}
        <div class="visi-statement-card">
            <div class="visi-label">Visi Pemerintah Desa Mancagar</div>
            <p class="visi-quote">
                &ldquo;Terwujudnya Desa Mancagar yang Agamis, Jujur, Sejahtera, dan Berbudaya&rdquo;
            </p>
            <div class="visi-rule" aria-hidden="true"></div>
        </div>

        {{-- Daftar 7 Misi --}}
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

        <div class="misi-panel">
            <div class="misi-panel-head">
                <div>
                    <div class="profil-kicker" style="margin-bottom: 4px;">Tujuh Pilar Program Kerja</div>
                    <h3 class="profil-title" style="font-size: 21px; margin: 0;">Misi Pemerintah Desa Mancagar</h3>
                </div>
                <span style="font-size: 13px; font-weight: 600; color: #475569;">7 Pokok Misi Pembangunan</span>
            </div>

            <ol class="misi-list">
                @foreach ($misiList as $idx => $misi)
                    <li class="misi-row">
                        <span class="misi-num">{{ sprintf('%02d', $idx + 1) }}</span>
                        <p class="misi-text">{{ $misi }}</p>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- Ringkasan Profil & Wilayah Desa Mancagar --}}
        <div class="wilayah-panel">
            <div class="text-center" style="margin-bottom: 24px;">
                <div class="profil-kicker">Gambaran Administratif</div>
                <h3 class="profil-title" style="font-size: 21px;">Ringkasan Profil &amp; Wilayah Desa Mancagar</h3>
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
