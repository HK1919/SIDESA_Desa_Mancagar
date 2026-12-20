<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nik',
        'name',
        'email',
        'no_hp',
        'wa_verified_at',
        'password',
        'has_custom_password',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'wa_verified_at' => 'datetime',
        'has_custom_password' => 'boolean',
    ];

    public function needsCitizenSecuritySetup(): bool
    {
        return $this->isUser() && (! $this->has_custom_password || empty($this->wa_verified_at) || empty($this->no_hp));
    }

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'nik', 'nik');
    }

    public function isAdmin()
    {
        return $this->level === 'admin';
    }

    public function isKarangTaruna()
    {
        return $this->level === 'karangtaruna';
    }

    public function isUser()
    {
        return $this->level === 'user';
    }

    /**
     * Format sandi bawaan desa: TempatLahir + TanggalLahir (DDMMYYYY), contoh: Kuningan11062004
     */
    public static function buildDefaultCitizenPassword(Penduduk $penduduk): string
    {
        $tempat = preg_replace('/[^a-zA-Z]/', '', trim((string) ($penduduk->tempat_lahir ?? '')));
        if ($tempat === '') {
            $tempat = 'Mancagar';
        }
        $tempatFormatted = ucfirst(strtolower($tempat));
        $tglFormatted = ! empty($penduduk->tanggal_lahir)
            ? Carbon::parse($penduduk->tanggal_lahir)->format('dmY')
            : '01012000';

        return $tempatFormatted . $tglFormatted;
    }

    public static function matchesDefaultCitizenPassword(Penduduk $penduduk, string $input): bool
    {
        $expected = strtolower(self::buildDefaultCitizenPassword($penduduk));
        $normalizedInput = strtolower(preg_replace('/\s+/', '', trim($input)));

        return $normalizedInput !== '' && hash_equals($expected, $normalizedInput);
    }

    public static function normalizeBirthPlace(?string $place): string
    {
        return strtolower(preg_replace('/[^a-zA-Z]/', '', trim((string) $place)));
    }
}
