@extends('adminlte.master')

@section('title')
    Data Penduduk
@endsection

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
            <h3 class="card-title"><i class="fas fa-users mr-2" style="color: #d97706;"></i>Data Penduduk Desa Mancagar</h3>
            <small class="text-muted d-block mt-1">Kelola data kependudukan, impor/ekspor Excel, serta verifikasi identitas warga.</small>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
            <a class="btn btn-sm btn-primary" href="{{ route('pendudukcreate') }}">
                <i class="fas fa-user-plus mr-1"></i> Tambah Data
            </a>
            <a class="btn btn-sm btn-success" href="{{ route('pendudukexport') }}">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </a>
            <button type="button" class="btn btn-sm btn-amber" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-upload me-1"></i> Import Excel
            </button>
        </div>
    </div>

    <div class="card-header bg-light">
        <form action="{{ route('pendudukindex') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-2 mb-lg-0">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input id="pendudukSearchInput"
                               value="{{ Request::get('keyword') }}"
                               name="keyword"
                               class="form-control"
                               type="text"
                               placeholder="{{ Request::get('status') === 'no_kk' ? 'Masukkan Nomor KK untuk pencarian...' : 'Masukkan NIK (16 digit) untuk pencarian...' }}">
                    </div>
                </div>
                <div class="col-lg-4 mb-2 mb-lg-0">
                    <div id="pendudukFilterGroup" class="d-flex flex-wrap" style="gap: 6px;">
                        <label class="btn btn-sm mb-0 penduduk-filter-btn {{ Request::get('status', 'nik') === 'nik' ? 'btn-primary' : 'btn-outline-secondary' }}" style="cursor: pointer;">
                            <input type="radio" name="status" value="nik" class="d-none" {{ Request::get('status', 'nik') === 'nik' ? 'checked' : '' }}>
                            <i class="fas fa-id-card mr-1"></i> Cari NIK
                        </label>
                        <label class="btn btn-sm mb-0 penduduk-filter-btn {{ Request::get('status') === 'no_kk' ? 'btn-primary' : 'btn-outline-secondary' }}" style="cursor: pointer;">
                            <input type="radio" name="status" value="no_kk" class="d-none" {{ Request::get('status') === 'no_kk' ? 'checked' : '' }}>
                            <i class="fas fa-address-book mr-1"></i> Cari No. KK
                        </label>
                    </div>
                </div>
                <div class="col-lg-2 text-lg-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Cari</button>
                    @if(Request::filled('keyword'))
                        <a href="{{ route('pendudukindex') }}" class="btn btn-sm btn-outline-secondary ml-1" title="Reset Pencarian">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="px-3 py-2 bg-white border-bottom d-flex justify-content-between align-items-center">
            <small class="text-muted">Menampilkan <strong>{{ $penduduk->count() }}</strong> dari <strong>{{ $penduduk->total() }}</strong> data penduduk</small>
            <small class="text-muted"><i class="fas fa-arrows-alt-h mr-1"></i> Geser tabel ke samping untuk melihat seluruh kolom &amp; aksi</small>
        </div>

        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 1450px;">
                <thead>
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th>Nomor KK</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>L/P</th>
                        <th>Hubungan</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Status</th>
                        <th>Pendidikan</th>
                        <th>Pekerjaan</th>
                        <th>Dusun</th>
                        <th>RT / RW</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penduduk as $idx => $penduduks)
                        @php
                            $jk = strtoupper(trim((string) ($penduduks->jenis_kelamin ?? '')));
                            $isMale = in_array($jk, ['L', 'LK', 'LAKI-LAKI']);
                        @endphp
                        <tr>
                            <td class="text-center">{{ ($penduduk->firstItem() ?? 1) + $idx }}</td>
                            <td><span class="sidesa-id-num">{{ $penduduks->no_kk ?: '-' }}</span></td>
                            <td><span class="sidesa-id-num">{{ $penduduks->nik ?: '-' }}</span></td>
                            <td class="font-weight-bold text-dark">{{ $penduduks->nama_lengkap }}</td>
                            <td>
                                <span class="badge {{ $isMale ? 'text-bg-primary' : 'text-bg-warning' }} px-2 py-1">
                                    {{ $isMale ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </td>
                            <td>{{ $penduduks->hubungan }}</td>
                            <td>{{ ucwords(strtolower(trim((string) $penduduks->tempat_lahir))) }}</td>
                            <td>{{ $penduduks->tanggal_lahir ? date('d-m-Y', strtotime($penduduks->tanggal_lahir)) : '-' }}</td>
                            <td>{{ $penduduks->status }}</td>
                            <td>{{ $penduduks->pendidikan }}</td>
                            <td>{{ $penduduks->pekerjaan }}</td>
                            <td>{{ ucwords(strtolower(trim((string) $penduduks->dusun))) }}</td>
                            <td class="text-center">{{ $penduduks->rt }} / {{ $penduduks->rw }}</td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('pendudukshow', $penduduks->nik) }}" class="btn btn-outline-primary" title="Lihat Detail Penduduk">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('pendudukedit', $penduduks->nik) }}" class="btn btn-info" title="Edit Data Penduduk">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('pendudukdelete', $penduduks->nik) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus data penduduk atas nama {{ addslashes($penduduks->nama_lengkap) }}?')" class="btn btn-danger" type="submit" title="Hapus Data">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="text-center text-muted py-5">
                                <i class="fas fa-users-slash fa-2x mb-2 d-block"></i>
                                Data penduduk tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($penduduk->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $penduduk->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header" style="background: #1b365d; color: #fff;">
                <h5 class="modal-title font-weight-bold" id="importModalLabel">
                    <i class="fas fa-file-upload mr-2" style="color: #fbbf24;"></i>Import Data Penduduk (Excel)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('pendudukimport') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-0">
                        <label for="file" class="form-label fw-bold">Pilih File Excel (.xlsx / .xls / .csv)</label>
                        <input type="file" name="file" class="form-control" id="file" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-upload me-1"></i> Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var group = document.getElementById('pendudukFilterGroup');
    var input = document.getElementById('pendudukSearchInput');
    if (!group) return;

    var labels = group.querySelectorAll('.penduduk-filter-btn');
    labels.forEach(function (label) {
        var radio = label.querySelector('input[type="radio"]');
        if (!radio) return;

        label.addEventListener('click', function () {
            radio.checked = true;
            labels.forEach(function (l) {
                var r = l.querySelector('input[type="radio"]');
                if (r && r.checked) {
                    l.classList.remove('btn-outline-secondary');
                    l.classList.add('btn-primary');
                } else {
                    l.classList.remove('btn-primary');
                    l.classList.add('btn-outline-secondary');
                }
            });
            if (input) {
                input.placeholder = radio.value === 'no_kk'
                    ? 'Masukkan Nomor KK untuk pencarian...'
                    : 'Masukkan NIK (16 digit) untuk pencarian...';
                input.focus();
            }
        });
    });
});
</script>
@endpush
