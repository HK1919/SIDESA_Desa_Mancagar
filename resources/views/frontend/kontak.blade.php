@extends('constra_template.master')

@section('title')
    Kontak Kami - Desa Mancagar
@endsection

@push('styles')
<style>
    .kontak-section {
        padding: 52px 0 74px;
        background: #f8fafc;
    }

    .kontak-header {
        margin-bottom: 32px;
    }

    .kontak-kicker {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #b45309;
        margin-bottom: 6px;
    }

    .kontak-title {
        font-size: clamp(1.4rem, 2.3vw, 1.8rem);
        font-weight: 800;
        color: #1b365d;
        letter-spacing: -0.02em;
        margin: 0 0 8px;
        text-transform: none;
    }

    .kontak-sub {
        font-size: 14px;
        color: #475569;
        max-width: 640px;
        margin: 0 auto;
    }

    .kontak-directory {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #1b365d;
        border-radius: 14px;
        padding: 26px 26px 24px;
        height: 100%;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
        display: flex;
        flex-direction: column;
    }

    .kontak-block {
        padding: 16px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .kontak-block:first-child {
        padding-top: 0;
    }

    .kontak-block:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .kontak-block-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #b45309;
        margin-bottom: 6px;
    }

    .kontak-block h4 {
        font-size: 16.5px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 8px;
    }

    .kontak-block p {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.65;
        margin: 0 0 8px;
    }

    .kontak-block p:last-child {
        margin-bottom: 0;
    }

    .kontak-hours-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding: 6px 0;
        font-size: 13.5px;
        color: #334155;
        border-bottom: 1px dashed #f1f5f9;
    }

    .kontak-hours-row:last-of-type {
        border-bottom: none;
    }

    .kontak-hours-row strong {
        color: #1b365d;
        font-weight: 700;
        white-space: nowrap;
    }

    .kontak-actions {
        margin-top: 12px;
        display: flex;
        flex-wrap: wrap;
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
        transition: all 0.16s ease;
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
        background: #f8fafc;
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
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
    }

    .kontak-map-head {
        padding: 16px 22px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .kontak-map-head h4 {
        font-size: 15.5px;
        font-weight: 800;
        color: #1b365d;
        margin: 0;
    }

    .kontak-map-frame {
        width: 100%;
        min-height: 440px;
        flex: 1;
        border: 0;
        display: block;
    }

    @media (max-width: 991px) {
        .kontak-map-frame {
            min-height: 320px;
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
            <h2 class="kontak-title">Hubungi Pemerintah Desa Mancagar</h2>
            <p class="kontak-sub">
                Silakan hubungi aparatur Pemerintah Desa Mancagar melalui kanal resmi di bawah ini atau kunjungi Kantor Desa pada jam pelayanan.
            </p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="kontak-directory">
                    <div class="kontak-block">
                        <span class="kontak-block-label"><i class="fa fa-map-marker" aria-hidden="true"></i> Alamat Kantor</span>
                        <h4>Kantor Pemerintah Desa Mancagar</h4>
                        <p>
                            Kecamatan Lebakwangi, Kabupaten Kuningan, Provinsi Jawa Barat 45574
                        </p>
                        <div class="kontak-actions">
                            <a href="https://maps.google.com/?q=Kantor+Desa+Mancagar+Lebakwangi+Kuningan" target="_blank" rel="noopener" class="kontak-btn kontak-btn--mail">
                                <i class="fa fa-map" aria-hidden="true"></i> Petunjuk Arah
                            </a>
                        </div>
                    </div>

                    <div class="kontak-block">
                        <span class="kontak-block-label"><i class="fa fa-phone" aria-hidden="true"></i> Kanal Komunikasi</span>
                        <h4>Telepon, WhatsApp &amp; Email</h4>
                        <p>
                            <strong>Telepon / WhatsApp:</strong> 08235803445<br>
                            <strong>Email Resmi:</strong> mancagar123@gmail.com
                        </p>
                        <div class="kontak-actions">
                            <a href="https://wa.me/628235803445?text={{ rawurlencode('Halo Pemerintah Desa Mancagar, saya ingin menanyakan informasi layanan desa.') }}"
                               target="_blank" rel="noopener" class="kontak-btn kontak-btn--wa">
                                <i class="fa fa-whatsapp" aria-hidden="true"></i> Chat WhatsApp
                            </a>
                            <a href="mailto:mancagar123@gmail.com" class="kontak-btn kontak-btn--mail">
                                <i class="fa fa-envelope" aria-hidden="true"></i> Kirim Email
                            </a>
                        </div>
                    </div>

                    <div class="kontak-block">
                        <span class="kontak-block-label"><i class="fa fa-clock-o" aria-hidden="true"></i> Jam Pelayanan</span>
                        <h4>Jadwal Operasional Kantor Desa</h4>
                        <div class="kontak-hours-row">
                            <span>Senin - Jumat</span>
                            <strong>08.00 - 15.00 WIB</strong>
                        </div>
                        <div class="kontak-hours-row">
                            <span>Sabtu, Minggu &amp; Libur</span>
                            <strong>Tutup</strong>
                        </div>
                        <div class="kontak-hours-row">
                            <span>Portal SIDESA &amp; Chatbot</span>
                            <strong style="color: #15803d;">Online 24 Jam</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="kontak-map-card">
                    <div class="kontak-map-head">
                        <h4><i class="fa fa-map-pin" style="color: #b45309; margin-right: 6px;" aria-hidden="true"></i> Peta Lokasi Desa Mancagar, Kec. Lebakwangi</h4>
                        <a href="https://maps.google.com/?q=Mancagar+Lebakwangi+Kuningan" target="_blank" rel="noopener" class="kontak-btn kontak-btn--mail" style="padding: 6px 12px;">
                            Buka di Google Maps <i class="fa fa-external-link" aria-hidden="true"></i>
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
        </div>
    </div>
</section>
@endsection
