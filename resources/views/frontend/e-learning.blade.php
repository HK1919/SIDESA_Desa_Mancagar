@extends('constra_template.master')

@section('title', $title ?? 'E-Learning Masyarakat - Desa Mancagar')

@push('styles')
<style>
    .el-section {
        padding: 48px 0 72px;
        background: #f8fafc;
    }

    .el-hero-banner {
        background: linear-gradient(135deg, #1b365d 0%, #122744 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 32px 34px;
        margin-bottom: 28px;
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
        height: 4px;
        background: #b45309;
    }

    .el-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(217, 119, 6, 0.22);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.45);
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 12px;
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
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .el-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.11);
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

    .el-card-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        background: #eff6ff;
        color: #1b365d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }

    .el-card--green .el-card-icon { background: #dcfce7; color: #15803d; }
    .el-card--amber .el-card-icon { background: #fef3c7; color: #b45309; }
    .el-card--teal .el-card-icon { background: #ccfbf1; color: #0f766e; }

    .el-card-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #475569;
        margin-bottom: 8px;
    }

    .el-card-title {
        font-size: 18px;
        font-weight: 800;
        color: #1b365d;
        line-height: 1.35;
        margin: 0 0 10px;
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

    @media (max-width: 991px) {
        .el-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 767px) {
        .el-section {
            padding: 32px 0 56px;
        }
        .el-hero-banner {
            padding: 24px 20px;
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
        <div class="el-hero-banner">
            <div style="max-width: 720px;">
                <div class="el-hero-badge">
                    <i class="fa fa-graduation-cap" aria-hidden="true"></i> Pembelajaran Gratis &amp; Kuis Interaktif
                </div>
                <h2 style="color: #ffffff; font-size: 24px; font-weight: 800; margin: 0 0 8px;">
                    Modul Edukasi Pemberdayaan Masyarakat Desa Mancagar
                </h2>
                <p style="color: #cbd5e1; font-size: 14.5px; line-height: 1.65; margin: 0;">
                    Pelajari berbagai materi praktis seputar kesehatan keluarga, pengolahan limbah bernilai ekonomi, keuangan UMKM, hingga keterampilan desa. Setiap materi dilengkapi kuis interaktif 10 soal yang terbuka untuk umum.
                </p>
            </div>
            <div style="text-align: center; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); border-radius: 12px; padding: 16px 24px; min-width: 150px;">
                <div style="font-size: 28px; font-weight: 800; color: #fbbf24; line-height: 1.1; font-variant-numeric: tabular-nums;">
                    {{ $modules->count() }} Modul
                </div>
                <div style="font-size: 12px; color: #e2e8f0; margin-top: 4px;">Akses Terbuka 24 Jam</div>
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
                        $accentMap = [
                            'Kesehatan' => ['', 'fa-heartbeat'],
                            'Lingkungan' => ['el-card--green', 'fa-recycle'],
                            'Ekonomi & Keuangan' => ['el-card--amber', 'fa-calculator'],
                            'Pertanian' => ['el-card--green', 'fa-leaf'],
                            'Literasi Digital' => ['el-card--teal', 'fa-laptop'],
                            'Umum' => ['', 'fa-book'],
                        ];
                        [$accentClass, $iconClass] = $accentMap[$mod->kategori] ?? ['', 'fa-book'];
                        $nomor = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                    @endphp
                    <article class="el-card {{ $accentClass }}">
                        @if($mod->gambar)
                            <img src="{{ asset('storage/' . $mod->gambar) }}" alt="{{ $mod->judul }}" class="el-card-cover" loading="lazy">
                        @endif
                        <div class="el-card-body">
                            @if(!$mod->gambar)
                                <div class="el-card-icon"><i class="fa {{ $iconClass }}" aria-hidden="true"></i></div>
                            @endif

                            <div class="el-card-tag">
                                <span>Modul {{ $nomor }}</span>
                                <span>&bull;</span>
                                <span>{{ $mod->kategori }}</span>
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
            <a href="{{ route('produk.index') }}" class="agenda-detail-btn" style="padding: 10px 18px;">
                <i class="fa fa-shopping-bag" aria-hidden="true"></i> Kunjungi Katalog Produk
            </a>
        </div>
    </div>
</section>
@endsection
