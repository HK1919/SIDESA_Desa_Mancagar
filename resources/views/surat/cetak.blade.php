@extends('surat._pdf_base', [
    'doc' => $surat,
    'judulSurat' => 'SURAT KETERANGAN TIDAK MAMPU',
    'kodeSurat' => '401',
])

@section('isi_surat')
    <p class="paragraf">
        Nama tersebut di atas adalah benar warga Desa Mancagar yang berdasarkan data dan keterangan kami termasuk dalam kategori <strong>Keluarga Kurang Mampu / Tidak Mampu</strong>.
    </p>
    @php
        $keperluanClean = preg_replace('/^untuk\s+/i', '', trim((string) ($surat->permohonan ?? '')));
    @endphp
    @if($keperluanClean !== '')
        <p class="paragraf">
            Surat keterangan ini diberikan untuk keperluan <strong>{{ $keperluanClean }}</strong>. Berhubung maksud yang bersangkutan, dimohon kepada pihak yang berwenang agar dapat memberikan bantuan serta fasilitas seperlunya.
        </p>
    @else
        <p class="paragraf">
            Berhubung maksud yang bersangkutan, dimohon kepada pihak yang berwenang agar dapat memberikan bantuan serta fasilitas seperlunya.
        </p>
    @endif
@endsection
