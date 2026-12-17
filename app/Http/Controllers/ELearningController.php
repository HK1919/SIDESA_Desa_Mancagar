<?php

namespace App\Http\Controllers;

use App\Models\ELearningModule;
use App\Models\ELearningQuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ELearningController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $query = ELearningModule::published()
            ->withCount('quizzes')
            ->orderBy('urutan')
            ->orderByDesc('created_at');

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', '%' . $keyword . '%')
                    ->orWhere('ringkasan', 'like', '%' . $keyword . '%')
                    ->orWhere('kategori', 'like', '%' . $keyword . '%');
            });
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $modules = $query->get();
        $categories = ELearningModule::published()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('frontend.e-learning', [
            'title' => 'E-Learning Masyarakat - Desa Mancagar',
            'modules' => $modules,
            'categories' => $categories,
            'keyword' => $keyword,
            'activeKategori' => $kategori,
        ]);
    }

    public function show(string $slug)
    {
        $module = ELearningModule::published()
            ->with('quizzes')
            ->where('slug', $slug)
            ->firstOrFail();

        $otherModules = ELearningModule::published()
            ->withCount('quizzes')
            ->where('id', '!=', $module->id)
            ->orderBy('urutan')
            ->limit(3)
            ->get();

        $bestScore = null;
        if (Auth::check()) {
            $bestScore = ELearningQuizAttempt::where('module_id', $module->id)
                ->where('user_id', Auth::id())
                ->max('skor');
        }

        $totalAttempts = ELearningQuizAttempt::where('module_id', $module->id)->count();

        $quizPayload = $module->quizzes->map(function ($q) {
            return [
                'id' => $q->id,
                'pertanyaan' => $q->pertanyaan,
                'options' => [
                    ['key' => 'a', 'text' => $q->opsi_a],
                    ['key' => 'b', 'text' => $q->opsi_b],
                    ['key' => 'c', 'text' => $q->opsi_c],
                    ['key' => 'd', 'text' => $q->opsi_d],
                ],
                'answer' => $q->jawaban_benar,
                'pembahasan' => $q->pembahasan ?: 'Jawaban ini sesuai dengan pembahasan pada materi.',
            ];
        })->values();

        return view('frontend.elearning.show', [
            'title' => $module->judul . ' - E-Learning Desa Mancagar',
            'module' => $module,
            'otherModules' => $otherModules,
            'bestScore' => $bestScore,
            'totalAttempts' => $totalAttempts,
            'quizPayload' => $quizPayload,
        ]);
    }

    public function hidupSehat()
    {
        return $this->show('hidup-sehat');
    }

    public function pengolahanSampah()
    {
        return $this->show('pengolahan-sampah');
    }

    public function manajemenKeuangan()
    {
        return $this->show('manajemen-keuangan');
    }

    public function submitQuiz(Request $request, string $slug)
    {
        $module = ELearningModule::published()
            ->with('quizzes')
            ->where('slug', $slug)
            ->firstOrFail();

        $validated = $request->validate([
            'answers' => 'required|array|min:1',
            'answers.*' => 'required|string|in:a,b,c,d',
        ]);

        $quizzes = $module->quizzes;
        $totalSoal = $quizzes->count();
        if ($totalSoal === 0) {
            return response()->json(['success' => false, 'message' => 'Kuis belum tersedia.'], 422);
        }

        $benar = 0;
        foreach ($quizzes as $quiz) {
            $userAns = strtolower((string) ($validated['answers'][$quiz->id] ?? ''));
            if ($userAns === $quiz->jawaban_benar) {
                $benar++;
            }
        }

        $skor = (int) round(($benar / $totalSoal) * 100);

        ELearningQuizAttempt::create([
            'module_id' => $module->id,
            'user_id' => Auth::id(),
            'nama_peserta' => Auth::check() ? Auth::user()->name : 'Pengunjung Umum',
            'skor' => $skor,
            'jumlah_benar' => $benar,
            'total_soal' => $totalSoal,
        ]);

        if ($skor >= 80) {
            $predikat = 'Sangat Paham';
        } elseif ($skor >= 60) {
            $predikat = 'Cukup Paham';
        } else {
            $predikat = 'Perlu Mengulang Materi';
        }

        return response()->json([
            'success' => true,
            'skor' => $skor,
            'jumlah_benar' => $benar,
            'total_soal' => $totalSoal,
            'predikat' => $predikat,
            'saved_to_account' => Auth::check(),
        ]);
    }
}
