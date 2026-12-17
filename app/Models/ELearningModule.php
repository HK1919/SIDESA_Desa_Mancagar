<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ELearningModule extends Model
{
    use HasFactory;

    protected $table = 'elearning_modules';

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'konten',
        'gambar',
        'file_pdf',
        'video_path',
        'estimasi_menit',
        'urutan',
        'status',
    ];

    public const CATEGORIES = [
        'Kesehatan',
        'Lingkungan',
        'Ekonomi & Keuangan',
        'Pertanian',
        'Literasi Digital',
        'Umum',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function quizzes()
    {
        return $this->hasMany(ELearningQuiz::class, 'module_id')->orderBy('urutan')->orderBy('id');
    }

    public function attempts()
    {
        return $this->hasMany(ELearningQuizAttempt::class, 'module_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public static function estimateReadingMinutes(string $html): int
    {
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($html))));
        $words = $plain === '' ? 0 : str_word_count($plain);
        return max(2, (int) ceil($words / 180));
    }
}
