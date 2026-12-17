@extends('adminlte.master')

@section('title', 'Chatbot FAQ')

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
            <h3 class="card-title"><i class="fas fa-robot mr-2" style="color: #d97706;"></i>Daftar FAQ Chatbot 24 Jam</h3>
            <small class="text-muted d-block mt-1">Kelola basis pertanyaan &amp; jawaban otomatis asisten virtual Desa Mancagar.</small>
        </div>
        <div class="d-flex flex-wrap" style="gap: 6px;">
            <a href="{{ route('chatbot.analytics') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-chart-line mr-1"></i> Analitik Chatbot
            </a>
            <a href="{{ route('chatbot.faq.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus-circle mr-1"></i> Tambah FAQ
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 820px;">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">No</th>
                        <th>Kategori</th>
                        <th>Pertanyaan</th>
                        <th class="text-center">Status</th>
                        <th>Dibuat</th>
                        <th class="text-center" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($faqs as $idx => $faq)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>
                                <span class="badge badge-{{ $faq->category == 'umum' ? 'primary' : ($faq->category == 'layanan' ? 'success' : ($faq->category == 'produk' ? 'warning' : 'info')) }} px-2 py-1">
                                    {{ ucfirst($faq->category) }}
                                </span>
                            </td>
                            <td class="wrap-cell font-weight-bold text-dark">{{ Str::limit($faq->question, 70) }}</td>
                            <td class="text-center">
                                <span class="status-pill {{ $faq->is_active ? 'status-approve' : 'status-cancel' }}">
                                    {{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>{{ $faq->created_at ? $faq->created_at->locale('id')->isoFormat('D MMM Y') : '-' }}</td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('chatbot.faq.edit', $faq->id) }}" class="btn btn-info" title="Edit FAQ">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('chatbot.faq.destroy', $faq->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus FAQ ini?')" title="Hapus FAQ">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-robot fa-2x mb-2 d-block"></i>
                                Belum ada FAQ. <a href="{{ route('chatbot.faq.create') }}">Tambah FAQ pertama sekarang</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
