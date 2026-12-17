<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AparaturDesa extends Model
{
    use HasFactory;

    protected $table = 'aparatur_desas';

    protected $guarded = [];

    protected $casts = [
        'urutan' => 'integer',
        'is_active' => 'boolean',
    ];

    public const POSISI_OPTIONS = [
        'kepala_desa' => 'Pimpinan (Kepala Desa / Pj. Kepala Desa)',
        'sekretaris_desa' => 'Sekretaris Desa',
        'kaur' => 'Kepala Urusan (Kaur)',
        'kasi' => 'Kepala Seksi (Kasi)',
        'kadus' => 'Kepala Dusun (Kadus)',
    ];

    public const POSISI_ORDER = [
        'kepala_desa' => 1,
        'sekretaris_desa' => 2,
        'kaur' => 3,
        'kasi' => 4,
        'kadus' => 5,
    ];

    public function getPosisiLabelAttribute(): string
    {
        return self::POSISI_OPTIONS[$this->posisi] ?? ucfirst((string) $this->posisi);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->nama));
        $initials = '';
        foreach (array_slice(array_filter($parts), 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return $initials ?: 'AP';
    }

    public function scopeOrdered($query)
    {
        return $query
            ->orderByRaw("CASE posisi
                WHEN 'kepala_desa' THEN 1
                WHEN 'sekretaris_desa' THEN 2
                WHEN 'kaur' THEN 3
                WHEN 'kasi' THEN 4
                WHEN 'kadus' THEN 5
                ELSE 6 END")
            ->orderBy('urutan')
            ->orderBy('id');
    }
}
