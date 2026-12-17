@extends('adminlte.master')

@section('title')
    Edit TTD & Stempel Kepala Desa
@endsection

@section('content')
@php
    $hasCustomStempel = !empty($kepaladesa->stempel) && file_exists(public_path('storage/' . $kepaladesa->stempel));
    $stempelSrc = $hasCustomStempel ? asset('storage/' . $kepaladesa->stempel) : $defaultStempelUrl;
@endphp

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title mb-0"><i class="fas fa-edit me-2" style="color: #b45309;"></i>Edit Tanda Tangan &amp; Stempel Kepala Desa</h3>
            <small class="text-muted d-block mt-1">Perubahan akan langsung diterapkan pada cetakan PDF surat yang disetujui.</small>
        </div>
        <a href="{{ route('kepaladesaindex') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger" style="border-radius: 10px;">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kepaladesaupdate', $kepaladesa->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_ttd" class="form-label fw-semibold">Nama Penandatangan (Kepala Desa / Pj.) <span class="text-danger">*</span></label>
                <input type="text" name="nama_ttd" id="nama_ttd" class="form-control @error('nama_ttd') is-invalid @enderror"
                       value="{{ old('nama_ttd', $kepaladesa->nama_ttd) }}" required>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <label for="ttd" class="form-label fw-semibold">Tanda Tangan Kepala Desa</label>
                    <div class="p-3 border rounded bg-light mb-2 text-center">
                        @if($kepaladesa->ttd)
                            <img src="{{ asset('storage/' . $kepaladesa->ttd) }}" alt="TTD {{ $kepaladesa->nama_ttd }}"
                                 style="height: 76px; max-width: 240px; object-fit: contain; background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 6px 12px;">
                        @else
                            <div class="text-muted small py-3">Belum ada gambar tanda tangan</div>
                        @endif
                    </div>
                    <input type="file" name="ttd" id="ttd" class="form-control" accept="image/png,image/jpeg,image/webp">
                    <small class="text-muted">Unggah file baru jika ingin mengganti tanda tangan (disarankan PNG transparan).</small>
                </div>

                <div class="col-md-6">
                    <label for="stempel" class="form-label fw-semibold">Stempel Resmi Desa</label>
                    <div class="p-3 border rounded bg-light mb-2 text-center">
                        <img src="{{ $stempelSrc }}" alt="Stempel Desa Mancagar"
                             style="width: 82px; height: 82px; object-fit: contain; background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 4px;">
                        <div class="small mt-2">
                            @if($hasCustomStempel)
                                <span class="badge text-bg-primary">Menggunakan Stempel Unggahan Admin</span>
                            @else
                                <span class="badge text-bg-secondary">Menggunakan Stempel Resmi Default SIDESA</span>
                            @endif
                        </div>
                    </div>
                    <input type="file" name="stempel" id="stempel" class="form-control" accept="image/png,image/jpeg,image/webp">
                    <small class="text-muted d-block mt-1">Unggah PNG transparan stempel desa asli bila ingin mengganti stempel default.</small>

                    @if($hasCustomStempel)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" value="1" id="hapus_stempel" name="hapus_stempel">
                            <label class="form-check-label small text-danger" for="hapus_stempel">
                                Hapus stempel unggahan dan kembalikan ke stempel resmi default
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('kepaladesaindex') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
