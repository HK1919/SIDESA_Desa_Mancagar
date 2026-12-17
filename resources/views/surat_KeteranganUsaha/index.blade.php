@extends('adminlte.master')

@section('title')
    Surat Keterangan Usaha
@endsection

@section('content')
    @include('surat._index_table', [
        'pageTitle' => 'Surat Keterangan Usaha (SKU)',
        'items' => $surat__KeteranganUsaha,
        'kodeSurat' => '510',
        'modalPrefix' => 'sku',
        'indexRoute' => 'surat_keteranganusahaindex',
        'updateRoute' => 'suratupdateSKU',
        'cetakRoute' => 'surat_keteranganusahacetak',
        'editRoute' => null,
        'deleteRoute' => 'surat_keteranganusahadelete',
        'showBidangUsaha' => true,
    ])
@endsection
