@php
    $romanMonths = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    $createdAt = !empty($doc->created_at) ? \Carbon\Carbon::parse($doc->created_at) : \Carbon\Carbon::now();
    $bulanRomawi = $romanMonths[(int) $createdAt->format('n')] ?? 'I';
    $tahunSurat = $createdAt->format('Y');
    $tanggalSurat = $createdAt->locale('id')->isoFormat('D MMMM Y');

    $rawNo = trim((string) ($doc->no_surat ?? $doc->id ?? '1'));
    $noUrut = ctype_digit($rawNo) ? str_pad($rawNo, 3, '0', STR_PAD_LEFT) : $rawNo;

    // Normalisasi Jenis Kelamin
    $jkRaw = strtoupper(trim((string) ($doc->jenis_kelamin ?? '')));
    if (in_array($jkRaw, ['L', 'LK', 'LAKI-LAKI', 'LAKI LAKI'])) {
        $jenisKelamin = 'Laki-laki';
    } elseif (in_array($jkRaw, ['P', 'PR', 'PEREMPUAN'])) {
        $jenisKelamin = 'Perempuan';
    } else {
        $jenisKelamin = $jkRaw !== '' ? ucwords(strtolower($jkRaw)) : '-';
    }

    // Normalisasi Kapitalisasi Data Pemohon
    $cleanText = function ($val, $fallback = '-') {
        $s = preg_replace('/\s+/', ' ', trim((string) ($val ?? '')));
        return $s !== '' ? $s : $fallback;
    };

    $namaLengkap = strtoupper($cleanText($doc->nama));
    $nikPemohon = $cleanText($doc->nik);
    $tempatLahir = ucwords(strtolower($cleanText($doc->tempat_lahir, 'Kuningan')));
    $tanggalLahir = !empty($doc->tanggal_lahir)
        ? \Carbon\Carbon::parse($doc->tanggal_lahir)->locale('id')->isoFormat('D MMMM Y')
        : '-';
    $agama = ucwords(strtolower($cleanText($doc->agama ?? 'Islam', 'Islam')));
    $statusKawin = ucwords(strtolower($cleanText($doc->status_penduduk)));

    $pekerjaanRaw = $cleanText($doc->pekerjaan);
    if (stripos($pekerjaanRaw, 'mengrs') !== false || stripos($pekerjaanRaw, 'rmh tangga') !== false) {
        $pekerjaan = 'Mengurus Rumah Tangga';
    } elseif (strtoupper($pekerjaanRaw) === 'PNS' || strtoupper($pekerjaanRaw) === 'TNI' || strtoupper($pekerjaanRaw) === 'POLRI') {
        $pekerjaan = strtoupper($pekerjaanRaw);
    } else {
        $pekerjaan = ucwords(strtolower($pekerjaanRaw));
    }

    $dusunRaw = $cleanText($doc->dusun, 'Mancagar');
    $dusunClean = preg_replace('/^dusun\s+/i', '', $dusunRaw);
    $dusunFormatted = ucwords(strtolower($dusunClean));
    $rtClean = str_pad(preg_replace('/\D/', '', (string) ($doc->rt ?? '01')) ?: '01', 2, '0', STR_PAD_LEFT);
    $rwClean = str_pad(preg_replace('/\D/', '', (string) ($doc->rw ?? '01')) ?: '01', 2, '0', STR_PAD_LEFT);

    // Data Penandatangan Aktif (selalu sinkron dengan tabel kepala_desa & aparatur_desas)
    $jabatanRaw = trim((string) ($jabatanKades ?? 'Pj. Kepala Desa'));
    $jabatanTeks = $jabatanRaw . ' Mancagar';
    $jabatanTtd = (stripos($jabatanRaw, 'pj.') === 0)
        ? 'Pj. KEPALA DESA MANCAGAR'
        : strtoupper($jabatanRaw) . ' MANCAGAR';

    $namaTtd = $kepalaDesa->nama_ttd ?? $doc->nama_ttd ?? 'Ika Restika, A.Md.';
    $ttdRelPath = $kepalaDesa->ttd ?? $doc->ttd ?? null;
    $ttdAbsPath = $ttdRelPath ? public_path('storage/' . $ttdRelPath) : null;
    $isDocApproved = isset($isApproved) ? (bool) $isApproved : (($doc->status ?? '') === 'Approve');
    $hasTtd = $isDocApproved && $ttdAbsPath && file_exists($ttdAbsPath);
    $hasStempel = $isDocApproved && !empty($stempelAbsPath) && file_exists($stempelAbsPath);
    $waktuCetak = \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s') . ' WIB';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judulSurat }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 2.2cm 1.5cm 2.2cm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000000;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat Resmi */
        table.kop-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        table.kop-table td {
            padding: 0;
            vertical-align: middle;
        }

        .kop-logo-cell {
            width: 78px;
            text-align: center;
        }

        .kop-logo {
            width: 70px;
            height: auto;
        }

        .kop-text-cell {
            text-align: center;
            padding-right: 36px;
            line-height: 1.25;
        }

        .kop-kab {
            font-size: 13.5pt;
            font-weight: bold;
            letter-spacing: 0.4px;
            margin: 0;
        }

        .kop-kec {
            font-size: 13.5pt;
            font-weight: bold;
            letter-spacing: 0.4px;
            margin: 0;
        }

        .kop-desa {
            font-size: 16pt;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 1px 0 3px 0;
        }

        .kop-alamat {
            font-size: 9.5pt;
            margin: 0;
        }

        .kop-kontak {
            font-size: 9pt;
            font-style: italic;
            margin: 1px 0 0 0;
        }

        .kop-divider {
            border-top: 3px solid #000000;
            border-bottom: 1px solid #000000;
            height: 2px;
            margin: 8px 0 18px 0;
        }

        /* Judul & Nomor Surat */
        .judul-block {
            text-align: center;
            margin-bottom: 18px;
        }

        .judul-surat {
            display: inline-block;
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1.5px solid #000000;
            padding-bottom: 1px;
            margin: 0;
            line-height: 1.2;
        }

        .nomor-surat {
            font-size: 11.5pt;
            margin: 4px 0 0 0;
        }

        /* Isi Surat */
        .paragraf {
            text-align: justify;
            text-indent: 36px;
            margin: 0 0 11px 0;
        }

        table.biodata-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 14px 28px;
        }

        table.biodata-table td {
            padding: 2.5px 0;
            vertical-align: top;
            line-height: 1.4;
        }

        table.biodata-table td.bio-label {
            width: 165px;
        }

        table.biodata-table td.bio-colon {
            width: 14px;
            text-align: center;
        }

        table.biodata-table td.bio-value {
            padding-right: 28px;
        }

        /* Blok Tanda Tangan Resmi (Kanan, Rata Tengah) */
        table.ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
        }

        table.ttd-table td.ttd-spacer {
            width: 52%;
        }

        table.ttd-table td.ttd-box {
            width: 48%;
            text-align: center;
            vertical-align: top;
            line-height: 1.35;
        }

        .ttd-date {
            margin: 0;
        }

        .ttd-role {
            font-weight: bold;
            margin: 2px 0 0 0;
        }

        .ttd-image-wrap {
            position: relative;
            height: 78px;
            margin: 4px 0 2px 0;
            text-align: center;
        }

        .ttd-image {
            position: relative;
            z-index: 1;
            height: 74px;
            width: auto;
            margin-top: 2px;
            margin-left: 0;
        }

        .stempel-image {
            position: absolute;
            z-index: 10;
            left: 50%;
            margin-left: -72px;
            top: -33px;
            width: 144px;
            height: 144px;
            opacity: 0.72;
        }

        .ttd-draft-box {
            display: inline-block;
            border: 1px dashed #666666;
            color: #666666;
            font-size: 9pt;
            padding: 16px 12px;
            margin-top: 12px;
        }

        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
        }

        /* Footer Verifikasi QR Resmi di Pojok Kiri Bawah Halaman */
        .pdf-verify-footer {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            padding-top: 6px;
        }

        table.verify-footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.verify-footer-table td {
            padding: 0;
            vertical-align: middle;
        }

        .verify-qr-cell {
            width: 64px;
            padding-right: 10px !important;
        }

        .verify-qr {
            width: 62px;
            height: 62px;
            display: block;
        }

        .verify-line {
            font-family: "Times New Roman", Times, serif;
            font-size: 8.5pt;
            line-height: 1.42;
            color: #111827;
            margin: 0;
        }

        .verify-code-strong {
            font-family: "Courier New", Courier, monospace;
            font-size: 8.2pt;
            font-weight: bold;
            color: #000000;
        }
    </style>
