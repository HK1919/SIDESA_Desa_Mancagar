@extends('adminlte.master')

@section('title', 'Analitik Chatbot')

@section('content')
<div class="sidesa-welcome-banner" style="padding: 18px 24px;">
    <div class="row align-items-center">
        <div class="col-md-8 mb-2 mb-md-0">
            <h2 style="font-size: 20px;"><i class="fas fa-chart-line mr-2" style="color: #fbbf24;"></i>Analitik Chatbot Layanan 24 Jam</h2>
            <p>Pantau volume percakapan warga dan topik pertanyaan yang paling sering diajukan.</p>
        </div>
        <div class="col-md-4 text-md-right">
            <a href="{{ route('chatbot.faq.index') }}" class="sidesa-quick-btn">
                <i class="fas fa-robot"></i> Kelola FAQ
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="sidesa-kpi-card">
            <div class="sidesa-kpi-icon kpi-navy"><i class="fas fa-comments"></i></div>
            <div>
                <span class="sidesa-kpi-label">Total Percakapan</span>
                <span class="sidesa-kpi-value">{{ number_format($totalConversations) }}</span>
                <span class="sidesa-kpi-sub">Seluruh sesi tercatat</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="sidesa-kpi-card">
            <div class="sidesa-kpi-icon kpi-amber"><i class="fas fa-comment-dots"></i></div>
            <div>
                <span class="sidesa-kpi-label">Percakapan Hari Ini</span>
                <span class="sidesa-kpi-value">{{ number_format($todayConversations) }}</span>
                <span class="sidesa-kpi-sub">Aktivitas hari berjalan</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="sidesa-kpi-card">
            <div class="sidesa-kpi-icon kpi-emerald"><i class="fas fa-bullseye"></i></div>
            <div>
                <span class="sidesa-kpi-label">Topik / Intent Terdeteksi</span>
                <span class="sidesa-kpi-value">{{ $popularIntents->count() }}</span>
                <span class="sidesa-kpi-sub">Kategori intent populer</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-fire mr-2" style="color: #d97706;"></i>Intent Populer</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Intent / Topik</th>
                                <th class="text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($popularIntents as $intent)
                                <tr>
                                    <td class="font-weight-bold text-dark">{{ ucfirst(str_replace('_', ' ', $intent->intent_detected)) }}</td>
                                    <td class="text-end"><span class="badge text-bg-primary px-2 py-1">{{ $intent->count }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">Belum ada data intent.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-history mr-2" style="color: #d97706;"></i>Percakapan Terbaru</h3>
            </div>
            <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Intent</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentConversations as $conv)
                                <tr>
                                    <td><small class="text-muted">{{ $conv->created_at ? $conv->created_at->locale('id')->isoFormat('D MMM, HH:mm') : '-' }}</small></td>
                                    <td class="font-weight-bold text-dark">{{ $conv->user ? $conv->user->name : 'Tamu (Guest)' }}</td>
                                    <td><span class="status-pill status-pending">{{ $conv->intent_detected ?: 'umum' }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada percakapan tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
