<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProductCategorySeeder::class);

        $categories = ProductCategory::pluck('id', 'slug');

        $products = [
            [
                'nama' => 'Lilin Aromaterapi Minyak Jelantah',
                'kategori' => 'kerajinan',
                'harga' => 20000,
                'stok' => 35,
                'is_featured' => true,
                'gambar' => 'products/lilin-aromaterapi.jpg',
                'deskripsi' => 'Lilin aromaterapi ramah lingkungan buatan Kader PKK Desa Mancagar dari minyak jelantah rumah tangga yang telah melalui proses penyaringan higienis dan diperkaya minyak esensial alami (sereh & lavender). Cocok untuk relaksasi ruangan sekaligus mendukung pengurangan limbah rumah tangga.',
            ],
            [
                'nama' => 'Sabun Padat Alami Olahan Warga (100 g)',
                'kategori' => 'kerajinan',
                'harga' => 10000,
                'stok' => 50,
                'is_featured' => true,
                'gambar' => 'products/sabun-padat-alami.jpg',
                'deskripsi' => 'Sabun batang ramah lingkungan hasil pengolahan minyak jelantah tersaring oleh kelompok masyarakat Desa Mancagar. Ampuh mengangkat noda membandel pada pakaian dan peralatan rumah tangga, dikemas rapi dan higienis.',
            ],
            [
                'nama' => 'Sabun Cuci Cair Eco-Friendly (500 ml)',
                'kategori' => 'kerajinan',
                'harga' => 14000,
                'stok' => 40,
                'is_featured' => true,
                'gambar' => 'products/sabun-cuci-cair.jpg',
                'deskripsi' => 'Sabun cuci piring cair higienis beraroma jeruk nipis segar hasil produksi kelompok ibu-ibu PKK Desa Mancagar. Lembut di tangan, efektif membersihkan minyak dan lemak pada peralatan dapur.',
            ],
            [
                'nama' => 'Pupuk Kompos Padat / Kasgot Organik (2 kg)',
                'kategori' => 'pertanian',
                'harga' => 18000,
                'stok' => 60,
                'is_featured' => true,
                'gambar' => 'products/pupuk-kompos-kasgot.jpg',
                'deskripsi' => 'Pupuk organik padat (kasgot) kaya unsur hara hasil budidaya maggot Black Soldier Fly (BSF) oleh Koperasi Desa Merah Putih Desa Mancagar. Membantu menyuburkan tanah sawah, kebun sayuran, maupun tanaman pekarangan secara alami.',
            ],
            [
                'nama' => 'Pupuk Organik Cair / POC (1 Liter)',
                'kategori' => 'pertanian',
                'harga' => 20000,
                'stok' => 30,
                'is_featured' => false,
                'gambar' => 'products/pupuk-organik-cair.jpg',
                'deskripsi' => 'Pupuk organik cair hasil fermentasi limbah organik rumah tangga melalui metode komposter ember tumpuk di Desa Mancagar. Praktis disemprotkan untuk merangsang pertumbuhan daun dan buah tanaman hortikultura.',
            ],
            [
                'nama' => 'Maggot BSF Segar — Pakan Ternak Alami (1 kg)',
                'kategori' => 'pertanian',
                'harga' => 12000,
                'stok' => 45,
                'is_featured' => false,
                'gambar' => 'products/maggot-bsf-segar.jpg',
                'deskripsi' => 'Larva Black Soldier Fly (maggot BSF) segar berprotein tinggi produksi Koperasi Desa Merah Putih Desa Mancagar. Menjadi pakan alternatif alami yang hemat biaya dan bergizi untuk ternak unggas serta budidaya ikan air tawar.',
            ],
            [
                'nama' => 'Beras Panen Lokal Desa Mancagar (5 kg)',
                'kategori' => 'pertanian',
                'harga' => 70000,
                'stok' => 25,
                'is_featured' => true,
                'gambar' => 'products/beras-lokal-mancagar.jpg',
                'deskripsi' => 'Beras putih pulen berkualitas langsung dari hasil panen petani Dusun Pahing, Kliwon, dan Manis, Desa Mancagar. Digiling bersih tanpa pemutih dan pengawet, harum serta pulen saat dimasak.',
            ],
            [
                'nama' => 'Keripik Singkong Renyah UMKM Desa Mancagar',
                'kategori' => 'makanan',
                'harga' => 13000,
                'stok' => 40,
                'is_featured' => false,
                'gambar' => 'products/keripik-singkong-umkm.jpg',
                'deskripsi' => 'Camilan keripik singkong tipis dan renyah produksi pelaku UMKM rumah tangga Desa Mancagar. Diolah dari singkong pilihan hasil kebun lokal dengan bumbu gurih alami tanpa bahan pengawet, kemasan standing pouch 200 g.',
            ],
            [
                'nama' => 'Minuman Herbal Jahe Merah Rumahan (250 ml)',
                'kategori' => 'minuman',
                'harga' => 15000,
                'stok' => 30,
                'is_featured' => false,
                'gambar' => 'products/minuman-herbal-jahe.jpg',
                'deskripsi' => 'Minuman herbal tradisional berbahan jahe merah segar, sereh, kayu manis, dan gula aren murni buatan warga Desa Mancagar. Menghangatkan tubuh, menjaga daya tahan, dan nikmat disajikan hangat maupun dingin.',
            ],
        ];

        foreach ($products as $item) {
            $slug = Str::slug($item['nama']);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'nama' => $item['nama'],
                    'slug' => $slug,
                    'deskripsi' => $item['deskripsi'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'status' => Product::STATUS_PUBLISHED,
                    'is_featured' => $item['is_featured'],
                ]
            );

            $categoryId = $categories[$item['kategori']] ?? null;
            if ($categoryId) {
                $product->categories()->sync([$categoryId]);
            }

            ProductImage::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'is_primary' => true,
                ],
                [
                    'path' => $item['gambar'],
                    'sort_order' => 1,
                ]
            );
        }
    }
}
