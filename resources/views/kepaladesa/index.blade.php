@extends('adminlte.master')

@section('title')
    TTD & Stempel Kepala Desa
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title mb-0"><i class="fas fa-stamp me-2" style="color: #b45309;"></i>Tanda Tangan &amp; Stempel Kepala Desa</h3>
            <small class="text-muted d-block mt-1">
                Tanda tangan dan stempel aktif yang otomatis dibubuhkan pada PDF surat warga setelah status surat disetujui (Approve).
            </small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('kepaladesacreate') }}">
            <i class="fas fa-plus-circle me-1"></i> Tambah Data
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover align-middle mb-0" style="min-width: 820px;">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">No</th>
                        <th>Nama Penandatangan</th>
                        <th>Pratinjau TTD</th>
                        <th>Pratinjau Stempel Desa</th>
                        <th>Simulasi Gabungan pada Surat</th>
                        <th class="text-center" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kepaladesa as $no => $kepaladesas)
                        @php
                            $hasCustomStempel = !empty($kepaladesas->stempel) && file_exists(public_path('storage/' . $kepaladesas->stempel));
                            $stempelSrc = $hasCustomStempel ? asset('storage/' . $kepaladesas->stempel) : $defaultStempelUrl;
                            $ttdSrc = !empty($kepaladesas->ttd) ? asset('storage/' . $kepaladesas->ttd) : null;
                        @endphp
                        <tr>
                            <td class="text-center fw-semibold">{{ $no + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $kepaladesas->nama_ttd }}</td>
                            <td>
                                @if($ttdSrc)
                                    <img src="{{ $ttdSrc }}" alt="TTD {{ $kepaladesas->nama_ttd }}"
                                         style="height: 54px; max-width: 170px; object-fit: contain; background: #ffffff; border: 1px solid #dee2e6; border-radius: 6px; padding: 4px 10px;">
                                @else
                                    <span class="text-muted small">Belum diunggah</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $stempelSrc }}" alt="Stempel Desa Mancagar"
                                         style="width: 58px; height: 58px; object-fit: contain; background: #ffffff; border: 1px solid #dee2e6; border-radius: 6px; padding: 3px;">
                                    <span class="badge {{ $hasCustomStempel ? 'text-bg-primary' : 'text-bg-secondary' }}">
                                        {{ $hasCustomStempel ? 'Stempel Unggahan' : 'Default Resmi' }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div style="position: relative; width: 170px; height: 84px; background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <img src="{{ $stempelSrc }}" alt="Simulasi Stempel"
                                         style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); width: 78px; height: 78px; object-fit: contain; opacity: 0.80;">
                                    @if($ttdSrc)
                                        <img src="{{ $ttdSrc }}" alt="Simulasi TTD"
                                             style="position: relative; z-index: 2; height: 54px; max-width: 136px; object-fit: contain;">
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="sidesa-action-group justify-content-center">
                                    <a href="{{ route('kepaladesaedit', $kepaladesas->id) }}" class="btn btn-info" title="Edit Data">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('kepaladesadelete', $kepaladesas->id) }}" method="POST" class="d-inline">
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
                            <td colspan="6" class="text-center text-muted py-5">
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
