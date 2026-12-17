<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ELearningQuizAttempt extends Model
{
    use HasFactory;

    protected $table = 'elearning_quiz_attempts';

    protected $fillable = [
        'module_id',
        'user_id',
        'nama_peserta',
        'skor',
        'jumlah_benar',
        'total_soal',
    ];

    public function module()
    {
        return $this->belongsTo(ELearningModule::class, 'module_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
