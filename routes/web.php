<?php

use App\Http\Controllers\AdminELearningController;
use App\Http\Controllers\AdminWargaRegistrationController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AgendaKarangtarunaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\StaffPasswordResetController;
use App\Http\Controllers\Auth\UserRegisterController;
use App\Http\Controllers\Auth\WargaPasswordResetController;
use App\Http\Controllers\Auth\WargaSetupController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ELearningController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\KepaladesaControler;
use App\Http\Controllers\Navbar_Controller;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\PotensiDesaController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StrukturDesaController;
use App\Http\Controllers\Surat_KeteranganDomisiliController;
use App\Http\Controllers\Surat_KeteranganUsahaController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\TampilanuserController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::get('/kontak', function () {
    return view('frontend/kontak', [
        'title' => 'Kontak kami',
    ]);
});

Route::get('/panduan', function () {
    return view('frontend/panduan', [
        'title' => 'Panduan kami',
    ]);
});

Route::get('/e-learning', [ELearningController::class, 'index'])->name('elearning.index');
Route::get('/e-learning/hidup-sehat', [ELearningController::class, 'hidupSehat'])->name('elearning.hidup-sehat');
Route::get('/e-learning/pengolahan-sampah', [ELearningController::class, 'pengolahanSampah'])->name('elearning.pengolahan-sampah');
Route::get('/e-learning/manajemen-keuangan', [ELearningController::class, 'manajemenKeuangan'])->name('elearning.manajemen-keuangan');
Route::get('/e-learning/{slug}', [ELearningController::class, 'show'])->name('elearning.show');
Route::post('/e-learning/{slug}/quiz/submit', [ELearningController::class, 'submitQuiz'])->name('elearning.quiz.submit');

Route::get('/visimisi', function () {
    return view('frontend/visimisi', [
        'title' => 'Visi dan Misi',
    ]);
});

// Autentikasi Warga & Pengelola (endpoint eksplisit tanpa route reset legacy)
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Register User Only
Route::get('/register/user', [UserRegisterController::class, 'showRegisterForm'])->name('register.user');
Route::post('/register/user', [UserRegisterController::class, 'register'])->name('register.user.submit');

// Reset Kata Sandi Warga Mandiri via OTP WhatsApp (Fonnte)
Route::post('/lupa-sandi/kirim-otp', [WargaPasswordResetController::class, 'sendOtp'])
    ->middleware('throttle:10,1')
    ->name('warga.password.otp.send');
Route::post('/lupa-sandi/verifikasi-reset', [WargaPasswordResetController::class, 'verifyAndReset'])
    ->middleware('throttle:10,1')
    ->name('warga.password.otp.verify');

// Reset Kata Sandi Pengelola via Tautan Email (Berlaku 30 Menit)
Route::post('/pengelola/lupa-sandi', [StaffPasswordResetController::class, 'sendResetLink'])
    ->middleware('throttle:5,1')
    ->name('staff.password.email');
Route::get('/pengelola/reset-sandi/{token}', [StaffPasswordResetController::class, 'showResetForm'])
    ->middleware('guest')
    ->name('staff.password.reset');
