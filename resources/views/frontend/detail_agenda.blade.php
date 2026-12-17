@extends('constra_template.master')

@section('title')
    {{ $agenda->judul }} - Agenda Desa Mancagar
@endsection

@section('content')
<div id="banner-area" class="banner-area" style="background-image:url({{ asset('constra/images/banner/satu.jpg') }})">
    <div class="banner-text">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="banner-heading">
                        <h1 class="banner-title">Detail Agenda Desa</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li><a href="{{ route('agenda_main') }}">Agenda Kegiatan</a></li>
                            <li class="active">Detail</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $tgl = \Carbon\Carbon::parse($agenda->tanggal)->locale('id');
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

<section class="sidesa-agenda-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <article class="sidesa-agenda-detail-card">
                    <div class="sidesa-agenda-detail-top">
                        <span class="sidesa-agenda-badge {{ $stClass }}">{{ $stLabel }}</span>
                        <span class="sidesa-agenda-published">
                            Dipublikasikan {{ \Carbon\Carbon::parse($agenda->created_at)->locale('id')->isoFormat('D MMMM YYYY') }}
                        </span>
                    </div>

                    <h2 class="sidesa-agenda-detail-title">{{ $agenda->judul }}</h2>

                    <div class="sidesa-agenda-info-grid">
                        <div class="sidesa-agenda-info-tile">
                            <div class="sidesa-agenda-info-icon sidesa-agenda-info-icon--desa"><i class="fa fa-calendar" aria-hidden="true"></i></div>
                            <div>
                                <span class="sidesa-agenda-info-label">Hari / Tanggal</span>
                                <span class="sidesa-agenda-info-val">{{ $tgl->isoFormat('dddd, D MMMM YYYY') }}</span>
                            </div>
                        </div>
                        <div class="sidesa-agenda-info-tile">
                            <div class="sidesa-agenda-info-icon sidesa-agenda-info-icon--desa"><i class="fa fa-clock-o" aria-hidden="true"></i></div>
                            <div>
                                <span class="sidesa-agenda-info-label">Waktu / Jam</span>
                                <span class="sidesa-agenda-info-val">{{ $agenda->jam ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="sidesa-agenda-info-tile">
                            <div class="sidesa-agenda-info-icon sidesa-agenda-info-icon--desa"><i class="fa fa-bullhorn" aria-hidden="true"></i></div>
                            <div>
                                <span class="sidesa-agenda-info-label">Acara</span>
                                <span class="sidesa-agenda-info-val">{{ $agenda->acara ?: '-' }}</span>
                            </div>
                        </div>
                        <div class="sidesa-agenda-info-tile">
                            <div class="sidesa-agenda-info-icon sidesa-agenda-info-icon--desa"><i class="fa fa-map-marker" aria-hidden="true"></i></div>
                            <div>
                                <span class="sidesa-agenda-info-label">Lokasi / Tempat</span>
                                <span class="sidesa-agenda-info-val">{{ $agenda->tempat ?: '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <h3 class="sidesa-agenda-desc-heading">Deskripsi Kegiatan</h3>
                    <div class="sidesa-agenda-desc-body">
                        {!! $agenda->content !!}
                    </div>

                    <div class="sidesa-agenda-detail-footer">
                        <a href="{{ route('agenda_main') }}" class="sidesa-news-all-link">
                            <i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali ke Daftar Agenda Desa
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
