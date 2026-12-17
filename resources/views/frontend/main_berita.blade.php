@extends('constra_template.master')

@section('title')
    Berita Desa - Desa Mancagar
@endsection

@push('styles')
<style>
    .berita-page-section {
        padding: 54px 0 74px;
        background: #ffffff;
    }

    .berita-page-header {
        margin-bottom: 28px;
        padding-bottom: 18px;
        border-bottom: 1px solid #f1f5f9;
    }

    .berita-page-title {
        font-size: clamp(1.35rem, 2.2vw, 1.75rem);
        font-weight: 800;
        color: #1b365d;
        letter-spacing: -0.02em;
        margin: 0 0 6px;
        text-transform: none;
    }

    .berita-page-sub {
        font-size: 14px;
        color: #475569;
        margin: 0;
    }

    .berita-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 32px 26px;
    }

    .berita-side-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px 22px 24px;
        margin-bottom: 22px;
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

    .berita-search-form {
        display: flex;
        gap: 8px;
    }

    .berita-search-form input {
        flex: 1;
        height: 42px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 14px;
        font-size: 13.5px;
        color: #0f172a;
        background: #f8fafc;
        transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
    }

    .berita-search-form input:focus {
        outline: none;
        background: #ffffff;
        border-color: #1b365d;
        box-shadow: 0 0 0 3px rgba(27, 54, 93, 0.10);
    }

    .berita-search-form button {
        height: 42px;
        padding: 0 18px;
        border: none;
        border-radius: 10px;
        background: #1b365d;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.16s ease;
    }

    .berita-search-form button:hover {
        background: #b45309;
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
        .berita-grid-2 {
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
                        <h1 class="banner-title">Berita Desa</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li>Informasi Desa</li>
                            <li class="active">Berita Desa</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="berita-page-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="berita-page-header">
                    <span class="sidesa-kicker sidesa-kicker--news">Informasi Publik</span>
                    <h2 class="berita-page-title">Berita &amp; Informasi Desa Mancagar</h2>
                    @if (!empty($keyword))
                        <p class="berita-page-sub">
                            Menampilkan hasil pencarian untuk <strong>&ldquo;{{ $keyword }}&rdquo;</strong> ({{ $berita->total() }} berita)
                            | <a href="{{ route('berita_main') }}" style="color: #b45309; font-weight: 700;">Reset Pencarian</a>
                        </p>
                    @else
                        <p class="berita-page-sub">Kabar kegiatan pemerintahan, pembangunan, dan kemasyarakatan Desa Mancagar.</p>
                    @endif
                </div>

                @if ($berita->isEmpty())
                    <div class="berita-side-card text-center" style="padding: 44px 24px;">
                        <p style="color: #475569; margin: 0 0 14px;">
                            @if (!empty($keyword))
                                Tidak ditemukan berita dengan kata kunci <strong>&ldquo;{{ $keyword }}&rdquo;</strong>.
                            @else
                                Belum ada berita desa yang dipublikasikan.
                            @endif
                        </p>
                        @if (!empty($keyword))
                            <a href="{{ route('berita_main') }}" class="sidesa-news-all-link">Lihat Semua Berita</a>
                        @endif
                    </div>
                @else
                    <div class="berita-grid-2">
                        @foreach ($berita as $beritas)
                            <article class="sidesa-news-editorial">
                                <a href="{{ route('berita_detail', $beritas->slug) }}" class="sidesa-news-editorial-link">
                                    <div class="sidesa-news-editorial-media">
                                        <img src="{{ asset('storage/' . $beritas->gambar) }}" alt="{{ $beritas->judul }}">
                                    </div>
                                    <div class="sidesa-news-editorial-date">
                                        {{ \Carbon\Carbon::parse($beritas->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}
                                    </div>
                                    <h3 class="sidesa-news-editorial-title">{{ $beritas->judul }}</h3>
                                    <p class="sidesa-news-editorial-excerpt">
                                        {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($beritas->content)))), 125) }}
                                    </p>
                                </a>
                            </article>
                        @endforeach
                    </div>

                    @if ($berita->hasPages())
                        <div class="text-center mt-4 pt-2">
                            {{ $berita->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @endif
            </div>

            <div class="col-lg-4">
                <div class="berita-side-card">
                    <h3 class="berita-side-heading"><i class="fa fa-search" aria-hidden="true"></i> Cari Berita</h3>
                    <form action="{{ route('berita_main') }}" method="GET" class="berita-search-form">
                        <input type="search" name="q" value="{{ $keyword ?? '' }}" placeholder="Ketik judul berita..." aria-label="Cari Berita">
                        <button type="submit">Cari</button>
                    </form>
                </div>

                <div class="berita-side-card">
                    <h3 class="berita-side-heading"><i class="fa fa-newspaper-o" aria-hidden="true"></i> Berita Terbaru</h3>
                    @forelse ($recentBerita as $rec)
                        <div class="berita-side-item">
                            <a href="{{ route('berita_detail', $rec->slug) }}">
                                <img src="{{ asset('storage/' . $rec->gambar) }}" alt="{{ $rec->judul }}" class="berita-side-thumb">
                            </a>
                            <div style="flex: 1; min-width: 0;">
                                <a href="{{ route('berita_detail', $rec->slug) }}" class="berita-side-title">
                                    {{ Str::limit($rec->judul, 58) }}
                                </a>
                                <div class="berita-side-date">
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                    {{ \Carbon\Carbon::parse($rec->created_at)->locale('id')->isoFormat('D MMM YYYY') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="font-size: 13px; color: #475569; margin: 0;">Belum ada berita.</p>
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
