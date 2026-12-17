<?php

namespace Database\Seeders;

use App\Models\AparaturDesa;
use Illuminate\Database\Seeder;

class AparaturDesaSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan entri lama yang hanya berisi gambar statis tanpa nama pejabat
        AparaturDesa::whereNull('nama')->delete();

        $pejabat = [
            [
                'jabatan' => 'Pj. Kepala Desa',
                'nama' => 'Ika Restika, A.Md.',
                'posisi' => 'kepala_desa',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'jabatan' => 'Sekretaris Desa',
                'nama' => 'Nana Setiana',
                'posisi' => 'sekretaris_desa',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'jabatan' => 'Kaur Keuangan',
                'nama' => 'Sudirman',
                'posisi' => 'kaur',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'jabatan' => 'Kaur Perencanaan',
                'nama' => 'Uu Junaedi',
                'posisi' => 'kaur',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'jabatan' => 'Kaur Umum',
                'nama' => 'Julia',
                'posisi' => 'kaur',
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'jabatan' => 'Kasi Pelayanan',
                'nama' => 'Maryono',
                'posisi' => 'kasi',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'jabatan' => 'Kasi Kesejahteraan',
                'nama' => 'Anggi Anugrah',
                'posisi' => 'kasi',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'jabatan' => 'Kasi Pemerintahan',
                'nama' => 'Karsadi',
                'posisi' => 'kasi',
                'urutan' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($pejabat as $item) {
            AparaturDesa::updateOrCreate(
                ['jabatan' => $item['jabatan']],
                $item
            );
        }
    }
}
