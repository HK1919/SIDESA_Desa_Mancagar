@extends('constra_template.master')

@section('title')
    Kontak Kami - Desa Mancagar
@endsection

@push('styles')
<style>
    .kontak-section {
        padding: 55px 0 75px;
        background: #f8fafc;
    }

    .kontak-header {
        margin-bottom: 36px;
    }

    .kontak-kicker {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #b45309;
        margin-bottom: 8px;
    }

    .kontak-title {
        font-size: 28px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 10px;
    }

    .kontak-sub {
        font-size: 14px;
        color: #475569;
        max-width: 640px;
        margin: 0 auto;
    }

    .kontak-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        margin-bottom: 32px;
    }

    .kontak-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 24px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .kontak-icon {
        width: 58px;
        height: 58px;
        border-radius: 14px;
        background: #eff6ff;
        color: #1b365d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }

    .kontak-card--amber .kontak-icon { background: #fef3c7; color: #b45309; }
    .kontak-card--green .kontak-icon { background: #dcfce7; color: #15803d; }

    .kontak-card h4 {
        font-size: 17px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 10px;
    }

    .kontak-card p {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.65;
        margin: 0 0 8px;
    }

    .kontak-actions {
        margin-top: auto;
        padding-top: 12px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
    }

    .kontak-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 700;
        padding: 8px 14px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .kontak-btn--wa {
        background: #16a34a;
        color: #ffffff;
    }

    .kontak-btn--wa:hover {
        background: #15803d;
        color: #ffffff;
        text-decoration: none;
    }

    .kontak-btn--mail {
        background: #f1f5f9;
        color: #1b365d;
        border: 1px solid #cbd5e1;
    }

    .kontak-btn--mail:hover {
        background: #1b365d;
        color: #ffffff;
        border-color: #1b365d;
        text-decoration: none;
    }

    .kontak-map-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    .kontak-map-head {
        padding: 18px 24px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .kontak-map-head h4 {
        font-size: 16px;
        font-weight: 800;
        color: #1b365d;
        margin: 0;
    }

    .kontak-map-frame {
        width: 100%;
        height: 430px;
        border: 0;
        display: block;
    }

    @media (max-width: 991px) {
        .kontak-grid {
            grid-template-columns: 1fr;
        }
        .kontak-map-frame {
            height: 320px;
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
                        <h1 class="banner-title">Kontak Kami</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li class="active">Kontak Kami</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="kontak-section">
    <div class="container">
        <div class="kontak-header text-center">
            <div class="kontak-kicker">Layanan Informasi &amp; Pengaduan</div>
            <h2 class="kontak-title">HUBUNGI PEMERINTAH DESA MANCAGAR</h2>
            <p class="kontak-sub">
                Silakan hubungi aparatur Pemerintah Desa Mancagar melalui kanal resmi di bawah ini atau kunjungi Kantor Desa pada jam pelayanan.
            </p>
        </div>

        <div class="kontak-grid">
            {{-- Kartu 1: Alamat Resmi --}}
            <div class="kontak-card">
                <div class="kontak-icon"><i class="fa fa-map-marker"></i></div>
                <h4>Alamat Kantor Desa</h4>
                <p>
                    <strong>Kantor Pemerintah Desa Mancagar</strong><br>
                    Kecamatan Lebakwangi, Kabupaten Kuningan<br>
                    Provinsi Jawa Barat 45574
                </p>
                <div class="kontak-actions">
                    <a href="https://maps.google.com/?q=Kantor+Desa+Mancagar+Lebakwangi+Kuningan" target="_blank" class="kontak-btn kontak-btn--mail">
                        <i class="fa fa-map"></i> Petunjuk Arah
                    </a>
                </div>
            </div>

            {{-- Kartu 2: Email & Telepon / WhatsApp --}}
            <div class="kontak-card kontak-card--green">
                <div class="kontak-icon"><i class="fa fa-phone"></i></div>
                <h4>Telepon, WhatsApp &amp; Email</h4>
                <p>
                    <strong>Telepon / WhatsApp:</strong> 08235803445<br>
                    <strong>Email Resmi:</strong> mancagar123@gmail.com
                </p>
                <div class="kontak-actions">
                    <a href="https://wa.me/628235803445?text={{ rawurlencode('Halo Pemerintah Desa Mancagar, saya ingin menanyakan informasi layanan desa.') }}"
                       target="_blank" class="kontak-btn kontak-btn--wa">
                        <i class="fa fa-whatsapp"></i> Chat WhatsApp
                    </a>
                    <a href="mailto:mancagar123@gmail.com" class="kontak-btn kontak-btn--mail">
                        <i class="fa fa-envelope"></i> Kirim Email
                    </a>
                </div>
            </div>

            {{-- Kartu 3: Jam Operasional --}}
            <div class="kontak-card kontak-card--amber">
                <div class="kontak-icon"><i class="fa fa-clock-o"></i></div>
                <h4>Jam Operasional Pelayanan</h4>
                <p>
                    <strong>Senin – Jumat:</strong> 08.00 – 15.00 WIB<br>
                    <strong>Sabtu, Minggu &amp; Hari Libur:</strong> Tutup
                </p>
                <p style="font-size: 12.5px; color: #15803d; font-weight: 700; margin-top: 4px;">
                    <i class="fa fa-check-circle"></i> Portal SIDESA &amp; Chatbot FAQ Aktif 24 Jam
                </p>
            </div>
        </div>

        {{-- Peta Lokasi Google Maps --}}
        <div class="kontak-map-card">
            <div class="kontak-map-head">
                <h4><i class="fa fa-map-pin" style="color: #b45309; margin-right: 6px;"></i> Peta Lokasi Desa Mancagar, Kec. Lebakwangi</h4>
                <a href="https://maps.google.com/?q=Mancagar+Lebakwangi+Kuningan" target="_blank" class="kontak-btn kontak-btn--mail" style="padding: 6px 12px;">
                    Buka di Google Maps <i class="fa fa-external-link"></i>
                </a>
            </div>
            <iframe
                class="kontak-map-frame"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7919.89585120423!2d108.58955445!3d-7.015407049999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f12f5b455026f%3A0xf3690d634fbc2c2d!2sMancagar%2C%20Kec.%20Lebakwangi%2C%20Kabupaten%20Kuningan%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1716710325284!5m2!1sid!2sid"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta Lokasi Desa Mancagar">
            </iframe>
        </div>
    </div>
</section>
@endsection
