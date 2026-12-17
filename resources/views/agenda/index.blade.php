@extends('adminlte.master')

@section('title')
    Agenda Desa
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
            <h3 class="card-title"><i class="fas fa-calendar-alt mr-2" style="color: #d97706;"></i>Data Agenda Desa</h3>
            <small class="text-muted d-block mt-1">Kelola jadwal kegiatan resmi Pemerintah Desa Mancagar.</small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('agendacreate') }}">
            <i class="fas fa-calendar-plus mr-1"></i> Tambah Agenda
        </a>
    </div>

    <div class="card-header bg-light">
        <form action="{{ route('agendaindex') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-md-8 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input value="{{ Request::get('keyword') }}" name="keyword" class="form-control" type="text" placeholder="Cari agenda berdasarkan judul...">
                    </div>
                </div>
                <div class="col-md-4 text-md-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Cari</button>
                    @if(Request::filled('keyword'))
                        <a href="{{ route('agendaindex') }}" class="btn btn-sm btn-outline-secondary ml-1" title="Reset Pencarian">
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
                    @forelse ($agenda as $no => $agendas)
                        <tr>
                            <td class="text-center">{{ ($agenda->firstItem() ?? 1) + $no }}</td>
                            <td class="wrap-cell font-weight-bold text-dark">{{ $agendas->judul }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $agendas->tanggal ? \Carbon\Carbon::parse($agendas->tanggal)->locale('id')->isoFormat('D MMM Y') : '-' }}</div>
                                <small class="text-muted"><i class="far fa-clock mr-1"></i>{{ $agendas->jam ?: '-' }}</small>
                            </td>
                            <td class="wrap-cell">{{ $agendas->acara ?: '-' }}</td>
                            <td class="wrap-cell">{{ $agendas->tempat ?: '-' }}</td>
                            <td class="wrap-cell">{{ Str::limit(strip_tags($agendas->content), 85) }}</td>
                            <td><span class="badge bg-light border px-2 py-1 text-dark">{{ $agendas->user->level ?? 'admin' }}</span></td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('agendaedit', $agendas->id) }}" class="btn btn-info" title="Edit Agenda">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('agendadelete', $agendas->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus agenda ini?')" class="btn btn-danger" type="submit" title="Hapus Agenda">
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
                                Belum ada agenda desa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($agenda->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $agenda->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
