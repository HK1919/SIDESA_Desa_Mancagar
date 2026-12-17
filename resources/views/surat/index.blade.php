@extends('adminlte.master')

@section('title')
    Surat Keterangan Tidak Mampu
@endsection

@section('content')
    @include('surat._index_table', [
        'pageTitle' => 'Surat Keterangan Tidak Mampu (SKTM)',
        'items' => $surat,
        'kodeSurat' => '401',
        'modalPrefix' => 'sktm',
        'indexRoute' => 'suratindex',
        'updateRoute' => 'surattupdate',
        'cetakRoute' => 'suratcetak',
        'editRoute' => 'suratedit',
        'deleteRoute' => 'suratdelete',
        'showBidangUsaha' => false,
    ])
@endsection
