@extends('adminlte.master')

@section('title')
    Potensi Desa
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
            <h3 class="card-title"><i class="fas fa-seedling mr-2" style="color: #d97706;"></i>Data Potensi Desa</h3>
            <small class="text-muted d-block mt-1">Kelola informasi potensi unggulan pertanian, ekonomi, dan lingkungan Desa Mancagar.</small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('potensi_desacreate') }}">
            <i class="fas fa-plus-circle mr-1"></i> Tambah Potensi
        </a>
    </div>

    <div class="card-header bg-light">
        <form action="{{ route('potensi_desaindex') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-md-8 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input value="{{ Request::get('keyword') }}" name="keyword" class="form-control" type="text" placeholder="Cari potensi desa berdasarkan judul...">
                    </div>
                </div>
                <div class="col-md-4 text-md-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Cari</button>
                    @if(Request::filled('keyword'))
                        <a href="{{ route('potensi_desaindex') }}" class="btn btn-sm btn-outline-secondary ml-1" title="Reset Pencarian">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 860px;">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 115px;">Foto</th>
                        <th>Judul Potensi</th>
                        <th>Ringkasan Deskripsi</th>
                        <th class="text-center" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($potensi_desa as $no => $potensi_desas)
                        <tr>
                            <td class="text-center">{{ ($potensi_desa->firstItem() ?? 1) + $no }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $potensi_desas->gambar) }}" alt="{{ $potensi_desas->judul }}"
                                     style="width: 88px; height: 58px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
                            </td>
                            <td class="wrap-cell font-weight-bold text-dark">{{ $potensi_desas->judul }}</td>
                            <td class="wrap-cell">{{ Str::limit(strip_tags($potensi_desas->content), 110) }}</td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('potensi_desaedit', $potensi_desas->slug) }}" class="btn btn-info" title="Edit Potensi">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('potensi_desadelete', $potensi_desas->slug) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus potensi desa ini?')" class="btn btn-danger" type="submit" title="Hapus Potensi">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="fas fa-seedling fa-2x mb-2 d-block"></i>
                                Belum ada data potensi desa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($potensi_desa->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $potensi_desa->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
