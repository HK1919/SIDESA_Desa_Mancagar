@extends('constra_template.master')

@section('title')
    Katalog Produk Desa - Desa Mancagar
@endsection

@push('styles')
    <style>
        .product-catalog-section {
            padding: 48px 0 70px;
            background: #f8fafc;
        }

        .product-filter-bar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 26px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .product-cat-chips {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            min-width: 0;
        }

        .product-cat-chip {
            display: inline-flex;
            align-items: center;
            min-height: 38px;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.16s ease;
        }

        .product-cat-chip:hover {
            border-color: #1b365d;
            color: #1b365d;
            text-decoration: none;
        }

        .product-cat-chip.is-active {
            background: #1b365d;
            border-color: #1b365d;
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
        }

        .product-search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1 1 260px;
            max-width: 360px;
        }

        .product-search-wrap {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .product-search-wrap i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13.5px;
            pointer-events: none;
        }

        .product-search-input {
            width: 100%;
            height: 40px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0 12px 0 36px;
            font-size: 13.5px;
            color: #0f172a;
            background: #f8fafc;
            transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
        }

        .product-search-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #1b365d;
            box-shadow: 0 0 0 3px rgba(27, 54, 93, 0.08);
        }

        .product-filter-btn {
            height: 40px;
            padding: 0 18px;
            border: none;
            border-radius: 10px;
            background: #1b365d;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.16s ease;
        }

        .product-filter-btn:hover {
            background: #b45309;
        }

        .product-reset-btn {
            height: 40px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #b45309;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            white-space: nowrap;
            transition: border-color 0.16s ease, background-color 0.16s ease;
        }

        .product-reset-btn:hover {
            border-color: #b45309;
            background: #fef3c7;
            color: #92400e;
            text-decoration: none;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .product-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.11);
        }

        .product-image-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            background: #f1f5f9;
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .product-badge {
            font-size: 10.5px;
            font-weight: 700;
            border-radius: 999px;
            padding: 4px 10px;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .badge-featured {
            background: #b45309;
        }

        .badge-stock-ok {
            background: #15803d;
        }

        .badge-stock-empty {
            background: #dc2626;
        }

        .product-card-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-cat-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #0369a1;
            margin-bottom: 6px;
        }

        .product-card-title {
            display: block;
            font-size: 16px;
            font-weight: 800;
            color: #1b365d;
            line-height: 1.38;
            margin: 0 0 8px;
            text-decoration: none;
        }

        .product-card-title:hover {
            color: #b45309;
            text-decoration: none;
        }

        .product-price-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .product-price {
            color: #b45309;
            font-size: 19px;
            font-weight: 800;
            margin: 0;
            font-variant-numeric: tabular-nums;
        }

        .product-stock-meta {
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .product-stock-meta.is-available {
            color: #15803d;
        }

        .product-stock-meta.is-empty {
            color: #b91c1c;
        }

        .product-desc {
            font-size: 13.5px;
            color: #475569;
            line-height: 1.6;
            margin: 0 0 18px;
            flex: 1;
        }

        .product-actions {
            display: flex;
            gap: 8px;
        }

        .btn-detail-produk {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #f1f5f9;
            color: #1b365d;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.18s ease;
        }

        .btn-detail-produk:hover {
            background: #1b365d;
            color: #ffffff;
            border-color: #1b365d;
            text-decoration: none;
        }

        .btn-wa-produk {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #16a34a;
            color: #ffffff;
            border: 1px solid #16a34a;
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.18s ease;
        }

        .btn-wa-produk:hover {
            background: #15803d;
            color: #ffffff;
            text-decoration: none;
        }

        .empty-state {
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            padding: 40px 24px;
            text-align: center;
            color: #475569;
        }

        @media (max-width: 991px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 767px) {
            .product-filter-bar {
                padding: 12px;
                gap: 10px;
            }
            .product-cat-chips {
                flex-wrap: wrap;
                overflow-x: visible;
                width: 100%;
                gap: 6px;
                padding-bottom: 0;
            }
            .product-cat-chip {
                flex-shrink: 0;
                min-height: 44px;
                padding: 8px 12px;
                font-size: 12.5px;
            }
            .product-search-form {
                flex: 1 1 100%;
                max-width: 100%;
            }
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
            .product-card {
                border-radius: 12px;
            }
            .product-image-wrap {
                aspect-ratio: 1 / 1;
            }
            .product-card-body {
                padding: 10px 10px 12px;
            }
            .product-cat-tag {
                font-size: 9.5px;
                margin-bottom: 3px;
            }
            .product-card-title {
                font-size: 13px;
                line-height: 1.32;
                margin-bottom: 6px;
                min-height: 34px;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .product-price-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 2px;
                margin-bottom: 8px;
            }
            .product-price {
                font-size: 14px;
            }
            .product-stock-meta {
                font-size: 10.5px;
            }
            .product-desc {
                display: none;
            }
            .product-actions {
                flex-direction: column;
                gap: 6px;
                margin-top: auto;
            }
            .btn-detail-produk,
            .btn-wa-produk {
                min-height: 44px;
                padding: 8px 6px;
                font-size: 11.5px;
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
                            <h1 class="banner-title">Katalog Produk Desa</h1>
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active">Produk Desa</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="product-catalog-section">
        <div class="container">
            <div class="text-center" style="margin-bottom: 28px;">
                <div style="font-size: 12.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #b45309; margin-bottom: 6px;">
                    Ekonomi Kreatif &amp; Koperasi Desa Merah Putih
                </div>
                <h2 style="font-size: 28px; font-weight: 800; color: #1b365d; margin: 0 0 8px;">
                    PRODUK UNGGULAN DESA MANCAGAR
                </h2>
                <p style="font-size: 14px; color: #475569; max-width: 640px; margin: 0 auto;">
                    Produk olahan limbah rumah tangga ramah lingkungan, hasil pertanian lokal, serta camilan dan minuman UMKM warga yang dapat dipesan langsung via WhatsApp.
                </p>
            </div>

            <div class="product-filter-bar">
                <div class="product-cat-chips" role="navigation" aria-label="Kategori Produk">
                    <a href="{{ route('produk.index', array_filter(['q' => $search])) }}"
                       class="product-cat-chip {{ empty($selectedCategory) ? 'is-active' : '' }}">
                        Semua Produk
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('produk.index', array_filter(['kategori' => $category->slug, 'q' => $search])) }}"
                           class="product-cat-chip {{ $selectedCategory === $category->slug ? 'is-active' : '' }}">
                            {{ $category->nama }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('produk.index') }}" class="product-search-form" role="search">
                    @if (!empty($selectedCategory))
                        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                    @endif
                    <div class="product-search-wrap">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="search"
                               name="q"
                               class="product-search-input"
                               placeholder="Cari nama produk..."
                               aria-label="Cari nama produk desa"
                               value="{{ $search }}">
                    </div>
                    <button type="submit" class="product-filter-btn">Cari</button>
                    @if ($search || $selectedCategory)
                        <a href="{{ route('produk.index') }}" class="product-reset-btn" title="Reset pencarian dan kategori">Reset</a>
                    @endif
                </form>
            </div>

            @if ($products->isEmpty())
                <div class="empty-state">
                    <h4 style="color: #1b365d; margin-top: 0;">Produk tidak ditemukan</h4>
                    <p style="margin-bottom: 14px;">Belum ada produk yang cocok dengan filter atau kata kunci pencarian Anda.</p>
                    @if ($search || $selectedCategory)
                        <a href="{{ route('produk.index') }}" class="btn-detail-produk" style="display: inline-flex; width: auto; padding: 9px 18px;">
                            Tampilkan Semua Produk
                        </a>
                    @endif
                </div>
            @else
                <div class="product-grid">
                    @foreach ($products as $product)
                        <article class="product-card">
                            <a href="{{ route('produk.show', $product->slug) }}" class="product-image-wrap">
                                @if ($product->primaryImage)
                                    <img src="{{ asset('storage/' . $product->primaryImage->path) }}" class="product-image" alt="{{ $product->nama }}">
                                @else
                                    <img src="{{ asset('site-assets/logoman.png') }}" class="product-image" alt="{{ $product->nama }}">
                                @endif
                                @if ($product->is_featured)
                                    <div class="product-badges">
                                        <span class="product-badge badge-featured">Unggulan</span>
                                    </div>
                                @endif
                            </a>

                            <div class="product-card-body">
                                @if ($product->categories->isNotEmpty())
                                    <div class="product-cat-tag">
                                        {{ $product->categories->pluck('nama')->implode(' · ') }}
                                    </div>
                                @endif

                                <a href="{{ route('produk.show', $product->slug) }}" class="product-card-title">
                                    {{ $product->nama }}
                                </a>

                                <div class="product-price-row">
                                    <div class="product-price">
                                        {{ $product->harga ? 'Rp ' . number_format($product->harga, 0, ',', '.') : 'Hubungi admin' }}
                                    </div>
                                    @if ($product->stok > 0)
                                        <span class="product-stock-meta is-available">Stok {{ $product->stok }}</span>
                                    @else
                                        <span class="product-stock-meta is-empty">Habis</span>
                                    @endif
                                </div>

                                <p class="product-desc">
                                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $product->deskripsi), 95) ?: 'Produk UMKM Desa Mancagar siap dipesan via WhatsApp.' }}
                                </p>

                                <div class="product-actions">
                                    <a href="{{ route('produk.show', $product->slug) }}" class="btn-detail-produk">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                    <a href="{{ $product->whatsappUrl() }}" target="_blank" class="btn-wa-produk">
                                        <i class="fa fa-whatsapp"></i> Pesan WA
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($products->hasPages())
                    <div class="text-center" style="margin-top: 32px;">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
