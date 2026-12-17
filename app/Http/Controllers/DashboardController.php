<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Agenda_karangtaruna;
use App\Models\Berita;
use App\Models\ChatbotFaq;
use App\Models\Penduduk;
use App\Models\Product;
use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();

        // Data khusus Karang Taruna (ringkas & fokus ke Berita + Agenda Karang Taruna)
        if (! $isAdmin) {
            $totalBerita = Berita::count();
            $beritaSaya = Berita::where('user_id', $user->id)->count();
            $totalAgendaKt = Agenda_karangtaruna::count();
            $agendaKtMendatang = Agenda_karangtaruna::whereDate('tanggal', '>=', now()->toDateString())->count();

            $latestAgendaKt = Agenda_karangtaruna::with('user')
                ->orderBy('tanggal', 'desc')
                ->limit(6)
                ->get();

            $latestBerita = Berita::with('user')
                ->latest()
                ->limit(6)
                ->get();

            return view('dashboard', [
                'isAdmin' => false,
                'totalBerita' => $totalBerita,
                'beritaSaya' => $beritaSaya,
                'totalAgendaKt' => $totalAgendaKt,
                'agendaKtMendatang' => $agendaKtMendatang,
                'latestAgendaKt' => $latestAgendaKt,
                'latestBerita' => $latestBerita,
                'surat_ktm' => 0,
                'surat_ku' => 0,
                'surat_domisili' => 0,
                'notifications' => collect(),
            ]);
        }

        // Data lengkap & ternormalisasi khusus Admin Desa
        $stats = Cache::remember('dashboard.stats.v2', now()->addMinutes(5), function () {
            $rows = Penduduk::query()
                ->select('hubungan', 'jenis_kelamin', 'rt', 'pendidikan', 'pekerjaan', 'status')
                ->get();

            $clean = fn ($v) => preg_replace('/\s+/', ' ', trim((string) ($v ?? '')));

            $jmlpenduduk = $rows->count();
            $kpl = 0;
            $lk = 0;
            $p = 0;
            $rtCounts = ['01' => 0, '02' => 0, '03' => 0, '04' => 0, '05' => 0, '06' => 0, '07' => 0];
            $pendidikanCounts = [];
            $pekerjaanCounts = [];
            $statusCounts = [];

            foreach ($rows as $r) {
                $hub = strtolower($clean($r->hubungan));
                if (str_contains($hub, 'kpl') || str_contains($hub, 'kepala')) {
                    $kpl++;
                }

                $jk = strtoupper($clean($r->jenis_kelamin));
                if (in_array($jk, ['L', 'LK', 'LAKI-LAKI', 'LAKI LAKI'])) {
                    $lk++;
                } elseif (in_array($jk, ['P', 'PR', 'PEREMPUAN'])) {
                    $p++;
                }

                $rtRaw = preg_replace('/\D/', '', $clean($r->rt));
                $rtKey = str_pad($rtRaw !== '' ? $rtRaw : '01', 2, '0', STR_PAD_LEFT);
                if (array_key_exists($rtKey, $rtCounts)) {
                    $rtCounts[$rtKey]++;
                }

                // Normalisasi Pendidikan
                $pendRaw = strtolower($clean($r->pendidikan));
                if ($pendRaw === '' || str_contains($pendRaw, 'blm sekolah') || str_contains($pendRaw, 'belum sekolah')) {
                    $pendLabel = 'Belum Sekolah';
                } elseif (str_contains($pendRaw, 'tdk prnh') || str_contains($pendRaw, 'tidak pernah')) {
                    $pendLabel = 'Tidak Sekolah';
                } elseif (str_contains($pendRaw, 'blm tamat')) {
                    $pendLabel = 'Belum Tamat SD';
                } elseif (str_contains($pendRaw, 's-1') || str_contains($pendRaw, 's1') || str_contains($pendRaw, 'sarjana')) {
                    $pendLabel = 'Sarjana (S1)';
                } elseif (str_contains($pendRaw, 'd-3') || str_contains($pendRaw, 'd3') || str_contains($pendRaw, 'diploma')) {
                    $pendLabel = 'Diploma';
                } elseif (str_contains($pendRaw, 'slta') || str_contains($pendRaw, 'sma') || str_contains($pendRaw, 'smk')) {
                    $pendLabel = 'SLTA / SMA';
                } elseif (str_contains($pendRaw, 'sltp') || str_contains($pendRaw, 'smp')) {
                    $pendLabel = 'SLTP / SMP';
                } elseif (str_contains($pendRaw, 'sd')) {
                    $pendLabel = 'Tamat SD';
                } else {
                    $pendLabel = ucwords($pendRaw);
                }
                $pendidikanCounts[$pendLabel] = ($pendidikanCounts[$pendLabel] ?? 0) + 1;

                // Normalisasi Pekerjaan
                $pekRaw = strtolower($clean($r->pekerjaan));
                if ($pekRaw === '' || str_contains($pekRaw, 'belum') || str_contains($pekRaw, 'tidak bekerja')) {
                    $pekLabel = 'Belum / Tidak Bekerja';
                } elseif (str_contains($pekRaw, 'mengrs') || str_contains($pekRaw, 'rmh tangga') || str_contains($pekRaw, 'ibu rumah')) {
                    $pekLabel = 'Mengurus Rumah Tangga';
                } elseif (str_contains($pekRaw, 'pelajar') || str_contains($pekRaw, 'mahasiswa')) {
                    $pekLabel = 'Pelajar / Mahasiswa';
                } elseif (str_contains($pekRaw, 'wiraswasta')) {
                    $pekLabel = 'Wiraswasta';
                } elseif (str_contains($pekRaw, 'buruh')) {
                    $pekLabel = 'Buruh Harian Lepas';
                } elseif (str_contains($pekRaw, 'karyawan')) {
                    $pekLabel = 'Karyawan Swasta';
                } elseif (str_contains($pekRaw, 'petani') || str_contains($pekRaw, 'tani')) {
                    $pekLabel = 'Petani';
                } elseif (str_contains($pekRaw, 'perangkat')) {
                    $pekLabel = 'Perangkat Desa';
                } else {
                    $pekLabel = ucwords($pekRaw);
                }
                $pekerjaanCounts[$pekLabel] = ($pekerjaanCounts[$pekLabel] ?? 0) + 1;

                // Normalisasi Status Perkawinan
                $stRaw = strtolower($clean($r->status));
                if (str_contains($stRaw, 'blm') || str_contains($stRaw, 'belum')) {
                    $stLabel = 'Belum Kawin';
                } elseif (str_contains($stRaw, 'janda') || str_contains($stRaw, 'duda') || str_contains($stRaw, 'cerai')) {
                    $stLabel = 'Cerai / Janda-Duda';
                } elseif (str_contains($stRaw, 'kawin')) {
                    $stLabel = 'Kawin';
                } else {
                    $stLabel = $stRaw !== '' ? ucwords($stRaw) : 'Lainnya';
                }
                $statusCounts[$stLabel] = ($statusCounts[$stLabel] ?? 0) + 1;
            }

            arsort($pendidikanCounts);
            arsort($pekerjaanCounts);
            arsort($statusCounts);

            return [
                'jmlpenduduk' => $jmlpenduduk,
                'Kpl' => $kpl,
                'LK' => $lk,
                'P' => $p,
                'rtCounts' => $rtCounts,
                'pendidikanCounts' => array_slice($pendidikanCounts, 0, 7, true),
                'pekerjaanCounts' => array_slice($pekerjaanCounts, 0, 7, true),
                'statusCounts' => $statusCounts,
            ];
        });

        $jml_sktm = Surat::count();
        $jml_sku = Surat_KeteranganUsaha::count();
        $jml_sdm = Surat_KeteranganDomisili::count();
        $all_surat = $jml_sktm + $jml_sku + $jml_sdm;

        $surat_ktm = Surat::where('is_read', false)->count();
        $surat_ku = Surat_KeteranganUsaha::where('is_read', false)->count();
        $surat_domisili = Surat_KeteranganDomisili::where('is_read', false)->count();

        $totalUser = User::count();
        $totalBerita = Berita::count();
        $totalProduk = Product::count();
        $totalAgendaDesa = Agenda::count();
        $totalAgendaKt = Agenda_karangtaruna::count();
        $totalFaq = ChatbotFaq::count();

        $notifications = $this->latestNotifications();
        $recentSurat = $this->recentSuratQueue();

        return view('dashboard', array_merge($stats, [
            'isAdmin' => true,
            'user' => $totalUser,
            'berita' => $totalBerita,
            'totalProduk' => $totalProduk,
            'totalAgendaDesa' => $totalAgendaDesa,
            'totalAgendaKt' => $totalAgendaKt,
            'totalFaq' => $totalFaq,
            'jml_sktm' => $jml_sktm,
            'jml_sku' => $jml_sku,
            'jml_sdm' => $jml_sdm,
            'all_surat' => $all_surat,
            'surat_ktm' => $surat_ktm,
            'surat_ku' => $surat_ku,
            'surat_domisili' => $surat_domisili,
            'notifications' => $notifications,
            'recentSurat' => $recentSurat,
        ]));
    }

    private function latestNotifications()
    {
        return Surat::query()
            ->select('id', 'nama', 'created_at', 'pilihsurat')
            ->where('is_read', false)
            ->latest()
            ->limit(5)
            ->get()
            ->merge(
                Surat_KeteranganUsaha::query()
                    ->select('id', 'nama', 'created_at', 'pilihsurat')
                    ->where('is_read', false)
                    ->latest()
                    ->limit(5)
                    ->get()
            )
            ->merge(
                Surat_KeteranganDomisili::query()
                    ->select('id', 'nama', 'created_at', 'pilihsurat')
                    ->where('is_read', false)
                    ->latest()
                    ->limit(5)
                    ->get()
            )
            ->sortByDesc('created_at')
            ->take(10)
            ->values();
    }

    private function recentSuratQueue()
    {
        $sktm = Surat::query()
            ->select('id', 'nama', 'nik', 'status', 'is_read', 'created_at')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id,
                'nama' => $item->nama,
                'nik' => $item->nik,
                'jenis' => 'SKTM',
                'badge_class' => 'badge-info',
                'status' => $item->status,
                'is_read' => (bool) $item->is_read,
                'created_at' => $item->created_at,
                'index_url' => route('suratindex'),
                'cetak_url' => route('suratcetak', $item->id),
            ]);

        $sku = Surat_KeteranganUsaha::query()
            ->select('id', 'nama', 'nik', 'status', 'is_read', 'created_at')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id,
                'nama' => $item->nama,
                'nik' => $item->nik,
                'jenis' => 'SKU',
                'badge_class' => 'badge-warning',
                'status' => $item->status,
                'is_read' => (bool) $item->is_read,
                'created_at' => $item->created_at,
                'index_url' => route('surat_keteranganusahaindex'),
                'cetak_url' => route('surat_keteranganusahacetak', $item->id),
            ]);

        $domisili = Surat_KeteranganDomisili::query()
            ->select('id', 'nama', 'nik', 'status', 'is_read', 'created_at')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id,
                'nama' => $item->nama,
                'nik' => $item->nik,
                'jenis' => 'Domisili',
                'badge_class' => 'badge-success',
                'status' => $item->status,
                'is_read' => (bool) $item->is_read,
                'created_at' => $item->created_at,
                'index_url' => route('surat_keterangandomisiliindex'),
                'cetak_url' => route('surat_keterangandomisilicetak', $item->id),
            ]);

        return collect()
            ->concat($sktm)
            ->concat($sku)
            ->concat($domisili)
            ->sortByDesc('created_at')
            ->take(6)
            ->values();
    }
}
