<?php

namespace App\Services;

use App\Models\ELearningModule;
use App\Models\ELearningQuiz;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class QuizGeneratorService
{
    public function generateForModule(ELearningModule $module, int $count = 10, bool $replaceExisting = true): array
    {
        $source = 'lokal';
        $items = $this->tryGenerateWithGemini($module, $count);

        if (count($items) >= $count) {
            $source = 'ai';
            $items = array_slice($items, 0, $count);
        } else {
            $items = $this->generateLocally($module, $count);
            $source = 'lokal';
        }

        DB::transaction(function () use ($module, $items, $source, $replaceExisting) {
            if ($replaceExisting) {
                $module->quizzes()->delete();
            }

            $startOrder = $replaceExisting ? 1 : (($module->quizzes()->max('urutan') ?? 0) + 1);

            foreach ($items as $idx => $item) {
                ELearningQuiz::create([
                    'module_id' => $module->id,
                    'urutan' => $startOrder + $idx,
                    'pertanyaan' => Str::limit(trim($item['pertanyaan']), 600, ''),
                    'opsi_a' => Str::limit(trim($item['opsi_a']), 480, ''),
                    'opsi_b' => Str::limit(trim($item['opsi_b']), 480, ''),
                    'opsi_c' => Str::limit(trim($item['opsi_c']), 480, ''),
                    'opsi_d' => Str::limit(trim($item['opsi_d']), 480, ''),
                    'jawaban_benar' => in_array($item['jawaban_benar'], ['a', 'b', 'c', 'd'], true) ? $item['jawaban_benar'] : 'a',
                    'pembahasan' => Str::limit(trim($item['pembahasan'] ?? ''), 500, ''),
                    'sumber' => $source,
                ]);
            }
        });

        return [
            'count' => count($items),
            'source' => $source,
        ];
    }

    private function tryGenerateWithGemini(ELearningModule $module, int $count): array
    {
        $apiKey = trim((string) config('services.gemini.key'));
        if ($apiKey === '') {
            return [];
        }

        $model = config('services.gemini.model', 'gemini-2.0-flash');
        $plainContent = $this->cleanText($module->konten);
        $excerpt = Str::limit($plainContent, 7500, '');

        $prompt = "Buatkan tepat {$count} soal kuis pilihan ganda dalam bahasa Indonesia yang menarik, edukatif, dan mudah dipahami masyarakat desa berdasarkan materi berikut.\n"
            . "Judul: {$module->judul}\n"
            . "Kategori: {$module->kategori}\n"
            . "Ringkasan: {$module->ringkasan}\n"
            . "Materi:\n{$excerpt}\n\n"
            . "Kembalikan HANYA array JSON valid tanpa markdown dengan struktur setiap elemen:\n"
            . '[{"pertanyaan":"...","opsi_a":"...","opsi_b":"...","opsi_c":"...","opsi_d":"...","jawaban_benar":"a","pembahasan":"..."}]'
            . "\nNilai jawaban_benar harus huruf kecil a, b, c, atau d dan variasikan posisinya.";

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
            $response = Http::timeout(25)->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.4,
                    'responseMimeType' => 'application/json',
                ],
            ]);

            if (!$response->successful()) {
                Log::warning('Gemini quiz generation HTTP error: ' . $response->status());
                return [];
            }

            $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
            $rawText = trim((string) $rawText);
            $rawText = preg_replace('/^```json\s*|\s*```$/i', '', $rawText);
            $decoded = json_decode($rawText, true);

            if (!is_array($decoded)) {
                return [];
            }

            $valid = [];
            foreach ($decoded as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $ans = strtolower(trim((string) ($row['jawaban_benar'] ?? '')));
                if (
                    empty($row['pertanyaan']) ||
                    empty($row['opsi_a']) ||
                    empty($row['opsi_b']) ||
                    empty($row['opsi_c']) ||
                    empty($row['opsi_d']) ||
                    !in_array($ans, ['a', 'b', 'c', 'd'], true)
                ) {
                    continue;
                }
                $valid[] = [
                    'pertanyaan' => trim((string) $row['pertanyaan']),
                    'opsi_a' => trim((string) $row['opsi_a']),
                    'opsi_b' => trim((string) $row['opsi_b']),
                    'opsi_c' => trim((string) $row['opsi_c']),
                    'opsi_d' => trim((string) $row['opsi_d']),
                    'jawaban_benar' => $ans,
                    'pembahasan' => trim((string) ($row['pembahasan'] ?? '')),
                ];
            }

            return $valid;
        } catch (\Throwable $e) {
            Log::warning('Gemini quiz generation fallback to local: ' . $e->getMessage());
            return [];
        }
    }

    public function generateLocally(ELearningModule $module, int $count = 10): array
    {
        $html = (string) $module->konten;
        $judul = trim((string) $module->judul);
        $kategori = trim((string) $module->kategori);
        $ringkasan = trim((string) $module->ringkasan);

        $listItems = $this->extractListItems($html);
        $headings = $this->extractHeadings($html);
        $sentences = $this->extractSentences($this->cleanText($html));

        $questions = [];
        $usedQuestions = [];

        // 1. Soal dari poin berformat "Istilah: Penjelasan"
        $labeledPoints = [];
        foreach ($listItems as $li) {
            if (preg_match('/^([^:]{3,60}):\s*(.{15,240})$/u', $li, $m)) {
                $labeledPoints[] = [
                    'label' => trim($m[1]),
                    'desc' => trim($m[2]),
                ];
            }
        }

        $genericWrongDescriptions = [
            'Mengabaikan prosedur keamanan dan kebersihan yang dianjurkan dalam materi desa',
            'Menunda seluruh langkah pelaksanaan tanpa perencanaan dan evaluasi bersama',
            'Menggunakan cara yang bertentangan dengan panduan resmi masyarakat desa',
            'Tidak melakukan pencatatan maupun pemantauan berkala terhadap hasilnya',
            'Membiarkan permasalahan lingkungan dan keluarga tanpa penanganan tepat',
        ];

        foreach ($labeledPoints as $idx => $pt) {
            if (count($questions) >= $count) {
                break;
            }
            $distractors = [];
            foreach ($labeledPoints as $otherIdx => $other) {
                if ($otherIdx !== $idx && Str::lower($other['desc']) !== Str::lower($pt['desc'])) {
                    $distractors[] = Str::limit($other['desc'], 150);
                }
            }
            shuffle($distractors);
            $distractors = array_slice($distractors, 0, 3);
            foreach ($genericWrongDescriptions as $fallback) {
                if (count($distractors) >= 3) {
                    break;
                }
                $distractors[] = $fallback;
            }

            $qText = 'Berdasarkan materi "' . $judul . '", penjelasan yang paling tepat mengenai "' . $pt['label'] . '" adalah:';
            if (!isset($usedQuestions[$qText])) {
                $usedQuestions[$qText] = true;
                $questions[] = $this->buildMcq(
                    $qText,
                    Str::limit($pt['desc'], 150),
                    $distractors,
                    'Dalam materi dijelaskan bahwa ' . $pt['label'] . ': ' . $pt['desc']
                );
            }
        }

        // 2. Soal pernyataan benar dari poin daftar lainnya
        $genericFalseStatements = [
            'Materi ini menyarankan warga mengabaikan kebersihan dan keteraturan di lingkungan rumah',
            'Penerapan materi ini tidak memerlukan peran aktif anggota keluarga maupun masyarakat',
            'Langkah yang dibahas dalam modul ini dilarang diterapkan di kehidupan sehari-hari',
            'Kegiatan ini hanya boleh dilakukan tanpa mengikuti panduan dasar yang telah dijelaskan',
            'Tujuan utama modul ini adalah menghambat kemandirian dan kesejahteraan warga desa',
            'Semua tahapan dalam modul boleh dilewati tanpa memperhatikan dampak bagi keluarga',
        ];

        foreach ($listItems as $li) {
            if (count($questions) >= $count) {
                break;
            }
            if (mb_strlen($li) < 22 || mb_strlen($li) > 190) {
                continue;
            }
            $qText = 'Manakah poin atau praktik yang sesuai dengan panduan pada materi "' . $judul . '"?';
            $variant = count($questions) + 1;
            if (isset($usedQuestions[$qText])) {
                $qText = 'Pernyataan berikut yang benar sesuai isi pembahasan "' . $judul . '" (bagian ' . $variant . ') adalah:';
            }
            if (!isset($usedQuestions[$qText])) {
                $usedQuestions[$qText] = true;
                $wrongPool = $genericFalseStatements;
                shuffle($wrongPool);
                $questions[] = $this->buildMcq(
                    $qText,
                    Str::limit($li, 155),
                    array_slice($wrongPool, 0, 3),
                    'Poin tersebut merupakan salah satu bagian penting yang dibahas dalam modul ' . $judul . '.'
                );
            }
        }

        // 3. Soal melengkapi kalimat kunci (cloze) dari kalimat informatif materi
        $allKeywords = $this->extractKeywords($this->cleanText($html) . ' ' . $ringkasan);
        $fallbackWords = ['kebersihan', 'keluarga', 'masyarakat', 'kesehatan', 'lingkungan', 'perencanaan', 'kegiatan', 'panduan'];

        foreach ($sentences as $sentence) {
            if (count($questions) >= $count) {
                break;
            }
            if (mb_strlen($sentence) < 45 || mb_strlen($sentence) > 210) {
                continue;
            }
            $sentenceWords = $this->extractKeywords($sentence);
            if (empty($sentenceWords)) {
                continue;
            }
            $targetWord = $sentenceWords[0];
            $masked = preg_replace('/\b' . preg_quote($targetWord, '/') . '\b/iu', '__________', $sentence, 1);
            if ($masked === $sentence) {
                continue;
            }

            $distractors = array_values(array_filter($allKeywords, function ($w) use ($targetWord) {
                return Str::lower($w) !== Str::lower($targetWord);
            }));
            shuffle($distractors);
            $distractors = array_slice($distractors, 0, 3);
            foreach ($fallbackWords as $fw) {
                if (count($distractors) >= 3) {
                    break;
                }
                if (Str::lower($fw) !== Str::lower($targetWord) && !in_array($fw, $distractors, true)) {
                    $distractors[] = $fw;
                }
            }

            $qText = 'Lengkapi pernyataan berikut sesuai materi "' . $judul . '": "' . $masked . '"';
            if (!isset($usedQuestions[$qText])) {
                $usedQuestions[$qText] = true;
                $questions[] = $this->buildMcq(
                    $qText,
                    ucfirst($targetWord),
                    array_map('ucfirst', array_slice($distractors, 0, 3)),
                    'Kata yang tepat untuk melengkapi kalimat tersebut adalah "' . $targetWord . '".'
                );
            }
        }

        // 4. Soal penguatan topik, kategori, subbab, dan pemahaman umum agar selalu genap $count soal
        $otherCategories = array_values(array_filter(ELearningModule::CATEGORIES, function ($c) use ($kategori) {
            return Str::lower($c) !== Str::lower($kategori);
        }));
        shuffle($otherCategories);

        $supplemental = [];
        if ($kategori !== '' && count($otherCategories) >= 3) {
            $supplemental[] = $this->buildMcq(
                'Modul "' . $judul . '" pada E-Learning Desa Mancagar termasuk dalam kategori:',
                $kategori,
                array_slice($otherCategories, 0, 3),
                'Modul "' . $judul . '" dikelompokkan dalam kategori ' . $kategori . '.'
            );
        }

        if ($ringkasan !== '') {
            $supplemental[] = $this->buildMcq(
                'Apa fokus pembahasan utama dari modul "' . $judul . '"?',
                Str::limit($ringkasan, 155),
                array_slice($genericFalseStatements, 0, 3),
                'Ringkasan utama modul ini membahas: ' . Str::limit($ringkasan, 160)
            );
        }

        foreach ($headings as $heading) {
            $supplemental[] = $this->buildMcq(
                'Manakah subtopik yang dibahas secara langsung di dalam modul "' . $judul . '"?',
                $heading,
                [
                    'Teknik perakitan pesawat terbang komersial',
                    'Sejarah perbankan internasional abad ke-18',
                    'Pemrograman satelit luar angkasa tingkat lanjut',
                ],
                'Subtopik "' . $heading . '" merupakan salah satu bahasan inti dalam modul ini.'
            );
        }

        $supplemental[] = $this->buildMcq(
            'Siapa saja yang dapat menerapkan manfaat pembelajaran dari modul "' . $judul . '"?',
            'Masyarakat umum, keluarga, dan warga Desa Mancagar dalam kehidupan sehari-hari',
            [
                'Hanya peneliti di laboratorium luar negeri',
                'Hanya petugas kantor pada hari libur nasional',
                'Tidak dapat diterapkan secara langsung di lingkungan rumah',
            ],
            'Modul E-Learning SIDESA disusun secara praktis agar mudah diterapkan warga maupun masyarakat umum.'
        );

        $supplemental[] = $this->buildMcq(
            'Langkah paling bijak setelah mempelajari modul "' . $judul . '" adalah:',
            'Mempraktikkan langkah yang dipelajari secara konsisten dan membagikannya kepada keluarga',
            [
                'Melupakan seluruh panduan segera setelah selesai membaca',
                'Menyimpan materi tanpa pernah mencoba menerapkannya',
                'Menolak berdiskusi mengenai manfaatnya bersama lingkungan sekitar',
            ],
            'Tujuan pembelajaran masyarakat desa adalah penerapan nyata agar membawa manfaat bagi keluarga dan lingkungan.'
        );

        $supplemental[] = $this->buildMcq(
            'Mengapa penting memahami isi materi "' . $judul . '" sebelum mempraktikkannya?',
            'Agar setiap tahapan dilakukan dengan benar, aman, dan memberikan hasil optimal',
            [
                'Agar pekerjaan menjadi semakin rumit dan memakan biaya tinggi',
                'Supaya tahapan penting bisa dilewati begitu saja',
                'Hanya sebagai syarat formalitas tanpa dampak nyata',
            ],
            'Pemahaman konsep dasar membantu penerapan langkah yang aman dan efektif.'
        );

        foreach ($supplemental as $sup) {
            if (count($questions) >= $count) {
                break;
            }
            $questions[] = $sup;
        }

        // Jaga-jaga bila materi benar-benar sangat singkat
        $padIndex = 1;
        while (count($questions) < $count) {
            $questions[] = $this->buildMcq(
                'Evaluasi pemahaman #' . $padIndex . ': Apa sikap terbaik dalam mengikuti pembelajaran "' . $judul . '"?',
                'Membaca materi dengan saksama dan menerapkan poin utamanya secara bertahap',
                [
                    'Melewatkan seluruh isi materi tanpa memahami tujuannya',
                    'Mengabaikan panduan keselamatan dan kebersihan yang dianjurkan',
                    'Tidak mengevaluasi hasil penerapan di lingkungan sekitar',
                ],
                'Membaca dengan teliti dan menerapkan materi secara bertahap membantu hasil pembelajaran lebih optimal.'
            );
            $padIndex++;
        }

        return array_slice($questions, 0, $count);
    }

    private function buildMcq(string $question, string $correct, array $distractors, string $explanation): array
    {
        $options = [
            ['text' => trim($correct), 'correct' => true],
        ];

        foreach ($distractors as $d) {
            $cleanD = trim((string) $d);
            if ($cleanD !== '' && Str::lower($cleanD) !== Str::lower(trim($correct))) {
                $options[] = ['text' => $cleanD, 'correct' => false];
            }
            if (count($options) >= 4) {
                break;
            }
        }

        $emergency = [
            'Tidak sesuai dengan panduan pada materi ini',
            'Bertentangan dengan prinsip pembelajaran masyarakat desa',
            'Tidak termasuk dalam pembahasan modul',
        ];
        foreach ($emergency as $em) {
            if (count($options) >= 4) {
                break;
            }
            $options[] = ['text' => $em, 'correct' => false];
        }

        shuffle($options);
        $letters = ['a', 'b', 'c', 'd'];
        $answerLetter = 'a';
        foreach ($options as $i => $opt) {
            if ($opt['correct']) {
                $answerLetter = $letters[$i];
                break;
            }
        }

        return [
            'pertanyaan' => $question,
            'opsi_a' => $options[0]['text'],
            'opsi_b' => $options[1]['text'],
            'opsi_c' => $options[2]['text'],
            'opsi_d' => $options[3]['text'],
            'jawaban_benar' => $answerLetter,
            'pembahasan' => $explanation,
        ];
    }

    private function cleanText(string $html): string
    {
        $spaced = preg_replace('/<\/(p|li|h[1-6]|div|br|tr)>/i', '. ', $html);
        $plain = strip_tags(html_entity_decode((string) $spaced, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $plain = preg_replace('/\s+/', ' ', $plain);
        $plain = preg_replace('/([.!?])\s*\./', '$1', (string) $plain);
        return trim((string) $plain);
    }

    private function extractListItems(string $html): array
    {
        preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $html, $matches);
        $items = [];
        foreach ($matches[1] ?? [] as $raw) {
            $clean = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
            if (mb_strlen($clean) >= 12) {
                $items[] = $clean;
            }
        }
        return array_values(array_unique($items));
    }

    private function extractHeadings(string $html): array
    {
        preg_match_all('/<h[2-4][^>]*>(.*?)<\/h[2-4]>/is', $html, $matches);
        $items = [];
        foreach ($matches[1] ?? [] as $raw) {
            $clean = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
            if (mb_strlen($clean) >= 6 && mb_strlen($clean) <= 100) {
                $items[] = $clean;
            }
        }
        return array_values(array_unique($items));
    }

    private function extractSentences(string $text): array
    {
        $parts = preg_split('/(?<=[.!?])\s+/', $text);
        $sentences = [];
        foreach ($parts ?: [] as $p) {
            $p = trim($p);
            if (mb_strlen($p) >= 40) {
                $sentences[] = $p;
            }
        }
        return array_values(array_unique($sentences));
    }

    private function extractKeywords(string $text): array
    {
        $stopwords = [
            'dengan', 'adalah', 'sebagai', 'untuk', 'dalam', 'dapat', 'bahwa', 'secara',
            'seperti', 'karena', 'melalui', 'setiap', 'hingga', 'antara', 'sehingga',
            'berikut', 'menjadi', 'memiliki', 'dilakukan', 'merupakan', 'terhadap',
            'maupun', 'selama', 'sebelum', 'setelah', 'ketika', 'namun', 'tetapi',
            'sangat', 'paling', 'banyak', 'semua', 'tidak', 'belum', 'harus', 'perlu',
        ];

        preg_match_all('/\b[a-zA-Z]{6,18}\b/u', Str::lower($text), $matches);
        $counts = [];
        foreach ($matches[0] ?? [] as $word) {
            if (in_array($word, $stopwords, true)) {
                continue;
            }
            $counts[$word] = ($counts[$word] ?? 0) + 1;
        }
        arsort($counts);
        return array_keys($counts);
    }
}
