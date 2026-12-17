<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PendudukDummySeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(20260320); // Deterministik agar rapi & reproducible

        $maleFirst = [
            'Asep', 'Dede', 'Usep', 'Nanang', 'Tata', 'Engkos', 'Yayat', 'Ujang', 'Cecep', 'Agus',
            'Budi', 'Cahya', 'Dadan', 'Eman', 'Fajar', 'Gugun', 'Hendra', 'Iwan', 'Jajang', 'Kurnia',
            'Lukman', 'Maman', 'Nana', 'Oman', 'Purnama', 'Rahmat', 'Suherman', 'Taufik', 'Udin', 'Wawan',
            'Yudi', 'Zaenal', 'Ade', 'Dedi', 'Eko', 'Fikri', 'Galih', 'Heri', 'Ilham', 'Kiki',
            'Miftah', 'Nugraha', 'Rizki', 'Sandi', 'Tedi', 'Wahyu', 'Yogi', 'Arif', 'Bagas', 'Dimas',
        ];

        $femaleFirst = [
            'Siti', 'Ai', 'Evi', 'Neng', 'Imas', 'Rina', 'Lilis', 'Yati', 'Titi', 'Nani',
            'Dewi', 'Eneng', 'Fitri', 'Gita', 'Hani', 'Indah', 'Kartika', 'Lina', 'Maya', 'Nia',
            'Oktaviani', 'Putri', 'Ratna', 'Sari', 'Tania', 'Umi', 'Vina', 'Wati', 'Yuni', 'Zahra',
            'Amelia', 'Bunga', 'Citra', 'Dina', 'Elsa', 'Fanny', 'Gina', 'Hilda', 'Intan', 'Juni',
            'Lestari', 'Mela', 'Nadia', 'Puspita', 'Rani', 'Silvi', 'Tiara', 'Wulan', 'Yulia', 'Anisa',
        ];

        $lastNames = [
            'Hidayat', 'Kurniawan', 'Supriadi', 'Kosim', 'Suharta', 'Kosasih', 'Ruhiyat', 'Suryana',
            'Permana', 'Nugraha', 'Setiawan', 'Mulyana', 'Wijaya', 'Saputra', 'Ramadhan', 'Fauzi',
            'Hakim', 'Santoso', 'Pratama', 'Maulana', 'Firmansyah', 'Gunawan', 'Hermawan', 'Iskandar',
            'Junaedi', 'Kusuma', 'Lesmana', 'Marliana', 'Nurjanah', 'Oktapiani', 'Purnamasari', 'Rahayu',
            'Rosita', 'Suhartini', 'Suryani', 'Wahyuni', 'Yuliani', 'Zulkarnain', 'Subandi', 'Suhendra',
            'Taryana', 'Wibowo', 'Yusuf', 'Saepudin', 'Somantri', 'Kustiana', 'Sutarman', 'Suparman',
        ];

        $birthPlaces = [
            'Kuningan', 'Kuningan', 'Kuningan', 'Kuningan', 'Kuningan', 'Kuningan',
            'Cirebon', 'Majalengka', 'Bandung', 'Ciamis',
        ];

        // Wilayah resmi Desa Mancagar: 3 Dusun, 3 RW, 7 RT (Total tepat 289 jiwa)
        $regions = [
            ['dusun' => 'Puhun',  'rw' => '01', 'rt' => '01', 'target' => 42],
            ['dusun' => 'Puhun',  'rw' => '01', 'rt' => '02', 'target' => 41],
            ['dusun' => 'Pahing', 'rw' => '02', 'rt' => '03', 'target' => 42],
            ['dusun' => 'Pahing', 'rw' => '02', 'rt' => '04', 'target' => 41],
            ['dusun' => 'Pahing', 'rw' => '02', 'rt' => '05', 'target' => 41],
            ['dusun' => 'Wage',   'rw' => '03', 'rt' => '06', 'target' => 41],
            ['dusun' => 'Wage',   'rw' => '03', 'rt' => '07', 'target' => 41],
        ];

        $usedNiks = [];
        $usedKks = [];
        $seqCounter = 1;
        $kkCounter = 1;

        $pick = fn (array $arr) => $arr[mt_rand(0, count($arr) - 1)];

        $makeName = function (string $jk) use ($maleFirst, $femaleFirst, $lastNames, $pick): string {
            $first = $jk === 'LK' ? $pick($maleFirst) : $pick($femaleFirst);
            $last = $pick($lastNames);
            return strtoupper($first . ' ' . $last);
        };

        $makeNik = function (Carbon $dob, string $jk) use (&$usedNiks, &$seqCounter): string {
            $day = (int) $dob->format('d');
            if ($jk === 'P') {
                $day += 40; // Standar Dukcapil: tanggal lahir + 40 untuk perempuan
            }
            $dd = str_pad((string) $day, 2, '0', STR_PAD_LEFT);
            $mm = $dob->format('m');
            $yy = $dob->format('y');

            do {
                $seq = str_pad((string) ($seqCounter % 9999 + 1), 4, '0', STR_PAD_LEFT);
                $seqCounter++;
                $nik = '320810' . $dd . $mm . $yy . $seq;
            } while (isset($usedNiks[$nik]));

            $usedNiks[$nik] = true;
            return $nik;
        };

        $makeKk = function () use (&$usedKks, &$kkCounter): string {
            do {
                $dd = str_pad((string) mt_rand(1, 28), 2, '0', STR_PAD_LEFT);
                $mm = str_pad((string) mt_rand(1, 12), 2, '0', STR_PAD_LEFT);
                $yy = str_pad((string) mt_rand(8, 24), 2, '0', STR_PAD_LEFT);
                $seq = str_pad((string) $kkCounter, 4, '0', STR_PAD_LEFT);
                $kkCounter++;
                $kk = '320810' . $dd . $mm . $yy . $seq;
            } while (isset($usedKks[$kk]));

            $usedKks[$kk] = true;
            return $kk;
        };

        $adultEdu = [
            'Tamat SD', 'Tamat SD', 'Tamat SD',
            'Tamat SLTP', 'Tamat SLTP', 'Tamat SLTP',
            'Tamat SLTA', 'Tamat SLTA', 'Tamat SLTA', 'Tamat SLTA', 'Tamat SLTA',
            'Tamat D-3',
            'Tamat S-1', 'Tamat S-1',
            'Tdk Prnh Sklh',
        ];

        $maleJobs = [
            'Petani', 'Petani', 'Petani', 'Petani',
            'Wiraswasta', 'Wiraswasta', 'Wiraswasta',
            'Buruh Harian Lepas', 'Buruh Harian Lepas', 'Buruh Harian Lepas',
            'Karyawan Swasta', 'Karyawan Swasta',
            'Perangkat Desa',
            'PNS',
        ];

        $femaleJobs = [
            'Mengurus Rumah Tangga', 'Mengurus Rumah Tangga', 'Mengurus Rumah Tangga', 'Mengurus Rumah Tangga', 'Mengurus Rumah Tangga',
            'Wiraswasta', 'Wiraswasta',
            'Petani', 'Petani',
            'Karyawan Swasta',
            'PNS',
        ];

        $records = [];

        foreach ($regions as $reg) {
            $remaining = $reg['target'];

            while ($remaining > 0) {
                // Tentukan ukuran keluarga realistis (1-5 jiwa) pas dengan sisa kuota RT
                if ($remaining <= 2) {
                    $famSize = $remaining;
                } elseif ($remaining === 3) {
                    $famSize = 3;
                } elseif ($remaining === 4) {
                    $famSize = (mt_rand(0, 1) === 0) ? 4 : 2;
                } else {
                    $famSize = $pick([2, 3, 3, 3, 4, 4, 5]);
                    if ($remaining - $famSize === 1 && $famSize > 2) {
                        $famSize--; // hindari sisa 1 terlalu sering
                    }
                }

                $noKk = $makeKk();
                $isSingleFemaleHead = ($famSize === 1) || (mt_rand(1, 100) <= 12);

                // 1. Kepala Keluarga
                $headJk = $isSingleFemaleHead ? 'P' : 'LK';
                $headAge = $isSingleFemaleHead ? mt_rand(38, 68) : mt_rand(27, 65);
                $headDob = Carbon::now()->subYears($headAge)->subDays(mt_rand(0, 364));
                $headStatus = ($famSize === 1 || $isSingleFemaleHead) ? 'Janda/Duda' : 'Kawin';
                $headEdu = $pick($adultEdu);
                $headJob = $headJk === 'LK' ? $pick($maleJobs) : $pick($femaleJobs);

                $records[] = [
                    'nik' => $makeNik($headDob, $headJk),
                    'no_kk' => $noKk,
                    'nama_lengkap' => $makeName($headJk),
                    'jenis_kelamin' => $headJk,
                    'hubungan' => 'Kpl. Keluarga',
                    'tempat_lahir' => $pick($birthPlaces),
                    'tanggal_lahir' => $headDob->format('Y-m-d'),
                    'status' => $headStatus,
                    'pendidikan' => $headEdu,
                    'pekerjaan' => $headJob,
                    'dusun' => $reg['dusun'],
                    'rt' => $reg['rt'],
                    'rw' => $reg['rw'],
                    'desa' => 'Mancagar',
                ];

                $membersAdded = 1;

                // 2. Istri (jika KK laki-laki menikah & ukuran keluarga >= 2)
                if (! $isSingleFemaleHead && $famSize >= 2) {
                    $wifeAge = max(22, $headAge - mt_rand(1, 6));
                    $wifeDob = Carbon::now()->subYears($wifeAge)->subDays(mt_rand(0, 364));
                    $records[] = [
                        'nik' => $makeNik($wifeDob, 'P'),
                        'no_kk' => $noKk,
                        'nama_lengkap' => $makeName('P'),
                        'jenis_kelamin' => 'P',
                        'hubungan' => 'Istri',
                        'tempat_lahir' => $pick($birthPlaces),
                        'tanggal_lahir' => $wifeDob->format('Y-m-d'),
                        'status' => 'Kawin',
                        'pendidikan' => $pick($adultEdu),
                        'pekerjaan' => $pick($femaleJobs),
                        'dusun' => $reg['dusun'],
                        'rt' => $reg['rt'],
                        'rw' => $reg['rw'],
                        'desa' => 'Mancagar',
                    ];
                    $membersAdded++;
                }

                // 3. Anak / Anggota Keluarga lainnya
                while ($membersAdded < $famSize) {
                    // Sesekali tambahkan Orang Tua lansia pada keluarga besar
                    if ($membersAdded === $famSize - 1 && $famSize >= 4 && mt_rand(1, 100) <= 15) {
                        $eldJk = mt_rand(0, 1) === 0 ? 'LK' : 'P';
                        $eldDob = Carbon::now()->subYears(mt_rand(65, 79))->subDays(mt_rand(0, 364));
                        $records[] = [
                            'nik' => $makeNik($eldDob, $eldJk),
                            'no_kk' => $noKk,
                            'nama_lengkap' => $makeName($eldJk),
                            'jenis_kelamin' => $eldJk,
                            'hubungan' => 'Orang Tua',
                            'tempat_lahir' => 'Kuningan',
                            'tanggal_lahir' => $eldDob->format('Y-m-d'),
                            'status' => 'Janda/Duda',
                            'pendidikan' => $pick(['Tdk Prnh Sklh', 'Tamat SD', 'Tamat SD']),
                            'pekerjaan' => $eldJk === 'LK' ? 'Petani' : 'Belum Bekerja',
                            'dusun' => $reg['dusun'],
                            'rt' => $reg['rt'],
                            'rw' => $reg['rw'],
                            'desa' => 'Mancagar',
                        ];
                        $membersAdded++;
                        continue;
                    }

                    $childJk = mt_rand(0, 1) === 0 ? 'LK' : 'P';
                    $maxChildAge = max(3, min(25, $headAge - 20));
                    $childAge = mt_rand(1, $maxChildAge);
                    $childDob = Carbon::now()->subYears($childAge)->subDays(mt_rand(0, 364));

                    if ($childAge < 6) {
                        $cEdu = 'Blm Sekolah';
                        $cJob = 'Belum Bekerja';
                    } elseif ($childAge <= 11) {
                        $cEdu = 'Blm Tamat SD';
                        $cJob = 'Pelajar / Mahasiswa';
                    } elseif ($childAge <= 14) {
                        $cEdu = 'Tamat SD';
                        $cJob = 'Pelajar / Mahasiswa';
                    } elseif ($childAge <= 17) {
                        $cEdu = 'Tamat SLTP';
                        $cJob = 'Pelajar / Mahasiswa';
                    } elseif ($childAge <= 21) {
                        $cEdu = 'Tamat SLTA';
                        $cJob = mt_rand(0, 1) === 0 ? 'Pelajar / Mahasiswa' : $pick(['Karyawan Swasta', 'Wiraswasta', 'Belum Bekerja']);
                    } else {
                        $cEdu = $pick(['Tamat SLTA', 'Tamat SLTA', 'Tamat D-3', 'Tamat S-1']);
                        $cJob = $childJk === 'LK' ? $pick(['Karyawan Swasta', 'Wiraswasta', 'Buruh Harian Lepas']) : $pick(['Karyawan Swasta', 'Wiraswasta', 'Belum Bekerja']);
                    }

                    $records[] = [
                        'nik' => $makeNik($childDob, $childJk),
                        'no_kk' => $noKk,
                        'nama_lengkap' => $makeName($childJk),
                        'jenis_kelamin' => $childJk,
                        'hubungan' => 'Anak',
                        'tempat_lahir' => $pick($birthPlaces),
                        'tanggal_lahir' => $childDob->format('Y-m-d'),
                        'status' => 'Blm Kawin',
                        'pendidikan' => $cEdu,
                        'pekerjaan' => $cJob,
                        'dusun' => $reg['dusun'],
                        'rt' => $reg['rt'],
                        'rw' => $reg['rw'],
                        'desa' => 'Mancagar',
                    ];
                    $membersAdded++;
                }

                $remaining -= $famSize;
            }
        }

        // Pastikan jumlah tepat 289
        $records = array_slice($records, 0, 289);

        // Pilih penduduk dewasa untuk menyinkronkan relasi foreign key pada tabel surat
        $adults = array_values(array_filter($records, fn ($r) => in_array($r['hubungan'], ['Kpl. Keluarga', 'Istri'], true)));

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        try {
            DB::table('penduduk')->delete();

            foreach (array_chunk($records, 100) as $chunk) {
                DB::table('penduduk')->insert($chunk);
            }

            // Sinkronkan riwayat surat yang ada agar tetap valid secara foreign key & biodata
            $adultIdx = 0;
            foreach (['surat', 'surat__keteranganusaha', 'surat_domisili'] as $tbl) {
                if (! DB::getSchemaBuilder()->hasTable($tbl)) {
                    continue;
                }
                $rows = DB::table($tbl)->orderBy('id')->get();
                foreach ($rows as $row) {
                    $person = $adults[$adultIdx % count($adults)];
                    $adultIdx++;

                    DB::table($tbl)->where('id', $row->id)->update([
                        'nik' => $person['nik'],
                        'no_kk' => $person['no_kk'],
                        'nama' => $person['nama_lengkap'],
                        'jenis_kelamin' => $person['jenis_kelamin'],
                        'tempat_lahir' => $person['tempat_lahir'],
                        'tanggal_lahir' => $person['tanggal_lahir'],
                        'status_penduduk' => $person['status'],
                        'pekerjaan' => $person['pekerjaan'],
                        'dusun' => $person['dusun'],
                        'rt' => $person['rt'],
                        'rw' => $person['rw'],
                    ]);
                }
            }

            if (DB::getSchemaBuilder()->hasTable('users_surat')) {
                $uRows = DB::table('users_surat')->get();
                foreach ($uRows as $i => $uRow) {
                    $person = $adults[$i % count($adults)];
                    DB::table('users_surat')->where('id', $uRow->id)->update([
                        'nik' => $person['nik'],
                    ]);
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}
