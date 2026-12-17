@extends('constra_template.master')

@section('title')
    Struktur Aparatur Desa Mancagar
@endsection

@push('styles')
<style>
    .org-section {
        padding: 55px 0 75px;
        background: #f8fafc;
    }

    .org-header {
        margin-bottom: 42px;
    }

    .org-header .org-subtitle {
        font-size: 13px;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #b45309;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .org-header .org-title {
        font-size: 28px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 10px;
    }

    .org-header .org-desc {
        font-size: 14px;
        color: #475569;
        max-width: 620px;
        margin: 0 auto;
    }

    /* Card Style */
    .org-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 4px solid #1b365d;
        border-radius: 10px;
        padding: 18px 14px 16px;
        width: 215px;
        text-align: center;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        z-index: 2;
    }

    .org-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.11);
    }

    .org-card--kades {
        border-top-color: #1b365d;
        width: 250px;
    }

    .org-card--sekdes {
        border-top-color: #0369a1;
        width: 235px;
    }

    .org-card--kaur {
        border-top-color: #b45309;
        width: 185px;
    }

    .org-card--kasi {
        border-top-color: #15803d;
        width: 185px;
    }

    .org-card--kadus {
        border-top-color: #475569;
        width: 195px;
    }

    .org-avatar {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        object-fit: cover;
        object-position: center top;
        margin: 0 auto 12px;
        display: block;
        border: 3px solid #e2e8f0;
    }

    .org-initials {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: 1px;
        border: 3px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
    }

    .org-card--kades .org-initials { background-color: #1b365d; }
    .org-card--sekdes .org-initials { background-color: #0369a1; }
    .org-card--kaur .org-initials { background-color: #b45309; }
    .org-card--kasi .org-initials { background-color: #15803d; }
    .org-card--kadus .org-initials { background-color: #475569; }

    .org-role {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #475569;
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .org-card--kades .org-role { color: #1b365d; }
    .org-card--sekdes .org-role { color: #0369a1; }
    .org-card--kaur .org-role { color: #b45309; }
    .org-card--kasi .org-role { color: #15803d; }

    .org-name {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        line-height: 1.35;
    }

    /* Tree Layout & Connector Lines (Desktop) */
    .org-tree {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    .org-top-tier {
        display: flex;
        justify-content: center;
        gap: 20px;
        position: relative;
        padding-bottom: 34px;
    }

    .org-top-tier::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 2px;
        height: 34px;
        background: #94a3b8;
        transform: translateX(-50%);
    }

    /* Split Middle Section: Left = Kasi, Right = Sekdes -> Kaur */
    .org-middle-split {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        width: 100%;
        max-width: 1180px;
        position: relative;
        padding-top: 32px;
        gap: 36px;
    }

    /* Horizontal bar connecting Left Branch (Kasi) & Right Branch (Sekdes) */
    .org-middle-split::before {
        content: "";
        position: absolute;
        top: 0;
        left: 25%;
        right: 25%;
        height: 2px;
        background: #94a3b8;
    }

    /* Center spine continuing downward if Kadus exists */
    .org-middle-split.has-kadus::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: -34px;
        left: 50%;
        width: 2px;
        background: #94a3b8;
        transform: translateX(-50%);
        z-index: 1;
    }

    .org-branch {
        flex: 1 1 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    /* Vertical drop from horizontal top bar into each branch */
    .org-branch::before {
        content: "";
        position: absolute;
        top: -32px;
        left: 50%;
        width: 2px;
        height: 32px;
        background: #94a3b8;
        transform: translateX(-50%);
    }

    .org-branch-badge {
        display: inline-block;
        background: #e2e8f0;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 18px;
        position: relative;
        z-index: 2;
    }

    .org-sekdes-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        padding-bottom: 30px;
    }

    .org-sekdes-wrap.has-kaur::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 2px;
        height: 30px;
        background: #94a3b8;
        transform: translateX(-50%);
    }

    /* Sub-node row with clean T-connectors */
    .org-row {
        display: flex;
        justify-content: center;
        flex-wrap: nowrap;
        gap: 14px;
        position: relative;
        padding-top: 22px;
    }

    .org-row-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    /* Vertical drop to each child card */
    .org-row-item::before {
        content: "";
        position: absolute;
        top: -22px;
        left: 50%;
        width: 2px;
        height: 22px;
        background: #94a3b8;
        transform: translateX(-50%);
    }

    /* Horizontal bar across siblings */
    .org-row-item::after {
        content: "";
        position: absolute;
        top: -22px;
        left: -7px;
        right: -7px;
        height: 2px;
        background: #94a3b8;
    }

    .org-row-item:first-child::after {
        left: 50%;
    }

    .org-row-item:last-child::after {
        right: 50%;
    }

    .org-row-item:only-child::after {
        display: none;
    }

    /* Bottom Tier: Kepala Dusun */
    .org-kadus-tier {
        margin-top: 34px;
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        position: relative;
    }

    .org-empty {
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        padding: 40px 24px;
        color: #475569;
        max-width: 560px;
        margin: 0 auto;
    }

    /* Responsive Mobile & Tablet Reflow */
    @media (max-width: 1199px) {
        .org-card--kaur,
        .org-card--kasi {
            width: 162px;
            padding: 14px 10px;
        }
        .org-middle-split {
            gap: 20px;
        }
    }

    @media (max-width: 991px) {
        .org-top-tier::after,
        .org-middle-split::before,
        .org-middle-split.has-kadus::after,
        .org-branch::before,
        .org-sekdes-wrap.has-kaur::after,
        .org-row-item::before,
        .org-row-item::after {
            display: none;
        }

        .org-top-tier {
            padding-bottom: 24px;
        }

        .org-middle-split {
            flex-direction: column;
            align-items: center;
            padding-top: 0;
            gap: 28px;
        }

        .org-branch {
            width: 100%;
            flex: none;
        }

        .org-sekdes-wrap {
            padding-bottom: 18px;
        }

        .org-row {
            flex-wrap: wrap;
            padding-top: 0;
            gap: 14px;
        }

        .org-card,
        .org-card--kades,
        .org-card--sekdes,
        .org-card--kaur,
        .org-card--kasi,
        .org-card--kadus {
            width: 240px;
        }
    }

    @media (max-width: 575px) {
        .org-card,
        .org-card--kades,
        .org-card--sekdes,
        .org-card--kaur,
        .org-card--kasi,
        .org-card--kadus {
            width: 100%;
            max-width: 340px;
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
                        <h1 class="banner-title">Struktur Desa</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li>Profil Desa</li>
                            <li class="active">Aparatur Desa</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="text-aparat" class="org-section">
    <div class="container">
        <div class="org-header text-center">
            <div class="org-subtitle">Struktur Organisasi dan Tata Kerja</div>
            <h2 class="org-title">APARATUR PEMERINTAH DESA MANCAGAR</h2>
            <p class="org-desc">
                Kecamatan Lebakwangi, Kabupaten Kuningan. Bagan susunan pimpinan, sekretariat, pelaksana teknis, dan kewilayahan desa.
            </p>
        </div>

        @php
            $hasAny = $aparatur_desas->isNotEmpty();
            $hasKaur = $struktur['kaur']->isNotEmpty();
            $hasKasi = $struktur['kasi']->isNotEmpty();
            $hasSekdes = $struktur['sekretaris_desa']->isNotEmpty();
            $hasKadus = $struktur['kadus']->isNotEmpty();
        @endphp

        @if (! $hasAny)
            <div class="org-empty text-center">
                <p style="margin: 0;">Data struktur aparatur desa belum tersedia.</p>
            </div>
        @else
            <div class="org-tree">
                {{-- Level 1: Kepala Desa / Pj. Kepala Desa --}}
                @if ($struktur['kepala_desa']->isNotEmpty())
                    <div class="org-top-tier">
                        @foreach ($struktur['kepala_desa'] as $pejabat)
                            <div class="org-card org-card--kades">
                                @if ($pejabat->foto)
                                    <img src="{{ asset('storage/' . $pejabat->foto) }}" alt="{{ $pejabat->nama }}" class="org-avatar">
                                @else
                                    <div class="org-initials">{{ $pejabat->initials }}</div>
                                @endif
                                <div class="org-role">{{ $pejabat->jabatan }}</div>
                                <h4 class="org-name">{{ $pejabat->nama }}</h4>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Level 2 & 3: Cabang Kiri (Kasi) & Cabang Kanan (Sekretaris Desa -> Kaur) --}}
                @if ($hasKasi || $hasSekdes || $hasKaur)
                    <div class="org-middle-split {{ $hasKadus ? 'has-kadus' : '' }}">
                        {{-- Cabang Kiri: Pelaksana Teknis (Kasi) --}}
                        @if ($hasKasi)
                            <div class="org-branch">
                                <span class="org-branch-badge">Pelaksana Teknis (Kasi)</span>
                                <div class="org-row">
                                    @foreach ($struktur['kasi'] as $pejabat)
                                        <div class="org-row-item">
                                            <div class="org-card org-card--kasi">
                                                @if ($pejabat->foto)
                                                    <img src="{{ asset('storage/' . $pejabat->foto) }}" alt="{{ $pejabat->nama }}" class="org-avatar">
                                                @else
                                                    <div class="org-initials">{{ $pejabat->initials }}</div>
                                                @endif
                                                <div class="org-role">{{ $pejabat->jabatan }}</div>
                                                <h4 class="org-name">{{ $pejabat->nama }}</h4>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Cabang Kanan: Sekretariat Desa (Sekdes -> Kaur) --}}
                        @if ($hasSekdes || $hasKaur)
                            <div class="org-branch">
                                <span class="org-branch-badge">Sekretariat Desa</span>
                                @if ($hasSekdes)
                                    <div class="org-sekdes-wrap {{ $hasKaur ? 'has-kaur' : '' }}">
                                        @foreach ($struktur['sekretaris_desa'] as $pejabat)
                                            <div class="org-card org-card--sekdes">
                                                @if ($pejabat->foto)
                                                    <img src="{{ asset('storage/' . $pejabat->foto) }}" alt="{{ $pejabat->nama }}" class="org-avatar">
                                                @else
                                                    <div class="org-initials">{{ $pejabat->initials }}</div>
                                                @endif
                                                <div class="org-role">{{ $pejabat->jabatan }}</div>
                                                <h4 class="org-name">{{ $pejabat->nama }}</h4>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($hasKaur)
                                    <div class="org-row">
                                        @foreach ($struktur['kaur'] as $pejabat)
                                            <div class="org-row-item">
                                                <div class="org-card org-card--kaur">
                                                    @if ($pejabat->foto)
                                                        <img src="{{ asset('storage/' . $pejabat->foto) }}" alt="{{ $pejabat->nama }}" class="org-avatar">
                                                    @else
                                                        <div class="org-initials">{{ $pejabat->initials }}</div>
                                                    @endif
                                                    <div class="org-role">{{ $pejabat->jabatan }}</div>
                                                    <h4 class="org-name">{{ $pejabat->nama }}</h4>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Level 4 (Opsional): Pelaksana Kewilayahan (Kepala Dusun) --}}
                @if ($hasKadus)
                    <div class="org-kadus-tier">
                        <span class="org-branch-badge">Pelaksana Kewilayahan (Kepala Dusun)</span>
                        <div class="org-row">
                            @foreach ($struktur['kadus'] as $pejabat)
                                <div class="org-row-item">
                                    <div class="org-card org-card--kadus">
                                        @if ($pejabat->foto)
                                            <img src="{{ asset('storage/' . $pejabat->foto) }}" alt="{{ $pejabat->nama }}" class="org-avatar">
                                        @else
                                            <div class="org-initials">{{ $pejabat->initials }}</div>
                                        @endif
                                        <div class="org-role">{{ $pejabat->jabatan }}</div>
                                        <h4 class="org-name">{{ $pejabat->nama }}</h4>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
