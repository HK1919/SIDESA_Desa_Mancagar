@extends('constra_template.master')

@section('title', $title ?? ($module->judul . ' - E-Learning Desa Mancagar'))

@push('styles')
<style>
    .el-detail-section {
        padding: 44px 0 72px;
        background: #f8fafc;
    }

    .el-article-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        margin-bottom: 28px;
    }

    .el-article-header {
        background: linear-gradient(135deg, #1b365d 0%, #122744 100%);
        color: #ffffff;
        padding: 28px 30px;
        position: relative;
    }

    .el-article-header::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: #b45309;
    }

    .el-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(217, 119, 6, 0.22);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.45);
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 12px;
    }

    .el-article-title {
        color: #ffffff;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 12px;
    }

    .el-meta-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        font-size: 13px;
        color: #cbd5e1;
    }

    .el-meta-strip i {
        color: #fbbf24;
        margin-right: 4px;
    }

    .el-hero-img {
        width: 100%;
        max-height: 380px;
        object-fit: cover;
        display: block;
        border-bottom: 1px solid #e2e8f0;
    }

    .el-article-body {
        padding: 30px;
        color: #1e293b;
        font-size: 15.5px;
        line-height: 1.8;
    }

    .el-article-body h2,
    .el-article-body h3,
    .el-article-body h4 {
        color: #1b365d;
        font-weight: 800;
        margin-top: 24px;
        margin-bottom: 10px;
        line-height: 1.35;
    }

    .el-article-body h3 {
        font-size: 19px;
    }

    .el-article-body ul,
    .el-article-body ol {
        padding-left: 22px;
        margin-bottom: 16px;
    }

    .el-article-body li {
        margin-bottom: 8px;
    }

    .el-article-body blockquote {
        background: #f8fafc;
        border-left: 4px solid #b45309;
        padding: 14px 18px;
        border-radius: 0 10px 10px 0;
        color: #334155;
        margin: 18px 0;
    }

    .el-video-box {
        margin: 22px 0;
        background: #0f172a;
        border-radius: 12px;
        overflow: hidden;
    }

    .el-video-box video {
        width: 100%;
        max-height: 440px;
        display: block;
    }

    .el-pdf-card {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 12px;
        padding: 16px 20px;
        margin-top: 24px;
    }

    .el-pdf-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 44px;
        padding: 10px 18px;
        border-radius: 10px;
        background: #b91c1c;
        color: #ffffff;
        font-weight: 700;
        font-size: 13.5px;
        text-decoration: none;
    }

    .el-pdf-btn:hover {
        background: #991b1b;
        color: #ffffff;
        text-decoration: none;
    }

    /* Interactive Quiz Widget */
    .el-quiz-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.06);
        margin-bottom: 28px;
    }

    .el-quiz-top {
        background: #1b365d;
        color: #ffffff;
        padding: 20px 26px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .el-quiz-body {
        padding: 26px;
    }

    .el-progress-track {
        width: 100%;
        height: 10px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .el-progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #1b365d 0%, #b45309 100%);
        border-radius: 999px;
        width: 0%;
        transition: width 0.25s ease;
    }

    .el-q-question {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.5;
        margin-bottom: 18px;
    }

    .el-opt-list {
        display: grid;
        gap: 11px;
        margin-bottom: 18px;
    }

    .el-opt-btn {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
        min-height: 52px;
        text-align: left;
        padding: 13px 16px;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        font-size: 15px;
        line-height: 1.45;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease, transform 0.12s ease;
    }

    .el-opt-btn:hover:not(:disabled) {
        border-color: #1b365d;
        background: #f8fafc;
    }

    .el-opt-btn:disabled {
        cursor: default;
    }

    .el-opt-badge {
        flex: 0 0 28px;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #1b365d;
        font-weight: 800;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 1px;
    }

    .el-opt-btn.is-correct {
        border-color: #059669;
        background: #ecfdf5;
        color: #065f46;
        font-weight: 600;
    }

    .el-opt-btn.is-correct .el-opt-badge {
        background: #059669;
        color: #ffffff;
    }

    .el-opt-btn.is-wrong {
        border-color: #dc2626;
        background: #fef2f2;
        color: #991b1b;
    }

    .el-opt-btn.is-wrong .el-opt-badge {
        background: #dc2626;
        color: #ffffff;
    }

    .el-feedback-box {
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 18px;
        font-size: 14px;
        line-height: 1.6;
    }

    .el-feedback-box.correct {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .el-feedback-box.wrong {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .el-quiz-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        padding: 11px 22px;
        border-radius: 10px;
        background: #1b365d;
        color: #ffffff;
        border: none;
        font-weight: 700;
        font-size: 14.5px;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.16s ease;
    }

    .el-quiz-cta:hover {
        background: #b45309;
        color: #ffffff;
        text-decoration: none;
    }

    .el-quiz-cta-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        padding: 11px 18px;
        border-radius: 10px;
        background: #ffffff;
        color: #1b365d;
        border: 1.5px solid #cbd5e1;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
    }

    .el-quiz-cta-secondary:hover {
        border-color: #1b365d;
        color: #1b365d;
        text-decoration: none;
    }

    .el-score-circle {
        width: 118px;
        height: 118px;
        border-radius: 50%;
        background: #eff6ff;
        border: 6px solid #1b365d;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
    }

    .el-score-circle.high {
        background: #ecfdf5;
        border-color: #059669;
        color: #065f46;
    }

    .el-score-circle.mid {
        background: #fffbeb;
        border-color: #d97706;
        color: #92400e;
    }

    .el-score-circle.low {
        background: #fef2f2;
        border-color: #dc2626;
        color: #991b1b;
    }

    .el-sidebar-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        margin-bottom: 20px;
    }

    .el-related-item {
        display: block;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        margin-bottom: 10px;
        transition: border-color 0.16s ease, background 0.16s ease;
    }

    .el-related-item:hover {
        border-color: #1b365d;
        background: #f8fafc;
        text-decoration: none;
    }

    @media (max-width: 767px) {
        .el-detail-section {
            padding: 28px 0 56px;
        }
        .el-article-header,
        .el-article-body,
        .el-quiz-top,
        .el-quiz-body {
            padding: 20px 18px;
        }
        .el-article-title {
            font-size: 21px;
        }
        .el-q-question {
            font-size: 16.5px;
        }
    }
