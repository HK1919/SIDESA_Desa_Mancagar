@extends('constra_template.master')

@section('title', 'Beranda - SIDESA Desa Mancagar')

@section('content')
<div id="main-slide" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators d-flex">
        <button type="button" data-bs-target="#main-slide" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#main-slide" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#main-slide" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="sidesa-slide-bg" style="background-image:url({{ asset('constra/images/slider-main/desa.jpg') }})" aria-hidden="true"></div>
            <div class="slider-content">
                <div class="col-12 text-center sidesa-hero-box">
                    <p class="sidesa-hero-eyebrow">Pemerintah Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan</p>
                    <h1 class="slide-sub-title animated5">Selamat Datang di Desa Mancagar</h1>
                    <p class="sidesa-hero-sub">Portal resmi profil desa, berita kegiatan, potensi UMKM, dan keterbukaan informasi publik Desa Mancagar.</p>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="sidesa-slide-bg" style="background-image:url({{ asset('constra/images/slider-main/foto_mancagar_sekolah.jpg') }})" aria-hidden="true"></div>
            <div class="slider-content">
                <div class="col-12 text-center sidesa-hero-box">
                    <p class="sidesa-hero-eyebrow">Sistem Informasi Desa (SIDESA)</p>
                    <h2 class="slide-sub-title animated5">Menuju Desa Modern</h2>
                    <p class="sidesa-hero-sub">Transparansi data kependudukan, edukasi masyarakat, dan pemberdayaan ekonomi lokal.</p>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="sidesa-slide-bg" style="background-image:url({{ asset('constra/images/slider-main/masjid.jpg') }})" aria-hidden="true"></div>
            <div class="slider-content">
                <div class="col-12 text-center sidesa-hero-box">
                    <p class="sidesa-hero-eyebrow">Pelayanan Publik 24 Jam</p>
                    <h2 class="slide-sub-title animated7">Dengan Sistem Digital</h2>
                    <p class="sidesa-hero-sub">Akses informasi desa, agenda kegiatan, dan layanan administrasi warga secara daring.</p>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#main-slide" data-bs-slide="prev" aria-label="Slide sebelumnya">
        <span><i class="fa fa-angle-left" aria-hidden="true"></i></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#main-slide" data-bs-slide="next" aria-label="Slide berikutnya">
        <span><i class="fa fa-angle-right" aria-hidden="true"></i></span>
    </button>
</div>

