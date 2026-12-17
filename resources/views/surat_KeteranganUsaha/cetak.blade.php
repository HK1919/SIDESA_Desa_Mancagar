@php
    $rawUsaha = trim((string) ($surat__KeteranganUsaha->bidang_usaha ?? ''));
    $bidangUsaha = ($rawUsaha !== '' && $rawUsaha !== '0')
        ? ucwords(strtolower($rawUsaha))
        : 'Usaha Mikro / Perdagangan';
@endphp

@extends('surat._pdf_base', [
    'doc' => $surat__KeteranganUsaha,
    'judulSurat' => 'SURAT KETERANGAN USAHA',
    'kodeSurat' => '510',
])

@section('extra_biodata')
    <tr>
        <td class="bio-label">Bidang Usaha</td>
        <td class="bio-colon">:</td>
        <td class="bio-value"><strong>{{ $bidangUsaha }}</strong></td>
    </tr>
@endsection

@section('isi_surat')
    <p class="paragraf">
        Nama tersebut di atas adalah benar penduduk Desa Mancagar yang memiliki dan menjalankan usaha di bidang <strong>{{ $bidangUsaha }}</strong> yang berlokasi di wilayah Desa Mancagar, Kecamatan Lebakwangi, Kabupaten Kuningan.
    </p>
    <p class="paragraf">
        Sepanjang pengamatan kami, kegiatan usaha tersebut berjalan dengan baik, tidak mengganggu ketertiban umum, serta tidak bertentangan dengan peraturan yang berlaku.
    </p>
@endsection
