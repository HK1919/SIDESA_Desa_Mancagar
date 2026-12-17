@extends('adminlte.master')

@section('title')
    Agenda Karang Taruna
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title"><i class="fas fa-calendar-check mr-2" style="color: #d97706;"></i>Data Agenda Karang Taruna</h3>
            <small class="text-muted d-block mt-1">Kelola jadwal kegiatan kepemudaan dan Karang Taruna Desa Mancagar.</small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('agenda_karangtarunacreate') }}">
            <i class="fas fa-calendar-plus mr-1"></i> Tambah Agenda KT
        </a>
    </div>

    <div class="card-header bg-light">
        <form action="{{ route('agenda_karangtarunaindex') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-md-8 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input value="{{ Request::get('keyword') }}" name="keyword" class="form-control" type="text" placeholder="Cari agenda Karang Taruna berdasarkan judul...">
                    </div>
                </div>
                <div class="col-md-4 text-md-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Cari</button>
                    @if(Request::filled('keyword'))
                        <a href="{{ route('agenda_karangtarunaindex') }}" class="btn btn-sm btn-outline-secondary ml-1" title="Reset Pencarian">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 1020px;">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Judul Kegiatan</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Acara</th>
                        <th>Tempat</th>
                        <th>Keterangan</th>
                        <th>Pembuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($agenda_karangtaruna as $no => $agenda_karangtarunas)
                        <tr>
                            <td class="text-center">{{ ($agenda_karangtaruna->firstItem() ?? 1) + $no }}</td>
                            <td class="wrap-cell font-weight-bold text-dark">{{ $agenda_karangtarunas->judul }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $agenda_karangtarunas->tanggal ? \Carbon\Carbon::parse($agenda_karangtarunas->tanggal)->locale('id')->isoFormat('D MMM Y') : '-' }}</div>
                                <small class="text-muted"><i class="far fa-clock mr-1"></i>{{ $agenda_karangtarunas->jam ?: '-' }}</small>
                            </td>
                            <td class="wrap-cell">{{ $agenda_karangtarunas->acara ?: '-' }}</td>
                            <td class="wrap-cell">{{ $agenda_karangtarunas->tempat ?: '-' }}</td>
                            <td class="wrap-cell">{{ Str::limit(strip_tags($agenda_karangtarunas->content), 85) }}</td>
                            <td><span class="badge bg-light border px-2 py-1 text-dark">{{ $agenda_karangtarunas->user->level ?? 'karangtaruna' }}</span></td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('agenda_karangtarunaedit', $agenda_karangtarunas->id) }}" class="btn btn-info" title="Edit Agenda">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('agenda_karangtarunadelete', $agenda_karangtarunas->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus agenda Karang Taruna ini?')" class="btn btn-danger" type="submit" title="Hapus Agenda">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="far fa-calendar-times fa-2x mb-2 d-block"></i>
                                Belum ada agenda Karang Taruna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($agenda_karangtaruna->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $agenda_karangtaruna->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