</style>
@endpush

@section('content')
<div id="banner-area" class="banner-area" style="background-image:url({{ asset('constra/images/banner/satu.jpg') }})">
    <div class="banner-text">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="banner-heading">
                        <h1 class="banner-title">{{ $module->judul }}</h1>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('elearning.index') }}">E-Learning</a></li>
                            <li class="breadcrumb-item active">{{ \Illuminate\Support\Str::limit($module->judul, 36) }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="el-detail-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <article class="el-article-card">
                    <div class="el-article-header">
                        <div class="el-cat-pill">
                            <i class="fa fa-bookmark" aria-hidden="true"></i> {{ $module->kategori }}
                        </div>
                        <h2 class="el-article-title">{{ $module->judul }}</h2>
                        <div class="el-meta-strip">
                            <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $module->estimasi_menit }} menit baca</span>
                            <span><i class="fa fa-question-circle" aria-hidden="true"></i> {{ $module->quizzes->count() }} Soal Kuis</span>
                            <span><i class="fa fa-users" aria-hidden="true"></i> {{ $totalAttempts }} peserta kuis</span>
                            @if($bestScore !== null)
                                <span><i class="fa fa-trophy" aria-hidden="true"></i> Skor Terbaik Anda: {{ $bestScore }}</span>
                            @endif
                        </div>
                    </div>

                    @if($module->gambar)
                        <img src="{{ asset('storage/' . $module->gambar) }}" alt="{{ $module->judul }}" class="el-hero-img">
                    @endif

                    <div class="el-article-body">
                        <p style="font-size: 16px; color: #334155; font-weight: 500; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 18px; margin-bottom: 22px;">
                            {{ $module->ringkasan }}
                        </p>

                        @if($module->video_path && file_exists(public_path($module->video_path)))
                            <div class="el-video-box">
                                <video controls preload="metadata">
                                    <source src="{{ asset($module->video_path) }}" type="video/mp4">
                                    Browser Anda tidak mendukung pemutaran video HTML5.
                                </video>
                            </div>
                        @endif

                        <div class="el-content-html">
                            {!! $module->konten !!}
                        </div>

                        @if($module->file_pdf)
                            <div class="el-pdf-card">
                                <div>
                                    <div style="font-weight: 800; color: #991b1b; font-size: 15px;">
                                        <i class="fa fa-file-pdf-o me-1" aria-hidden="true"></i> Lampiran Modul PDF Tersedia
                                    </div>
                                    <div style="font-size: 13px; color: #7f1d1d;">
                                        Unduh ringkasan materi ini agar dapat dibaca kembali secara offline.
                                    </div>
                                </div>
                                <a href="{{ asset('storage/' . $module->file_pdf) }}" target="_blank" rel="noopener" download class="el-pdf-btn">
                                    <i class="fa fa-download" aria-hidden="true"></i> Unduh PDF
                                </a>
                            </div>
                        @endif
                    </div>
                </article>

                {{-- Interactive 10-Question Quiz Widget --}}
                <section id="kuis-interaktif" class="el-quiz-card" aria-labelledby="quizHeading">
                    <div class="el-quiz-top">
                        <div>
                            <h3 id="quizHeading" style="color: #ffffff; font-size: 19px; font-weight: 800; margin: 0 0 2px;">
                                <i class="fa fa-trophy" style="color: #fbbf24; margin-right: 6px;" aria-hidden="true"></i>
                                Kuis Uji Pemahaman Materi
                            </h3>
                            <div style="font-size: 13px; color: #cbd5e1;">
                                Terbuka untuk umum tanpa login, langsung tampilkan pembahasan setiap soal.
                            </div>
                        </div>
                        <span id="quizLiveCounter" class="badge text-bg-warning text-dark px-3 py-2" style="font-size: 12.5px; border-radius: 999px;">
                            {{ $quizPayload->count() }} Soal Pilihan Ganda
                        </span>
                    </div>

                    <div class="el-quiz-body">
                        @if($quizPayload->count() > 0)
                            {{-- Start Screen --}}
                            <div id="quizStartView">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-8">
                                        <h4 style="font-size: 17px; font-weight: 800; color: #1b365d; margin-bottom: 8px;">
                                            Sudah selesai membaca materi di atas?
                                        </h4>
                                        <p style="font-size: 14px; color: #475569; margin-bottom: 12px; line-height: 1.65;">
                                            Uji pemahaman Anda lewat <strong>{{ $quizPayload->count() }} soal pilihan ganda interaktif</strong>. Urutan soal dan pilihan diacak agar seru diulang berkali-kali.
                                        </p>
                                        <div class="d-flex flex-wrap gap-3 small text-muted">
                                            <span><i class="fa fa-check-circle text-success me-1"></i> Umpan balik langsung</span>
                                            <span><i class="fa fa-lightbulb-o text-warning me-1"></i> Ada pembahasan singkat</span>
                                            @if(Auth::check())
                                                <span><i class="fa fa-user text-primary me-1"></i> Skor tersimpan ke akun Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <button type="button" id="btnStartQuiz" class="el-quiz-cta w-100">
                                            <i class="fa fa-play-circle" aria-hidden="true"></i> Mulai Kuis Sekarang
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Question Screen --}}
                            <div id="quizActiveView" class="d-none">
                                <div class="d-flex justify-content-between align-items-center mb-2 small fw-bold text-muted">
                                    <span id="quizStepLabel">Soal 1 dari {{ $quizPayload->count() }}</span>
                                    <span id="quizScorePill" style="color: #1b365d;">Benar: 0</span>
                                </div>
                                <div class="el-progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                    <div id="quizProgressFill" class="el-progress-fill"></div>
                                </div>

                                <div id="quizQuestionText" class="el-q-question"></div>
                                <div id="quizOptionsWrap" class="el-opt-list"></div>

                                <div id="quizFeedbackBox" class="el-feedback-box d-none" aria-live="polite"></div>

                                <div class="d-flex justify-content-end">
                                    <button type="button" id="btnNextQuestion" class="el-quiz-cta d-none">
                                        Soal Berikutnya <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Result Screen --}}
                            <div id="quizResultView" class="d-none text-center py-2">
                                <div id="resultScoreCircle" class="el-score-circle">
                                    <span id="resultScoreNumber" style="font-size: 32px; font-weight: 800; line-height: 1; font-variant-numeric: tabular-nums;">0</span>
                                    <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; margin-top: 4px;">Nilai Akhir</span>
                                </div>

                                <h4 id="resultPredikat" style="font-size: 21px; font-weight: 800; color: #1b365d; margin-bottom: 6px;"></h4>
                                <p id="resultSummaryText" style="font-size: 14.5px; color: #475569; margin-bottom: 8px;"></p>
                                <p id="resultSaveNote" class="small text-muted mb-4"></p>

                                <div class="d-flex flex-wrap justify-content-center gap-2">
                                    <button type="button" id="btnRetryQuiz" class="el-quiz-cta">
                                        <i class="fa fa-refresh" aria-hidden="true"></i> Ulangi Kuis
                                    </button>
                                    <a href="{{ route('elearning.index') }}" class="el-quiz-cta-secondary">
                                        <i class="fa fa-arrow-left" aria-hidden="true"></i> Pilih Modul Lain
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="fa fa-info-circle fa-2x mb-2 d-block"></i>
                                Kuis untuk materi ini sedang disiapkan oleh pengelola desa.
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            {{-- Right Sidebar --}}
            <aside class="col-lg-4">
                <div class="el-sidebar-card">
                    <h4 style="font-size: 16px; font-weight: 800; color: #1b365d; margin-bottom: 12px;">
                        Navigasi Cepat
                    </h4>
                    <div class="d-grid gap-2">
                        @if($quizPayload->count() > 0)
                            <a href="#kuis-interaktif" class="el-quiz-cta w-100">
                                <i class="fa fa-play-circle" aria-hidden="true"></i> Langsung ke Kuis ({{ $quizPayload->count() }} Soal)
                            </a>
                        @endif
                        <a href="{{ route('elearning.index') }}" class="el-quiz-cta-secondary w-100">
                            <i class="fa fa-arrow-left" aria-hidden="true"></i> Semua Modul E-Learning
                        </a>
                    </div>
                </div>

                @if($otherModules->count() > 0)
                    <div class="el-sidebar-card">
                        <h4 style="font-size: 16px; font-weight: 800; color: #1b365d; margin-bottom: 14px;">
                            Materi E-Learning Lainnya
                        </h4>
                        @foreach($otherModules as $other)
                            <a href="{{ route('elearning.show', $other->slug) }}" class="el-related-item">
                                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #b45309; margin-bottom: 4px;">
                                    {{ $other->kategori }}
                                </div>
                                <div style="font-size: 14.5px; font-weight: 700; color: #1b365d; line-height: 1.4; margin-bottom: 6px;">
                                    {{ $other->judul }}
                                </div>
                                <div style="font-size: 12px; color: #64748b;">
                                    <i class="fa fa-clock-o me-1"></i>{{ $other->estimasi_menit }} menit
                                    &nbsp;&bull;&nbsp;
                                    <i class="fa fa-question-circle me-1"></i>{{ $other->quizzes_count }} soal
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection

