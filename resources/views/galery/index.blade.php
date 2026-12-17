@extends('adminlte.master')

@section('title')
    Galeri Foto Desa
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
            <h3 class="card-title"><i class="fas fa-images mr-2" style="color: #d97706;"></i>Data Galeri Foto</h3>
            <small class="text-muted d-block mt-1">Kelola dokumentasi foto kegiatan dan lingkungan Desa Mancagar.</small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('galerycreate') }}">
            <i class="fas fa-plus-circle mr-1"></i> Tambah Foto
        </a>
    </div>

    <div class="card-header bg-light">
        <form action="{{ route('galeryindex') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-md-8 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input value="{{ Request::get('keyword') }}" name="keyword" class="form-control" type="text" placeholder="Cari foto berdasarkan keterangan / nama...">
                    </div>
                </div>
                <div class="col-md-4 text-md-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Cari</button>
                    @if(Request::filled('keyword'))
                        <a href="{{ route('galeryindex') }}" class="btn btn-sm btn-outline-secondary ml-1" title="Reset Pencarian">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 700px;">
                <thead>
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th style="width: 130px;">Pratinjau Foto</th>
                        <th>Keterangan / Judul Foto</th>
                        <th class="text-center" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galery as $no => $galerys)
                        <tr>
                            <td class="text-center">{{ $no + 1 }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $galerys->gambar) }}" alt="{{ $galerys->nama }}"
                                     style="width: 96px; height: 64px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
                            </td>
                            <td class="wrap-cell font-weight-bold text-dark">{{ $galerys->nama }}</td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('galeryedit', $galerys->id_galery) }}" class="btn btn-info" title="Edit Galeri">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('galerydelete', $galerys->id_galery) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus foto ini?')" class="btn btn-danger" type="submit" title="Hapus Galeri">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="far fa-images fa-2x mb-2 d-block"></i>
                                Belum ada foto di galeri.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
