<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WargaPasswordOtp extends Model
{
    use HasFactory;

    protected $table = 'warga_password_otps';

    protected $fillable = [
        'user_id',
        'nik',
        'no_hp',
        'purpose',
        'otp_hash',
        'attempts',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
