@extends('constra_template.master')

@section('title')
    Agenda Karang Taruna Desa Mancagar
@endsection

@section('content')
<div id="banner-area" class="banner-area" style="background-image:url({{ asset('constra/images/banner/satu.jpg') }})">
    <div class="banner-text">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="banner-heading">
                        <h1 class="banner-title">Agenda Karang Taruna</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li>Karang Taruna</li>
                            <li class="active">Agenda Karang Taruna</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="sidesa-agenda-page">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="sidesa-subpage-head">
                    <span class="sidesa-kicker sidesa-kicker--news">Kepemudaan Desa</span>
                    <h2 class="sidesa-subpage-title">Daftar Agenda Karang Taruna</h2>
                    <p class="sidesa-subpage-sub">Jadwal kegiatan kepemudaan, olahraga, sosial, dan pemberdayaan Karang Taruna Desa Mancagar.</p>
                </div>

                <div class="sidesa-agenda-list-grid">
                @forelse ($agenda_karangtaruna as $item)
                    @php
                        $tgl = \Carbon\Carbon::parse($item->tanggal)->locale('id');
                        if ($tgl->isToday()) {
                            $stClass = 'is-today';
                            $stLabel = 'Hari Ini';
                        } elseif ($tgl->isFuture()) {
                            $stClass = 'is-upcoming';
                            $stLabel = 'Akan Datang';
                        } else {
                            $stClass = 'is-past';
                            $stLabel = 'Selesai';
                        }
                    @endphp
                    <article class="sidesa-agenda-list-card">
                        <div class="sidesa-agenda-date-box sidesa-agenda-date-box--kt" aria-hidden="true">
                            <span class="sidesa-agenda-date-day">{{ $tgl->format('d') }}</span>
                            <span class="sidesa-agenda-date-month">{{ $tgl->isoFormat('MMM') }}</span>
                            <span class="sidesa-agenda-date-year">{{ $tgl->format('Y') }}</span>
                        </div>

                        <div class="sidesa-agenda-list-body">
                            <div class="sidesa-agenda-list-top">
                                <span class="sidesa-agenda-badge {{ $stClass }}">{{ $stLabel }}</span>
                            </div>

                            <h3 class="sidesa-agenda-list-title">
                                <a href="{{ route('agenda_karangtaruna_detail', $item->judul) }}">{{ $item->judul }}</a>
                            </h3>

                            <div class="sidesa-agenda-list-meta">
                                <span><i class="fa fa-calendar" aria-hidden="true"></i> {{ $tgl->isoFormat('dddd, D MMMM YYYY') }}</span>
                                @if (!empty($item->jam))
                                    <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $item->jam }}</span>
                                @endif
                                <span><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $item->tempat }}</span>
                            </div>

                            @if (!empty($item->acara))
                                <div class="sidesa-agenda-list-acara">
                                    <strong>Acara:</strong> {{ $item->acara }}
                                </div>
                            @endif

                            <p class="sidesa-agenda-list-excerpt">
                                {{ Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($item->content)))), 150) }}
                            </p>

                            <a href="{{ route('agenda_karangtaruna_detail', $item->judul) }}" class="sidesa-news-readmore">
                                Lihat Detail <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="sidesa-news-empty">
                        Belum ada agenda Karang Taruna yang dijadwalkan.
                    </div>
                @endforelse
                </div>
            </div>

            <aside class="col-lg-4">
                <div class="sidesa-side-card">
                    <h3 class="sidesa-side-heading"><i class="fa fa-calendar" aria-hidden="true"></i> Agenda Karang Taruna Terbaru</h3>
                    <div class="sidesa-side-agenda-list">
                        @forelse ($agenda_karangtaruna->take(4) as $itemSide)
                            @php $tglS = \Carbon\Carbon::parse($itemSide->tanggal)->locale('id'); @endphp
                            <a href="{{ route('agenda_karangtaruna_detail', $itemSide->judul) }}" class="sidesa-side-agenda-item">
                                <div class="sidesa-agenda-date-box sidesa-agenda-date-box--kt sidesa-agenda-date-box--sm" aria-hidden="true">
                                    <span class="sidesa-agenda-date-day">{{ $tglS->format('d') }}</span>
                                    <span class="sidesa-agenda-date-month">{{ $tglS->isoFormat('MMM') }}</span>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div class="sidesa-side-agenda-title">{{ $itemSide->judul }}</div>
                                    <div class="sidesa-side-agenda-meta">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i> {{ $itemSide->tempat }}
                                    </div>
                                </div>
                            </a>
                        @empty
                            <p style="font-size: 13px; color: #475569; margin: 0;">Belum ada data agenda.</p>
                        @endforelse
                    </div>
                    <div class="mt-3 pt-3" style="border-top: 1px solid #f1f5f9;">
                        <a href="{{ route('agenda_main') }}" class="sidesa-news-readmore">
                            Lihat Agenda Kegiatan Desa <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                @if ($galery->isNotEmpty())
                    <div class="sidesa-side-card">
                        <h3 class="sidesa-side-heading"><i class="fa fa-camera" aria-hidden="true"></i> Galeri Foto Desa</h3>
                        <div class="sidesa-side-gallery">
                            @foreach ($galery->take(6) as $galerys)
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
            </aside>
        </div>
    </div>
</section>
@endsection
