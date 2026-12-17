@extends('adminlte.master')

@section('title')
    {{ $isAdmin ? 'Dashboard Admin Desa' : 'Dashboard Karang Taruna' }}
@endsection

@section('content')
<div class="container-fluid px-0">

@if($isAdmin)
    @php
        $totalUnread = ($surat_ktm ?? 0) + ($surat_ku ?? 0) + ($surat_domisili ?? 0);
    @endphp

    {{-- Banner sambutan admin --}}
    <div class="sidesa-welcome-banner">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <h2><i class="fas fa-landmark me-2" style="color: #fbbf24;"></i>Dashboard Admin Desa Mancagar</h2>
                <p>Pantau pelayanan surat warga, data kependudukan, produk UMKM, dan publikasi desa dalam satu layar.</p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="sidesa-quick-actions justify-content-lg-end">
                    <a href="{{ route('beritacreate') }}" class="sidesa-quick-btn">
                        <i class="fas fa-plus-circle"></i> Berita
                    </a>
                    <a href="{{ route('agendacreate') }}" class="sidesa-quick-btn">
                        <i class="fas fa-calendar-plus"></i> Agenda
                    </a>
                    <a href="{{ route('aparaturindex') }}" class="sidesa-quick-btn">
                        <i class="fas fa-sitemap"></i> Aparatur
                    </a>
                    <a href="{{ route('kepaladesaindex') }}" class="sidesa-quick-btn">
                        <i class="fas fa-pen-nib"></i> TTD Kades
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan KPI utama --}}
    <div class="row">
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('pendudukindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-navy"><i class="fas fa-users"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Total Penduduk</span>
                    <span class="sidesa-kpi-value">{{ number_format($jmlpenduduk) }}</span>
                    <span class="sidesa-kpi-sub">{{ $LK }} Laki-laki &middot; {{ $P }} Perempuan</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('pendudukindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-sky"><i class="fas fa-home"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Kepala Keluarga</span>
                    <span class="sidesa-kpi-value">{{ number_format($Kpl) }}</span>
                    <span class="sidesa-kpi-sub">Tercatat di buku induk</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('suratindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-amber"><i class="fas fa-envelope-open-text"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Total Pengajuan Surat</span>
                    <span class="sidesa-kpi-value">{{ number_format($all_surat) }}</span>
                    <span class="sidesa-kpi-sub" style="{{ $totalUnread > 0 ? 'color:#b45309;font-weight:700;' : '' }}">
                        {{ $totalUnread > 0 ? $totalUnread . ' belum dibaca' : 'Semua sudah dibaca' }}
                    </span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('products.index') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-emerald"><i class="fas fa-shopping-bag"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Produk UMKM</span>
                    <span class="sidesa-kpi-value">{{ number_format($totalProduk) }}</span>
                    <span class="sidesa-kpi-sub">Katalog aktif desa</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('beritaindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-indigo"><i class="fas fa-newspaper"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Berita Desa</span>
                    <span class="sidesa-kpi-value">{{ number_format($berita) }}</span>
                    <span class="sidesa-kpi-sub">Publikasi portal berita</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('agendaindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-teal"><i class="fas fa-calendar-alt"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Agenda Kegiatan</span>
                    <span class="sidesa-kpi-value">{{ number_format($totalAgendaDesa + $totalAgendaKt) }}</span>
                    <span class="sidesa-kpi-sub">{{ $totalAgendaDesa }} Desa &middot; {{ $totalAgendaKt }} Karang Taruna</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('userindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-slate"><i class="fas fa-user-shield"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Akun Pengguna</span>
                    <span class="sidesa-kpi-value">{{ number_format($user) }}</span>
                    <span class="sidesa-kpi-sub">Admin, KT, &amp; Warga</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('chatbot.faq.index') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-rose"><i class="fas fa-comments"></i></div>
                <div>
                    <span class="sidesa-kpi-label">FAQ Chatbot 24 Jam</span>
                    <span class="sidesa-kpi-value">{{ number_format($totalFaq) }}</span>
                    <span class="sidesa-kpi-sub">Basis pengetahuan aktif</span>
                </div>
            </a>
        </div>
    </div>

    {{-- Operasional pelayanan surat --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-inbox me-2" style="color: #b45309;"></i>Pengajuan Surat Terbaru</h3>
                    <a href="{{ route('suratindex') }}" class="btn btn-sm btn-outline-primary">Kelola Surat</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Pemohon</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentSurat as $item)
                                    @php
                                        $stLower = strtolower((string) $item['status']);
                                        $stClass = $stLower === 'approve' ? 'status-approve' : ($stLower === 'cancel' ? 'status-cancel' : 'status-pending');
                                        $stText = $stLower === 'approve' ? 'Approve' : ($stLower === 'cancel' ? 'Cancel' : 'Pending');
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $item['nama'] }}</div>
                                            <small class="text-muted">NIK: {{ $item['nik'] ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge {{ $item['badge_class'] }} px-2 py-1">{{ $item['jenis'] }}</span>
                                            @if(!$item['is_read'])
                                                <span class="badge text-bg-danger ms-1">Baru</span>
                                            @endif
                                        </td>
                                        <td><span class="status-pill {{ $stClass }}">{{ $stText }}</span></td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $item['created_at'] ? $item['created_at']->locale('id')->isoFormat('D MMM Y') : '-' }}
                                            </small>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ $item['index_url'] }}" class="btn btn-sm btn-outline-secondary me-1" title="Buka Daftar" aria-label="Buka Daftar">
                                                <i class="fas fa-folder-open" aria-hidden="true"></i>
                                            </a>
                                            <a href="{{ $item['cetak_url'] }}" target="_blank" class="btn btn-sm btn-primary" title="Cetak PDF">
                                                <i class="fas fa-print me-1" aria-hidden="true"></i>Cetak
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada pengajuan surat masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-layer-group me-2" style="color: #b45309;"></i>Ringkasan Antrean Surat</h3>
                </div>
                <div class="card-body">
                    <a href="{{ route('suratindex') }}" class="d-flex justify-content-between align-items-center p-3 mb-2 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; text-decoration: none;">
                        <div>
                            <div class="fw-bold" style="color: #1b365d;">Surat Tidak Mampu (SKTM)</div>
                            <small class="text-muted">Total {{ $jml_sktm }} pengajuan</small>
                        </div>
                        <span class="badge {{ $surat_ktm > 0 ? 'text-bg-warning' : 'text-bg-success' }} px-2 py-1">
                            {{ $surat_ktm > 0 ? $surat_ktm . ' Baru' : 'Terbaca' }}
                        </span>
                    </a>

                    <a href="{{ route('surat_keteranganusahaindex') }}" class="d-flex justify-content-between align-items-center p-3 mb-2 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; text-decoration: none;">
                        <div>
                            <div class="fw-bold" style="color: #1b365d;">Surat Ket. Usaha (SKU)</div>
                            <small class="text-muted">Total {{ $jml_sku }} pengajuan</small>
                        </div>
                        <span class="badge {{ $surat_ku > 0 ? 'text-bg-warning' : 'text-bg-success' }} px-2 py-1">
                            {{ $surat_ku > 0 ? $surat_ku . ' Baru' : 'Terbaca' }}
                        </span>
                    </a>

                    <a href="{{ route('surat_keterangandomisiliindex') }}" class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; text-decoration: none;">
                        <div>
                            <div class="fw-bold" style="color: #1b365d;">Surat Ket. Domisili</div>
                            <small class="text-muted">Total {{ $jml_sdm }} pengajuan</small>
                        </div>
                        <span class="badge {{ $surat_domisili > 0 ? 'text-bg-warning' : 'text-bg-success' }} px-2 py-1">
                            {{ $surat_domisili > 0 ? $surat_domisili . ' Baru' : 'Terbaca' }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik demografi kependudukan --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-venus-mars me-2" style="color: #b45309;"></i>Komposisi Gender &amp; Sebaran RT</h3>
                    <small class="text-muted">Total {{ number_format($jmlpenduduk) }} Jiwa</small>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-sm-6 mb-3 mb-sm-0">
                            <canvas id="genderChart" height="190"></canvas>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-2 pb-2 border-bottom d-flex justify-content-between">
                                <span><i class="fas fa-circle me-1" style="color:#1b365d;"></i> Laki-laki</span>
                                <strong>{{ $LK }} ({{ $jmlpenduduk > 0 ? round(($LK / $jmlpenduduk) * 100, 1) : 0 }}%)</strong>
                            </div>
                            <div class="mb-3 pb-2 border-bottom d-flex justify-content-between">
                                <span><i class="fas fa-circle me-1" style="color:#b45309;"></i> Perempuan</span>
                                <strong>{{ $P }} ({{ $jmlpenduduk > 0 ? round(($P / $jmlpenduduk) * 100, 1) : 0 }}%)</strong>
                            </div>
                            <small class="text-muted d-block mb-1 fw-bold">Sebaran per RT Terdata:</small>
                            <div class="d-flex flex-wrap" style="gap: 6px;">
                                @foreach($rtCounts as $rtNo => $rtVal)
                                    <span class="badge {{ $rtVal > 0 ? 'text-bg-primary' : 'bg-light border text-muted' }} px-2 py-1">
                                        RT {{ $rtNo }}: {{ $rtVal }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-ring me-2" style="color: #b45309;"></i>Status Perkawinan Penduduk</h3>
                </div>
                <div class="card-body">
                    <div style="height: 215px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-graduation-cap me-2" style="color: #b45309;"></i>Tingkat Pendidikan Penduduk</h3>
                </div>
                <div class="card-body">
                    <div style="height: 235px;">
                        <canvas id="pendidikanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-briefcase me-2" style="color: #b45309;"></i>Jenis Pekerjaan Utama</h3>
                </div>
                <div class="card-body">
                    <div style="height: 235px;">
                        <canvas id="pekerjaanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

@else
    {{-- Dashboard Karang Taruna --}}
    <div class="sidesa-welcome-banner">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-3 mb-lg-0">
                <h2><i class="fas fa-users-cog me-2" style="color: #fbbf24;"></i>Dashboard Karang Taruna Desa Mancagar</h2>
                <p>Halo, <strong>{{ Auth::user()->name }}</strong>. Kelola berita kegiatan pemuda dan jadwal agenda Karang Taruna dengan cepat dari sini.</p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="sidesa-quick-actions justify-content-lg-end">
                    <a href="{{ route('beritacreate') }}" class="sidesa-quick-btn">
                        <i class="fas fa-plus-circle"></i> Tambah Berita
                    </a>
                    <a href="{{ route('agenda_karangtarunacreate') }}" class="sidesa-quick-btn">
                        <i class="fas fa-calendar-plus"></i> Tambah Agenda KT
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan KPI Karang Taruna --}}
    <div class="row">
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('beritaindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-navy"><i class="fas fa-newspaper"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Total Berita Desa</span>
                    <span class="sidesa-kpi-value">{{ number_format($totalBerita) }}</span>
                    <span class="sidesa-kpi-sub">Artikel terpublikasi</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('beritaindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-amber"><i class="fas fa-pen-fancy"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Berita Ditulis Anda</span>
                    <span class="sidesa-kpi-value">{{ number_format($beritaSaya) }}</span>
                    <span class="sidesa-kpi-sub">Kontribusi akun ini</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('agenda_karangtarunaindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-emerald"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Total Agenda KT</span>
                    <span class="sidesa-kpi-value">{{ number_format($totalAgendaKt) }}</span>
                    <span class="sidesa-kpi-sub">Seluruh kegiatan tercatat</span>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="{{ route('agenda_karangtarunaindex') }}" class="sidesa-kpi-card">
                <div class="sidesa-kpi-icon kpi-sky"><i class="fas fa-clock"></i></div>
                <div>
                    <span class="sidesa-kpi-label">Agenda Mendatang</span>
                    <span class="sidesa-kpi-value">{{ number_format($agendaKtMendatang) }}</span>
                    <span class="sidesa-kpi-sub">Jadwal mulai hari ini</span>
                </div>
            </a>
        </div>
    </div>

    {{-- Panel operasional Karang Taruna --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-calendar-alt me-2" style="color: #b45309;"></i>Agenda Karang Taruna Terbaru</h3>
                    <a href="{{ route('agenda_karangtarunaindex') }}" class="btn btn-sm btn-outline-primary">Kelola Semua</a>
                </div>
                <div class="card-body p-0">
                    @forelse($latestAgendaKt as $ag)
                        @php
                            $tgl = $ag->tanggal ? \Carbon\Carbon::parse($ag->tanggal)->locale('id') : null;
                        @endphp
                        <div class="d-flex align-items-center justify-content-between p-3 border-bottom gap-2">
                            <div class="d-flex align-items-center" style="gap: 12px; min-width: 0;">
                                <div class="sidesa-kt-date-tile">
                                    <div class="sidesa-kt-date-day">{{ $tgl ? $tgl->format('d') : '--' }}</div>
                                    <div class="sidesa-kt-date-month">{{ $tgl ? $tgl->isoFormat('MMM Y') : '-' }}</div>
                                </div>
                                <div class="text-truncate">
                                    <div class="fw-bold text-dark text-truncate">{{ $ag->judul }}</div>
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1" aria-hidden="true"></i>{{ $ag->jam ?: '-' }}
                                        &nbsp;&middot;&nbsp;
                                        <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i>{{ $ag->tempat ?: 'Desa Mancagar' }}
                                    </small>
                                </div>
                            </div>
                            <a href="{{ route('agenda_karangtarunaedit', $ag->id) }}" class="btn btn-sm btn-outline-primary flex-shrink-0">
                                <i class="fas fa-edit me-1" aria-hidden="true"></i>Edit
                            </a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="far fa-calendar-times fa-2x mb-2 d-block"></i>
                            Belum ada agenda Karang Taruna.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-newspaper me-2" style="color: #b45309;"></i>Berita Desa Terbaru</h3>
                    <a href="{{ route('beritaindex') }}" class="btn btn-sm btn-outline-primary">Kelola Semua</a>
                </div>
                <div class="card-body p-0">
                    @forelse($latestBerita as $br)
                        <div class="d-flex align-items-center justify-content-between p-3 border-bottom gap-2">
                            <div class="d-flex align-items-center" style="gap: 12px; min-width: 0;">
                                <img src="{{ asset('storage/' . $br->gambar) }}" alt="{{ $br->judul }}"
                                     style="width: 64px; height: 46px; object-fit: cover; border-radius: 8px; flex-shrink: 0; border: 1px solid #e2e8f0;">
                                <div class="text-truncate">
                                    <div class="fw-bold text-dark text-truncate">{{ $br->judul }}</div>
                                    <small class="text-muted">
                                        <i class="far fa-user me-1" aria-hidden="true"></i>{{ $br->user->name ?? 'Admin' }}
                                        &nbsp;&middot;&nbsp;
                                        <i class="far fa-calendar me-1" aria-hidden="true"></i>{{ $br->created_at ? $br->created_at->locale('id')->isoFormat('D MMM Y') : '-' }}
                                    </small>
                                </div>
                            </div>
                            <a href="{{ route('beritaedit', $br->slug) }}" class="btn btn-sm btn-outline-primary flex-shrink-0">
                                <i class="fas fa-edit me-1" aria-hidden="true"></i>Edit
                            </a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="far fa-newspaper fa-2x mb-2 d-block"></i>
                            Belum ada berita desa yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endif

</div>
@endsection

@if($isAdmin)
@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    var palette = ['#1b365d', '#d97706', '#0f766e', '#2563eb', '#6366f1', '#0891b2', '#64748b'];

    // 1. Komposisi Gender (Doughnut)
    new Chart(document.getElementById('genderChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [{{ $LK }}, {{ $P }}],
                backgroundColor: ['#1b365d', '#d97706'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutoutPercentage: 62,
            legend: { display: false }
        }
    });

    // 2. Status Perkawinan (Doughnut)
    new Chart(document.getElementById('statusChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($statusCounts)) !!},
            datasets: [{
                data: {!! json_encode(array_values($statusCounts)) !!},
                backgroundColor: palette,
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutoutPercentage: 55,
            legend: { position: 'right', labels: { boxWidth: 12, fontSize: 12 } }
        }
    });

    // 3. Tingkat Pendidikan (Horizontal Bar, Chart.js v2)
    new Chart(document.getElementById('pendidikanChart').getContext('2d'), {
        type: 'horizontalBar',
        data: {
            labels: {!! json_encode(array_keys($pendidikanCounts)) !!},
            datasets: [{
                label: 'Jumlah Jiwa',
                data: {!! json_encode(array_values($pendidikanCounts)) !!},
                backgroundColor: '#1b365d',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            scales: {
                xAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#f1f5f9' } }],
                yAxes: [{ gridLines: { display: false } }]
            }
        }
    });

    // 4. Pekerjaan Utama (Horizontal Bar, Chart.js v2)
    new Chart(document.getElementById('pekerjaanChart').getContext('2d'), {
        type: 'horizontalBar',
        data: {
            labels: {!! json_encode(array_keys($pekerjaanCounts)) !!},
            datasets: [{
                label: 'Jumlah Jiwa',
                data: {!! json_encode(array_values($pekerjaanCounts)) !!},
                backgroundColor: '#d97706',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            scales: {
                xAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#f1f5f9' } }],
                yAxes: [{ gridLines: { display: false } }]
            }
        }
    });
});
</script>
@endpush
@endif
