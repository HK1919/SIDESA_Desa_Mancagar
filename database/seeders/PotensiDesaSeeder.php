<?php

namespace Database\Seeders;

use App\Models\Potensi_desa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PotensiDesaSeeder extends Seeder
{
    public function run(): void
    {
        $targetDir = storage_path('app/public/potensi');
        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $imageMap = [
            'pertanian-mancagar.jpg' => public_path('constra/images/slider-main/desa.jpg'),
            'umkm-olahan-mancagar.jpg' => public_path('constra/images/slider-main/desa2.jpg'),
            'sosial-pemberdayaan-mancagar.jpg' => public_path('constra/images/slider-main/foto_masjid_mancagar.jpg'),
        ];

        foreach ($imageMap as $destName => $sourcePath) {
            if (File::exists($sourcePath)) {
                File::copy($sourcePath, $targetDir . DIRECTORY_SEPARATOR . $destName);
            }
        }

        // Hapus entri lama yang gambarnya hilang agar tidak tampil broken image
        Potensi_desa::where('slug', 'potensi-desa-mancagar')->delete();

        $items = [
            [
                'judul' => 'Pertanian Padi, Palawija, dan Hortikultura',
                'content' => '<p>Lahan persawahan dan tanah yang subur menjadikan sektor pertanian sebagai tulang punggung mata pencaharian sebagian besar warga Desa Mancagar di ketiga dusun (Dusun Pahing, Dusun Kliwon, dan Dusun Manis).</p><p>Komoditas utama meliputi padi sawah, palawija, serta tanaman hortikultura yang dikelola secara berkelanjutan dengan dukungan kelompok tani setempat guna menjaga ketahanan pangan desa.</p>',
                'gambar' => 'potensi/pertanian-mancagar.jpg',
            ],
            [
                'judul' => 'UMKM Warga dan Produk Olahan Limbah Rumah Tangga',
                'content' => '<p>Bersama Koperasi Desa Merah Putih, Kader PKK, dan kelompok masyarakat, warga Desa Mancagar mengembangkan berbagai produk usaha mikro lokal serta kreasi pengolahan limbah rumah tangga bernilai ekonomi.</p><p>Seluruh produk unggulan warga kini mulai dipasarkan secara daring melalui Katalog Produk SIDESA yang terhubung langsung dengan layanan pemesanan WhatsApp sehingga menjangkau pembeli di luar desa.</p>',
                'gambar' => 'potensi/umkm-olahan-mancagar.jpg',
            ],
            [
                'judul' => 'Kehidupan Sosial, Keagamaan, dan Pemberdayaan Masyarakat',
                'content' => '<p>Desa Mancagar memiliki modal sosial yang kuat melalui tradisi gotong royong di 3 RW dan 7 RT, kegiatan keagamaan yang aktif, serta sinergi lembaga desa seperti Karang Taruna, Kader PKK, dan Kader Kesehatan.</p><p>Program pemberdayaan masyarakat juga diperkuat melalui edukasi Perilaku Hidup Bersih dan Sehat (PHBS), pengelolaan sampah terpadu, dan literasi keuangan rumah tangga pada modul E-Learning SIDESA.</p>',
                'gambar' => 'potensi/sosial-pemberdayaan-mancagar.jpg',
            ],
        ];

        foreach ($items as $item) {
            $slug = Str::slug($item['judul']);
            Potensi_desa::updateOrCreate(
                ['slug' => $slug],
                [
                    'judul' => $item['judul'],
                    'slug' => $slug,
                    'content' => $item['content'],
                    'gambar' => $item['gambar'],
                ]
            );
        }
    }
}