@push('script')
@if($quizPayload->count() > 0)
<script>
document.addEventListener('DOMContentLoaded', function () {
    var rawQuestions = @json($quizPayload);
    var submitUrl = @json(route('elearning.quiz.submit', $module->slug));
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    var startView = document.getElementById('quizStartView');
    var activeView = document.getElementById('quizActiveView');
    var resultView = document.getElementById('quizResultView');

    var btnStart = document.getElementById('btnStartQuiz');
    var btnNext = document.getElementById('btnNextQuestion');
    var btnRetry = document.getElementById('btnRetryQuiz');

    var stepLabel = document.getElementById('quizStepLabel');
    var scorePill = document.getElementById('quizScorePill');
    var progressFill = document.getElementById('quizProgressFill');
    var questionText = document.getElementById('quizQuestionText');
    var optionsWrap = document.getElementById('quizOptionsWrap');
    var feedbackBox = document.getElementById('quizFeedbackBox');
    var liveCounter = document.getElementById('quizLiveCounter');

    var resultCircle = document.getElementById('resultScoreCircle');
    var resultScoreNumber = document.getElementById('resultScoreNumber');
    var resultPredikat = document.getElementById('resultPredikat');
    var resultSummaryText = document.getElementById('resultSummaryText');
    var resultSaveNote = document.getElementById('resultSaveNote');

    var questions = [];
    var currentIndex = 0;
    var correctCount = 0;
    var answersMap = {};
    var answeredCurrent = false;
    var letters = ['A', 'B', 'C', 'D'];

    function shuffleArray(arr) {
        var copy = arr.slice();
        for (var i = copy.length - 1; i > 0; i--) {
            var j = Math.floor(Math.random() * (i + 1));
            var tmp = copy[i];
            copy[i] = copy[j];
            copy[j] = tmp;
        }
        return copy;
    }

    function startQuiz() {
        questions = shuffleArray(rawQuestions).map(function (q) {
            return {
                id: q.id,
                pertanyaan: q.pertanyaan,
                options: shuffleArray(q.options),
                answer: q.answer,
                pembahasan: q.pembahasan
            };
        });
        currentIndex = 0;
        correctCount = 0;
        answersMap = {};
        answeredCurrent = false;

        startView.classList.add('d-none');
        resultView.classList.add('d-none');
        activeView.classList.remove('d-none');

        renderQuestion();
    }

    function renderQuestion() {
        var q = questions[currentIndex];
        var total = questions.length;
        answeredCurrent = false;

        stepLabel.textContent = 'Soal ' + (currentIndex + 1) + ' dari ' + total;
        scorePill.textContent = 'Benar: ' + correctCount;
        liveCounter.textContent = 'Soal ' + (currentIndex + 1) + ' / ' + total;
        progressFill.style.width = Math.round(((currentIndex) / total) * 100) + '%';

        questionText.textContent = (currentIndex + 1) + '. ' + q.pertanyaan;
        optionsWrap.innerHTML = '';
        feedbackBox.classList.add('d-none');
        feedbackBox.className = 'el-feedback-box d-none';
        btnNext.classList.add('d-none');

        q.options.forEach(function (opt, idx) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'el-opt-btn';
            btn.setAttribute('data-key', opt.key);

            var badge = document.createElement('span');
            badge.className = 'el-opt-badge';
            badge.textContent = letters[idx] || opt.key.toUpperCase();

            var textSpan = document.createElement('span');
            textSpan.textContent = opt.text;

            btn.appendChild(badge);
            btn.appendChild(textSpan);

            btn.addEventListener('click', function () {
                handleAnswer(opt.key, btn);
            });

            optionsWrap.appendChild(btn);
        });
    }

    function handleAnswer(selectedKey, clickedBtn) {
        if (answeredCurrent) return;
        answeredCurrent = true;

        var q = questions[currentIndex];
        answersMap[q.id] = selectedKey;
        var isRight = selectedKey === q.answer;

        if (isRight) {
            correctCount++;
            scorePill.textContent = 'Benar: ' + correctCount;
        }

        var allBtns = optionsWrap.querySelectorAll('.el-opt-btn');
        allBtns.forEach(function (btn) {
            btn.disabled = true;
            var k = btn.getAttribute('data-key');
            if (k === q.answer) {
                btn.classList.add('is-correct');
            } else if (btn === clickedBtn && !isRight) {
                btn.classList.add('is-wrong');
            }
        });

        feedbackBox.classList.remove('d-none');
        feedbackBox.classList.add(isRight ? 'correct' : 'wrong');
        feedbackBox.innerHTML =
            '<div style="font-weight: 800; margin-bottom: 4px;">' +
            (isRight ? '<i class="fa fa-check-circle me-1"></i> Jawaban Benar!' : '<i class="fa fa-times-circle me-1"></i> Kurang Tepat') +
            '</div>' +
            '<div>' + escapeHtml(q.pembahasan) + '</div>';

        progressFill.style.width = Math.round(((currentIndex + 1) / questions.length) * 100) + '%';

        btnNext.innerHTML = (currentIndex + 1 < questions.length)
            ? 'Soal Berikutnya <i class="fa fa-arrow-right" aria-hidden="true"></i>'
            : 'Lihat Hasil Akhir <i class="fa fa-trophy" aria-hidden="true"></i>';
        btnNext.classList.remove('d-none');
    }

    function showResults() {
        var total = questions.length;
        var skor = Math.round((correctCount / total) * 100);
        var predikat = skor >= 80 ? 'Sangat Paham' : (skor >= 60 ? 'Cukup Paham' : 'Perlu Mengulang Materi');

        activeView.classList.add('d-none');
        resultView.classList.remove('d-none');
        liveCounter.textContent = 'Selesai: Nilai ' + skor;

        resultScoreNumber.textContent = skor;
        resultCircle.className = 'el-score-circle ' + (skor >= 80 ? 'high' : (skor >= 60 ? 'mid' : 'low'));
        resultPredikat.textContent = predikat;
        resultSummaryText.textContent = 'Anda menjawab benar ' + correctCount + ' dari ' + total + ' soal pada materi ini.';
        resultSaveNote.textContent = 'Menyimpan riwayat hasil kuis...';

        fetch(submitUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ answers: answersMap })
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data && data.success) {
                resultSaveNote.textContent = data.saved_to_account
                    ? 'Skor berhasil disimpan ke akun Anda.'
                    : 'Hasil percobaan Anda telah dicatat. Anda dapat mengulang kuis kapan saja.';
            } else {
                resultSaveNote.textContent = 'Kuis selesai. Anda dapat mengulang kuis kapan saja.';
            }
        })
        .catch(function () {
            resultSaveNote.textContent = 'Kuis selesai. Anda dapat mengulang kuis kapan saja.';
        });
    }

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(str || ''));
        return div.innerHTML;
    }

    if (btnStart) {
        btnStart.addEventListener('click', startQuiz);
    }

    if (btnNext) {
        btnNext.addEventListener('click', function () {
            if (currentIndex + 1 < questions.length) {
                currentIndex++;
                renderQuestion();
            } else {
                showResults();
            }
        });
    }

    if (btnRetry) {
        btnRetry.addEventListener('click', startQuiz);
    }
});
</script>
@endif
@endpush
