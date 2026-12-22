@extends('constra_template.master')

@section('title', $title ?? 'E-Learning Masyarakat - Desa Mancagar')

@push('styles')
<style>
    .el-section {
        padding: 48px 0 72px;
        background: #f8fafc;
    }

    .el-page-intro {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        padding-bottom: 22px;
        margin-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
    }

    .el-page-kicker {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #b45309;
        margin-bottom: 6px;
    }

    .el-page-heading {
        color: #1b365d;
        font-size: clamp(1.35rem, 2.2vw, 1.75rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.25;
        margin: 0 0 6px;
        text-transform: none;
    }

    .el-page-sub {
        color: #475569;
        font-size: 14px;
        line-height: 1.65;
        margin: 0;
        max-width: 680px;
    }

    .el-page-stat {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 16px;
        font-size: 13px;
        color: #334155;
        white-space: nowrap;
    }

    .el-page-stat strong {
        color: #1b365d;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .el-filter-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        margin-bottom: 26px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .el-chip-row {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 2px;
        max-width: 100%;
        -webkit-overflow-scrolling: touch;
    }

    .el-chip {
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
        min-height: 38px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        transition: all 0.16s ease;
    }

    .el-chip:hover {
        border-color: #1b365d;
        color: #1b365d;
        text-decoration: none;
    }

    .el-chip.active {
        background: #1b365d;
        border-color: #1b365d;
        color: #ffffff;
    }

    .el-search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1 1 260px;
        max-width: 360px;
    }

    .el-search-form input {
        font-size: 16px;
        min-height: 42px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 6px 14px;
    }

    .el-search-form button {
        min-height: 42px;
        min-width: 44px;
        border-radius: 10px;
        background: #1b365d;
        color: #ffffff;
        border: none;
        padding: 0 16px;
        font-weight: 600;
    }

    .el-search-form button:hover {
        background: #b45309;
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
        border-top: 3px solid #1b365d;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .el-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }

    .el-card-cover {
        width: 100%;
        height: 172px;
        object-fit: cover;
        display: block;
        border-bottom: 1px solid #f1f5f9;
    }

    .el-card-body {
        padding: 22px 22px 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .el-card-topmeta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .el-card-num {
        font-size: 12px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        color: #b45309;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .el-card-cat {
        font-size: 11.5px;
        font-weight: 700;
        color: #1b365d;
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 6px;
    }

    .el-card-title {
        font-size: 18px;
        font-weight: 800;
        color: #1b365d;
        line-height: 1.35;
        margin: 0 0 10px;
        text-transform: none;
    }

    .el-card-desc {
        font-size: 14px;
        color: #475569;
        line-height: 1.65;
        margin: 0 0 16px;
        flex: 1;
    }

    .el-card-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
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
        min-height: 44px;
        background: #1b365d;
        color: #ffffff;
        border-radius: 10px;
        padding: 11px 16px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.18s ease;
    }

    .el-card-btn:hover {
        background: #b45309;
        color: #ffffff;
        text-decoration: none;
    }

    .el-empty-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 48px 24px;
        text-align: center;
        margin-bottom: 30px;
    }

    .el-bottom-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 26px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .el-bottom-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 18px;
        border-radius: 10px;
        background: #1b365d;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color 0.16s ease;
    }

    .el-bottom-btn:hover {
        background: #b45309;
        color: #ffffff;
        text-decoration: none;
    }

    @media (max-width: 991px) {
        .el-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 767px) {
        .el-section {
            padding: 32px 0 56px;
        }
        .el-page-intro {
            padding-bottom: 16px;
            margin-bottom: 18px;
        }
        .el-chip-row {
            flex-wrap: wrap;
            overflow-x: visible;
            gap: 6px;
            padding-bottom: 0;
        }
        .el-chip {
            min-height: 44px;
            padding: 8px 12px;
            font-size: 12.5px;
        }
        .el-search-form button {
            min-width: 44px;
            min-height: 44px;
        }
        .el-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }
        .el-search-form {
            max-width: 100%;
            width: 100%;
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
        <div class="el-page-intro">
            <div>
                <div class="el-page-kicker">Edukasi &amp; Pemberdayaan Masyarakat</div>
                <h2 class="el-page-heading">Modul Pembelajaran Desa Mancagar</h2>
                <p class="el-page-sub">
                    Materi praktis seputar kesehatan keluarga, pengolahan limbah bernilai ekonomi, keuangan UMKM, dan keterampilan desa. Setiap modul dilengkapi kuis interaktif terbuka untuk umum.
                </p>
            </div>
            <div class="el-page-stat">
                <i class="fa fa-book" style="color: #b45309;" aria-hidden="true"></i>
                <span><strong>{{ $modules->count() }}</strong> Modul Tersedia</span>
            </div>
        </div>

        <div class="el-filter-bar">
            <div class="el-chip-row" aria-label="Filter kategori modul">
                <a href="{{ route('elearning.index', $keyword ? ['q' => $keyword] : []) }}"
                   class="el-chip {{ $activeKategori === '' ? 'active' : '' }}">
                    Semua Kategori
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('elearning.index', array_filter(['kategori' => $cat, 'q' => $keyword])) }}"
                       class="el-chip {{ $activeKategori === $cat ? 'active' : '' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('elearning.index') }}" method="GET" class="el-search-form" role="search">
                @if($activeKategori !== '')
                    <input type="hidden" name="kategori" value="{{ $activeKategori }}">
                @endif
                <input type="search" name="q" value="{{ $keyword }}" class="form-control" placeholder="Cari topik materi..." aria-label="Cari modul E-Learning">
                <button type="submit" aria-label="Cari"><i class="fa fa-search" aria-hidden="true"></i></button>
            </form>
        </div>

        @if($modules->count() > 0)
            <div class="el-grid">
                @foreach($modules as $idx => $mod)
                    @php
                        $nomor = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                    @endphp
                    <article class="el-card">
                        @if($mod->gambar)
                            <img src="{{ asset('storage/' . $mod->gambar) }}" alt="{{ $mod->judul }}" class="el-card-cover" loading="lazy">
                        @endif
                        <div class="el-card-body">
                            <div class="el-card-topmeta">
                                <span class="el-card-num">Modul {{ $nomor }}</span>
                                <span class="el-card-cat">{{ $mod->kategori }}</span>
                            </div>

                            <h3 class="el-card-title">{{ $mod->judul }}</h3>
                            <p class="el-card-desc">{{ \Illuminate\Support\Str::limit($mod->ringkasan, 165) }}</p>

                            <div class="el-card-meta">
                                <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $mod->estimasi_menit }} menit baca</span>
                                <span><i class="fa fa-question-circle" aria-hidden="true"></i> {{ $mod->quizzes_count }} Soal Kuis</span>
                                @if($mod->file_pdf)
                                    <span><i class="fa fa-file-pdf-o" aria-hidden="true"></i> PDF</span>
                                @endif
                            </div>

                            <a href="{{ route('elearning.show', $mod->slug) }}" class="el-card-btn">
                                Mulai Belajar &amp; Kuis <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="el-empty-box">
                <i class="fa fa-search fa-2x mb-3" style="color: #94a3b8;" aria-hidden="true"></i>
                <h3 style="font-size: 18px; font-weight: 700; color: #1b365d; margin-bottom: 8px;">Materi tidak ditemukan</h3>
                <p style="font-size: 14px; color: #64748b; margin-bottom: 18px;">
                    Tidak ada modul yang sesuai dengan pencarian atau filter kategori yang Anda pilih.
                </p>
                <a href="{{ route('elearning.index') }}" class="el-chip active">Tampilkan Semua Modul</a>
            </div>
        @endif

        <div class="el-bottom-box">
            <div>
                <h4 style="font-size: 16px; font-weight: 800; color: #1b365d; margin: 0 0 4px;">
                    Lihat Hasil Nyata Olahan Limbah &amp; UMKM Warga Desa Mancagar
                </h4>
                <p style="font-size: 13.5px; color: #475569; margin: 0;">
                    Lilin aromaterapi, sabun alami, pupuk kasgot BSF, dan produk lokal hasil pelatihan kini tersedia di Katalog Produk SIDESA.
                </p>
            </div>
            <a href="{{ route('produk.index') }}" class="el-bottom-btn">
                <i class="fa fa-shopping-bag" aria-hidden="true"></i> Kunjungi Katalog Produk
            </a>
        </div>
    </div>
</section>
@endsection
