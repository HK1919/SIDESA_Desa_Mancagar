<?php

namespace App\Http\Controllers;

use App\Events\SuratCreated;
use App\Models\Agenda;
use App\Models\Agenda_karangtaruna;
use App\Models\AparaturDesa;
use App\Models\Berita;
use App\Models\Galery;
use App\Models\KepalaDesa;
use App\Models\Penduduk;
use App\Models\Potensi_desa;
use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use App\Services\SuratDocumentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TampilanuserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $summary = Cache::remember('homepage.summary.v1', now()->addMinutes(10), function () {
            $stats = Penduduk::query()->selectRaw("
                COUNT(*) as jmlpenduduk,
                SUM(CASE WHEN jenis_kelamin = 'P' THEN 1 ELSE 0 END) as P,
                SUM(CASE WHEN jenis_kelamin = 'LK' THEN 1 ELSE 0 END) as LK,
                SUM(CASE WHEN hubungan = 'Kpl. Keluarga' THEN 1 ELSE 0 END) as Kpl
            ")->first();

            return [
                'P' => (int) $stats->P,
                'LK' => (int) $stats->LK,
                'Kpl' => (int) $stats->Kpl,
                'jumlahkk' => (int) $stats->jmlpenduduk,
                'jmlpenduduk' => (int) $stats->jmlpenduduk,
            ];
        });

        $berita = Berita::with('user:id,level')->latest()->simplePaginate(3);
        $agenda = Agenda::latest()->limit(3)->get();
        $agenda_karangtaruna = Agenda_karangtaruna::latest()->limit(3)->get();
        $kepalaDesa = AparaturDesa::query()
            ->where('posisi', 'kepala_desa')
            ->where('is_active', true)
            ->whereNotNull('nama')
            ->orderBy('urutan')
            ->orderBy('id')
            ->first();

        return view('frontend.index', array_merge(
            $summary,
            compact('berita', 'agenda', 'agenda_karangtaruna', 'kepalaDesa')
        ));
    }

    // user berita
    public function detail_berita($slug)
    {
        $berita = Berita::with('user:id,name,level')->where('slug', $slug)->firstOrFail();
        $beritaLainnya = Berita::with('user:id,level')
            ->where('slug', '!=', $slug)
            ->latest()
            ->limit(4)
            ->get();
        $galery = Galery::latest()->limit(4)->get();

        return view('frontend.detail_berita', compact('berita', 'beritaLainnya', 'galery'));
    }

    public function main_berita(Request $request)
    {
        $keyword = trim((string) $request->get('q', ''));

        $beritaQuery = Berita::with('user:id,name,level')->latest();
        if ($keyword !== '') {
            $beritaQuery->where(function ($q) use ($keyword) {
                $q->where('judul', 'LIKE', "%{$keyword}%")
                    ->orWhere('content', 'LIKE', "%{$keyword}%");
            });
        }

        $berita = $beritaQuery->paginate(6)->withQueryString();
        $recentBerita = Berita::with('user:id,name,level')->latest()->limit(4)->get();
        $galery = Galery::latest()->limit(4)->get();

        return view('frontend.main_berita', compact('berita', 'recentBerita', 'galery', 'keyword'));
    }

    // user aparatur
    public function aparatur()
    {
        $aparatur_desas = AparaturDesa::query()
            ->whereNotNull('nama')
            ->where('is_active', true)
            ->ordered()
            ->get();

        $struktur = [
            'kepala_desa' => $aparatur_desas->where('posisi', 'kepala_desa')->values(),
            'sekretaris_desa' => $aparatur_desas->where('posisi', 'sekretaris_desa')->values(),
            'kaur' => $aparatur_desas->where('posisi', 'kaur')->values(),
            'kasi' => $aparatur_desas->where('posisi', 'kasi')->values(),
            'kadus' => $aparatur_desas->where('posisi', 'kadus')->values(),
        ];

        return view('frontend.aparatur', compact('aparatur_desas', 'struktur'));
    }

    // user infografis kependudukan
    public function infografis()
    {
        $rows = Penduduk::all([
            'rt', 'jenis_kelamin', 'hubungan', 'pendidikan', 'pekerjaan', 'status', 'dusun',
        ]);

        $totalPenduduk = $rows->count();
        $totalKK = 0;
        $totalLK = 0;
        $totalP = 0;

        $rtKeys = ['01', '02', '03', '04', '05', '06', '07'];
        $rtStats = [];
        foreach ($rtKeys as $rk) {
            $rtStats[$rk] = ['label' => 'RT ' . $rk, 'lk' => 0, 'p' => 0, 'total' => 0];
        }

        $pendidikanMap = [];
        $pekerjaanMap = [];
        $statusMap = [];

        $normalizeSpace = static function (?string $val): string {
            return trim(preg_replace('/\s+/', ' ', (string) $val));
        };

        foreach ($rows as $row) {
            $jk = strtoupper($normalizeSpace($row->jenis_kelamin));
            $isLK = in_array($jk, ['LK', 'L', 'LAKI-LAKI', 'LAKI LAKI'], true);
            $isP = in_array($jk, ['P', 'PEREMPUAN'], true);

            if ($isLK) {
                $totalLK++;
            } elseif ($isP) {
                $totalP++;
            }

            $hub = strtolower($normalizeSpace($row->hubungan));
            if (str_contains($hub, 'kpl') || str_contains($hub, 'kepala keluarga')) {
                $totalKK++;
            }

            $rtNum = str_pad(preg_replace('/\D+/', '', (string) $row->rt), 2, '0', STR_PAD_LEFT);
            if (! isset($rtStats[$rtNum])) {
                $rtStats[$rtNum] = ['label' => 'RT ' . $rtNum, 'lk' => 0, 'p' => 0, 'total' => 0];
            }
            $rtStats[$rtNum]['total']++;
            if ($isLK) {
                $rtStats[$rtNum]['lk']++;
            } elseif ($isP) {
                $rtStats[$rtNum]['p']++;
            }

            // Pendidikan normalization
            $pendRaw = $normalizeSpace($row->pendidikan);
            $pendLow = strtolower($pendRaw);
            $pendLabel = match (true) {
                $pendLow === '' => 'Tidak Tercatat',
                str_contains($pendLow, 's-1') || str_contains($pendLow, 's1') => 'Tamat S-1',
                str_contains($pendLow, 'slta') || str_contains($pendLow, 'sma') => 'Tamat SLTA',
                str_contains($pendLow, 'sltp') || str_contains($pendLow, 'smp') => 'Tamat SLTP',
                str_contains($pendLow, 'blm tamat sd') || str_contains($pendLow, 'tdk tmt sd') => 'Belum Tamat SD',
                str_contains($pendLow, 'tamat sd') => 'Tamat SD',
                str_contains($pendLow, 'blm sekolah') || str_contains($pendLow, 'belum sekolah') => 'Belum Sekolah',
                str_contains($pendLow, 'tdk prnh') || str_contains($pendLow, 'tidak pernah') => 'Tidak Pernah Sekolah',
                default => $pendRaw,
            };
            $pendidikanMap[$pendLabel] = ($pendidikanMap[$pendLabel] ?? 0) + 1;

            // Pekerjaan normalization
            $pekRaw = $normalizeSpace($row->pekerjaan);
            $pekLow = strtolower($pekRaw);
            $pekLabel = match (true) {
                $pekLow === '' => 'Tidak Tercatat',
                str_contains($pekLow, 'rmh tangga') || str_contains($pekLow, 'rumah tangga') => 'Mengurus Rumah Tangga',
                str_contains($pekLow, 'pelajar') => 'Pelajar / Mahasiswa',
                default => ucwords($pekLow),
            };
            $pekerjaanMap[$pekLabel] = ($pekerjaanMap[$pekLabel] ?? 0) + 1;

            // Status perkawinan normalization
            $stRaw = $normalizeSpace($row->status);
            $stLow = strtolower($stRaw);
            $stLabel = match (true) {
                $stLow === '' => 'Tidak Tercatat',
                str_contains($stLow, 'blm') || str_contains($stLow, 'belum') => 'Belum Kawin',
                str_contains($stLow, 'janda') || str_contains($stLow, 'duda') || str_contains($stLow, 'cerai') => 'Cerai / Janda / Duda',
                str_contains($stLow, 'kawin') => 'Kawin',
                default => ucwords($stLow),
            };
            $statusMap[$stLabel] = ($statusMap[$stLabel] ?? 0) + 1;
        }

        arsort($pendidikanMap);
        arsort($pekerjaanMap);
        arsort($statusMap);

        // Kelompokkan pekerjaan di luar 8 terbanyak ke "Lainnya" agar grafik tetap rapi
        if (count($pekerjaanMap) > 8) {
            $topPekerjaan = array_slice($pekerjaanMap, 0, 8, true);
            $lainnyaCount = array_sum(array_slice($pekerjaanMap, 8, null, true));
            if ($lainnyaCount > 0) {
                $topPekerjaan['Lainnya'] = $lainnyaCount;
            }
            $pekerjaanMap = $topPekerjaan;
        }

        return view('frontend.infografis', [
            'totalPenduduk' => $totalPenduduk,
            'totalKK' => $totalKK,
            'totalLK' => $totalLK,
            'totalP' => $totalP,
            'rtStats' => array_values($rtStats),
            'pendidikanMap' => $pendidikanMap,
            'pekerjaanMap' => $pekerjaanMap,
            'statusMap' => $statusMap,
        ]);
    }

    // user agenda
    public function main_agenda()
    {
        $agenda = Agenda::latest()->get();
        $galery = Galery::latest()->get();

        return view('frontend.main_agenda', compact('agenda', 'galery'));
    }

    public function detail_agenda($judul)
    {
        $agenda = Agenda::where('judul', $judul)->first();

        return view('frontend.detail_agenda', compact('agenda'));
    }

    // user agenda karangtaruna
    public function main_agenda_karangtaruna()
    {
        $agenda_karangtaruna = Agenda_karangtaruna::latest()->get();
        $galery = Galery::latest()->get();

        return view('frontend.main_agenda_karangtaruna', compact('agenda_karangtaruna', 'galery'));
    }

    public function detail_agenda_karangtaruna($judul)
    {
        $agenda_karangtaruna = Agenda_karangtaruna::where('judul', $judul)->first();

        return view('frontend.detail_agenda_karangtaruna', compact('agenda_karangtaruna'));
    }

    public function main_galery()
    {
        $galery = Galery::latest()->get();

        return view('frontend.main_galery', compact('galery'));
    }

    // untuk potensi desa
    public function potensi_desa()
    {
        $potensi_desa = Potensi_desa::all();

        return view('frontend.potensidesa', compact('potensi_desa'));
    }

    // untuk surat keterangan kurang mampu

    public function surat(Request $request, SuratDocumentService $docService)
    {
        $userId = Auth::id();
        $riwayat = collect();

        foreach (SuratDocumentService::TYPES as $jenis => $meta) {
            $modelClass = $meta['model'];
            $items = $modelClass::where('user_id', $userId)->latest()->get();
            foreach ($items as $item) {
                $token = $item->verification_token;
                if (($item->status ?? '') === 'Approve' && empty($token)) {
                    $token = $docService->ensureVerificationToken($item);
                }

                $riwayat->push([
                    'id' => $item->id,
                    'jenis' => $jenis,
                    'short' => $meta['short'],
                    'label' => $meta['label'],
                    'kode' => $meta['kode'],
                    'nomor_surat' => ($item->status ?? '') === 'Approve'
                        ? $docService->formatNomorSurat($item, $meta['kode'])
                        : null,
                    'nama' => $item->nama,
                    'nik' => $item->nik,
                    'permohonan' => $item->permohonan,
                    'bidang_usaha' => $item->bidang_usaha ?? null,
                    'status' => $item->status ?? 'Pending',
                    'catatan_admin' => $item->catatan_admin ?? null,
                    'verification_token' => $token,
                    'created_at' => $item->created_at,
                    'reviewed_at' => $item->reviewed_at ?? null,
                ]);
            }
        }

        $riwayatSurat = $riwayat->sortByDesc('created_at')->values();
        $approvedCount = $riwayatSurat->where('status', 'Approve')->count();
        $activeTab = $request->query('tab') === 'riwayat' ? 'riwayat' : 'ajukan';

        return view('frontend.buat_surat', compact('riwayatSurat', 'approvedCount', 'activeTab'));
    }

    public function unduhSuratWarga(Request $request, string $jenis, $id, SuratDocumentService $docService)
    {
        $found = $docService->findDocumentByJenisAndId($jenis, $id);
        abort_if($found === null, 404, 'Data surat tidak ditemukan.');

        $doc = $found['doc'];
        $meta = $found['meta'];
        $user = Auth::user();

        abort_unless(
            (int) $doc->user_id === (int) $user->id || $user->isAdmin(),
            403,
            'Anda tidak memiliki izin untuk mengunduh surat ini.'
        );

        abort_unless(
            ($doc->status ?? '') === 'Approve',
            403,
            'Surat belum disetujui sehingga belum dapat diunduh.'
        );

        $pdf = $docService->buildPdf($jenis, $doc);
        $safeNama = Str::slug((string) ($doc->nama ?: 'warga'));
        $filename = $meta['filename'] . '_' . $safeNama . '.pdf';

        if ($request->query('mode') === 'download') {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    public function verifikasiSurat(string $token, SuratDocumentService $docService)
    {
        $found = $docService->findDocumentByVerificationToken($token);
        $kepalaDesa = KepalaDesa::orderBy('id')->first();
        $jabatanKades = AparaturDesa::where('posisi', 'kepala_desa')
            ->where('is_active', true)
            ->value('jabatan') ?? 'Pj. Kepala Desa';

        $isValid = $found !== null && (($found['doc']->status ?? '') === 'Approve');

        return view('frontend.verifikasi_surat', [
            'title' => 'Verifikasi Keaslian Surat - SIDESA Desa Mancagar',
            'token' => $token,
            'isValid' => $isValid,
            'found' => $found,
            'maskedNik' => $found ? $docService->maskNik($found['doc']->nik) : null,
            'namaPenandatangan' => $kepalaDesa->nama_ttd ?? ($found['doc']->nama_ttd ?? 'Kepala Desa Mancagar'),
            'jabatanPenandatangan' => $jabatanKades . ' Mancagar',
        ]);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'nik' => 'required|min:16|max:16',
            'pilihsurat' => 'required|in:Surat Keterangan Tidak Mampu,Surat Keterangan Usaha,Surat Keterangan Domisili',
            'no_hp' => 'required',
            'read' => 'in:false,Surat Keterangan Usaha',
            'permohonan' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $surat = $request->get('pilihsurat');
        if ($request->get('pilihsurat') === 'Surat Keterangan Tidak Mampu') {
            $surat = new Surat();
            $surat->nik = $request->get('nik');
            $surat->no_kk = $request->get('no_kk');
            $surat->nama = $request->get('nama');
            $surat->jenis_kelamin = $request->get('jenis_kelamin');
            $surat->tempat_lahir = $request->get('tempat_lahir');
            $surat->tanggal_lahir = date('Y-m-d', strtotime($request->get('tanggal_lahir')));
            $surat->status_penduduk = $request->get('status_penduduk');
            $surat->pekerjaan = $request->get('pekerjaan');
            $surat->dusun = $request->get('dusun');
            $surat->rt = $request->get('rt');
            $surat->rw = $request->get('rw');

            $surat->id_kades = 1;

            $kepalaDesa = KepalaDesa::find(1); // Ambil data kepala desa sesuai id_kades

            if ($kepalaDesa) {
                $surat->nama_ttd = $kepalaDesa->nama_ttd;
                $surat->ttd = $kepalaDesa->ttd;
            }
            $surat->pilihsurat = $request->get('pilihsurat');
            $surat->permohonan = $request->get('permohonan');
            $surat->no_hp = $request->get('no_hp');
            $surat->status = 'Pending';
            $surat->user_id = Auth::user()->id;
            $surat->is_read = false;
            $surat->save();

            return redirect()->route('surat', ['tab' => 'riwayat'])->with('status', 'Pengajuan Surat SKTM berhasil dikirim dengan status Pending (Menunggu Peninjauan Admin). Anda dapat memantau status dan mengunduh PDF di tab Riwayat Surat.');
        } elseif ($request->get('pilihsurat') === 'Surat Keterangan Usaha') {
            $surat = new Surat_KeteranganUsaha();
            $surat->nik = $request->get('nik');
            $surat->no_kk = $request->get('no_kk');
            $surat->nama = $request->get('nama');
            $surat->jenis_kelamin = $request->get('jenis_kelamin');
            $surat->tempat_lahir = $request->get('tempat_lahir');
            $surat->tanggal_lahir = date('Y-m-d', strtotime($request->get('tanggal_lahir')));
            $surat->status_penduduk = $request->get('status_penduduk');
            $surat->pekerjaan = $request->get('pekerjaan');
            $surat->dusun = $request->get('dusun');
            $surat->rt = $request->get('rt');
            $surat->rw = $request->get('rw');

            $surat->id_kades = 1;

            $kepalaDesa = KepalaDesa::find(1); // Ambil data kepala desa sesuai id_kades

            if ($kepalaDesa) {
                $surat->nama_ttd = $kepalaDesa->nama_ttd;
                $surat->ttd = $kepalaDesa->ttd;
            }

            $surat->pilihsurat = $request->get('pilihsurat');

            $surat->permohonan = $request->get('permohonan');
            $surat->no_hp = $request->get('no_hp');
            $surat->bidang_usaha = $request->get('bidang_usaha');
            $surat->status = 'Pending';
            $surat->user_id = Auth::user()->id;
            $surat->is_read = false;
            $surat->save();

            return redirect()->route('surat', ['tab' => 'riwayat'])->with('status', 'Pengajuan Surat SKU berhasil dikirim dengan status Pending (Menunggu Peninjauan Admin). Anda dapat memantau status dan mengunduh PDF di tab Riwayat Surat.');
        } elseif ($request->get('pilihsurat') === 'Surat Keterangan Domisili') {
            $surat = new Surat_KeteranganDomisili();
            $surat->nik = $request->get('nik');
            $surat->no_kk = $request->get('no_kk');
            $surat->nama = $request->get('nama');
            $surat->jenis_kelamin = $request->get('jenis_kelamin');
            $surat->tempat_lahir = $request->get('tempat_lahir');
            $surat->tanggal_lahir = date('Y-m-d', strtotime($request->get('tanggal_lahir')));
            $surat->status_penduduk = $request->get('status_penduduk');
            $surat->pekerjaan = $request->get('pekerjaan');
            $surat->dusun = $request->get('dusun');
            $surat->rt = $request->get('rt');
            $surat->rw = $request->get('rw');

            $surat->id_kades = 1;

            $kepalaDesa = KepalaDesa::find(1); // Ambil data kepala desa sesuai id_kades

            if ($kepalaDesa) {
                $surat->nama_ttd = $kepalaDesa->nama_ttd;
                $surat->ttd = $kepalaDesa->ttd;
            }

            $surat->pilihsurat = $request->get('pilihsurat');
            $surat->permohonan = $request->get('permohonan');
            $surat->no_hp = $request->get('no_hp');
            $surat->status = 'Pending';
            $surat->user_id = Auth::user()->id;
            $surat->is_read = false;
            $surat->save();

            return redirect()->route('surat', ['tab' => 'riwayat'])->with('status', 'Pengajuan Surat Keterangan Domisili berhasil dikirim dengan status Pending (Menunggu Peninjauan Admin). Anda dapat memantau status dan mengunduh PDF di tab Riwayat Surat.');
        }
    }

    public function update(Request $request, $id)
    {
        $surat = Surat::findOrFail($id);
        return $this->processSuratReview($request, $surat, Surat::class, 'suratindex', 'Surat Keterangan Tidak Mampu', '401');
    }

    public function updateSKU(Request $request, $id)
    {
        $surat = Surat_KeteranganUsaha::findOrFail($id);
        return $this->processSuratReview($request, $surat, Surat_KeteranganUsaha::class, 'surat_keteranganusahaindex', 'Surat Keterangan Usaha', '510');
    }

    public function updateSKD(Request $request, $id)
    {
        $surat = Surat_KeteranganDomisili::findOrFail($id);
        return $this->processSuratReview($request, $surat, Surat_KeteranganDomisili::class, 'surat_keterangandomisiliindex', 'Surat Keterangan Domisili', '470');
    }

    private function processSuratReview(Request $request, $surat, string $modelClass, string $redirectRoute, string $label, string $kodeSurat)
    {
        $targetStatus = $request->input('status', 'Approve');
        if (! in_array($targetStatus, ['Pending', 'Approve', 'Cancel'], true)) {
            return redirect()->route($redirectRoute)->with('error', 'Status surat tidak valid.');
        }

        if ($targetStatus === 'Approve') {
            $verified = $request->boolean('cek_data_diri')
                && $request->boolean('cek_perihal')
                && $request->boolean('cek_keterangan');

            if (! $verified) {
                return redirect()->route($redirectRoute)->with(
                    'error',
                    'Peninjauan belum lengkap: centang verifikasi Data Diri, Perihal Surat, dan Keterangan Surat sebelum menyetujui (Approve).'
                );
            }

            if (empty($surat->no_surat)) {
                $approvedCount = $modelClass::whereYear('created_at', Carbon::now()->year)
                    ->where('status', 'Approve')
                    ->count();
                $surat->no_surat = (string) ($approvedCount + 1);
            }

            if (empty($surat->verification_token)) {
                $surat->verification_token = 'MNC-' . strtoupper(Str::random(12));
            }
        }

        $surat->status = $targetStatus;
        $surat->catatan_admin = trim((string) $request->input('catatan_admin', '')) ?: null;
        $surat->is_read = ($targetStatus !== 'Pending');
        $surat->reviewed_at = Carbon::now();
        $surat->reviewed_by = Auth::id();
        $surat->save();

        $statusLabel = match ($targetStatus) {
            'Approve' => 'disetujui (Approve)',
            'Cancel' => 'ditolak/dibatalkan (Cancel)',
            default => 'dikembalikan ke Pending (Menunggu Peninjauan)',
        };

        $waUrl = $this->buildWhatsappNotificationUrl($surat, $label, $kodeSurat);

        return redirect()->route($redirectRoute)->with([
            'success' => "{$label} atas nama {$surat->nama} berhasil {$statusLabel}.",
            'wa_url' => $waUrl,
            'wa_nama' => $surat->nama,
            'wa_status' => $targetStatus,
        ]);
    }

    private function buildWhatsappNotificationUrl($surat, string $label, string $kodeSurat): ?string
    {
        $hpDigits = preg_replace('/\D/', '', (string) ($surat->no_hp ?? ''));
        if ($hpDigits === '') {
            return null;
        }
        if (str_starts_with($hpDigits, '0')) {
            $hpWa = '62' . substr($hpDigits, 1);
        } elseif (str_starts_with($hpDigits, '8')) {
            $hpWa = '62' . $hpDigits;
        } else {
            $hpWa = $hpDigits;
        }

        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $tglBuat = $surat->created_at ? Carbon::parse($surat->created_at) : Carbon::now();
        $blnRom = $romanMonths[(int) $tglBuat->format('n')] ?? 'I';
        $noUrut = ! empty($surat->no_surat)
            ? str_pad(preg_replace('/\D/', '', (string) $surat->no_surat) ?: (string) $surat->no_surat, 3, '0', STR_PAD_LEFT)
            : '001';
        $nomorLengkap = "{$kodeSurat}/{$noUrut}/{$blnRom}/" . $tglBuat->format('Y');

        $nama = trim((string) ($surat->nama ?: 'Warga Desa Mancagar'));
        $perihal = trim((string) ($surat->permohonan ?: '-'));
        $catatan = trim((string) ($surat->catatan_admin ?? ''));

        if ($surat->status === 'Approve') {
            $lines = [
                "Yth. Bapak/Ibu {$nama},",
                '',
                "Pengajuan *{$label}* Anda melalui portal SIDESA Desa Mancagar telah *DISETUJUI (APPROVE)*.",
                '',
                "Nomor Surat : {$nomorLengkap}",
                "Perihal     : {$perihal}",
            ];
            if ($catatan !== '') {
                $lines[] = "Catatan     : {$catatan}";
            }
            $lines[] = '';
            $lines[] = 'Surat resmi Anda (sudah dilengkapi tanda tangan Kepala Desa, stempel desa, dan QR verifikasi) kini dapat langsung diunduh dan dicetak mandiri melalui portal SIDESA pada menu Pelayanan Surat -> Riwayat & Unduh Surat.';
            if (! empty($surat->verification_token)) {
                $lines[] = 'Link Verifikasi Keaslian : ' . route('surat.verifikasi', ['token' => $surat->verification_token]);
            }
            $lines[] = '';
            $lines[] = 'Terima kasih.';
            $lines[] = 'Pemerintah Desa Mancagar';
        } elseif ($surat->status === 'Cancel') {
            $alasan = $catatan !== '' ? $catatan : 'Data atau keterangan pengajuan belum sesuai / perlu dilengkapi.';
            $lines = [
                "Yth. Bapak/Ibu {$nama},",
                '',
                "Mohon maaf, pengajuan *{$label}* Anda melalui portal SIDESA Desa Mancagar saat ini *DITOLAK / DIBATALKAN (CANCEL)*.",
                '',
                "Perihal : {$perihal}",
                "Alasan / Catatan : {$alasan}",
                '',
                'Silakan perbaiki atau lengkapi data Anda lalu ajukan kembali melalui portal SIDESA, atau hubungi Kantor Balai Desa Mancagar pada jam kerja.',
                '',
                'Terima kasih.',
                'Pemerintah Desa Mancagar',
            ];
        } else {
            $lines = [
                "Yth. Bapak/Ibu {$nama},",
                '',
                "Pengajuan *{$label}* Anda melalui portal SIDESA Desa Mancagar saat ini berstatus *PENDING (MENUNGGU PENINJAUAN)*.",
                '',
                "Perihal : {$perihal}",
            ];
            if ($catatan !== '') {
                $lines[] = "Catatan : {$catatan}";
            }
            $lines[] = '';
            $lines[] = 'Kami akan menghubungi Anda kembali setelah proses verifikasi oleh perangkat desa selesai.';
            $lines[] = '';
            $lines[] = 'Terima kasih.';
            $lines[] = 'Pemerintah Desa Mancagar';
        }

        return 'https://wa.me/' . $hpWa . '?text=' . rawurlencode(implode("\n", $lines));
    }

    // public function surat_keteranganusaha()
    // {
    //     return view('frontend.buat_surat');
    // }

    // public function storeSKU(Request $request)
    // {

    //     $validator = Validator::make($request->all(), [
    //         'nik' => 'required|min:16|max:16',
    //         'pilihsurat' => 'required|in:Surat Keterangan Tidak Mampu,Surat Keterangan Usaha',
    //         'no_hp' => 'required'

    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()->withErrors($validator)->withInput();
    //     }
    //     $surat_keteranganusaha = new Surat;
    //     $surat_keteranganusaha->nik = $request->get('nik');
    //     $surat_keteranganusaha->no_kk = $request->get('no_kk');
    //     $surat_keteranganusaha->nama = $request->get('nama');
    //     $surat_keteranganusaha->pilihsurat = $request->get('pilihsurat');

    //     // Simpan foto KTP dan KK jika diperlukan
    //     if ($surat_keteranganusaha->pilihsurat == "Surat Keterangan Tidak Mampu") {
    //         if ($request->hasFile('fotoktp')) {
    //             $file = $request->file('fotoktp')->store('gambar', 'public');
    //             $surat_keteranganusaha->fotoktp = $file;
    //         }

    //         if ($request->hasFile('foto_kk')) {
    //             $file = $request->file('foto_kk')->store('gambar', 'public');
    //             $surat_keteranganusaha->foto_kk = $file;
    //         }
    //     }

    //     $surat_keteranganusaha->no_hp = $request->get('no_hp');
    //     $surat_keteranganusaha->status = 'Cancel';
    //     $surat_keteranganusaha->user_id = Auth::user()->id;
    //     $surat_keteranganusaha->save();
    //     return redirect()->route('surat_keteranganusaha')->with('status', 'Surat Berhasil Di Buat. Ambil surat Anda Di Kantor Desa');
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     //
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     //
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
