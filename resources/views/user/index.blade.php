@extends('adminlte.master')

@section('title')
    Kelola Akun User
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title"><i class="fas fa-user-shield mr-2" style="color: #d97706;"></i>Kelola Akun Pengguna</h3>
            <small class="text-muted d-block mt-1">Atur hak akses akun Admin Desa, Karang Taruna, dan Warga.</small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('usercreate') }}">
            <i class="fas fa-user-plus mr-1"></i> Tambah User
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 720px;">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">No</th>
                        <th>Nama Pengguna</th>
                        <th>Email / NIK Warga</th>
                        <th class="text-center">Level / Peran</th>
                        <th class="text-center" style="width: 260px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($user as $idx => $users)
                        @php
                            $lvl = strtolower((string) $users->level);
                            $lvlClass = $lvl === 'admin' ? 'sidesa-role-admin' : ($lvl === 'karangtaruna' ? 'sidesa-role-kt' : 'bg-light border text-dark');
                            $lvlLabel = $lvl === 'admin' ? 'Admin Desa' : ($lvl === 'karangtaruna' ? 'Karang Taruna' : 'Warga');
                        @endphp
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="font-weight-bold text-dark">{{ $users->name }}</td>
                            <td>
                                <div>{{ $users->email }}</div>
                                @if(!empty($users->nik))
                                    <small class="text-muted d-block">NIK: <strong>{{ $users->nik }}</strong></small>
                                    @if(!empty($users->wa_verified_at) && !empty($users->no_hp))
                                        <span class="badge text-bg-success mt-1">
                                            <i class="fab fa-whatsapp me-1"></i> {{ $users->no_hp }} (Terverifikasi)
                                        </span>
                                    @else
                                        <span class="badge text-bg-warning text-dark mt-1">WA Belum Verifikasi</span>
                                    @endif
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="sidesa-role-tag {{ $lvlClass }}">{{ $lvlLabel }}</span>
                            </td>
                            <td class="text-center">
                                <div class="sidesa-action-group justify-content-center">
                                    @if(!empty($users->nik))
                                        <form action="{{ route('user.reset-default', $users->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button onclick="return confirm('Reset akun warga {{ addslashes($users->name) }} kembali ke sandi bawaan (Tempat Lahir + Tanggal Lahir) dan verifikasi ulang WA?')" class="btn btn-warning text-dark" type="submit" title="Reset Sandi & WA Warga">
                                                <i class="fas fa-key"></i> Reset Akun
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('useredit', $users->id) }}" class="btn btn-info" title="Edit User">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('userdelete', $users->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus akun {{ addslashes($users->name) }}?')" class="btn btn-danger" type="submit" title="Hapus User">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Belum ada data akun pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
