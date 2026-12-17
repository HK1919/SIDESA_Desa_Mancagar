@extends('constra_template.master')

@section('title')
    {{ $berita->judul }} - Berita Desa Mancagar
@endsection

@push('styles')
<style>
    .berita-detail-section {
        padding: 52px 0 72px;
        background: #f8fafc;
    }

    .berita-article-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(15, 29, 53, 0.04);
    }

    .berita-article-hero-wrap {
        width: 100%;
        aspect-ratio: 16 / 9;
        max-height: 440px;
        overflow: hidden;
        background: #e2e8f0;
        border-bottom: 1px solid #f1f5f9;
    }

    .berita-article-hero {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .berita-article-inner {
        padding: 32px 36px 34px;
    }

    .berita-article-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 16px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 14px;
    }

    .berita-article-meta i {
        color: #b45309;
        margin-right: 5px;
    }

    .berita-article-title {
        font-size: clamp(1.4rem, 2.3vw, 1.85rem);
        font-weight: 800;
        color: #1b365d;
        letter-spacing: -0.02em;
        line-height: 1.32;
        margin: 0 0 22px;
        text-transform: none;
    }

    .berita-article-content {
        font-size: 15.5px;
        color: #334155;
        line-height: 1.85;
    }

    .berita-article-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 16px 0;
    }

    .berita-article-footer {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    .berita-side-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px 22px 24px;
        margin-bottom: 22px;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
    }

    .berita-side-heading {
        font-size: 15px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
        text-transform: none;
    }

    .berita-side-heading i {
        color: #b45309;
    }

    .berita-side-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .berita-side-item:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: none;
    }

    .berita-side-thumb {
        width: 82px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        object-position: center;
        flex-shrink: 0;
        display: block;
        border: 1px solid #f1f5f9;
    }

    .berita-side-title {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.4;
        margin-bottom: 4px;
        text-decoration: none;
        transition: color 0.16s ease;
    }

    .berita-side-title:hover {
        color: #b45309;
        text-decoration: none;
    }

    .berita-side-date {
        font-size: 12px;
        color: #475569;
    }

    .berita-side-date i {
        color: #b45309;
        margin-right: 4px;
    }

    .berita-side-gallery {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-bottom: 14px;
    }

    .berita-side-gallery a {
        display: block;
        aspect-ratio: 1 / 1;
        border-radius: 10px;
        overflow: hidden;
        background: #e2e8f0;
    }

    .berita-side-gallery img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.25s ease;
    }

    .berita-side-gallery a:hover img {
        transform: scale(1.06);
    }

    @media (max-width: 767px) {
        .berita-article-inner {
            padding: 22px 20px 26px;
        }
    }
</style>
@endpush

@section('content')
@php
    $plainText = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($berita->content ?? ''))));
    $wordCount = $plainText === '' ? 0 : str_word_count($plainText);
    $readMinutes = max(1, (int) ceil($wordCount / 200));
@endphp

<div id="banner-area" class="banner-area" style="background-image:url({{ asset('constra/images/banner/satu.jpg') }})">
    <div class="banner-text">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="banner-heading">
                        <h1 class="banner-title">Berita Desa</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li><a href="{{ route('berita_main') }}">Berita Desa</a></li>
                            <li class="active">Detail Berita</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="berita-detail-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="berita-article-card">
                    <div class="berita-article-hero-wrap">
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="berita-article-hero">
                    </div>
                    <div class="berita-article-inner">
                        <div class="berita-article-meta">
                            <span><i class="fa fa-calendar" aria-hidden="true"></i>{{ \Carbon\Carbon::parse($berita->created_at)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
                            <span><i class="fa fa-clock-o" aria-hidden="true"></i>{{ $readMinutes }} menit baca</span>
                        </div>

                        <h2 class="berita-article-title">{{ $berita->judul }}</h2>

                        <div class="berita-article-content">
                            {!! $berita->content !!}
                        </div>

                        <div class="berita-article-footer">
                            <a href="{{ route('berita_main') }}" class="sidesa-news-all-link">
                                <i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali ke Daftar Berita
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <div class="berita-side-card">
                    <h3 class="berita-side-heading"><i class="fa fa-newspaper-o" aria-hidden="true"></i> Berita Lainnya</h3>
                    @forelse ($beritaLainnya as $lain)
                        <div class="berita-side-item">
                            <a href="{{ route('berita_detail', $lain->slug) }}">
                                <img src="{{ asset('storage/' . $lain->gambar) }}" alt="{{ $lain->judul }}" class="berita-side-thumb">
                            </a>
                            <div style="flex: 1; min-width: 0;">
                                <a href="{{ route('berita_detail', $lain->slug) }}" class="berita-side-title">
                                    {{ Str::limit($lain->judul, 58) }}
                                </a>
                                <div class="berita-side-date">
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                    {{ \Carbon\Carbon::parse($lain->created_at)->locale('id')->isoFormat('D MMM YYYY') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="font-size: 13px; color: #475569; margin: 0;">Belum ada berita lainnya.</p>
                    @endforelse
                </div>

                @if ($galery->isNotEmpty())
                    <div class="berita-side-card">
                        <h3 class="berita-side-heading">
                            <i class="fa fa-camera" aria-hidden="true"></i> Galeri Foto Desa
                        </h3>
                        <div class="berita-side-gallery">
                            @foreach ($galery as $galerys)
                                <a href="{{ route('galery_main') }}">
                                    <img src="{{ asset('storage/' . $galerys->gambar) }}" alt="{{ $galerys->nama ?? 'Galeri Desa' }}">
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('galery_main') }}" class="sidesa-news-readmore">
                            Lihat Semua Galeri <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
