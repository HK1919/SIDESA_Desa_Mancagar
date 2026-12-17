@extends('adminlte.master')

@section('title')
    Surat Keterangan Domisili
@endsection

@section('content')
    @include('surat._index_table', [
        'pageTitle' => 'Surat Keterangan Domisili',
        'items' => $surat__KeteranganDomisili,
        'kodeSurat' => '470',
        'modalPrefix' => 'skd',
        'indexRoute' => 'surat_keterangandomisiliindex',
        'updateRoute' => 'suratupdateSKD',
        'cetakRoute' => 'surat_keterangandomisilicetak',
        'editRoute' => null,
        'deleteRoute' => 'surat_keterangandomisilidelete',
        'showBidangUsaha' => false,
    ])
@endsection