<section id="facts-summary" class="facts-area sidesa-facts-band">
    <div class="container">
        <div class="row g-3 g-md-4 facts-wrapper">
            <div class="col-6 col-md-3">
                <div class="sidesa-fact-item">
                    <div class="sidesa-fact-icon" aria-hidden="true"><i class="fa fa-home"></i></div>
                    <h2 class="ts-facts-num sidesa-fact-num"><span class="counterUp" data-count="{{ $Kpl }}">0</span></h2>
                    <h3 class="ts-facts-title sidesa-fact-label">Kepala Keluarga</h3>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="sidesa-fact-item">
                    <div class="sidesa-fact-icon" aria-hidden="true"><i class="fa fa-users"></i></div>
                    <h2 class="ts-facts-num sidesa-fact-num"><span class="counterUp" data-count="{{ $jmlpenduduk }}">0</span></h2>
                    <h3 class="ts-facts-title sidesa-fact-label">Total Masyarakat</h3>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="sidesa-fact-item">
                    <div class="sidesa-fact-icon" aria-hidden="true"><i class="fa fa-female"></i></div>
                    <h2 class="ts-facts-num sidesa-fact-num"><span class="counterUp" data-count="{{ $P }}">0</span></h2>
                    <h3 class="ts-facts-title sidesa-fact-label">Perempuan</h3>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="sidesa-fact-item">
                    <div class="sidesa-fact-icon" aria-hidden="true"><i class="fa fa-male"></i></div>
                    <h2 class="ts-facts-num sidesa-fact-num"><span class="counterUp" data-count="{{ $LK }}">0</span></h2>
                    <h3 class="ts-facts-title sidesa-fact-label">Laki-laki</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="sambutan-desa" class="sidesa-welcome-agenda">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-7 col-12 d-flex">
                <article class="sidesa-welcome-card sidesa-welcome-card--centered">
                    @php
                        $jabatanKades = !empty($kepalaDesa) && !empty($kepalaDesa->jabatan)
                            ? trim($kepalaDesa->jabatan)
                            : 'Kepala Desa';
                        $roleLabelKades = stripos($jabatanKades, 'Mancagar') !== false
                            ? $jabatanKades
                            : $jabatanKades . ' Mancagar';
                    @endphp
                    <span class="sidesa-kicker">Sambutan {{ $jabatanKades }}</span>

                    <div class="sidesa-welcome-portrait">
                        @if (!empty($kepalaDesa) && $kepalaDesa->foto)
                            <img src="{{ asset('storage/' . $kepalaDesa->foto) }}"
                                 alt="{{ $kepalaDesa->nama }}"
                                 class="sidesa-welcome-photo">
                        @elseif (!empty($kepalaDesa))
                            <div class="sidesa-welcome-avatar" aria-hidden="true">{{ $kepalaDesa->initials }}</div>
                        @else
                            <img src="{{ asset('site-assets/contohkepaladesa.png') }}"
                                 alt="{{ $roleLabelKades }}"
                                 class="sidesa-welcome-photo">
                        @endif
                    </div>

                    <h2 class="sidesa-welcome-name">{{ !empty($kepalaDesa) ? $kepalaDesa->nama : 'Kepala Desa Mancagar' }}</h2>
                    <div class="sidesa-welcome-role">{{ $roleLabelKades }}</div>

                    <p class="sidesa-welcome-text">
                        Selamat datang di portal resmi Pemerintah Desa Mancagar, Kecamatan Lebakwangi, Kabupaten Kuningan. Sistem Informasi Desa (SIDESA) ini kami hadirkan sebagai sarana keterbukaan informasi mengenai profil desa, data kependudukan, potensi UMKM, agenda kegiatan, serta layanan administrasi surat. Semoga portal ini dapat mendukung pelayanan publik yang lebih tertib, transparan, dan mudah diakses oleh seluruh masyarakat.
                    </p>
                </article>
            </div>

            <div class="col-lg-5 col-12 d-flex">
                <aside class="sidesa-agenda-panel">
                    <div class="sidesa-agenda-head">
                        <h2 class="sidesa-section-heading">Agenda Kegiatan</h2>
                        <div class="sidesa-agenda-tabs" role="tablist" aria-label="Kategori agenda kegiatan">
                            <button type="button" class="sidesa-agenda-tab sidesa-agenda-tab--desa is-active" role="tab" aria-selected="true" data-agenda-tab="desa">
                                Agenda Desa
                            </button>
                            <button type="button" class="sidesa-agenda-tab sidesa-agenda-tab--kt" role="tab" aria-selected="false" data-agenda-tab="karangtaruna">
                                Karang Taruna
                            </button>
                        </div>
                    </div>

                    <div id="agenda-pane-desa" class="agenda-tab-pane sidesa-pane--desa is-active" role="tabpanel">
                        <div class="sidesa-agenda-list">
                            @forelse($agenda as $agendas)
                                @php
                                    $tgl = \Carbon\Carbon::parse($agendas->tanggal)->locale('id');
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
                                <a href="{{ route('agenda_detail', $agendas->judul) }}" class="sidesa-agenda-row sidesa-agenda-row--desa">
                                    <div class="sidesa-agenda-date" aria-hidden="true">
                                        <span class="sidesa-agenda-day">{{ $tgl->format('d') }}</span>
                                        <span class="sidesa-agenda-month">{{ $tgl->isoFormat('MMM') }}</span>
                                    </div>
                                    <div class="sidesa-agenda-info">
                                        <div class="sidesa-agenda-title-row">
                                            <span class="sidesa-agenda-title">{{ $agendas->judul }}</span>
                                            <span class="sidesa-agenda-badge {{ $stClass }}">{{ $stLabel }}</span>
                                        </div>
                                        <div class="sidesa-agenda-meta">
                                            @if(!empty($agendas->jam))
                                                <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $agendas->jam }}</span>
                                            @endif
                                            <span><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $agendas->tempat }}</span>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="sidesa-agenda-empty">Belum ada agenda kegiatan desa.</p>
                            @endforelse
                        </div>

                        <div class="sidesa-agenda-footer">
                            <a href="{{ route('agenda_main') }}" class="sidesa-agenda-more sidesa-agenda-more--desa">
                                Lihat Semua Agenda Desa <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <div id="agenda-pane-karangtaruna" class="agenda-tab-pane sidesa-pane--kt" role="tabpanel">
                        <div class="sidesa-agenda-list">
                            @forelse($agenda_karangtaruna as $itemKt)
                                @php
                                    $tglKt = \Carbon\Carbon::parse($itemKt->tanggal)->locale('id');
                                    if ($tglKt->isToday()) {
                                        $stClass = 'is-today';
                                        $stLabel = 'Hari Ini';
                                    } elseif ($tglKt->isFuture()) {
                                        $stClass = 'is-upcoming';
                                        $stLabel = 'Akan Datang';
                                    } else {
                                        $stClass = 'is-past';
                                        $stLabel = 'Selesai';
                                    }
                                @endphp
                                <a href="{{ route('agenda_karangtaruna_detail', $itemKt->judul) }}" class="sidesa-agenda-row sidesa-agenda-row--kt">
                                    <div class="sidesa-agenda-date" aria-hidden="true">
                                        <span class="sidesa-agenda-day">{{ $tglKt->format('d') }}</span>
                                        <span class="sidesa-agenda-month">{{ $tglKt->isoFormat('MMM') }}</span>
                                    </div>
                                    <div class="sidesa-agenda-info">
                                        <div class="sidesa-agenda-title-row">
                                            <span class="sidesa-agenda-title">{{ $itemKt->judul }}</span>
                                            <span class="sidesa-agenda-badge {{ $stClass }}">{{ $stLabel }}</span>
                                        </div>
                                        <div class="sidesa-agenda-meta">
                                            @if(!empty($itemKt->jam))
                                                <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $itemKt->jam }}</span>
                                            @endif
                                            <span><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $itemKt->tempat }}</span>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="sidesa-agenda-empty">Belum ada agenda Karang Taruna.</p>
                            @endforelse
                        </div>

                        <div class="sidesa-agenda-footer">
                            <a href="{{ route('agenda_karangtaruna_main') }}" class="sidesa-agenda-more sidesa-agenda-more--kt">
                                Lihat Semua Agenda Karang Taruna <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<section id="news" class="news sidesa-news-section">
    <div class="container">
        <div class="sidesa-news-head">
            <div>
                <span class="sidesa-kicker sidesa-kicker--news">Kabar Desa</span>
                <h2 class="sidesa-news-heading">Berita Terbaru</h2>
            </div>
            <a href="{{ route('berita_main') }}" class="sidesa-news-all-link">
                Lihat Semua Berita <i class="fa fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($berita as $beritas)
                <div class="col-12 col-md-6 col-lg-4 d-flex">
                    <article class="sidesa-news-editorial">
                        <a href="{{ route('berita_detail', $beritas->slug) }}" class="sidesa-news-editorial-link">
                            <div class="sidesa-news-editorial-media">
                                <img src="{{ asset('storage/' . $beritas->gambar) }}" alt="{{ $beritas->judul }}">
                            </div>
                            <div class="sidesa-news-editorial-date">
                                {{ \Carbon\Carbon::parse($beritas->created_at)->locale('id')->isoFormat('D MMM YYYY') }}
                            </div>
                            <h3 class="sidesa-news-editorial-title">{{ $beritas->judul }}</h3>
                            @if (!empty($beritas->content))
                                <p class="sidesa-news-editorial-excerpt">
                                    {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($beritas->content)))), 115) }}
                                </p>
                            @endif
                        </a>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="sidesa-news-empty">Belum ada berita desa yang dipublikasikan.</div>
                </div>
            @endforelse
        </div>

        @if ($berita->hasPages())
            <div class="general-btn text-center mt-4 pt-2">
                {{ $berita->links() }}
            </div>
        @endif
    </div>
</section>

@endsection

@push('styles')
    	<!-- Animation -->
	<link rel="stylesheet" href="{{asset('constra/css/animate.css')}}">
	<!-- Owl Carousel -->
	<link rel="stylesheet" href="{{asset('constra/css/owl.carousel.min.css')}}">
	<link rel="stylesheet" href="{{asset('constra/css/owl.theme.default.min.css')}}">
@endpush

@push('script')
<!-- Owl Carousel -->
<script type="text/javascript" src="{{asset('constra/js/owl.carousel.min.js')}}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabButtons = document.querySelectorAll('[data-agenda-tab]');
    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-agenda-tab');
            tabButtons.forEach(function (b) {
                b.classList.remove('is-active');
                b.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('is-active');
            btn.setAttribute('aria-selected', 'true');
            document.querySelectorAll('.agenda-tab-pane').forEach(function (pane) {
                pane.classList.remove('is-active');
            });
            var activePane = document.getElementById('agenda-pane-' + target);
            if (activePane) {
                activePane.classList.add('is-active');
            }
        });
    });
});
</script>
@endpush