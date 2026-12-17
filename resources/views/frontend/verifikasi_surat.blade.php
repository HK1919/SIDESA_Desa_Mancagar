@extends('constra_template.master')

@section('title', $title ?? 'Verifikasi Keaslian Surat - SIDESA Desa Mancagar')

@push('styles')
<style>
    .verif-section {
        padding: 48px 0 76px;
        background: #f8fafc;
    }

    .verif-card {
        max-width: 720px;
        margin: 0 auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.07);
    }

    .verif-header {
        padding: 28px 28px 24px;
        text-align: center;
        color: #ffffff;
    }

    .verif-header.valid {
        background: linear-gradient(135deg, #065f46 0%, #047857 100%);
    }

    .verif-header.invalid {
        background: linear-gradient(135deg, #991b1b 0%, #b91c1c 100%);
    }

    .verif-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        border: 2px solid rgba(255, 255, 255, 0.45);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 12px;
    }

    .verif-body {
        padding: 28px;
    }

    .verif-table {
        width: 100%;
        border-collapse: collapse;
    }

    .verif-table tr {
        border-bottom: 1px solid #f1f5f9;
    }

    .verif-table tr:last-child {
        border-bottom: none;
    }

    .verif-table th {
        width: 38%;
        padding: 12px 10px 12px 0;
        font-size: 13.5px;
        font-weight: 700;
        color: #475569;
        vertical-align: top;
    }

    .verif-table td {
        padding: 12px 0;
        font-size: 14.5px;
        font-weight: 600;
        color: #0f172a;
        vertical-align: top;
    }

    .verif-code-pill {
        display: inline-block;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 4px 10px;
        font-family: "Courier New", Courier, monospace;
        font-size: 13.5px;
        color: #1b365d;
    }

    @media (max-width: 575px) {
        .verif-body {
            padding: 20px 18px;
        }
        .verif-table th,
        .verif-table td {
            display: block;
            width: 100%;
            padding: 4px 0;
        }
        .verif-table tr {
            display: block;
            padding: 8px 0;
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
                        <h1 class="banner-title">Verifikasi Keaslian Surat</h1>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active">Verifikasi Surat</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="verif-section">
    <div class="container">
        <div class="verif-card">
            @if($isValid && $found)
                <div class="verif-header valid">
                    <div class="verif-icon"><i class="fa fa-check" aria-hidden="true"></i></div>
                    <h2 style="color: #ffffff; font-size: 22px; font-weight: 800; margin: 0 0 6px;">
                        Dokumen Asli &amp; Terverifikasi
                    </h2>
                    <p style="color: #d1fae5; font-size: 14px; margin: 0;">
                        Surat keterangan ini terdaftar resmi pada sistem pelayanan Pemerintah Desa Mancagar.
                    </p>
                </div>

                <div class="verif-body">
                    <table class="verif-table">
                        <tr>
                            <th>Status Dokumen</th>
                            <td>
                                <span class="badge text-bg-success px-3 py-2" style="font-size: 12.5px;">
                                    <i class="fa fa-check-circle me-1"></i> Sah / Disetujui (Approve)
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Jenis Surat</th>
                            <td>{{ $found['meta']['label'] }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Surat Resmi</th>
                            <td>{{ $found['nomor_surat'] }}</td>
                        </tr>
                        <tr>
                            <th>Nama Pemohon</th>
                            <td>{{ strtoupper($found['doc']->nama) }}</td>
                        </tr>
                        <tr>
                            <th>NIK Pemohon</th>
                            <td>{{ $maskedNik }}</td>
                        </tr>
                        <tr>
                            <th>Keperluan</th>
                            <td>{{ $found['doc']->permohonan ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Terbit</th>
                            <td>
                                {{ $found['doc']->created_at ? \Carbon\Carbon::parse($found['doc']->created_at)->locale('id')->isoFormat('D MMMM Y') : '-' }}
                            </td>
                        </tr>
                        @if(!empty($found['doc']->reviewed_at))
                            <tr>
                                <th>Tanggal Persetujuan</th>
                                <td>
                                    {{ \Carbon\Carbon::parse($found['doc']->reviewed_at)->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <th>Penandatangan</th>
                            <td>
                                {{ $namaPenandatangan }}
                                <div class="small text-muted fw-normal">{{ $jabatanPenandatangan }}</div>
                            </td>
                        </tr>
                        <tr>
                            <th>Kode Verifikasi</th>
                            <td><span class="verif-code-pill">{{ $token }}</span></td>
                        </tr>
                    </table>

                    <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <small class="text-muted">
                            <i class="fa fa-shield me-1 text-success"></i> Diverifikasi langsung dari basis data SIDESA Desa Mancagar.
                        </small>
                        <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa fa-home me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            @else
                <div class="verif-header invalid">
                    <div class="verif-icon"><i class="fa fa-times" aria-hidden="true"></i></div>
                    <h2 style="color: #ffffff; font-size: 22px; font-weight: 800; margin: 0 0 6px;">
                        Dokumen Tidak Terverifikasi
                    </h2>
                    <p style="color: #fee2e2; font-size: 14px; margin: 0;">
                        Kode verifikasi tidak ditemukan, belum disetujui, atau surat telah dibatalkan oleh Pemerintah Desa Mancagar.
                    </p>
                </div>

                <div class="verif-body text-center">
                    <p class="text-muted mb-3">
                        Kode yang diperiksa: <span class="verif-code-pill">{{ $token }}</span>
                    </p>
                    <p class="small text-muted mb-4">
                        Jika Anda meragukan keabsahan surat fisik yang diterima, silakan konfirmasi langsung ke Kantor Balai Desa Mancagar melalui halaman kontak resmi.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ url('/kontak') }}" class="btn btn-primary btn-sm px-3">
                            <i class="fa fa-phone me-1"></i> Hubungi Kantor Desa
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm px-3">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
