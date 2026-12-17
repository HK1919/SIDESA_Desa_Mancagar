@extends('adminlte.master')

@section('title')
    Tambah TTD & Stempel Kepala Desa
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title mb-0"><i class="fas fa-plus-circle me-2" style="color: #b45309;"></i>Tambah Tanda Tangan &amp; Stempel Kepala Desa</h3>
            <small class="text-muted d-block mt-1">Gunakan gambar PNG berlatar transparan agar hasil cetak surat PDF terlihat rapi.</small>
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

        <form action="{{ route('kepaladesastore') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="nama_ttd" class="form-label fw-semibold">Nama Penandatangan (Kepala Desa / Pj.) <span class="text-danger">*</span></label>
                <input type="text" name="nama_ttd" id="nama_ttd" class="form-control @error('nama_ttd') is-invalid @enderror"
                       placeholder="Contoh: Ika Restika, A.Md." value="{{ old('nama_ttd') }}" required>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="ttd" class="form-label fw-semibold">Gambar Tanda Tangan (PNG Transparan) <span class="text-danger">*</span></label>
                    <input type="file" name="ttd" id="ttd" class="form-control @error('ttd') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" required>
                    <small class="text-muted">Format PNG transparan disarankan, maksimal 2 MB.</small>
                </div>

                <div class="col-md-6">
                    <label for="stempel" class="form-label fw-semibold">Gambar Stempel Desa (Opsional)</label>
                    <input type="file" name="stempel" id="stempel" class="form-control @error('stempel') is-invalid @enderror" accept="image/png,image/jpeg,image/webp">
                    <small class="text-muted d-block mt-1">Kosongkan bila ingin langsung menggunakan stempel resmi default Desa Mancagar.</small>
                    <div class="mt-2 d-flex align-items-center gap-2 p-2 rounded border bg-light">
                        <img src="{{ $defaultStempelUrl }}" alt="Stempel Default" style="width: 48px; height: 48px; object-fit: contain;">
                        <span class="small text-muted">Pratinjau stempel resmi default yang aktif otomatis.</span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Simpan Data
                </button>
                <a href="{{ route('kepaladesaindex') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
