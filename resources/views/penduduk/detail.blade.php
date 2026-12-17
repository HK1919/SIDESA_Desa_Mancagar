@extends('adminlte.master')

@section('title')
    Detail Penduduk
@endsection

@section('content')
@php
    $jkRaw = strtoupper(trim((string) ($penduduk->jenis_kelamin ?? '')));
    $jkLabel = in_array($jkRaw, ['L', 'LK', 'LAKI-LAKI']) ? 'Laki-laki' : (in_array($jkRaw, ['P', 'PR', 'PEREMPUAN']) ? 'Perempuan' : ($penduduk->jenis_kelamin ?: '-'));
    $tglLahir = !empty($penduduk->tanggal_lahir)
        ? \Carbon\Carbon::parse($penduduk->tanggal_lahir)->locale('id')->isoFormat('D MMMM Y')
        : '-';
@endphp

<div class="card sidesa-form-card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title"><i class="fas fa-id-card mr-2" style="color: #d97706;"></i>Detail Data Penduduk</h3>
            <small class="text-muted d-block mt-1">Informasi kependudukan resmi warga Desa Mancagar.</small>
        </div>
        <div class="d-flex flex-wrap" style="gap: 6px;">
            <a href="{{ route('pendudukindex') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
            <a href="{{ route('pendudukedit', $penduduk->nik) }}" class="btn btn-sm btn-info">
                <i class="fas fa-edit mr-1"></i> Edit Data
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="review-section-title">
            <i class="fas fa-user"></i> Identitas Diri
        </div>
        <div class="review-info-grid">
            <div class="review-info-item">
                <small>Nama Lengkap</small>
                <span>{{ $penduduk->nama_lengkap ?: '-' }}</span>
            </div>
            <div class="review-info-item">
                <small>Jenis Kelamin</small>
                <span>{{ $jkLabel }}</span>
            </div>
            <div class="review-info-item">
                <small>NIK</small>
                <span class="sidesa-id-num">{{ $penduduk->nik ?: '-' }}</span>
            </div>
            <div class="review-info-item">
                <small>Nomor Kartu Keluarga (KK)</small>
                <span class="sidesa-id-num">{{ $penduduk->no_kk ?: '-' }}</span>
            </div>
            <div class="review-info-item">
                <small>Tempat / Tanggal Lahir</small>
                <span>{{ ucwords(strtolower(trim((string) ($penduduk->tempat_lahir ?: '-')))) }}, {{ $tglLahir }}</span>
            </div>
            <div class="review-info-item">
                <small>Hubungan Dalam Keluarga</small>
                <span>{{ $penduduk->hubungan ?: '-' }}</span>
            </div>
            <div class="review-info-item">
                <small>Status Perkawinan</small>
                <span>{{ $penduduk->status ?: '-' }}</span>
            </div>
            <div class="review-info-item">
                <small>Pendidikan Terakhir</small>
                <span>{{ $penduduk->pendidikan ?: '-' }}</span>
            </div>
            <div class="review-info-item" style="grid-column: 1 / -1;">
                <small>Pekerjaan</small>
                <span>{{ $penduduk->pekerjaan ?: '-' }}</span>
            </div>
        </div>

        <div class="review-section-title">
            <i class="fas fa-map-marker-alt"></i> Alamat Domisili
        </div>
        <div class="review-info-grid mb-0">
            <div class="review-info-item">
                <small>Dusun</small>
                <span>{{ ucwords(strtolower(trim((string) ($penduduk->dusun ?: '-')))) }}</span>
            </div>
            <div class="review-info-item">
                <small>RT / RW</small>
                <span>RT {{ $penduduk->rt ?: '01' }} / RW {{ $penduduk->rw ?: '01' }}</span>
            </div>
            <div class="review-info-item">
                <small>Desa</small>
                <span>{{ $penduduk->desa ?: 'Mancagar' }}</span>
            </div>
            <div class="review-info-item">
                <small>Kecamatan / Kabupaten</small>
                <span>Kec. Lebakwangi, Kab. Kuningan</span>
            </div>
        </div>
    </div>
</div>
@endsection
