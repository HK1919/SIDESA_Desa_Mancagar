@extends('adminlte.master')

@section('title')
    Tambah Modul E-Learning
@endsection

@push('styles')
<style>
    .el-editor-wrap {
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
    }
    .el-editor-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 10px 12px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .el-editor-toolbar button {
        min-height: 36px;
        min-width: 36px;
        padding: 4px 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
    .el-editor-toolbar button:hover {
        background: #eff6ff;
        border-color: #1b365d;
        color: #1b365d;
    }
    .el-editor-surface {
        min-height: 300px;
        max-height: 540px;
        overflow-y: auto;
        padding: 16px 18px;
        font-size: 15px;
        line-height: 1.75;
        color: #1e293b;
        outline: none;
    }
    .el-editor-surface h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1b365d;
        margin-top: 14px;
        margin-bottom: 8px;
    }
    .el-editor-surface blockquote {
        border-left: 3px solid #b45309;
        padding-left: 12px;
        color: #475569;
        margin: 10px 0;
    }
    .el-auto-quiz-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 16px 18px;
    }
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title mb-0">
                <i class="fas fa-plus-circle me-2" style="color: #b45309;"></i>Tambah Modul E-Learning Baru
            </h3>
            <small class="text-muted d-block mt-1">
                Tulis materi pembelajaran lengkap. Sistem dapat langsung membuat 10 soal kuis otomatis dari isi materi ini.
            </small>
        </div>
        <a href="{{ route('admin.elearning.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger" role="alert" style="border-radius: 10px;">
                <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Mohon periksa isian berikut:</div>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="elearningForm" action="{{ route('admin.elearning.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">Judul Modul <span class="text-danger">*</span></label>
                        <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul') }}" placeholder="Contoh: Pengolahan Kompos Organik Skala Rumah Tangga" required>
                    </div>

                    <div class="mb-3">
                        <label for="ringkasan" class="form-label fw-semibold">Ringkasan Singkat <span class="text-danger">*</span></label>
                        <textarea id="ringkasan" name="ringkasan" rows="3"
                                  class="form-control @error('ringkasan') is-invalid @enderror"
                                  placeholder="Jelaskan secara singkat manfaat dan poin utama yang akan dipelajari peserta (maks. 600 karakter)..." required>{{ old('ringkasan') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="kontenTextarea" class="form-label fw-semibold">Isi Materi Lengkap <span class="text-danger">*</span></label>
                        <div class="el-editor-wrap">
                            <div class="el-editor-toolbar" role="toolbar" aria-label="Format Materi">
                                <button type="button" data-cmd="formatBlock" data-val="H3" title="Subjudul">Subjudul</button>
                                <button type="button" data-cmd="formatBlock" data-val="P" title="Paragraf">Paragraf</button>
                                <button type="button" data-cmd="bold" title="Tebal"><i class="fas fa-bold"></i></button>
                                <button type="button" data-cmd="italic" title="Miring"><i class="fas fa-italic"></i></button>
                                <button type="button" data-cmd="insertUnorderedList" title="Daftar Poin"><i class="fas fa-list-ul"></i></button>
                                <button type="button" data-cmd="insertOrderedList" title="Daftar Nomor"><i class="fas fa-list-ol"></i></button>
                                <button type="button" data-cmd="formatBlock" data-val="BLOCKQUOTE" title="Kutipan"><i class="fas fa-quote-right"></i></button>
                                <button type="button" id="toggleSourceBtn" class="ms-auto" title="Mode HTML Mentah">
                                    <i class="fas fa-code me-1"></i> HTML
                                </button>
                            </div>
                            <div id="kontenEditor" class="el-editor-surface" contenteditable="true" aria-label="Editor Isi Materi">{!! old('konten', '<h3>1. Pengantar Materi</h3><p>Tuliskan penjelasan pembuka tentang topik ini secara jelas dan mudah dipahami masyarakat.</p><h3>2. Langkah Praktis</h3><ul><li>Langkah pertama yang dapat langsung diterapkan warga.</li><li>Langkah kedua beserta contoh nyata di lingkungan desa.</li></ul>') !!}</div>
                            <textarea id="kontenTextarea" name="konten" class="form-control border-0 rounded-0 d-none" rows="12" required>{{ old('konten', '<h3>1. Pengantar Materi</h3><p>Tuliskan penjelasan pembuka tentang topik ini secara jelas dan mudah dipahami masyarakat.</p><h3>2. Langkah Praktis</h3><ul><li>Langkah pertama yang dapat langsung diterapkan warga.</li><li>Langkah kedua beserta contoh nyata di lingkungan desa.</li></ul>') }}</textarea>
                        </div>
                        <small class="text-muted d-block mt-1">
                            Tip: Gunakan subjudul dan poin daftar yang jelas agar generator kuis otomatis dapat menyusun 10 soal yang semakin akurat.
                        </small>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border shadow-none mb-3" style="border-radius: 12px;">
                        <div class="card-body">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-sliders-h me-1" style="color: #b45309;"></i> Pengaturan Modul</h6>

                            <div class="mb-3">
                                <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select id="kategori" name="kategori" class="form-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ old('kategori') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Status Publikasi <span class="text-danger">*</span></label>
                                <select id="status" name="status" class="form-select" required>
                                    <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Terbit (Tampil di Publik)</option>
                                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draf (Disembunyikan)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="urutan" class="form-label fw-semibold">Urutan Tampil</label>
                                <input type="number" id="urutan" name="urutan" min="0" max="999" class="form-control"
                                       value="{{ old('urutan') }}" placeholder="Otomatis di urutan terakhir">
                                <small class="text-muted">Angka lebih kecil tampil lebih awal.</small>
                            </div>

                            <div class="mb-3">
                                <label for="gambar" class="form-label fw-semibold">Gambar Cover (Opsional)</label>
                                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp">
                                <small class="text-muted">JPG, PNG, atau WEBP maksimal 4 MB.</small>
                            </div>

                            <div class="mb-0">
                                <label for="file_pdf" class="form-label fw-semibold">Lampiran Modul PDF (Opsional)</label>
                                <input type="file" id="file_pdf" name="file_pdf" class="form-control" accept=".pdf,application/pdf">
                                <small class="text-muted">File PDF maksimal 10 MB agar warga bisa mengunduh materi.</small>
                            </div>
                        </div>
                    </div>

                    <div class="el-auto-quiz-box mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="auto_generate_quiz" name="auto_generate_quiz"
                                   {{ old('auto_generate_quiz', '1') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark" for="auto_generate_quiz">
                                Buat 10 soal kuis otomatis saat menyimpan
                            </label>
                        </div>
                        <p class="small text-muted mb-2 mt-2">
                            Setelah disimpan, Anda akan langsung diarahkan ke halaman kelola kuis untuk meninjau atau menyunting 10 soal yang dibuat.
                        </p>
                        <div class="small">
                            Mode aktif:
                            @if($hasGeminiKey)
                                <span class="badge text-bg-primary">Gemini AI + Cadangan Lokal</span>
                            @else
                                <span class="badge text-bg-secondary">Generator Lokal Otomatis (Offline)</span>
                            @endif
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-2 fw-semibold">
                            <i class="fas fa-save me-1"></i> Simpan Modul &amp; Lanjut ke Kuis
                        </button>
                        <a href="{{ route('admin.elearning.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var editor = document.getElementById('kontenEditor');
    var textarea = document.getElementById('kontenTextarea');
    var form = document.getElementById('elearningForm');
    var toggleBtn = document.getElementById('toggleSourceBtn');
    var sourceMode = false;

    function syncToTextarea() {
        if (!sourceMode) {
            textarea.value = editor.innerHTML.trim();
        }
    }

    document.querySelectorAll('.el-editor-toolbar button[data-cmd]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (sourceMode) return;
            var cmd = btn.getAttribute('data-cmd');
            var val = btn.getAttribute('data-val') || null;
            editor.focus();
            document.execCommand(cmd, false, val);
            syncToTextarea();
        });
    });

    editor.addEventListener('input', syncToTextarea);

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (!sourceMode) {
                textarea.value = editor.innerHTML.trim();
                editor.classList.add('d-none');
                textarea.classList.remove('d-none');
                toggleBtn.classList.add('btn-primary');
                sourceMode = true;
            } else {
                editor.innerHTML = textarea.value;
                textarea.classList.add('d-none');
                editor.classList.remove('d-none');
                toggleBtn.classList.remove('btn-primary');
                sourceMode = false;
            }
        });
    }

    if (form) {
        form.addEventListener('submit', function () {
            syncToTextarea();
        });
    }
});
</script>
@endpush
