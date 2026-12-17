@extends('constra_template.master')

@section('title')
    {{ $product->nama }} - Produk Desa Mancagar
@endsection

@push('styles')
    <style>
        .product-detail-section {
            padding: 48px 0 76px;
            background: #f8fafc;
        }

        .product-media {
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        }

        .product-main-image {
            width: 100%;
            height: 410px;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .product-thumb-grid {
            margin-top: 12px;
        }

        .product-thumb-btn {
            border: 2px solid transparent;
            border-radius: 8px;
            display: block;
            padding: 0;
            overflow: hidden;
            margin-bottom: 10px;
            width: 100%;
            background: transparent;
        }

        .product-thumb-btn.active {
            border-color: #b45309;
        }

        .product-thumb-btn img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            display: block;
        }

        .product-info-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
            padding: 28px 30px;
        }

        .product-title {
            margin: 0 0 12px;
            font-size: 25px;
            font-weight: 800;
            color: #1b365d;
            line-height: 1.3;
        }

        .product-price {
            font-size: 28px;
            font-weight: 800;
            color: #b45309;
            margin-bottom: 16px;
        }

        .product-meta {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 13.5px;
            color: #334155;
        }

        .meta-row {
            margin-bottom: 6px;
        }

        .meta-row:last-child {
            margin-bottom: 0;
        }

        .related-title {
            font-size: 20px;
            font-weight: 800;
            color: #1b365d;
            margin: 40px 0 18px;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .related-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
            background: #ffffff;
            display: flex;
            flex-direction: column;
        }

        .related-card img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            display: block;
        }

        .related-card-body {
            padding: 14px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .wa-sticky-mobile {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 999;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 -6px 18px rgba(0, 0, 0, 0.12);
            display: none;
        }

        @media (max-width: 991px) {
            .related-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 767px) {
            .product-main-image {
                height: 270px;
            }
            .product-info-card {
                padding: 20px 18px;
            }
            .wa-sticky-mobile {
                display: block;
            }
        }

        @media (max-width: 575px) {
            .related-grid {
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
                            <h1 class="banner-title">Detail Produk Desa</h1>
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Katalog Produk</a></li>
                                <li class="breadcrumb-item active">{{ \Illuminate\Support\Str::limit($product->nama, 32) }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="product-detail-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6" style="margin-bottom: 24px;">
                    @php
                        $mainImage = $product->images->first();
                        $mainImageUrl = $mainImage ? asset('storage/' . $mainImage->path) : asset('site-assets/logoman.png');
                    @endphp
                    <div class="product-media">
                        <img id="mainProductImage" src="{{ $mainImageUrl }}" class="product-main-image" alt="{{ $product->nama }}">
                    </div>
                    @if ($product->images->count() > 1)
                        <div class="row product-thumb-grid">
                            @foreach ($product->images as $idx => $image)
                                <div class="col-3">
                                    <button type="button" class="product-thumb-btn {{ $idx === 0 ? 'active' : '' }}"
                                        data-image="{{ asset('storage/' . $image->path) }}">
                                        <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $product->nama }}">
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <div class="product-info-card">
                        @if ($product->is_featured)
                            <span style="display: inline-block; background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; padding: 4px 12px; border-radius: 999px; margin-bottom: 10px;">
                                <i class="fa fa-star"></i> Produk Unggulan Desa
                            </span>
                        @endif

                        <h2 class="product-title">{{ $product->nama }}</h2>

                        <div class="product-price">
                            {{ $product->harga ? 'Rp ' . number_format($product->harga, 0, ',', '.') : 'Hubungi admin' }}
                        </div>

                        <div class="product-meta">
                            <div class="meta-row">
                                <strong>Ketersediaan Stok:</strong>
                                @if ($product->stok > 0)
                                    <span style="color: #15803d; font-weight: 700;">{{ $product->stok }} unit tersedia</span>
                                @else
                                    <span style="color: #dc2626; font-weight: 700;">Stok habis</span>
                                @endif
                            </div>
                            <div class="meta-row">
                                <strong>Kategori:</strong>
                                @forelse ($product->categories as $category)
                                    <span style="display: inline-block; background: #e0f2fe; color: #0369a1; font-size: 11.5px; font-weight: 700; padding: 2px 10px; border-radius: 999px;">
                                        {{ $category->nama }}
                                    </span>
                                @empty
                                    <span>-</span>
                                @endforelse
                            </div>
                            <div class="meta-row">
                                <strong>Asal Produksi:</strong> Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan
                            </div>
                        </div>

                        @if ($product->deskripsi)
                            <h4 style="font-size: 15px; font-weight: 800; color: #1b365d; margin: 0 0 8px;">Deskripsi Produk</h4>
                            <p style="font-size: 14.5px; color: #334155; line-height: 1.75; margin-bottom: 22px;">
                                {{ $product->deskripsi }}
                            </p>
                        @endif

                        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                            <a href="{{ $whatsappUrl }}" target="_blank"
                               style="display: inline-flex; align-items: center; gap: 8px; background: #16a34a; color: #ffffff; padding: 11px 22px; border-radius: 8px; font-size: 14px; font-weight: 700; text-decoration: none;">
                                <i class="fa fa-whatsapp"></i> Pesan / Tanya via WhatsApp
                            </a>
                            <a href="{{ route('produk.index') }}"
                               style="display: inline-flex; align-items: center; gap: 8px; background: #f1f5f9; color: #1b365d; border: 1px solid #cbd5e1; padding: 11px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 700; text-decoration: none;">
                                <i class="fa fa-arrow-left"></i> Kembali ke Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if ($relatedProducts->count())
                <h3 class="related-title">Produk Lainnya dari Desa Mancagar</h3>
                <div class="related-grid">
                    @foreach ($relatedProducts as $relatedProduct)
                        <div class="related-card">
                            <a href="{{ route('produk.show', $relatedProduct->slug) }}">
                                <img src="{{ $relatedProduct->primaryImage ? asset('storage/' . $relatedProduct->primaryImage->path) : asset('site-assets/logoman.png') }}"
                                    alt="{{ $relatedProduct->nama }}">
                            </a>
                            <div class="related-card-body">
                                <a href="{{ route('produk.show', $relatedProduct->slug) }}"
                                   style="font-size: 14px; font-weight: 700; color: #1b365d; text-decoration: none; line-height: 1.35; margin-bottom: 6px; display: block;">
                                    {{ \Illuminate\Support\Str::limit($relatedProduct->nama, 42) }}
                                </a>
                                <div style="font-size: 15px; font-weight: 800; color: #b45309; margin-bottom: 12px; flex: 1;">
                                    {{ $relatedProduct->harga ? 'Rp ' . number_format($relatedProduct->harga, 0, ',', '.') : 'Hubungi admin' }}
                                </div>
                                <div style="display: flex; gap: 6px;">
                                    <a href="{{ route('produk.show', $relatedProduct->slug) }}"
                                       style="flex: 1; text-align: center; background: #f1f5f9; color: #1b365d; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px; font-size: 12px; font-weight: 700; text-decoration: none;">
                                        Detail
                                    </a>
                                    <a href="{{ $relatedProduct->whatsappUrl() }}" target="_blank"
                                       style="flex: 1; text-align: center; background: #16a34a; color: #ffffff; border-radius: 6px; padding: 6px; font-size: 12px; font-weight: 700; text-decoration: none;">
                                        <i class="fa fa-whatsapp"></i> WA
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="wa-sticky-mobile">
                <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-success w-100" style="font-weight: 700;">
                    <i class="fa fa-whatsapp"></i> Pesan / Tanya via WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        (function() {
            var mainImage = document.getElementById('mainProductImage');
            var thumbButtons = document.querySelectorAll('.product-thumb-btn');
            if (!mainImage || !thumbButtons.length) {
                return;
            }

            thumbButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    mainImage.src = button.getAttribute('data-image');
                    thumbButtons.forEach(function(item) {
                        item.classList.remove('active');
                    });
                    button.classList.add('active');
                });
            });
        })();
    </script>
@endpush
