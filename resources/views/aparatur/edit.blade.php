@extends('adminlte.master')

@section('title')
    Edit Aparatur Desa
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Edit Data Aparatur Desa</h3>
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

        <form action="{{ route('aparaturupdate', $aparatur_desas->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="jabatan">Nama Jabatan <span class="text-danger">*</span></label>
                        <input type="text" name="jabatan" id="jabatan" class="form-control"
                               value="{{ old('jabatan', $aparatur_desas->jabatan) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Nama Pejabat <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control"
                               value="{{ old('nama', $aparatur_desas->nama) }}" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="posisi">Kelompok Posisi pada Bagan <span class="text-danger">*</span></label>
                        <select name="posisi" id="posisi" class="form-control" required>
                            @foreach ($posisiOptions as $key => $label)
                                <option value="{{ $key }}" {{ old('posisi', $aparatur_desas->posisi) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">
                            Ubah kelompok posisi untuk memindahkan letak jabatan pada bagan struktur organisasi.
                        </small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="urutan">Urutan Tampil <span class="text-danger">*</span></label>
                        <input type="number" name="urutan" id="urutan" class="form-control"
                               value="{{ old('urutan', $aparatur_desas->urutan) }}" min="1" max="99" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="d-block">Status Tampil</label>
                        <div class="custom-control custom-switch mt-2">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $aparatur_desas->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Tampilkan di Bagan</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="foto">Foto Profil (Opsional)</label>
                @if ($aparatur_desas->foto)
                    <div class="mb-2 d-flex align-items-center">
                        <img src="{{ asset('storage/' . $aparatur_desas->foto) }}" alt="{{ $aparatur_desas->nama }}"
                             style="width: 68px; height: 68px; object-fit: cover; border-radius: 50%; border: 2px solid #dee2e6;" class="mr-3">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="hapus_foto" name="hapus_foto" value="1">
                            <label class="custom-control-label text-danger" for="hapus_foto">Hapus foto saat ini (kembali ke avatar inisial)</label>
                        </div>
                    </div>
                @endif
                <input type="file" name="foto" id="foto" class="form-control-file" accept="image/jpeg,image/png,image/webp">
                <small class="form-text text-muted">Unggah foto baru jika ingin mengganti (JPG, PNG, WEBP, maks. 2 MB).</small>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('aparaturindex') }}" class="btn btn-light border ml-1">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
