<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    public const KATEGORI_DESA = 'desa';
    public const KATEGORI_KARANGTARUNA = 'karangtaruna';

    protected $table = 'agenda';

    protected $guarded = [];

    protected $primaryKey = 'id';

    protected $attributes = [
        'kategori' => self::KATEGORI_DESA,
    ];

    public function scopeDesa($query)
    {
        return $query->where('kategori', self::KATEGORI_DESA);
    }

    public function scopeKarangtaruna($query)
    {
        return $query->where('kategori', self::KATEGORI_KARANGTARUNA);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
