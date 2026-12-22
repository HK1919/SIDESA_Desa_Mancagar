@extends('constra_template.master')

@section('title')
    Data Infografis Penduduk - Desa Mancagar
@endsection

@push('styles')
<style>
    .info-section {
        padding: 55px 0 75px;
        background: #f8fafc;
    }

    .info-header {
        margin-bottom: 36px;
    }

    .info-kicker {
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #b45309;
        margin-bottom: 8px;
    }

    .info-title {
        font-size: 28px;
        font-weight: 800;
        color: #1b365d;
        margin: 0 0 10px;
    }

    .info-sub {
        font-size: 14px;
        color: #475569;
        max-width: 660px;
        margin: 0 auto;
    }

    /* 4 KPI Summary Cards */
    .info-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 32px;
    }

    .info-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 10px rgba(15, 29, 53, 0.04);
    }

    .info-kpi-card--amber .info-kpi-icon { background: #fef3c7; color: #b45309; }
    .info-kpi-card--blue  .info-kpi-icon { background: #eff6ff; color: #1b365d; }
    .info-kpi-card--rose  .info-kpi-icon { background: #f1f5f9; color: #334155; }

    .info-kpi-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background: #eff6ff;
        color: #1b365d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .info-kpi-card--amber .info-kpi-icon { background: #fef3c7; color: #b45309; }
    .info-kpi-card--blue  .info-kpi-icon { background: #e0f2fe; color: #0369a1; }
    .info-kpi-card--rose  .info-kpi-icon { background: #ffe4e6; color: #be123c; }

    .info-kpi-num {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }

    .info-kpi-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        margin-top: 2px;
    }

    .info-kpi-pct {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        margin-top: 3px;
    }

    /* Chart Cards */
    .info-chart-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px 26px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    .info-chart-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 14px;
        margin-bottom: 18px;
    }

    .info-chart-title {
        font-size: 17px;
        font-weight: 800;
        color: #1b365d;
        margin: 0;
    }

    .info-chart-tag {
        font-size: 11px;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .info-chart-wrap {
        position: relative;
        width: 100%;
        height: 290px;
    }

    .info-chart-wrap--sm {
        height: 250px;
    }

    .info-breakdown-list {
        list-style: none;
        padding: 0;
        margin: 16px 0 0;
        border-top: 1px solid #f1f5f9;
        padding-top: 12px;
    }

    .info-breakdown-list li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 2px;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px dashed #e2e8f0;
    }

    .info-breakdown-list li:last-child {
        border-bottom: none;
    }

    .info-breakdown-val {
        font-weight: 700;
        color: #1b365d;
    }

    .info-breakdown-pct {
        font-size: 11.5px;
        color: #475569;
        margin-left: 6px;
        font-weight: 600;
    }

    .info-rt-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
        font-size: 13px;
    }

    .info-rt-table th,
    .info-rt-table td {
        padding: 8px 10px;
        border-bottom: 1px solid #e2e8f0;
        text-align: center;
    }

    .info-rt-table th {
        background: #f8fafc;
        color: #1b365d;
        font-weight: 700;
    }

    .info-rt-table td:first-child,
    .info-rt-table th:first-child {
        text-align: left;
    }

    @media (max-width: 991px) {
        .info-kpi-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .info-side-stack {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
        .info-side-stack .info-chart-card {
            margin-bottom: 0;
        }
    }

    @media (max-width: 767px) {
        .info-sub {
            text-align: justify;
            text-justify: inter-word;
            line-height: 1.65;
        }
        .info-side-stack {
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .info-rt-table {
            font-size: 11px;
            table-layout: fixed;
            width: 100%;
        }
        .info-rt-table th,
        .info-rt-table td {
            padding: 7px 3px;
            white-space: nowrap;
        }
    }

    @media (max-width: 575px) {
        .info-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }
        .info-kpi-card {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 14px 10px;
            gap: 8px;
            border-radius: 12px;
        }
        .info-kpi-icon {
            width: 38px;
            height: 38px;
            font-size: 16px;
            border-radius: 10px;
        }
        .info-kpi-num {
            font-size: 21px;
            line-height: 1.15;
        }
        .info-kpi-label {
            font-size: 11.5px;
            line-height: 1.25;
            margin-top: 2px;
        }
        .info-kpi-pct {
            font-size: 10.5px;
            line-height: 1.3;
            margin-top: 3px;
        }
        .info-chart-card {
            padding: 16px 12px;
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
                        <h1 class="banner-title">Data Infografis</h1>
                        <ol class="breadcrumb">
                            <li><a href="/">Home</a></li>
                            <li>Profil Desa</li>
                            <li class="active">Data Infografis</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $pctLK = $totalPenduduk > 0 ? round(($totalLK / $totalPenduduk) * 100, 1) : 0;
    $pctP  = $totalPenduduk > 0 ? round(($totalP / $totalPenduduk) * 100, 1) : 0;
@endphp

<section class="info-section">
    <div class="container">
        <div class="info-header text-center">
            <div class="info-kicker">Transparansi Data Kependudukan</div>
            <h2 class="info-title">INFOGRAFIS DEMOGRAFI DESA MANCAGAR</h2>
            <p class="info-sub">
                Statistik kependudukan yang dihitung secara otomatis dari basis data terpusat Pemerintah Desa Mancagar menurut RT, jenis kelamin, pendidikan, pekerjaan, dan status perkawinan.
            </p>
        </div>

        {{-- 4 Kartu Ringkasan KPI --}}
        <div class="info-kpi-grid">
            <div class="info-kpi-card">
                <div class="info-kpi-icon"><i class="fa fa-users"></i></div>
                <div>
                    <div class="info-kpi-num">{{ number_format($totalPenduduk, 0, ',', '.') }}</div>
                    <div class="info-kpi-label">Total Penduduk</div>
                    <div class="info-kpi-pct">Tercatat di Basis Data</div>
                </div>
            </div>
            <div class="info-kpi-card info-kpi-card--amber">
                <div class="info-kpi-icon"><i class="fa fa-home"></i></div>
                <div>
                    <div class="info-kpi-num">{{ number_format($totalKK, 0, ',', '.') }}</div>
                    <div class="info-kpi-label">Kepala Keluarga</div>
                    <div class="info-kpi-pct">3 Dusun · 3 RW · 7 RT</div>
                </div>
            </div>
            <div class="info-kpi-card info-kpi-card--blue">
                <div class="info-kpi-icon"><i class="fa fa-male"></i></div>
                <div>
                    <div class="info-kpi-num">{{ number_format($totalLK, 0, ',', '.') }}</div>
                    <div class="info-kpi-label">Laki-Laki</div>
                    <div class="info-kpi-pct">{{ $pctLK }}% dari total warga</div>
                </div>
            </div>
            <div class="info-kpi-card info-kpi-card--rose">
                <div class="info-kpi-icon"><i class="fa fa-female"></i></div>
                <div>
                    <div class="info-kpi-num">{{ number_format($totalP, 0, ',', '.') }}</div>
                    <div class="info-kpi-label">Perempuan</div>
                    <div class="info-kpi-pct">{{ $pctP }}% dari total warga</div>
                </div>
            </div>
        </div>

        {{-- Baris 1: Persebaran RT (col-lg-8) & Jenis Kelamin (col-lg-4) --}}
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="info-chart-card">
                    <div class="info-chart-head">
                        <h3 class="info-chart-title">Persebaran Penduduk per RT (RT 01 – RT 07)</h3>
                        <span class="info-chart-tag">Laki-Laki &amp; Perempuan</span>
                    </div>
                    <div class="info-chart-wrap">
                        <canvas id="chartRT"></canvas>
                    </div>
                    <div class="table-responsive">
                        <table class="info-rt-table">
                            <thead>
                                <tr>
                                    <th>Wilayah</th>
                                    <th>Laki-Laki</th>
                                    <th>Perempuan</th>
                                    <th>Total</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rtStats as $rt)
                                    @php $rtPct = $totalPenduduk > 0 ? round(($rt['total'] / $totalPenduduk) * 100, 1) : 0; @endphp
                                    <tr>
                                        <td><strong>{{ $rt['label'] }}</strong></td>
                                        <td>{{ $rt['lk'] }}</td>
                                        <td>{{ $rt['p'] }}</td>
                                        <td><strong>{{ $rt['total'] }}</strong></td>
                                        <td>{{ $rtPct }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="info-side-stack">
                <div class="info-chart-card">
                    <div class="info-chart-head">
                        <h3 class="info-chart-title">Komposisi Jenis Kelamin</h3>
                        <span class="info-chart-tag">Rasio</span>
                    </div>
                    <div class="info-chart-wrap info-chart-wrap--sm">
                        <canvas id="chartGender"></canvas>
                    </div>
                    <ul class="info-breakdown-list">
                        <li>
                            <span>Laki-Laki</span>
                            <span>
                                <span class="info-breakdown-val">{{ $totalLK }}</span>
                                <span class="info-breakdown-pct">({{ $pctLK }}%)</span>
                            </span>
                        </li>
                        <li>
                            <span>Perempuan</span>
                            <span>
                                <span class="info-breakdown-val">{{ $totalP }}</span>
                                <span class="info-breakdown-pct">({{ $pctP }}%)</span>
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="info-chart-card">
                    <div class="info-chart-head">
                        <h3 class="info-chart-title">Status Perkawinan</h3>
                        <span class="info-chart-tag">Demografi</span>
                    </div>
                    <div class="info-chart-wrap info-chart-wrap--sm">
                        <canvas id="chartStatus"></canvas>
                    </div>
                    <ul class="info-breakdown-list">
                        @foreach ($statusMap as $label => $cnt)
                            @php $pct = $totalPenduduk > 0 ? round(($cnt / $totalPenduduk) * 100, 1) : 0; @endphp
                            <li>
                                <span>{{ $label }}</span>
                                <span>
                                    <span class="info-breakdown-val">{{ $cnt }}</span>
                                    <span class="info-breakdown-pct">({{ $pct }}%)</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                </div>
            </div>
        </div>

        {{-- Baris 2: Tingkat Pendidikan (col-md-6) & Jenis Pekerjaan (col-md-6) --}}
        <div class="row">
            <div class="col-md-6">
                <div class="info-chart-card">
                    <div class="info-chart-head">
                        <h3 class="info-chart-title">Tingkat Pendidikan Penduduk</h3>
                        <span class="info-chart-tag">Distribusi</span>
                    </div>
                    <div class="info-chart-wrap">
                        <canvas id="chartPendidikan"></canvas>
                    </div>
                    <ul class="info-breakdown-list">
                        @foreach ($pendidikanMap as $label => $cnt)
                            @php $pct = $totalPenduduk > 0 ? round(($cnt / $totalPenduduk) * 100, 1) : 0; @endphp
                            <li>
                                <span>{{ $label }}</span>
                                <span>
                                    <span class="info-breakdown-val">{{ $cnt }}</span>
                                    <span class="info-breakdown-pct">({{ $pct }}%)</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-chart-card">
                    <div class="info-chart-head">
                        <h3 class="info-chart-title">Jenis Pekerjaan Penduduk</h3>
                        <span class="info-chart-tag">Mata Pencaharian</span>
                    </div>
                    <div class="info-chart-wrap">
                        <canvas id="chartPekerjaan"></canvas>
                    </div>
                    <ul class="info-breakdown-list">
                        @foreach ($pekerjaanMap as $label => $cnt)
                            @php $pct = $totalPenduduk > 0 ? round(($cnt / $totalPenduduk) * 100, 1) : 0; @endphp
                            <li>
                                <span>{{ $label }}</span>
                                <span>
                                    <span class="info-breakdown-val">{{ $cnt }}</span>
                                    <span class="info-breakdown-pct">({{ $pct }}%)</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('script')
<script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var totalWarga = {{ $totalPenduduk }};
    var rtLabels = @json(array_column($rtStats, 'label'));
    var rtLK     = @json(array_column($rtStats, 'lk'));
    var rtP      = @json(array_column($rtStats, 'p'));

    var pendLabels = @json(array_keys($pendidikanMap));
    var pendVals   = @json(array_values($pendidikanMap));

    var pekLabels  = @json(array_keys($pekerjaanMap));
    var pekVals    = @json(array_values($pekerjaanMap));

    var stLabels   = @json(array_keys($statusMap));
    var stVals     = @json(array_values($statusMap));

    var palette = ['#1b365d', '#d97706', '#0369a1', '#15803d', '#334155', '#be123c', '#0f766e', '#64748b', '#b45309'];

    function pctTooltip(tooltipItem, data) {
        var ds = data.datasets[tooltipItem.datasetIndex];
        var val = ds.data[tooltipItem.index] || 0;
        var pct = totalWarga > 0 ? ((val / totalWarga) * 100).toFixed(1) : '0.0';
        var lbl = ds.label || data.labels[tooltipItem.index] || '';
        return lbl + ': ' + val + ' jiwa (' + pct + '%)';
    }

    // 1. Grouped Bar Chart: Persebaran RT 01 - RT 07
    new Chart(document.getElementById('chartRT').getContext('2d'), {
        type: 'bar',
        data: {
            labels: rtLabels,
            datasets: [
                { label: 'Laki-Laki', data: rtLK, backgroundColor: '#1b365d', borderRadius: 4 },
                { label: 'Perempuan', data: rtP,  backgroundColor: '#d97706', borderRadius: 4 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { position: 'top' },
            tooltips: { callbacks: { label: pctTooltip } },
            scales: {
                yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#f1f5f9' } }],
                xAxes: [{ gridLines: { display: false } }]
            }
        }
    });

    // 2. Doughnut Chart: Jenis Kelamin
    new Chart(document.getElementById('chartGender').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Laki-Laki', 'Perempuan'],
            datasets: [{
                data: [{{ $totalLK }}, {{ $totalP }}],
                backgroundColor: ['#0369a1', '#be123c'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutoutPercentage: 58,
            legend: { position: 'bottom' },
            tooltips: { callbacks: { label: pctTooltip } }
        }
    });

    // 3. Doughnut Chart: Status Perkawinan
    new Chart(document.getElementById('chartStatus').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: stLabels,
            datasets: [{
                data: stVals,
                backgroundColor: ['#1b365d', '#d97706', '#15803d', '#64748b'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutoutPercentage: 58,
            legend: { position: 'bottom' },
            tooltips: { callbacks: { label: pctTooltip } }
        }
    });

    // 4. Horizontal Bar Chart: Pendidikan
    new Chart(document.getElementById('chartPendidikan').getContext('2d'), {
        type: 'horizontalBar',
        data: {
            labels: pendLabels,
            datasets: [{
                label: 'Jumlah Warga',
                data: pendVals,
                backgroundColor: pendLabels.map(function (_, i) { return palette[i % palette.length]; })
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            tooltips: { callbacks: { label: pctTooltip } },
            scales: {
                xAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#f1f5f9' } }],
                yAxes: [{ gridLines: { display: false } }]
            }
        }
    });

    // 5. Horizontal Bar Chart: Pekerjaan
    new Chart(document.getElementById('chartPekerjaan').getContext('2d'), {
        type: 'horizontalBar',
        data: {
            labels: pekLabels,
            datasets: [{
                label: 'Jumlah Warga',
                data: pekVals,
                backgroundColor: pekLabels.map(function (_, i) { return palette[(i + 1) % palette.length]; })
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            tooltips: { callbacks: { label: pctTooltip } },
            scales: {
                xAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: '#f1f5f9' } }],
                yAxes: [{ gridLines: { display: false } }]
            }
        }
    });
});
</script>
@endpush