Route::post('/pengelola/reset-sandi', [StaffPasswordResetController::class, 'resetPassword'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('staff.password.update');

// Route layanan surat & pencarian NIK otomatis (wajib login semua peran)
Route::group(['middleware' => ['auth']], function () {
    // Penyiapan keamanan wajib 1x (verifikasi WA OTP + sandi pribadi)
    Route::get('akun-warga/penyiapan', [WargaSetupController::class, 'show'])->name('warga.setup.show');
    Route::post('akun-warga/penyiapan/kirim-otp', [WargaSetupController::class, 'sendWaOtp'])
        ->middleware('throttle:10,1')
        ->name('warga.setup.send-otp');
    Route::post('akun-warga/penyiapan/verifikasi-wa', [WargaSetupController::class, 'verifyWaOtp'])
        ->middleware('throttle:10,1')
        ->name('warga.setup.verify-otp');
    Route::post('akun-warga/penyiapan/simpan-sandi', [WargaSetupController::class, 'completePasswordSetup'])
        ->name('warga.setup.password');
    Route::post('akun-warga/penyiapan/batal', [WargaSetupController::class, 'cancel'])
        ->name('warga.setup.cancel');

    Route::get('surat', [TampilanuserController::class, 'surat'])->name('surat');
    Route::post('store', [TampilanuserController::class, 'store'])->name('suratsimpan');
    Route::post('surat/ganti-password', [TampilanuserController::class, 'updatePasswordWarga'])->name('surat.warga.password');
    Route::get('surat/unduh/{jenis}/{id}', [TampilanuserController::class, 'unduhSuratWarga'])
        ->name('surat.warga.unduh')
        ->whereIn('jenis', ['sktm', 'sku', 'skd'])
        ->whereNumber('id');
    Route::get('penduduk/{nik}', [PendudukController::class, 'ajax'])->where('nik', '[0-9]+');
});

// Verifikasi publik keaslian surat via QR Code (tanpa login)
Route::get('/verifikasi-surat/{token}', [TampilanuserController::class, 'verifikasiSurat'])->name('surat.verifikasi');

// ini route untuk halaman user frontend
Route::get('/', [TampilanuserController::class, 'index'])->name('indexuser');
Route::get('berita/{slug}', [TampilanuserController::class, 'detail_berita'])->name('berita_detail')->where('slug', '^(?!index$|create$).*');
Route::get('/userberita', [TampilanuserController::class, 'main_berita'])->name('berita_main');
Route::get('/aparatur', [TampilanuserController::class, 'aparatur'])->name('aparatur');
Route::get('/useragenda', [TampilanuserController::class, 'main_agenda'])->name('agenda_main');
Route::get('agenda/{judul}', [TampilanuserController::class, 'detail_agenda'])->name('agenda_detail')->where('judul', '^(?!index$|create$).*');
Route::get('/useragenda_karangtaruna', [TampilanuserController::class, 'main_agenda_karangtaruna'])->name('agenda_karangtaruna_main');
Route::get('agenda_karangtaruna/{judul}', [TampilanuserController::class, 'detail_agenda_karangtaruna'])->name('agenda_karangtaruna_detail')->where('judul', '^(?!index$|create$).*');
Route::get('/galery', [TampilanuserController::class, 'main_galery'])->name('galery_main');
Route::get('/potensidesa', [TampilanuserController::class, 'potensi_desa'])->name('potensi_desa');
Route::get('/infografis', [TampilanuserController::class, 'infografis'])->name('penduduk');
Route::get('/produk', [ProductCatalogController::class, 'index'])->name('produk.index');
Route::get('/produk/{slug}', [ProductCatalogController::class, 'show'])->name('produk.show');

//midleware login admin dan karangtaruna

//admin
Route::group(['middleware' => ['auth', 'admin', 'staff.idle']], function () {

    // verifikasi / persetujuan surat & notifikasi navbar admin
    Route::put('store/update/{id}', [TampilanuserController::class, 'update'])->name('surattupdate');
    Route::put('store/updateSKU/{id}', [TampilanuserController::class, 'updateSKU'])->name('suratupdateSKU');
    Route::put('store/updateSKD/{id}', [TampilanuserController::class, 'updateSKD'])->name('suratupdateSKD');
    Route::get('/navbar-data', [Navbar_Controller::class, 'getSuratCount'])->name('navbar.data');
    Route::get('/navbar', [Navbar_Controller::class, 'navbar'])->name('navbar');
    Route::post('/notification/read', [Navbar_Controller::class, 'markNotificationAsRead'])->name('notification.read');

    Route::group([
        'prefix' => 'dataaparatur',
    ], function () {
        Route::get('index', [StrukturDesaController::class, 'index'])->name('aparaturindex');
        Route::get('create', [StrukturDesaController::class, 'create'])->name('aparaturcreate');
        Route::post('store', [StrukturDesaController::class, 'store'])->name('aparaturstore');
        Route::get('edit/{id}', [StrukturDesaController::class, 'edit'])->name('aparaturedit');
        Route::put('store/{id}', [StrukturDesaController::class, 'update'])->name('aparaturupdate');
        Route::delete('delete/{id}', [StrukturDesaController::class, 'destroy'])->name('aparaturdelete');
    });

    Route::group([
        'prefix' => 'penduduk',
    ], function () {
        Route::get('index', [PendudukController::class, 'index'])->name('pendudukindex');
        Route::get('create', [PendudukController::class, 'create'])->name('pendudukcreate');
        Route::post('store', [PendudukController::class, 'store'])->name('pendudukstore');
        Route::get('edit/{id}', [PendudukController::class, 'edit'])->name('pendudukedit');
        Route::put('store/{id}', [PendudukController::class, 'update'])->name('pendudukupdate');
        Route::delete('delete/{id}', [PendudukController::class, 'destroy'])->name('pendudukdelete');
        Route::get('detail/{id}', [PendudukController::class, 'show'])->name('pendudukshow');
        Route::get('export_excel', [PendudukController::class, 'export_excel'])->name('pendudukexport');
        Route::get('export_pdf', [PendudukController::class, 'export_pdf'])->name('pendudukexportpdf');
        Route::post('import_excel', [PendudukController::class, 'import_excel'])->name('pendudukimport');
    });

    Route::group([
        'prefix' => 'verifikasi-warga',
        'as' => 'admin.warga-registrations.',
    ], function () {
        Route::get('/', [AdminWargaRegistrationController::class, 'index'])->name('index');
        Route::post('/{id}/approve', [AdminWargaRegistrationController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [AdminWargaRegistrationController::class, 'reject'])->name('reject');
        Route::delete('/{id}', [AdminWargaRegistrationController::class, 'destroy'])->name('destroy');
    });

    Route::group([
        'prefix' => 'agenda',
    ], function () {
        Route::get('index', [AgendaController::class, 'index'])->name('agendaindex');
        Route::get('create', [AgendaController::class, 'create'])->name('agendacreate');
        Route::post('store', [AgendaController::class, 'store'])->name('agendastore');
        Route::get('edit/{id}', [AgendaController::class, 'edit'])->name('agendaedit');
        Route::put('store/{id}', [AgendaController::class, 'update'])->name('agendaupdate');
        Route::delete('delete/{id}', [AgendaController::class, 'destroy'])->name('agendadelete');
    });

    Route::group([
        'prefix' => 'potensi_desa',
    ], function () {
        Route::get('index', [PotensiDesaController::class, 'index'])->name('potensi_desaindex');
        Route::get('create', [PotensiDesaController::class, 'create'])->name('potensi_desacreate');
        Route::post('store', [PotensiDesaController::class, 'store'])->name('potensi_desastore');
        Route::get('edit/{judul}', [PotensiDesaController::class, 'edit'])->name('potensi_desaedit');
        Route::put('store/{judul}', [PotensiDesaController::class, 'update'])->name('potensi_desaupdate');
        Route::delete('delete/{judul}', [PotensiDesaController::class, 'destroy'])->name('potensi_desadelete');
    });

    Route::group([
        'prefix' => 'galery',
    ], function () {
        Route::get('index', [GaleryController::class, 'index'])->name('galeryindex');
        Route::get('create', [GaleryController::class, 'create'])->name('galerycreate');
        Route::post('store', [GaleryController::class, 'store'])->name('galerystore');
        Route::get('edit/{nama}', [GaleryController::class, 'edit'])->name('galeryedit');
        Route::put('store/{nama}', [GaleryController::class, 'update'])->name('galeryupdate');
        Route::delete('delete/{nama}', [GaleryController::class, 'destroy'])->name('galerydelete');
    });

    Route::group([
        'prefix' => 'kepaladesa',
    ], function () {
        Route::get('index', [KepaladesaControler::class, 'index'])->name('kepaladesaindex');
        Route::get('create', [KepaladesaControler::class, 'create'])->name('kepaladesacreate');
        Route::post('store', [KepaladesaControler::class, 'store'])->name('kepaladesastore');
        Route::get('edit/{id}', [KepaladesaControler::class, 'edit'])->name('kepaladesaedit');
        Route::put('store/{id}', [KepaladesaControler::class, 'update'])->name('kepaladesaupdate');
        Route::delete('delete/{id}', [KepaladesaControler::class, 'destroy'])->name('kepaladesadelete');
    });

    //surat Keterangan Tidak Mampu

    Route::group([
        'prefix' => 'surat',
    ], function () {
        Route::get('index', [SuratController::class, 'index'])->name('suratindex');
        Route::get('create', [SuratController::class, 'create'])->name('suratcreate');
        Route::post('store', [SuratController::class, 'store'])->name('suratstore');
        Route::get('edit/{id}', [SuratController::class, 'edit'])->name('suratedit');
        Route::put('store/{id}', [SuratController::class, 'update'])->name('suratupdate');
        Route::delete('delete/{id}', [SuratController::class, 'destroy'])->name('suratdelete');
        Route::get('cetak_surat/{id}', [SuratController::class, 'cetak_surat'])->name('suratcetak');
    });

    Route::group([
        'prefix' => 'user',
    ], function () {
        Route::get('index', [UserController::class, 'index'])->name('userindex');
        Route::get('create', [UserController::class, 'create'])->name('usercreate');
        Route::post('store', [UserController::class, 'store'])->name('userstore');
        Route::get('edit/{id}', [UserController::class, 'edit'])->name('useredit');
        Route::put('store/{id}', [UserController::class, 'update'])->name('userupdate');
        Route::post('reset-password-warga/{id}', [UserController::class, 'resetPasswordWarga'])->name('user.reset-default');
        Route::delete('delete/{id}', [UserController::class, 'destroy'])->name('userdelete');
    });

    Route::group([
        'prefix' => 'products',
    ], function () {
        Route::get('index', [ProductController::class, 'index'])->name('products.index');
        Route::get('create', [ProductController::class, 'create'])->name('products.create');
        Route::post('store', [ProductController::class, 'store'])->name('products.store');
        Route::get('edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('store/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('delete/{id}', [ProductController::class, 'destroy'])->name('products.delete');
    });

    Route::group([
        'prefix' => 'surat_keteranganusaha',
    ], function () {
        Route::get('index', [Surat_KeteranganUsahaController::class, 'index'])->name('surat_keteranganusahaindex');
        Route::delete('delete/{id}', [Surat_KeteranganUsahaController::class, 'destroy'])->name('surat_keteranganusahadelete');
        Route::get('cetak_surat/{id}', [Surat_KeteranganUsahaController::class, 'cetak_surat'])->name('surat_keteranganusahacetak');
    });

    Route::group([
        'prefix' => 'surat_keterangandomisili',
    ], function () {
        Route::get('index', [Surat_KeteranganDomisiliController::class, 'index'])->name('surat_keterangandomisiliindex');
        Route::delete('delete/{id}', [Surat_KeteranganDomisiliController::class, 'destroy'])->name('surat_keterangandomisilidelete');
        Route::get('cetak_surat/{id}', [Surat_KeteranganDomisiliController::class, 'cetak_surat'])->name('surat_keterangandomisilicetak');
    });

    // Chatbot Admin Routes
    Route::group([
        'prefix' => 'chatbot',
        'as' => 'chatbot.',
    ], function () {
        Route::get('faq', [App\Http\Controllers\ChatbotFaqController::class, 'index'])->name('faq.index');
        Route::get('faq/create', [App\Http\Controllers\ChatbotFaqController::class, 'create'])->name('faq.create');
        Route::post('faq', [App\Http\Controllers\ChatbotFaqController::class, 'store'])->name('faq.store');
        Route::get('faq/{id}/edit', [App\Http\Controllers\ChatbotFaqController::class, 'edit'])->name('faq.edit');
        Route::put('faq/{id}', [App\Http\Controllers\ChatbotFaqController::class, 'update'])->name('faq.update');
        Route::delete('faq/{id}', [App\Http\Controllers\ChatbotFaqController::class, 'destroy'])->name('faq.destroy');
        Route::get('analytics', [App\Http\Controllers\ChatbotFaqController::class, 'analytics'])->name('analytics');
    });

});

//karangtaruna & pengelola desa
Route::group(['middleware' => ['auth', 'checkuser', 'staff.idle']], function () {

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('pengelola/ganti-sandi', [StaffPasswordResetController::class, 'changePassword'])->name('staff.password.change');

    Route::group([
        'prefix' => 'agenda_karangtaruna',
    ], function () {
        Route::get('index', [AgendaKarangtarunaController::class, 'index'])->name('agenda_karangtarunaindex');
        Route::get('create', [AgendaKarangtarunaController::class, 'create'])->name('agenda_karangtarunacreate');
        Route::post('store', [AgendaKarangtarunaController::class, 'store'])->name('agenda_karangtarunastore');
        Route::get('edit/{judul}', [AgendaKarangtarunaController::class, 'edit'])->name('agenda_karangtarunaedit');
        Route::put('store/{judul}', [AgendaKarangtarunaController::class, 'update'])->name('agenda_karangtarunaupdate');
        Route::delete('delete/{judul}', [AgendaKarangtarunaController::class, 'destroy'])->name('agenda_karangtarunadelete');
    });

    Route::group([
        'prefix' => 'berita',
    ], function () {
        Route::get('index', [BeritaController::class, 'index'])->name('beritaindex');
        Route::get('create', [BeritaController::class, 'create'])->name('beritacreate');
        Route::post('store', [BeritaController::class, 'store'])->name('beritastore');
        Route::get('edit/{slug}', [BeritaController::class, 'edit'])->name('beritaedit');
        Route::put('store/{slug}', [BeritaController::class, 'update'])->name('beritaupdate');
        Route::delete('delete/{slug}', [BeritaController::class, 'destroy'])->name('beritadelete');
    });

    Route::group([
        'prefix' => 'panel-elearning',
        'as' => 'admin.elearning.',
    ], function () {
        Route::get('/', [AdminELearningController::class, 'index'])->name('index');
        Route::get('/create', [AdminELearningController::class, 'create'])->name('create');
        Route::post('/', [AdminELearningController::class, 'store'])->name('store');
        Route::get('/{elearning}/edit', [AdminELearningController::class, 'edit'])->name('edit');
        Route::put('/{elearning}', [AdminELearningController::class, 'update'])->name('update');
        Route::delete('/{elearning}', [AdminELearningController::class, 'destroy'])->name('destroy');

        Route::get('/{elearning}/quizzes', [AdminELearningController::class, 'quizzes'])->name('quizzes');
        Route::post('/{elearning}/quizzes/generate', [AdminELearningController::class, 'generateQuizzes'])->name('quizzes.generate');
        Route::post('/{elearning}/quizzes', [AdminELearningController::class, 'storeQuiz'])->name('quizzes.store');
        Route::put('/{elearning}/quizzes/{quiz}', [AdminELearningController::class, 'updateQuiz'])->name('quizzes.update');
        Route::delete('/{elearning}/quizzes/{quiz}', [AdminELearningController::class, 'destroyQuiz'])->name('quizzes.destroy');
    });
});

// Chatbot API Routes (Public - 24 Jam Service)
Route::prefix('chatbot')->group(function () {
    Route::post('/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');
    Route::get('/history', [ChatbotController::class, 'history'])->name('chatbot.history');
    Route::post('/clear', [ChatbotController::class, 'clear'])->name('chatbot.clear');
});
