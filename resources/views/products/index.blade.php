@extends('adminlte.master')

@section('title')
    Produk UMKM Desa
@endsection

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div>
            <h3 class="card-title"><i class="fas fa-shopping-bag mr-2" style="color: #d97706;"></i>Data Produk UMKM Desa</h3>
            <small class="text-muted d-block mt-1">Kelola katalog produk unggulan warga dan KWT/BUMDes Desa Mancagar.</small>
        </div>
        <a class="btn btn-sm btn-primary" href="{{ route('products.create') }}">
            <i class="fas fa-plus-circle mr-1"></i> Tambah Produk
        </a>
    </div>

    <div class="card-header bg-light">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-md-8 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input value="{{ Request::get('keyword') }}" name="keyword" class="form-control" type="text" placeholder="Cari produk berdasarkan nama...">
                    </div>
                </div>
                <div class="col-md-4 text-md-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Cari</button>
                    @if(Request::filled('keyword'))
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary ml-1" title="Reset Pencarian">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive sidesa-table-scroll">
            <table class="table table-bordered table-hover" style="min-width: 860px;">
                <thead>
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th style="width: 100px;">Foto</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $no => $product)
                        @php
                            $isAktif = strtolower((string) $product->status) === 'active' || strtolower((string) $product->status) === 'aktif';
                        @endphp
                        <tr>
                            <td class="text-center">{{ ($products->firstItem() ?? 1) + $no }}</td>
                            <td>
                                @if ($product->primaryImage)
                                    <img src="{{ asset('storage/' . $product->primaryImage->path) }}" alt="{{ $product->nama }}"
                                         style="width: 68px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="wrap-cell font-weight-bold text-dark">{{ $product->nama }}</td>
                            <td class="font-weight-bold" style="color: #1b365d;">
                                {{ $product->harga ? 'Rp ' . number_format($product->harga, 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-center">{{ $product->stok }}</td>
                            <td class="text-center">
                                <span class="status-pill {{ $isAktif ? 'status-approve' : 'status-pending' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="sidesa-action-group">
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-info" title="Edit Produk">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('products.delete', $product->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin ingin menghapus produk ini?')" class="btn btn-danger" type="submit" title="Hapus Produk">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-shopping-bag fa-2x mb-2 d-block"></i>
                                Belum ada data produk UMKM.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($products->hasPages())
        <div class="card-footer d-flex justify-content-center bg-white">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
