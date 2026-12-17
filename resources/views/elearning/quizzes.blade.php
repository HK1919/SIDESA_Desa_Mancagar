@extends('adminlte.master')

@section('title')
    Kelola Kuis - {{ $module->judul }}
@endsection

@push('styles')
<style>
    .quiz-item-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        padding: 18px 20px;
        margin-bottom: 14px;
    }
    .quiz-opt-pill {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13.5px;
        background: #f8fafc;
        color: #334155;
    }
    .quiz-opt-pill.is-correct {
        background: #ecfdf5;
        border-color: #10b981;
        color: #065f46;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger" role="alert" style="border-radius: 10px;">
        <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Gagal menyimpan soal kuis:</div>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card mb-3">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
        <div>
            <h3 class="card-title mb-0">
                <i class="fas fa-tasks me-2" style="color: #b45309;"></i>Bank Soal Kuis: {{ $module->judul }}
            </h3>
            <small class="text-muted d-block mt-1">
                Total saat ini: <strong>{{ $module->quizzes->count() }} soal</strong>. Mode generator:
                @if($hasGeminiKey)
                    <span class="badge text-bg-primary">Gemini AI + Cadangan Lokal</span>
                @else
                    <span class="badge text-bg-secondary">Generator Lokal Otomatis</span>
                @endif
            </small>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <a href="{{ route('admin.elearning.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Daftar Modul
            </a>
            <a href="{{ route('admin.elearning.edit', $module) }}" class="btn btn-sm btn-outline-info">
                <i class="fas fa-edit me-1"></i> Edit Materi
            </a>
            @if($module->status === 'published')
                <a href="{{ route('elearning.show', $module->slug) }}#kuis-interaktif" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-play-circle me-1"></i> Coba Kuis
                </a>
            @endif
        </div>
    </div>

    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center p-3 rounded mb-3"
             style="background: #f8fafc; border: 1px solid #e2e8f0; gap: 12px;">
            <div>
                <div class="fw-bold text-dark">Generate 10 Soal Otomatis dari Isi Materi</div>
                <div class="small text-muted">
                    Menyusun 10 soal pilihan ganda beserta kunci jawaban dan pembahasan secara instan dari teks materi modul ini.
                </div>
            </div>
            <div class="d-flex flex-wrap" style="gap: 8px;">
                <form action="{{ route('admin.elearning.quizzes.generate', $module) }}" method="POST"
                      onsubmit="return confirm('{{ $module->quizzes->count() > 0 ? 'Soal kuis yang ada saat ini akan diganti dengan 10 soal baru hasil generate otomatis. Lanjutkan?' : 'Generate 10 soal kuis otomatis dari materi ini sekarang?' }}')">
                    @csrf
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="fas fa-magic me-1"></i> Generate Ulang 10 Soal Otomatis
                    </button>
                </form>
                <button type="button" class="btn btn-outline-dark fw-semibold" data-bs-toggle="collapse" data-bs-target="#addManualQuizCard" aria-expanded="false">
                    <i class="fas fa-plus me-1"></i> Tambah Soal Manual
                </button>
            </div>
        </div>

        <div class="collapse mb-4" id="addManualQuizCard">
            <div class="card border shadow-none" style="border-radius: 12px;">
                <div class="card-header bg-light fw-bold">
                    <i class="fas fa-plus-circle me-1 text-primary"></i> Tambah Soal Kuis Manual
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.elearning.quizzes.store', $module) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="pertanyaan" rows="2" class="form-control" required placeholder="Tulis pertanyaan kuis...">{{ old('pertanyaan') }}</textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pilihan A <span class="text-danger">*</span></label>
                                <input type="text" name="opsi_a" class="form-control" required value="{{ old('opsi_a') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pilihan B <span class="text-danger">*</span></label>
                                <input type="text" name="opsi_b" class="form-control" required value="{{ old('opsi_b') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pilihan C <span class="text-danger">*</span></label>
                                <input type="text" name="opsi_c" class="form-control" required value="{{ old('opsi_c') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pilihan D <span class="text-danger">*</span></label>
                                <input type="text" name="opsi_d" class="form-control" required value="{{ old('opsi_d') }}">
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kunci Jawaban Benar <span class="text-danger">*</span></label>
                                <select name="jawaban_benar" class="form-select" required>
                                    <option value="a">Pilihan A</option>
                                    <option value="b">Pilihan B</option>
                                    <option value="c">Pilihan C</option>
                                    <option value="d">Pilihan D</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Pembahasan Singkat</label>
                                <input type="text" name="pembahasan" class="form-control" value="{{ old('pembahasan') }}" placeholder="Penjelasan singkat mengapa jawaban tersebut benar...">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="fas fa-save me-1"></i> Simpan Soal Manual
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @forelse($module->quizzes as $idx => $quiz)
            @php
                $badgeLabel = $quiz->sumber === 'ai' ? 'Gemini AI' : ($quiz->sumber === 'lokal' ? 'Otomatis Lokal' : 'Manual');
                $badgeClass = $quiz->sumber === 'ai' ? 'text-bg-primary' : ($quiz->sumber === 'lokal' ? 'text-bg-secondary' : 'text-bg-success');
            @endphp
            <div class="quiz-item-card">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge text-bg-dark">Soal #{{ $idx + 1 }}</span>
                        <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-info"
                                data-bs-toggle="collapse" data-bs-target="#editQuiz{{ $quiz->id }}" aria-expanded="false">
                            <i class="fas fa-edit me-1"></i> Ubah
                        </button>
                        <form action="{{ route('admin.elearning.quizzes.destroy', [$module, $quiz]) }}" method="POST"
                              onsubmit="return confirm('Hapus soal #{{ $idx + 1 }} ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="fw-bold text-dark mb-3" style="font-size: 15px; line-height: 1.55;">
                    {{ $quiz->pertanyaan }}
                </div>

                <div class="row g-2 mb-2">
                    @foreach(['a' => $quiz->opsi_a, 'b' => $quiz->opsi_b, 'c' => $quiz->opsi_c, 'd' => $quiz->opsi_d] as $optKey => $optText)
                        <div class="col-md-6">
                            <div class="quiz-opt-pill {{ $quiz->jawaban_benar === $optKey ? 'is-correct' : '' }}">
                                <span class="text-uppercase fw-bold me-1">{{ $optKey }}.</span> {{ $optText }}
                                @if($quiz->jawaban_benar === $optKey)
                                    <i class="fas fa-check-circle float-end mt-1"></i>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($quiz->pembahasan)
                    <div class="small text-muted mt-2">
                        <strong class="text-dark">Pembahasan:</strong> {{ $quiz->pembahasan }}
                    </div>
                @endif

                <div class="collapse mt-3 pt-3 border-top" id="editQuiz{{ $quiz->id }}">
                    <form action="{{ route('admin.elearning.quizzes.update', [$module, $quiz]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Pertanyaan</label>
                            <textarea name="pertanyaan" rows="2" class="form-control form-control-sm" required>{{ $quiz->pertanyaan }}</textarea>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Pilihan A</label>
                                <input type="text" name="opsi_a" class="form-control form-control-sm" value="{{ $quiz->opsi_a }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Pilihan B</label>
                                <input type="text" name="opsi_b" class="form-control form-control-sm" value="{{ $quiz->opsi_b }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Pilihan C</label>
                                <input type="text" name="opsi_c" class="form-control form-control-sm" value="{{ $quiz->opsi_c }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Pilihan D</label>
                                <input type="text" name="opsi_d" class="form-control form-control-sm" value="{{ $quiz->opsi_d }}" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Kunci Jawaban</label>
                                <select name="jawaban_benar" class="form-select form-select-sm" required>
                                    @foreach(['a' => 'Pilihan A', 'b' => 'Pilihan B', 'c' => 'Pilihan C', 'd' => 'Pilihan D'] as $key => $label)
                                        <option value="{{ $key }}" {{ $quiz->jawaban_benar === $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">Pembahasan</label>
                                <input type="text" name="pembahasan" class="form-control form-control-sm" value="{{ $quiz->pembahasan }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan Soal
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5 border rounded" style="border-radius: 12px; background: #f8fafc;">
                <i class="fas fa-question-circle fa-2x mb-2 d-block opacity-50"></i>
                <p class="mb-3">Belum ada soal kuis untuk modul ini.</p>
                <form action="{{ route('admin.elearning.quizzes.generate', $module) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-magic me-1"></i> Buat 10 Soal Otomatis Sekarang
                    </button>
                </form>
            </div>
        @endforelse
    </div>
</div>
@endsection