</head>
<body>
    {{-- KOP SURAT RESMI --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                <img src="{{ public_path('logodesa.png') }}" alt="Logo Kabupaten Kuningan" class="kop-logo">
            </td>
            <td class="kop-text-cell">
                <div class="kop-kab">PEMERINTAH KABUPATEN KUNINGAN</div>
                <div class="kop-kec">KECAMATAN LEBAKWANGI</div>
                <div class="kop-desa">DESA MANCAGAR</div>
                <div class="kop-alamat">Jalan Raya Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan, Jawa Barat 45574</div>
                <div class="kop-kontak">Telp/WA: 0897-9668-950 &nbsp;|&nbsp; Email: desamancagar@kuningankab.go.id</div>
            </td>
        </tr>
    </table>
    <div class="kop-divider"></div>

    {{-- JUDUL & NOMOR SURAT --}}
    <div class="judul-block">
        <div class="judul-surat">{{ $judulSurat }}</div>
        <div class="nomor-surat">Nomor : {{ $kodeSurat }} / {{ $noUrut }} / {{ $bulanRomawi }} / {{ $tahunSurat }}</div>
    </div>

    {{-- PARAGRAF PEMBUKA --}}
    <p class="paragraf">
        Yang bertanda tangan di bawah ini {{ $jabatanTeks }}, Kecamatan Lebakwangi, Kabupaten Kuningan, dengan ini menerangkan bahwa:
    </p>

    {{-- BIODATA PEMOHON --}}
    <table class="biodata-table">
        <tr>
            <td class="bio-label">Nama Lengkap</td>
            <td class="bio-colon">:</td>
            <td class="bio-value"><strong>{{ $namaLengkap }}</strong></td>
        </tr>
        <tr>
            <td class="bio-label">NIK</td>
            <td class="bio-colon">:</td>
            <td class="bio-value">{{ $nikPemohon }}</td>
        </tr>
        <tr>
            <td class="bio-label">Jenis Kelamin</td>
            <td class="bio-colon">:</td>
            <td class="bio-value">{{ $jenisKelamin }}</td>
        </tr>
        <tr>
            <td class="bio-label">Tempat / Tanggal Lahir</td>
            <td class="bio-colon">:</td>
            <td class="bio-value">{{ $tempatLahir }}, {{ $tanggalLahir }}</td>
        </tr>
        <tr>
            <td class="bio-label">Agama</td>
            <td class="bio-colon">:</td>
            <td class="bio-value">{{ $agama }}</td>
        </tr>
        <tr>
            <td class="bio-label">Status Perkawinan</td>
            <td class="bio-colon">:</td>
            <td class="bio-value">{{ $statusKawin }}</td>
        </tr>
        <tr>
            <td class="bio-label">Pekerjaan</td>
            <td class="bio-colon">:</td>
            <td class="bio-value">{{ $pekerjaan }}</td>
        </tr>
        <tr>
            <td class="bio-label">Alamat</td>
            <td class="bio-colon">:</td>
            <td class="bio-value">Dusun {{ $dusunFormatted }} RT {{ $rtClean }} / RW {{ $rwClean }}, Desa Mancagar, Kecamatan Lebakwangi, Kabupaten Kuningan</td>
        </tr>
        @yield('extra_biodata')
    </table>

    {{-- ISI KETERANGAN KHUSUS PER JENIS SURAT --}}
    @yield('isi_surat')

    {{-- PARAGRAF PENUTUP --}}
    <p class="paragraf">
        Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.
    </p>

    {{-- BLOK TANDA TANGAN & STEMPEL DESA --}}
    <table class="ttd-table">
        <tr>
            <td class="ttd-spacer"></td>
            <td class="ttd-box">
                <p class="ttd-date">Mancagar, {{ $tanggalSurat }}</p>
                <p class="ttd-role">{{ $jabatanTtd }}</p>
                <div class="ttd-image-wrap">
                    @if($isDocApproved)
                        @if($hasStempel)
                            <img src="{{ $stempelAbsPath }}" alt="Stempel Resmi Desa Mancagar" class="stempel-image">
                        @endif
                        @if($hasTtd)
                            <img src="{{ $ttdAbsPath }}" alt="Tanda Tangan {{ $namaTtd }}" class="ttd-image">
                        @endif
                    @else
                        <div class="ttd-draft-box">DRAF / BELUM DISETUJUI</div>
                    @endif
                </div>
                <p class="ttd-name">{{ $namaTtd }}</p>
            </td>
        </tr>
    </table>

    {{-- KODE QR & VERIFIKASI KEASLIAN DI POJOK KIRI BAWAH HALAMAN --}}
    @if($isDocApproved && !empty($qrDataUri) && !empty($verificationToken))
        <div class="pdf-verify-footer">
            <table class="verify-footer-table">
                <tr>
                    <td class="verify-qr-cell">
                        <img src="{{ $qrDataUri }}" alt="QR Verifikasi Surat" class="verify-qr">
                    </td>
                    <td>
                        <p class="verify-line">
                            Dokumen ini merupakan <strong>surat keterangan resmi yang diterbitkan secara elektronik</strong> oleh Pemerintah Desa Mancagar melalui Sistem Informasi Desa (SIDESA).
                        </p>
                        <p class="verify-line">
                            Pindai kode QR di samping untuk memeriksa keaslian dan status pengesahan dokumen ini secara daring.
                        </p>
                        <p class="verify-line">
                            Kode verifikasi: <span class="verify-code-strong">{{ $verificationToken }}</span>
                            &middot; Dicetak: {{ $waktuCetak }}
                        </p>
                    </td>
                </tr>
            </table>
        </div>
    @endif
</body>
</html>
