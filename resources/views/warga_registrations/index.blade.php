@extends('adminlte.master')

@section('title')
    Verifikasi Pendaftaran Warga Baru
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex flex-wrap align-items-center justify-content-between gap-2" role="alert" style="border-radius: 10px;">
        <div>
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        </div>
        <div class="d-flex align-items-center gap-2">
            @if(session('wa_auto_sent'))
                <span class="badge text-bg-success px-2 py-2">
                    <i class="fab fa-whatsapp me-1"></i> Terkirim Otomatis ke WA
                </span>
            @elseif(session('wa_url'))
                <a href="{{ session('wa_url') }}" target="_blank" rel="noopener" class="btn btn-sm btn-success fw-semibold">
                    <i class="fab fa-whatsapp me-1"></i> Kirim Manual ke {{ session('wa_nama') }}
                </a>
            @endif
            <button type="button" class="btn-close position-static" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-info-circle me-1"></i> {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
        <div>
            <h3 class="card-title mb-0">
                <i class="fas fa-user-check me-2" style="color: #b45309;"></i>Verifikasi Pendaftaran Warga Baru
            </h3>
            <small class="text-muted d-block mt-1">
                Periksa pengajuan warga Desa Mancagar yang NIK-nya belum masuk Data Penduduk. Jika disetujui, data otomatis ditambahkan ke tabel <code>penduduk</code>.
            </small>
        </div>
        <div class="btn-group btn-group-sm" role="group" aria-label="Filter status">
            <a href="{{ route('admin.warga-registrations.index') }}" class="btn {{ $statusFilter === '' ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
            <a href="{{ route('admin.warga-registrations.index', ['status' => 'pending']) }}" class="btn {{ $statusFilter === 'pending' ? 'btn-warning text-dark' : 'btn-outline-secondary' }}">
                Menunggu ({{ $pendingCount }})
            </a>
            <a href="{{ route('admin.warga-registrations.index', ['status' => 'approved']) }}" class="btn {{ $statusFilter === 'approved' ? 'btn-success' : 'btn-outline-secondary' }}">Disetujui</a>
            <a href="{{ route('admin.warga-registrations.index', ['status' => 'rejected']) }}" class="btn {{ $statusFilter === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' }}">Ditolak</a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover align-middle mb-0" style="min-width: 960px;">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Identitas Warga</th>
                        <th>Alamat &amp; TTL</th>
                        <th>No. WhatsApp</th>
                        <th class="text-center" style="width: 120px;">Status</th>
                        <th class="text-center" style="width: 240px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $idx => $reg)
                        <tr>
                            <td class="text-center fw-semibold">{{ ($registrations->firstItem() ?? 1) + $idx }}</td>
                            <td class="wrap-cell">
                                <div class="fw-bold text-dark">{{ $reg->nama_lengkap }}</div>
                                <div class="small text-muted">NIK: <strong>{{ $reg->nik }}</strong></div>
                                <div class="small text-muted">No. KK: {{ $reg->no_kk }} ({{ $reg->hubungan }})</div>
                                <div class="small text-muted">{{ $reg->jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki' }} &middot; {{ $reg->status_kawin }} &middot; {{ $reg->pekerjaan ?: '-' }}</div>
                            </td>
                            <td class="wrap-cell small">
                                <div><strong>TTL:</strong> {{ $reg->tempat_lahir }}, {{ $reg->tanggal_lahir ? $reg->tanggal_lahir->locale('id')->isoFormat('D MMM Y') : '-' }}</div>
                                <div><strong>Alamat:</strong> Dusun {{ $reg->dusun }} RT {{ $reg->rt }} / RW {{ $reg->rw }}</div>
                                <div class="text-muted mt-1">Diajukan: {{ $reg->created_at ? $reg->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') : '-' }}</div>
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $reg->no_hp }}</div>
                            </td>
                            <td class="text-center">
                                @if($reg->status === 'pending')
                                    <span class="badge text-bg-warning text-dark px-2 py-1">Menunggu</span>
                                @elseif($reg->status === 'approved')
                                    <span class="badge text-bg-success px-2 py-1">Disetujui</span>
                                @else
                                    <span class="badge text-bg-danger px-2 py-1">Ditolak</span>
                                @endif
                                @if($reg->catatan_admin)
                                    <div class="small text-muted mt-1" title="{{ $reg->catatan_admin }}">
                                        {{ \Illuminate\Support\Str::limit($reg->catatan_admin, 42) }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="sidesa-action-group justify-content-center">
                                    @if($reg->status === 'pending')
                                        <form action="{{ route('admin.warga-registrations.approve', $reg->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    onclick="return confirm('Setujui pendataan {{ addslashes($reg->nama_lengkap) }} dan tambahkan otomatis ke Data Penduduk Desa Mancagar?')"
                                                    class="btn btn-success">
                                                <i class="fas fa-check"></i> Setujui
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-warning text-dark"
                                                data-bs-toggle="modal" data-bs-target="#rejectModal{{ $reg->id }}">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    @endif
                                    <form action="{{ route('admin.warga-registrations.destroy', $reg->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Hapus riwayat pengajuan ini?')"
                                                class="btn btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                @if($reg->status === 'pending')
                                    <div class="modal fade text-start" id="rejectModal{{ $reg->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border-radius: 14px;">
                                                <form action="{{ route('admin.warga-registrations.reject', $reg->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">Tolak Pengajuan: {{ $reg->nama_lengkap }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <label class="form-label fw-semibold">Alasan Penolakan</label>
                                                        <textarea name="catatan_admin" rows="3" class="form-control" required
                                                                  placeholder="Contoh: Alamat KTP bukan wilayah Desa Mancagar / foto KTP kurang jelas."></textarea>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-danger">Tolak Pengajuan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-user-check fa-2x mb-2 d-block opacity-50"></i>
                                Belum ada pengajuan pendataan warga baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($registrations->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $registrations->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
