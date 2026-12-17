<?php

namespace App\Services;

use App\Models\AparaturDesa;
use App\Models\KepalaDesa;
use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Str;

class SuratDocumentService
{
    public const DEFAULT_STEMPEL_RELATIVE = 'site-assets/stempel-desa-mancagar.png';

    public const TYPES = [
        'sktm' => [
            'model' => Surat::class,
            'view' => 'surat.cetak',
            'var' => 'surat',
            'label' => 'Surat Keterangan Tidak Mampu',
            'short' => 'SKTM',
            'kode' => '401',
            'filename' => 'surat_keterangan_tidak_mampu',
        ],
        'sku' => [
            'model' => Surat_KeteranganUsaha::class,
            'view' => 'surat_KeteranganUsaha.cetak',
            'var' => 'surat__KeteranganUsaha',
            'label' => 'Surat Keterangan Usaha',
            'short' => 'SKU',
            'kode' => '510',
            'filename' => 'surat_keterangan_usaha',
        ],
        'skd' => [
            'model' => Surat_KeteranganDomisili::class,
            'view' => 'surat_KeteranganDomisili.cetak',
            'var' => 'surat__KeteranganDomisili',
            'label' => 'Surat Keterangan Domisili',
            'short' => 'SKD',
            'kode' => '470',
            'filename' => 'surat_keterangan_domisili',
        ],
    ];

    public function ensureVerificationToken($doc): ?string
    {
        if (! $doc || ($doc->status ?? '') !== 'Approve') {
            return null;
        }

        if (! empty($doc->verification_token)) {
            return (string) $doc->verification_token;
        }

        $token = 'MNC-' . strtoupper(Str::random(12));
        $doc->verification_token = $token;
        $doc->save();

        return $token;
    }

    public function formatNomorSurat($doc, string $kodeSurat): string
    {
        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $createdAt = ! empty($doc->created_at) ? Carbon::parse($doc->created_at) : Carbon::now();
        $bulanRomawi = $romanMonths[(int) $createdAt->format('n')] ?? 'I';
        $tahunSurat = $createdAt->format('Y');
        $rawNo = trim((string) ($doc->no_surat ?? $doc->id ?? '1'));
        $noUrut = ctype_digit($rawNo) ? str_pad($rawNo, 3, '0', STR_PAD_LEFT) : $rawNo;

        return "{$kodeSurat} / {$noUrut} / {$bulanRomawi} / {$tahunSurat}";
    }

    public function resolveStempelAbsolutePath(?KepalaDesa $kepalaDesa): ?string
    {
        if ($kepalaDesa && ! empty($kepalaDesa->stempel)) {
            $customPath = public_path('storage/' . $kepalaDesa->stempel);
            if (file_exists($customPath)) {
                return $customPath;
            }
        }

        $defaultPath = public_path(self::DEFAULT_STEMPEL_RELATIVE);
        return file_exists($defaultPath) ? $defaultPath : null;
    }

    public function resolveStempelPublicUrl(?KepalaDesa $kepalaDesa): string
    {
        if ($kepalaDesa && ! empty($kepalaDesa->stempel) && file_exists(public_path('storage/' . $kepalaDesa->stempel))) {
            return asset('storage/' . $kepalaDesa->stempel);
        }

        return asset(self::DEFAULT_STEMPEL_RELATIVE);
    }

    public function generateQrDataUri(string $url): ?string
    {
        try {
            $options = new QROptions([
                'outputInterface' => QRGdImagePNG::class,
                'eccLevel' => EccLevel::M,
                'scale' => 4,
                'outputBase64' => true,
                'addQuietzone' => true,
                'quietzoneSize' => 2,
                'imageTransparent' => false,
            ]);

            return (new QRCode($options))->render($url);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function buildPdf(string $jenis, $doc)
    {
        $meta = self::TYPES[$jenis] ?? null;
        abort_if($meta === null, 404);

        $kepalaDesa = KepalaDesa::orderBy('id')->first();
        $jabatanKades = AparaturDesa::where('posisi', 'kepala_desa')
            ->where('is_active', true)
            ->value('jabatan') ?? 'Pj. Kepala Desa';

        $isApproved = ($doc->status ?? '') === 'Approve';
        $stempelAbsPath = $isApproved ? $this->resolveStempelAbsolutePath($kepalaDesa) : null;

        $verificationToken = null;
        $verificationUrl = null;
        $qrDataUri = null;

        if ($isApproved) {
            $verificationToken = $this->ensureVerificationToken($doc);
            if ($verificationToken) {
                $verificationUrl = route('surat.verifikasi', ['token' => $verificationToken]);
                $qrDataUri = $this->generateQrDataUri($verificationUrl);
            }
        }

        $pdf = Pdf::loadView($meta['view'], [
            $meta['var'] => $doc,
            'kepalaDesa' => $kepalaDesa,
            'jabatanKades' => $jabatanKades,
            'isApproved' => $isApproved,
            'stempelAbsPath' => $stempelAbsPath,
            'verificationToken' => $verificationToken,
            'verificationUrl' => $verificationUrl,
            'qrDataUri' => $qrDataUri,
        ])->setPaper('a4', 'portrait');

        return $pdf;
    }

    public function findDocumentByJenisAndId(string $jenis, $id): ?array
    {
        $meta = self::TYPES[$jenis] ?? null;
        if (! $meta) {
            return null;
        }

        $modelClass = $meta['model'];
        $doc = $modelClass::find($id);
        if (! $doc) {
            return null;
        }

        return [
            'jenis' => $jenis,
            'meta' => $meta,
            'doc' => $doc,
        ];
    }

    public function findDocumentByVerificationToken(string $token): ?array
    {
        $cleanToken = trim($token);
        if ($cleanToken === '') {
            return null;
        }

        foreach (self::TYPES as $jenis => $meta) {
            $modelClass = $meta['model'];
            $doc = $modelClass::where('verification_token', $cleanToken)->first();
            if ($doc) {
                return [
                    'jenis' => $jenis,
                    'meta' => $meta,
                    'doc' => $doc,
                    'nomor_surat' => $this->formatNomorSurat($doc, $meta['kode']),
                ];
            }
        }

        return null;
    }

    public function maskNik(?string $nik): string
    {
        $digits = preg_replace('/\D/', '', (string) $nik);
        if (strlen($digits) >= 10) {
            return substr($digits, 0, 6) . str_repeat('*', max(4, strlen($digits) - 10)) . substr($digits, -4);
        }
        return $digits !== '' ? $digits : '-';
    }
}
