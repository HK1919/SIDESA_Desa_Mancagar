@extends('surat._pdf_base', [
    'doc' => $surat__KeteranganDomisili,
    'judulSurat' => 'SURAT KETERANGAN DOMISILI',
    'kodeSurat' => '470',
])

@section('isi_surat')
    <p class="paragraf">
        Nama tersebut di atas adalah benar penduduk yang berdomisili tetap dan tercatat dalam buku induk kependudukan Desa Mancagar, Kecamatan Lebakwangi, Kabupaten Kuningan.
    </p>
    @php
        $keperluanClean = preg_replace('/^untuk\s+/i', '', trim((string) ($surat__KeteranganDomisili->permohonan ?? '')));
    @endphp
    @if($keperluanClean !== '')
        <p class="paragraf">
            Surat keterangan domisili ini diberikan kepada yang bersangkutan untuk keperluan <strong>{{ $keperluanClean }}</strong>.
        </p>
    @endif
@endsection
