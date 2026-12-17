@extends('adminlte.master')

@section('title')
    Struktur Aparatur Desa
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title mb-0">
                <i class="fas fa-sitemap mr-2" style="color: #d97706;"></i>Kelola Bagan Struktur Aparatur Desa Mancagar
            </h3>
            <small class="text-muted d-block mt-1">Atur jabatan, nama pejabat, foto, dan urutan tampilan bagan SOTK publik.</small>
        </div>
        <div class="d-flex flex-wrap" style="gap: 6px;">
            <a href="{{ route('aparatur') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-external-link-alt mr-1"></i> Lihat Bagan Publik
            </a>
            <a href="{{ route('aparaturcreate') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Aparatur
            </a>
        </div>
    </div>

    <div class="card-body">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <form method="GET" action="{{ route('aparaturindex') }}" class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <label for="posisi" class="fw-bold mb-0">Filter Posisi:</label>
            <select name="posisi" id="posisi" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                <option value="">Semua Kelompok Posisi</option>
                @foreach ($posisiOptions as $key => $label)
                    <option value="{{ $key }}" {{ ($posisiFilter ?? '') === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @if (!empty($posisiFilter))
                <a href="{{ route('aparaturindex') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </form>

        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover align-middle" style="min-width: 860px;">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th style="width: 72px;" class="text-center">Foto</th>
                        <th>Jabatan</th>
                        <th>Nama Pejabat</th>
                        <th>Kelompok Posisi</th>
                        <th style="width: 85px;" class="text-center">Urutan</th>
                        <th style="width: 95px;" class="text-center">Status</th>
                        <th style="width: 155px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $badgeMap = [
                            'kepala_desa' => 'text-bg-primary',
                            'sekretaris_desa' => 'text-bg-info',
                            'kaur' => 'text-bg-warning',
                            'kasi' => 'text-bg-success',
                            'kadus' => 'text-bg-secondary',
                        ];
                    @endphp
                    @forelse ($aparatur_desas as $idx => $item)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="text-center">
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}"
                                         alt="{{ $item->nama }}"
                                         style="width: 44px; height: 44px; object-fit: cover; border-radius: 50%; border: 2px solid #dee2e6;">
                                @else
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-secondary text-white font-weight-bold"
                                          style="width: 44px; height: 44px; font-size: 14px;">
                                        {{ $item->initials }}
                                    </span>
                                @endif
                            </td>
                            <td class="font-weight-bold">{{ $item->jabatan }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>
                                <span class="badge {{ $badgeMap[$item->posisi] ?? 'badge-dark' }} px-2 py-1">
                                    {{ $item->posisi_label }}
                                </span>
                            </td>
                            <td class="text-center">{{ $item->urutan }}</td>
                            <td class="text-center">
                                @if ($item->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Disembunyikan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('aparaturedit', $item->id) }}" class="btn btn-info">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('aparaturdelete', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus data {{ addslashes($item->jabatan) }} ({{ addslashes($item->nama) }})?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data aparatur desa. Klik tombol <strong>Tambah Aparatur</strong> untuk mulai menyusun bagan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
