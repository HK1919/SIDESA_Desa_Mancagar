@extends('adminlte.master')

@section('title')
    Berita Desa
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
            <h3 class="card-title"><i class="fas fa-newspaper mr-2" style="color: #d97706;"></i>Data Berita Desa</h3>
            <small class="text-muted d-block mt-1">Kelola publikasi artikel dan berita kegiatan Desa Mancagar.</small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('beritacreate') }}">
            <i class="fas fa-plus-circle mr-1"></i> Tambah Berita
        </a>
    </div>

    <div class="card-header bg-light">
        <form action="{{ route('beritaindex') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-md-8 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input value="{{ Request::get('keyword') }}" name="keyword" class="form-control" type="text" placeholder="Cari berita berdasarkan judul...">
                    </div>
                </div>
                <div class="col-md-4 text-md-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Cari</button>
                    @if(Request::filled('keyword'))
                        <a href="{{ route('beritaindex') }}" class="btn btn-sm btn-outline-secondary ml-1" title="Reset Pencarian">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 900px;">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Gambar</th>
                        <th>Judul Berita</th>
                        <th>Ringkasan Isi</th>
                        <th>Pembuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($berita as $no => $beritas)
                        <tr>
                            <td class="text-center">{{ ($berita->firstItem() ?? 1) + $no }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $beritas->gambar) }}" alt="{{ $beritas->judul }}"
                                     style="width: 84px; height: 56px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
                            </td>
                            <td class="wrap-cell">
                                <div class="font-weight-bold text-dark">{{ $beritas->judul }}</div>
                                <small class="text-muted">{{ $beritas->created_at ? $beritas->created_at->locale('id')->isoFormat('D MMM Y') : '-' }}</small>
                            </td>
                            <td class="wrap-cell">{{ Str::limit(strip_tags($beritas->content), 95) }}</td>
                            <td>
                                <span class="badge bg-light border px-2 py-1 text-dark">
                                    {{ $beritas->user->level ?? 'admin' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('beritaedit', $beritas->slug) }}" class="btn btn-info" title="Edit Berita">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('beritadelete', $beritas->slug) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus berita ini?')" class="btn btn-danger" type="submit" title="Hapus Berita">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="far fa-newspaper fa-2x mb-2 d-block"></i>
                                Belum ada data berita.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($berita->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $berita->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
