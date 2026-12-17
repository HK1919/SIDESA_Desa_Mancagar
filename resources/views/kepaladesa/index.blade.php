@extends('adminlte.master')

@section('title')
    Data Tanda Tangan Kepala Desa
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
            <h3 class="card-title"><i class="fas fa-pen-nib mr-2" style="color: #d97706;"></i>Data Tanda Tangan Kepala Desa</h3>
            <small class="text-muted d-block mt-1">Nama dan gambar tanda tangan aktif yang otomatis dicetak pada surat resmi desa.</small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('kepaladesacreate') }}">
            <i class="fas fa-plus-circle mr-1"></i> Tambah Data
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 680px;">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">No</th>
                        <th>Nama Penandatangan (Kepala Desa / Pj.)</th>
                        <th>Pratinjau Tanda Tangan</th>
                        <th class="text-center" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kepaladesa as $no => $kepaladesas)
                        <tr>
                            <td class="text-center">{{ $no + 1 }}</td>
                            <td class="font-weight-bold text-dark">{{ $kepaladesas->nama_ttd }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $kepaladesas->ttd) }}" alt="TTD {{ $kepaladesas->nama_ttd }}"
                                     style="height: 54px; max-width: 180px; object-fit: contain; background: #ffffff; border: 1px solid #dee2e6; border-radius: 6px; padding: 4px 10px;">
                            </td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('kepaladesaedit', $kepaladesas->id) }}" class="btn btn-info" title="Edit Data">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('kepaladesadelete', $kepaladesas->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus data tanda tangan ini?')" class="btn btn-danger" type="submit" title="Hapus Data">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                Belum ada data tanda tangan Kepala Desa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
