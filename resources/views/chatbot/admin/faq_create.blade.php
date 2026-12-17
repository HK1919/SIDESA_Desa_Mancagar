@extends('adminlte.master')

@section('title', 'Tambah FAQ Chatbot')

@section('content')
<div class="card sidesa-form-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="card-title"><i class="fas fa-plus-circle mr-2" style="color: #d97706;"></i>Tambah FAQ Chatbot</h3>
            <small class="text-muted d-block mt-1">Tambahkan pertanyaan dan jawaban baru ke basis pengetahuan asisten virtual.</small>
        </div>
        <a href="{{ route('chatbot.faq.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('chatbot.faq.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="category">Kategori</label>
                    <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="umum" {{ old('category') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="layanan" {{ old('category') == 'layanan' ? 'selected' : '' }}>Layanan</option>
                        <option value="produk" {{ old('category') == 'produk' ? 'selected' : '' }}>Produk</option>
                        <option value="berita" {{ old('category') == 'berita' ? 'selected' : '' }}>Berita</option>
                    </select>
                    @error('category')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="col-md-8 form-group">
                    <label for="question">Pertanyaan</label>
                    <input type="text" name="question" id="question" class="form-control @error('question') is-invalid @enderror" value="{{ old('question') }}" placeholder="Contoh: Bagaimana cara mengajukan SKTM?" required>
                    @error('question')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="answer">Jawaban</label>
                <textarea name="answer" id="answer" rows="5" class="form-control @error('answer') is-invalid @enderror" placeholder="Tulis jawaban chatbot secara jelas..." required>{{ old('answer') }}</textarea>
                @error('answer')<span class="invalid-feedback">{{ $message }}</span>@enderror
                <small class="form-text text-muted">Mendukung format <code>**tebal**</code> dan <code>[tautan](url)</code>.</small>
            </div>

            <div class="form-group">
                <label for="keywords">Kata Kunci / Keywords (pisahkan dengan koma)</label>
                <input type="text" name="keywords" id="keywords" class="form-control @error('keywords') is-invalid @enderror" value="{{ old('keywords') }}" placeholder="Contoh: sktm, surat, tidak mampu">
                @error('keywords')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group mb-0">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="is_active" id="is_active" class="custom-control-input" value="1" checked>
                    <label class="custom-control-label" for="is_active">Aktifkan FAQ ini di chatbot</label>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('chatbot.faq.index') }}" class="btn btn-sm btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save mr-1"></i> Simpan FAQ</button>
        </div>
    </form>
</div>
@endsection
