@extends('adminlte.master')

@section('title')
    Tambah Aparatur Desa
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Tambah Data Aparatur Desa</h3>
        <a href="{{ route('aparaturindex') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('aparaturstore') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="jabatan">Nama Jabatan <span class="text-danger">*</span></label>
                        <input type="text" name="jabatan" id="jabatan" class="form-control"
                               value="{{ old('jabatan') }}" placeholder="Contoh: Kasi Pelayanan / Kepala Dusun Pahing" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Nama Pejabat <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control"
                               value="{{ old('nama') }}" placeholder="Contoh: Maryono" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="posisi">Kelompok Posisi pada Bagan <span class="text-danger">*</span></label>
                        <select name="posisi" id="posisi" class="form-control" required>
                            <option value="">-- Pilih Kelompok Posisi --</option>
                            @foreach ($posisiOptions as $key => $label)
                                <option value="{{ $key }}" {{ old('posisi') === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">
                            Menentukan letak kotak jabatan secara otomatis pada bagan struktur organisasi desa.
                        </small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="urutan">Urutan Tampil <span class="text-danger">*</span></label>
                        <input type="number" name="urutan" id="urutan" class="form-control"
                               value="{{ old('urutan', 1) }}" min="1" max="99" required>
                        <small class="form-text text-muted">Urutan kiri-ke-kanan di kelompok yang sama.</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="d-block">Status Tampil</label>
                        <div class="custom-control custom-switch mt-2">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Tampilkan di Bagan</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="foto">Foto Profil (Opsional)</label>
                <input type="file" name="foto" id="foto" class="form-control-file" accept="image/jpeg,image/png,image/webp">
                <small class="form-text text-muted">
                    Format JPG, PNG, atau WEBP (maks. 2 MB). Jika dikosongkan, bagan otomatis menampilkan avatar inisial.
                </small>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Data
                </button>
                <a href="{{ route('aparaturindex') }}" class="btn btn-light border ml-1">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
