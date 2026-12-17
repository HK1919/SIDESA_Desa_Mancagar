<?php

namespace App\Http\Controllers;

use App\Models\ELearningModule;
use App\Models\ELearningQuiz;
use App\Services\QuizGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminELearningController extends Controller
{
    public function index()
    {
        $modules = ELearningModule::withCount(['quizzes', 'attempts'])
            ->orderBy('urutan')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('elearning.index', [
            'modules' => $modules,
        ]);
    }

    public function create()
    {
        return view('elearning.create', [
            'categories' => ELearningModule::CATEGORIES,
            'hasGeminiKey' => trim((string) config('services.gemini.key')) !== '',
        ]);
    }

    public function store(Request $request, QuizGeneratorService $quizGenerator)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'kategori' => 'required|string|max:80',
            'ringkasan' => 'required|string|max:600',
            'konten' => 'required|string',
            'urutan' => 'nullable|integer|min:0|max:999',
            'status' => 'required|in:published,draft',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $slug = $this->generateUniqueSlug($validated['judul']);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('elearning/thumbnails', 'public');
        }

        $pdfPath = null;
        if ($request->hasFile('file_pdf')) {
            $pdfPath = $request->file('file_pdf')->store('elearning/pdfs', 'public');
        }

        $module = ELearningModule::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'ringkasan' => $validated['ringkasan'],
            'konten' => $validated['konten'],
            'gambar' => $gambarPath,
            'file_pdf' => $pdfPath,
            'estimasi_menit' => ELearningModule::estimateReadingMinutes($validated['konten']),
            'urutan' => (int) ($validated['urutan'] ?? (ELearningModule::max('urutan') + 1)),
            'status' => $validated['status'],
        ]);

        $msg = 'Modul E-Learning berhasil ditambahkan.';
        if ($request->boolean('auto_generate_quiz', true)) {
            $gen = $quizGenerator->generateForModule($module, 10, true);
            $sumberLabel = $gen['source'] === 'ai' ? 'Gemini AI' : 'Generator Lokal';
            $msg .= " {$gen['count']} soal kuis otomatis dibuat ({$sumberLabel}).";
        }

        return redirect()->route('admin.elearning.quizzes', $module)->with('success', $msg);
    }

    public function edit(ELearningModule $elearning)
    {
        $elearning->loadCount('quizzes');

        return view('elearning.edit', [
            'module' => $elearning,
            'categories' => ELearningModule::CATEGORIES,
            'hasGeminiKey' => trim((string) config('services.gemini.key')) !== '',
        ]);
    }

    public function update(Request $request, ELearningModule $elearning, QuizGeneratorService $quizGenerator)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'kategori' => 'required|string|max:80',
            'ringkasan' => 'required|string|max:600',
            'konten' => 'required|string',
            'urutan' => 'nullable|integer|min:0|max:999',
            'status' => 'required|in:published,draft',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->boolean('hapus_gambar') && $elearning->gambar) {
            Storage::disk('public')->delete($elearning->gambar);
            $elearning->gambar = null;
        }
        if ($request->hasFile('gambar')) {
            if ($elearning->gambar) {
                Storage::disk('public')->delete($elearning->gambar);
            }
            $elearning->gambar = $request->file('gambar')->store('elearning/thumbnails', 'public');
        }

        if ($request->boolean('hapus_pdf') && $elearning->file_pdf) {
            Storage::disk('public')->delete($elearning->file_pdf);
            $elearning->file_pdf = null;
        }
        if ($request->hasFile('file_pdf')) {
            if ($elearning->file_pdf) {
                Storage::disk('public')->delete($elearning->file_pdf);
            }
            $elearning->file_pdf = $request->file('file_pdf')->store('elearning/pdfs', 'public');
        }

        $elearning->judul = $validated['judul'];
        $elearning->kategori = $validated['kategori'];
        $elearning->ringkasan = $validated['ringkasan'];
        $elearning->konten = $validated['konten'];
        $elearning->estimasi_menit = ELearningModule::estimateReadingMinutes($validated['konten']);
        $elearning->urutan = (int) ($validated['urutan'] ?? $elearning->urutan);
        $elearning->status = $validated['status'];
        $elearning->save();

        $msg = 'Modul E-Learning berhasil diperbarui.';
        if ($request->boolean('regenerate_quiz')) {
            $gen = $quizGenerator->generateForModule($elearning, 10, true);
            $sumberLabel = $gen['source'] === 'ai' ? 'Gemini AI' : 'Generator Lokal';
            $msg .= " {$gen['count']} soal kuis baru berhasil dibuat ({$sumberLabel}).";
        }

        return redirect()->route('admin.elearning.index')->with('success', $msg);
    }

    public function destroy(ELearningModule $elearning)
    {
        if ($elearning->gambar) {
            Storage::disk('public')->delete($elearning->gambar);
        }
        if ($elearning->file_pdf) {
            Storage::disk('public')->delete($elearning->file_pdf);
        }
        $elearning->delete();

        return redirect()->route('admin.elearning.index')->with('success', 'Modul E-Learning beserta kuisnya berhasil dihapus.');
    }

    public function quizzes(ELearningModule $elearning)
    {
        $elearning->load('quizzes');

        return view('elearning.quizzes', [
            'module' => $elearning,
            'hasGeminiKey' => trim((string) config('services.gemini.key')) !== '',
        ]);
    }

    public function generateQuizzes(ELearningModule $elearning, QuizGeneratorService $quizGenerator)
    {
        $gen = $quizGenerator->generateForModule($elearning, 10, true);
        $sumberLabel = $gen['source'] === 'ai' ? 'Gemini AI' : 'Generator Lokal';

        return redirect()->route('admin.elearning.quizzes', $elearning)
            ->with('success', "Berhasil membuat {$gen['count']} soal kuis otomatis menggunakan {$sumberLabel}.");
    }

    public function storeQuiz(Request $request, ELearningModule $elearning)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:600',
            'opsi_a' => 'required|string|max:480',
            'opsi_b' => 'required|string|max:480',
            'opsi_c' => 'required|string|max:480',
            'opsi_d' => 'required|string|max:480',
            'jawaban_benar' => 'required|in:a,b,c,d',
            'pembahasan' => 'nullable|string|max:500',
        ]);

        $nextOrder = ($elearning->quizzes()->max('urutan') ?? 0) + 1;

        ELearningQuiz::create([
            'module_id' => $elearning->id,
            'urutan' => $nextOrder,
            'pertanyaan' => $validated['pertanyaan'],
            'opsi_a' => $validated['opsi_a'],
            'opsi_b' => $validated['opsi_b'],
            'opsi_c' => $validated['opsi_c'],
            'opsi_d' => $validated['opsi_d'],
            'jawaban_benar' => $validated['jawaban_benar'],
            'pembahasan' => $validated['pembahasan'] ?? '',
            'sumber' => 'manual',
        ]);

        return redirect()->route('admin.elearning.quizzes', $elearning)
            ->with('success', 'Soal kuis manual berhasil ditambahkan.');
    }

    public function updateQuiz(Request $request, ELearningModule $elearning, ELearningQuiz $quiz)
    {
        abort_unless((int) $quiz->module_id === (int) $elearning->id, 404);

        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:600',
            'opsi_a' => 'required|string|max:480',
            'opsi_b' => 'required|string|max:480',
            'opsi_c' => 'required|string|max:480',
            'opsi_d' => 'required|string|max:480',
            'jawaban_benar' => 'required|in:a,b,c,d',
            'pembahasan' => 'nullable|string|max:500',
        ]);

        $quiz->update([
            'pertanyaan' => $validated['pertanyaan'],
            'opsi_a' => $validated['opsi_a'],
            'opsi_b' => $validated['opsi_b'],
            'opsi_c' => $validated['opsi_c'],
            'opsi_d' => $validated['opsi_d'],
            'jawaban_benar' => $validated['jawaban_benar'],
            'pembahasan' => $validated['pembahasan'] ?? '',
            'sumber' => 'manual',
        ]);

        return redirect()->route('admin.elearning.quizzes', $elearning)
            ->with('success', 'Soal kuis berhasil diperbarui.');
    }

    public function destroyQuiz(ELearningModule $elearning, ELearningQuiz $quiz)
    {
        abort_unless((int) $quiz->module_id === (int) $elearning->id, 404);
        $quiz->delete();

        return redirect()->route('admin.elearning.quizzes', $elearning)
            ->with('success', 'Soal kuis berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'modul-elearning';
        }
        $slug = $base;
        $counter = 2;
        while (ELearningModule::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }
        return $slug;
    }
}
