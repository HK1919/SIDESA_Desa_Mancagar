@extends('constra_template.master')

@section('title')
    Galeri Foto - Desa Mancagar
@endsection

@push('styles')
<style>
    .galeri-section {
        padding: 55px 0 75px;
        background: #f8fafc;
    }

    .galeri-header {
        margin-bottom: 36px;
    }

    .galeri-kicker {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #b45309;
        margin-bottom: 8px;
    }

    .galeri-title {
        font-size: 28px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 8px;
    }

    .galeri-sub {
        font-size: 14px;
        color: #475569;
        max-width: 620px;
        margin: 0 auto;
    }

    .galeri-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .galeri-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
    }

    .galeri-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.11);
    }

    .galeri-thumb-wrap {
        width: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        position: relative;
        background: #e2e8f0;
    }

    .galeri-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.3s ease;
    }

    .galeri-card:hover .galeri-thumb-wrap img {
        transform: scale(1.06);
    }

    .galeri-zoom-overlay {
        position: absolute;
        inset: 0;
        background: rgba(27, 54, 93, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.22s ease;
    }

    .galeri-card:hover .galeri-zoom-overlay {
        opacity: 1;
    }

    .galeri-zoom-icon {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #ffffff;
        color: #1b365d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .galeri-caption {
        padding: 14px 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .galeri-caption-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #1b365d;
        margin: 0 0 4px;
        line-height: 1.4;
    }

    .galeri-caption-date {
        font-size: 12px;
        color: #475569;
    }

    /* Lightbox Modal */
    .galeri-lightbox {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.90);
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .galeri-lightbox.is-open {
        display: flex;
    }

    .galeri-lb-inner {
        position: relative;
        max-width: 960px;
        width: 100%;
        text-align: center;
    }

    .galeri-lb-img {
        max-width: 100%;
        max-height: 76vh;
        border-radius: 10px;
        box-shadow: 0 12px 36px rgba(0, 0, 0, 0.45);
        object-fit: contain;
        background: #0f172a;
    }

    .galeri-lb-meta {
        margin-top: 14px;
        color: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 0 8px;
    }

    .galeri-lb-caption {
        font-size: 15px;
        font-weight: 700;
        text-align: left;
    }

    .galeri-lb-counter {
        font-size: 13px;
        color: #cbd5e1;
        white-space: nowrap;
    }

    .galeri-lb-close {
        position: fixed;
        top: 20px;
        right: 26px;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(15, 23, 42, 0.7);
        color: #ffffff;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
    }

    .galeri-lb-nav {
        position: fixed;
        top: 50%;
        transform: translateY(-50%);
        width: 46px;
        height: 46px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(15, 23, 42, 0.7);
        color: #ffffff;
        font-size: 22px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .galeri-lb-prev { left: 20px; }
    .galeri-lb-next { right: 20px; }

    .galeri-lb-close:hover,
    .galeri-lb-nav:hover {
        background: #b45309;
        border-color: #b45309;
    }

    @media (max-width: 991px) {
        .galeri-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575px) {
        .galeri-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .galeri-card {
            border-radius: 10px;
        }
        .galeri-caption {
            padding: 10px;
        }
        .galeri-lb-nav {
            width: 44px;
            height: 44px;
            height: 38px;
            font-size: 18px;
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
                        <h1 class="banner-title">Galeri Foto</h1>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active">Galeri</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="maingalery" class="galeri-section">
    <div class="container">
        <div class="galeri-header text-center">
            <div class="galeri-kicker">Dokumentasi Kegiatan</div>
            <h2 class="galeri-title">GALERI FOTO DESA MANCAGAR</h2>
            <p class="galeri-sub">
                Klik foto mana saja untuk memperbesar tampilan serta menelusuri dokumentasi kegiatan pemerintahan dan masyarakat Desa Mancagar.
            </p>
        </div>

        @if ($galery->isEmpty())
            <div class="text-center" style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 40px 20px; color: #475569;">
                Belum ada dokumentasi foto yang diunggah.
            </div>
        @else
            <div class="galeri-grid">
                @foreach ($galery as $idx => $galerys)
                    <div class="galeri-card"
                         role="button"
                         tabindex="0"
                         aria-label="Perbesar foto {{ $galerys->nama ?? 'Dokumentasi Desa Mancagar' }}"
                         data-lb-index="{{ $idx }}"
                         data-lb-src="{{ asset('storage/' . $galerys->gambar) }}"
                         data-lb-caption="{{ $galerys->nama ?? 'Dokumentasi Desa Mancagar' }}">
                        <div class="galeri-thumb-wrap">
                            <img src="{{ asset('storage/' . $galerys->gambar) }}" alt="{{ $galerys->nama ?? 'Galeri Desa Mancagar' }}">
                            <div class="galeri-zoom-overlay">
                                <span class="galeri-zoom-icon"><i class="fa fa-search-plus"></i></span>
                            </div>
                        </div>
                        <div class="galeri-caption">
                            <h4 class="galeri-caption-title">{{ $galerys->nama ?? 'Dokumentasi Desa Mancagar' }}</h4>
                            @if (!empty($galerys->created_at))
                                <div class="galeri-caption-date">
                                    <i class="fa fa-calendar" style="color: #b45309;"></i>
                                    {{ \Carbon\Carbon::parse($galerys->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Lightbox Modal --}}
<div id="galeriLightbox" class="galeri-lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau Foto Galeri">
    <button type="button" class="galeri-lb-close" id="lbClose" aria-label="Tutup">&times;</button>
    <button type="button" class="galeri-lb-nav galeri-lb-prev" id="lbPrev" aria-label="Sebelumnya">&#8249;</button>
    <div class="galeri-lb-inner">
        <img id="lbImg" src="" alt="" class="galeri-lb-img">
        <div class="galeri-lb-meta">
            <div id="lbCaption" class="galeri-lb-caption"></div>
            <div id="lbCounter" class="galeri-lb-counter"></div>
        </div>
    </div>
    <button type="button" class="galeri-lb-nav galeri-lb-next" id="lbNext" aria-label="Berikutnya">&#8250;</button>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var cards = Array.prototype.slice.call(document.querySelectorAll('.galeri-card[data-lb-src]'));
    if (!cards.length) return;

    var modal = document.getElementById('galeriLightbox');
    var imgEl = document.getElementById('lbImg');
    var capEl = document.getElementById('lbCaption');
    var cntEl = document.getElementById('lbCounter');
    var currentIndex = 0;

    function showPhoto(idx) {
        currentIndex = (idx + cards.length) % cards.length;
        var c = cards[currentIndex];
        imgEl.src = c.getAttribute('data-lb-src');
        imgEl.alt = c.getAttribute('data-lb-caption') || '';
        capEl.textContent = c.getAttribute('data-lb-caption') || '';
        cntEl.textContent = (currentIndex + 1) + ' / ' + cards.length;
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    cards.forEach(function (card, idx) {
        card.addEventListener('click', function () { showPhoto(idx); });
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                showPhoto(idx);
            }
        });
    });

    document.getElementById('lbClose').addEventListener('click', closeModal);
    document.getElementById('lbPrev').addEventListener('click', function () { showPhoto(currentIndex - 1); });
    document.getElementById('lbNext').addEventListener('click', function () { showPhoto(currentIndex + 1); });

    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });

    document.addEventListener('keydown', function (e) {
        if (!modal.classList.contains('is-open')) return;
        if (e.key === 'Escape') closeModal();
        else if (e.key === 'ArrowLeft') showPhoto(currentIndex - 1);
        else if (e.key === 'ArrowRight') showPhoto(currentIndex + 1);
    });
});
</script>
@endpush
