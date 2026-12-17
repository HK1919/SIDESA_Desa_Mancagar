@extends('adminlte.master')

@section('title')
    E-Learning & Kuis
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
        <div>
            <h3 class="card-title mb-0">
                <i class="fas fa-graduation-cap me-2" style="color: #b45309;"></i>Kelola Modul E-Learning &amp; Kuis
            </h3>
            <small class="text-muted d-block mt-1">
                Tambah, ubah, dan atur materi edukasi warga beserta kuis otomatis 10 soal.
            </small>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('elearning.index') }}" target="_blank" rel="noopener">
                <i class="fas fa-external-link-alt me-1"></i> Lihat Halaman Publik
            </a>
            <a class="btn btn-sm btn-primary" href="{{ route('admin.elearning.create') }}">
                <i class="fas fa-plus-circle me-1"></i> Tambah Modul Baru
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover align-middle mb-0" style="min-width: 940px;">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 54px;">No</th>
                        <th style="width: 96px;">Cover</th>
                        <th>Judul &amp; Ringkasan Modul</th>
                        <th style="width: 150px;">Kategori</th>
                        <th class="text-center" style="width: 110px;">Status</th>
                        <th class="text-center" style="width: 165px;">Kuis &amp; Peserta</th>
                        <th class="text-center" style="width: 240px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($modules as $no => $module)
                        @php
                            $iconMap = [
                                'Kesehatan' => 'fa-heartbeat',
                                'Lingkungan' => 'fa-recycle',
                                'Ekonomi & Keuangan' => 'fa-calculator',
                                'Pertanian' => 'fa-seedling',
                                'Literasi Digital' => 'fa-laptop',
                                'Umum' => 'fa-book-open',
                            ];
                            $iconClass = $iconMap[$module->kategori] ?? 'fa-book-open';
                        @endphp
                        <tr>
                            <td class="text-center fw-semibold">{{ ($modules->firstItem() ?? 1) + $no }}</td>
                            <td>
                                @if($module->gambar)
                                    <img src="{{ asset('storage/' . $module->gambar) }}" alt="{{ $module->judul }}"
                                         style="width: 82px; height: 54px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center"
                                         style="width: 82px; height: 54px; border-radius: 8px; background: #eff6ff; color: #1b365d; border: 1px solid #dbeafe; font-size: 20px;">
                                        <i class="fas {{ $iconClass }}" aria-hidden="true"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="wrap-cell">
                                <div class="fw-bold text-dark mb-1">{{ $module->judul }}</div>
                                <div class="text-muted small mb-1">{{ \Illuminate\Support\Str::limit($module->ringkasan, 105) }}</div>
                                <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                                    <span><i class="far fa-clock me-1"></i>{{ $module->estimasi_menit }} menit baca</span>
                                    <span><i class="fas fa-sort-numeric-down me-1"></i>Urutan #{{ $module->urutan }}</span>
                                    @if($module->file_pdf)
                                        <span class="badge text-bg-light border text-danger">
                                            <i class="fas fa-file-pdf me-1"></i>Lampiran PDF
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1">{{ $module->kategori }}</span>
                            </td>
                            <td class="text-center">
                                @if($module->status === 'published')
                                    <span class="badge text-bg-success px-2 py-1">Terbit</span>
                                @else
                                    <span class="badge text-bg-secondary px-2 py-1">Draf</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.elearning.quizzes', $module) }}"
                                   class="btn btn-sm {{ $module->quizzes_count >= 10 ? 'btn-outline-primary' : 'btn-outline-warning' }} fw-semibold">
                                    <i class="fas fa-tasks me-1"></i> {{ $module->quizzes_count }} Soal
                                </a>
                                <div class="small text-muted mt-1">
                                    <i class="fas fa-users me-1"></i>{{ $module->attempts_count }} percobaan
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="sidesa-action-group justify-content-center">
                                    @if($module->status === 'published')
                                        <a href="{{ route('elearning.show', $module->slug) }}" target="_blank" rel="noopener"
                                           class="btn btn-outline-secondary" title="Pratinjau Modul">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.elearning.quizzes', $module) }}" class="btn btn-warning text-dark" title="Kelola 10 Soal Kuis">
                                        <i class="fas fa-question-circle"></i> Kuis
                                    </a>
                                    <a href="{{ route('admin.elearning.edit', $module) }}" class="btn btn-info" title="Edit Modul">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.elearning.destroy', $module) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus modul ini beserta seluruh soal kuisnya?')"
                                                class="btn btn-danger" title="Hapus Modul">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-graduation-cap fa-2x mb-2 d-block opacity-50"></i>
                                Belum ada modul E-Learning. Klik tombol <strong>Tambah Modul Baru</strong> untuk mulai membuat materi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($modules->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $modules->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
