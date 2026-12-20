<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    public const JENIS_SKTM = 'sktm';
    public const JENIS_SKU = 'sku';
    public const JENIS_SKD = 'skd';

    public const JENIS_LABELS = [
        self::JENIS_SKTM => 'Surat Keterangan Tidak Mampu',
        self::JENIS_SKU => 'Surat Keterangan Usaha',
        self::JENIS_SKD => 'Surat Keterangan Domisili',
    ];

    public const JENIS_KODES = [
        self::JENIS_SKTM => '401',
        self::JENIS_SKU => '510',
        self::JENIS_SKD => '470',
    ];

    protected $table = 'surat';

    protected $guarded = [];

    protected $attributes = [
        'jenis_surat' => self::JENIS_SKTM,
        'status' => 'Pending',
        'is_read' => false,
    ];

    public function scopeJenis($query, string $jenis)
    {
        return $query->where('jenis_surat', $jenis);
    }

    public function scopeSktm($query)
    {
        return $query->where('jenis_surat', self::JENIS_SKTM);
    }

    public function scopeSku($query)
    {
        return $query->where('jenis_surat', self::JENIS_SKU);
    }

    public function scopeSkd($query)
    {
        return $query->where('jenis_surat', self::JENIS_SKD);
    }

    public static function jenisFromLabel(?string $label): ?string
    {
        $normalized = trim((string) $label);
        foreach (self::JENIS_LABELS as $kode => $nama) {
            if (strcasecmp($normalized, $nama) === 0 || strcasecmp($normalized, $kode) === 0) {
                return $kode;
            }
        }

        return null;
    }

    public static function unreadCounts(): array
    {
        $counts = static::query()
            ->selectRaw('jenis_surat, COUNT(*) as total')
            ->where('is_read', false)
            ->groupBy('jenis_surat')
            ->pluck('total', 'jenis_surat');

        return [
            'surat_ktm' => (int) ($counts[self::JENIS_SKTM] ?? 0),
            'surat_ku' => (int) ($counts[self::JENIS_SKU] ?? 0),
            'surat_domisili' => (int) ($counts[self::JENIS_SKD] ?? 0),
        ];
    }

    public static function unreadNavbarData(int $limit = 10): array
    {
        return array_merge(static::unreadCounts(), [
            'notifications' => static::query()
                ->where('is_read', false)
                ->latest()
                ->limit($limit)
                ->get(),
        ]);
    }

    public function getPilihsuratAttribute(): string
    {
        return self::JENIS_LABELS[$this->jenis_surat] ?? 'Surat Keterangan';
    }

    public function getNamaJenisAttribute(): string
    {
        return $this->pilihsurat;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'nik', 'nik');
    }

    public function kepalaDesa()
    {
        return $this->belongsTo(KepalaDesa::class, 'id_kades');
    }
}
