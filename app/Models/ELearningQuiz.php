<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ELearningQuiz extends Model
{
    use HasFactory;

    protected $table = 'elearning_quizzes';

    protected $fillable = [
        'module_id',
        'urutan',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban_benar',
        'pembahasan',
        'sumber',
    ];

    public function module()
    {
        return $this->belongsTo(ELearningModule::class, 'module_id');
    }
}
