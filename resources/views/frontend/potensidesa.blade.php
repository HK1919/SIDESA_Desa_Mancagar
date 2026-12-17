@extends('constra_template.master')

@section('title')
    Potensi Desa - Desa Mancagar
@endsection

@push('styles')
<style>
    .potensi-section {
        padding: 55px 0 75px;
        background: #f8fafc;
    }

    .potensi-header {
        margin-bottom: 38px;
    }

    .potensi-kicker {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #b45309;
        margin-bottom: 8px;
    }

    .potensi-title {
        font-size: 28px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 10px;
    }

    .potensi-sub {
        font-size: 14px;
        color: #475569;
        max-width: 650px;
        margin: 0 auto;
    }

    .potensi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        display: flex;
        align-items: stretch;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .potensi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.09);
    }

    .potensi-card--reverse {
        flex-direction: row-reverse;
    }

    .potensi-media {
        flex: 0 0 42%;
        background: #e2e8f0;
        position: relative;
        min-height: 270px;
        overflow: hidden;
    }

    .potensi-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .potensi-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(27, 54, 93, 0.9);
        color: #fbbf24;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 5px 12px;
        border-radius: 999px;
    }

    .potensi-body {
        flex: 1;
        padding: 28px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .potensi-card-title {
        font-size: 21px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 12px;
        line-height: 1.35;
    }

    .potensi-card-content {
        font-size: 14.5px;
        color: #334155;
        line-height: 1.75;
    }

    .potensi-card-content p:last-child {
        margin-bottom: 0;
    }

    .potensi-cta-banner {
        background: #1b365d;
        color: #ffffff;
        border-radius: 14px;
        padding: 28px 32px;
        margin-top: 16px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .potensi-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #b45309;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        padding: 11px 22px;
        border-radius: 8px;
        text-decoration: none;
        transition: background 0.18s ease;
    }

    .potensi-cta-btn:hover {
        background: #b45309;
        color: #ffffff;
        text-decoration: none;
    }

    @media (max-width: 991px) {
        .potensi-card,
        .potensi-card--reverse {
            flex-direction: column;
        }
        .potensi-media {
            flex: none;
            width: 100%;
            height: 230px;
            min-height: 230px;
        }
        .potensi-body {
            padding: 22px 20px;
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
                        <h1 class="banner-title">Potensi Desa</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li>Profil Desa</li>
                            <li class="active">Potensi Desa</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="potensi-section">
    <div class="container">
        <div class="potensi-header text-center">
            <div class="potensi-kicker">Sumber Daya &amp; Keunggulan Lokal</div>
            <h2 class="potensi-title">POTENSI UNGGULAN DESA MANCAGAR</h2>
            <p class="potensi-sub">
                Ragam potensi sektor pertanian, ekonomi kreatif UMKM dan pengolahan limbah rumah tangga, serta kekuatan sosial masyarakat Desa Mancagar.
            </p>
        </div>

        @forelse ($potensi_desa as $idx => $item)
            <article class="potensi-card {{ $idx % 2 === 1 ? 'potensi-card--reverse' : '' }}">
                <div class="potensi-media">
                    @php
                        $imgExists = !empty($item->gambar) && file_exists(public_path('storage/' . $item->gambar));
                        $fallbackImgs = ['constra/images/slider-main/desa.jpg', 'constra/images/slider-main/desa2.jpg', 'constra/images/slider-main/foto_masjid_mancagar.jpg'];
                        $imgSrc = $imgExists ? asset('storage/' . $item->gambar) : asset($fallbackImgs[$idx % count($fallbackImgs)]);
                    @endphp
                    <img src="{{ $imgSrc }}" alt="{{ $item->judul }}">
                    <span class="potensi-badge">Potensi {{ sprintf('%02d', $idx + 1) }}</span>
                </div>
                <div class="potensi-body">
                    <h3 class="potensi-card-title">{{ $item->judul }}</h3>
                    <div class="potensi-card-content">
                        {!! $item->content !!}
                    </div>
                </div>
            </article>
        @empty
            <div class="text-center" style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 40px 20px; color: #475569;">
                Data potensi desa belum tersedia.
            </div>
        @endforelse

        <div class="potensi-cta-banner">
            <div>
                <h4 style="color: #ffffff; font-size: 19px; font-weight: 800; margin: 0 0 6px;">
                    Dukung Produk Lokal &amp; UMKM Warga Desa Mancagar
                </h4>
                <p style="color: #cbd5e1; font-size: 13.5px; margin: 0;">
                    Jelajahi katalog produk unggulan hasil olahan warga Desa Mancagar dan pesan langsung melalui WhatsApp.
                </p>
            </div>
            <a href="{{ route('produk.index') }}" class="potensi-cta-btn">
                <i class="fa fa-shopping-bag"></i> Lihat Katalog Produk Desa
            </a>
        </div>
    </div>
</section>
@endsection
