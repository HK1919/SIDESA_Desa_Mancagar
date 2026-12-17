<?php

namespace Database\Seeders;

use App\Models\ELearningModule;
use App\Models\ELearningQuiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class ELearningSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('level', 'admin')->value('id') ?? User::value('id');

        $modules = [
            [
                'slug' => 'hidup-sehat',
                'judul' => 'Perilaku Hidup Bersih dan Sehat (PHBS)',
                'kategori' => 'Kesehatan',
                'ringkasan' => 'Panduan praktis penerapan 10 indikator PHBS tatanan rumah tangga, teknik cuci tangan pakai sabun, gizi seimbang, serta pencegahan penyakit menular di lingkungan keluarga.',
                'video_path' => null,
                'urutan' => 1,
                'konten' => '<h3>Mengenal PHBS di Lingkungan Rumah Tangga</h3>
<p>Perilaku Hidup Bersih dan Sehat (PHBS) adalah sekumpulan perilaku yang dipraktikkan atas dasar kesadaran untuk menolong diri sendiri dan keluarga di bidang kesehatan serta berperan aktif mewujudkan masyarakat desa yang sehat.</p>

<h3>10 Indikator PHBS Rumah Tangga</h3>
<ol>
    <li><strong>Persalinan ditolong tenaga kesehatan:</strong> Memastikan keselamatan ibu dan bayi melalui bidan atau dokter di fasilitas kesehatan.</li>
    <li><strong>Memberi bayi ASI Eksklusif:</strong> Memberikan hanya Air Susu Ibu selama 6 bulan pertama tanpa makanan atau minuman tambahan.</li>
    <li><strong>Menimbang bayi dan balita setiap bulan:</strong> Memantau pertumbuhan balita secara rutin di Posyandu untuk mencegah stunting.</li>
    <li><strong>Menggunakan air bersih:</strong> Memakai air yang tidak berwarna, tidak berbau, dan tidak berasa untuk minum, memasak, dan mandi.</li>
    <li><strong>Mencuci tangan dengan air bersih dan sabun:</strong> Dilakukan sebelum makan, setelah buang air, dan setelah beraktivitas di luar rumah selama minimal 20 detik.</li>
    <li><strong>Menggunakan jamban sehat:</strong> Mencegah pencemaran sumber air dan penyebaran penyakit diare maupun cacingan.</li>
    <li><strong>Memberantas jentik nyamuk di rumah:</strong> Menerapkan gerakan 3M Plus (Menguras, Menutup, dan Mendaur ulang barang bekas) secara rutin setiap minggu.</li>
    <li><strong>Makan buah dan sayur setiap hari:</strong> Memenuhi kebutuhan vitamin, mineral, dan serat harian keluarga.</li>
    <li><strong>Melakukan aktivitas fisik setiap hari:</strong> Berolahraga atau bergerak aktif minimal 30 menit setiap hari untuk menjaga kebugaran jantung.</li>
    <li><strong>Tidak merokok di dalam rumah:</strong> Melindungi anggota keluarga, khususnya anak-anak dan ibu hamil, dari bahaya asap rokok pasif.</li>
</ol>

<h3>Langkah Cuci Tangan Pakai Sabun (CTPS)</h3>
<ul>
    <li>Basahi kedua tangan dengan air mengalir yang bersih lalu gunakan sabun secukupnya.</li>
    <li>Gosok telapak tangan, punggung tangan, sela-sela jari, ujung kuku, dan ibu jari secara merata minimal 20 detik.</li>
    <li>Bilas hingga bersih dengan air mengalir dan keringkan memakai handuk bersih atau tisu.</li>
</ul>

<h3>Manfaat Penerapan PHBS bagi Keluarga</h3>
<p>Keluarga yang konsisten menerapkan PHBS memiliki daya tahan tubuh lebih baik, menurunkan risiko penyakit infeksi seperti diare dan demam berdarah, menghemat biaya pengobatan, serta mendukung tumbuh kembang anak secara optimal.</p>',
                'quizzes' => [
                    [
                        'pertanyaan' => 'Apa tujuan utama penerapan Perilaku Hidup Bersih dan Sehat (PHBS) di rumah tangga?',
                        'opsi_a' => 'Meningkatkan kesadaran keluarga agar mampu menjaga kesehatan secara mandiri',
                        'opsi_b' => 'Menggantikan seluruh peran puskesmas dan tenaga kesehatan',
                        'opsi_c' => 'Mengurangi jumlah makanan harian anggota keluarga',
                        'opsi_d' => 'Menghilangkan kebutuhan air bersih di rumah',
                        'jawaban_benar' => 'a',
                        'pembahasan' => 'PHBS bertujuan menumbuhkan kesadaran keluarga untuk menjaga kesehatan diri, keluarga, dan lingkungan.',
                    ],
                    [
                        'pertanyaan' => 'Berapa lama periode pemberian ASI Eksklusif yang dianjurkan dalam indikator PHBS?',
                        'opsi_a' => '2 bulan pertama',
                        'opsi_b' => '4 bulan pertama',
                        'opsi_c' => '6 bulan pertama',
                        'opsi_d' => '12 bulan tanpa makanan pendamping',
                        'jawaban_benar' => 'c',
                        'pembahasan' => 'ASI Eksklusif diberikan selama 6 bulan pertama kehidupan bayi tanpa makanan atau minuman tambahan.',
                    ],
                    [
                        'pertanyaan' => 'Apa ciri utama air bersih yang layak digunakan untuk kebutuhan rumah tangga?',
                        'opsi_a' => 'Berwarna keruh namun berbau segar',
                        'opsi_b' => 'Tidak berwarna, tidak berbau, dan tidak berasa',
                        'opsi_c' => 'Berbusa ketika dituangkan ke dalam gelas',
                        'opsi_d' => 'Terasa sedikit asin dan hangat',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Air bersih yang sehat secara fisik bersifat jernih (tidak berwarna), tidak berbau, dan tidak berasa.',
                    ],
                    [
                        'pertanyaan' => 'Berapa durasi minimal menggosok tangan saat Cuci Tangan Pakai Sabun (CTPS)?',
                        'opsi_a' => '5 detik',
                        'opsi_b' => '10 detik',
                        'opsi_c' => '20 detik',
                        'opsi_d' => '2 menit',
                        'jawaban_benar' => 'c',
                        'pembahasan' => 'Menggosok tangan dengan sabun minimal 20 detik efektif mengangkat kotoran dan membunuh kuman.',
                    ],
                    [
                        'pertanyaan' => 'Gerakan 3M Plus untuk memberantas jentik nyamuk terdiri dari kegiatan berikut, kecuali:',
                        'opsi_a' => 'Menguras tempat penampungan air',
                        'opsi_b' => 'Menutup rapat penampungan air',
                        'opsi_c' => 'Mendaur ulang barang bekas yang menampung air',
                        'opsi_d' => 'Membiarkan genangan air terbuka di halaman rumah',
                        'jawaban_benar' => 'd',
                        'pembahasan' => 'Genangan air terbuka menjadi sarang nyamuk Aedes aegypti penyebab demam berdarah.',
                    ],
                    [
                        'pertanyaan' => 'Berapa durasi minimal aktivitas fisik harian yang dianjurkan bagi setiap anggota keluarga?',
                        'opsi_a' => '10 menit setiap minggu',
                        'opsi_b' => '30 menit setiap hari',
                        'opsi_c' => '3 jam setiap hari',
                        'opsi_d' => 'Hanya saat akhir pekan',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Aktivitas fisik rutin minimal 30 menit per hari menjaga kebugaran dan kesehatan jantung.',
                    ],
                    [
                        'pertanyaan' => 'Mengapa menimbang bayi dan balita secara rutin di Posyandu masuk dalam indikator PHBS?',
                        'opsi_a' => 'Untuk memantau pertumbuhan dan mencegah stunting sejak dini',
                        'opsi_b' => 'Hanya untuk mencatat jumlah penduduk desa',
                        'opsi_c' => 'Untuk menggantikan pemberian buah dan sayur',
                        'opsi_d' => 'Agar balita tidak perlu tidur siang',
                        'jawaban_benar' => 'a',
                        'pembahasan' => 'Penimbangan rutin bulanan di Posyandu membantu mendeteksi gangguan gizi dan stunting lebih awal.',
                    ],
                    [
                        'pertanyaan' => 'Mengapa merokok di dalam rumah dilarang dalam tatanan PHBS?',
                        'opsi_a' => 'Karena asap rokok membahayakan kesehatan keluarga sebagai perokok pasif',
                        'opsi_b' => 'Karena membuat ruangan menjadi terlalu dingin',
                        'opsi_c' => 'Karena hanya mengganggu hewan peliharaan',
                        'opsi_d' => 'Karena mengurangi pencahayaan alami rumah',
                        'jawaban_benar' => 'a',
                        'pembahasan' => 'Asap rokok di dalam ruangan berisiko tinggi bagi saluran pernapasan anak-anak, lansia, dan ibu hamil.',
                    ],
                    [
                        'pertanyaan' => 'Penggunaan jamban sehat di rumah tangga bermanfaat langsung untuk mencegah penyakit:',
                        'opsi_a' => 'Rabun jauh',
                        'opsi_b' => 'Diare dan cacingan',
                        'opsi_c' => 'Keseleo otot',
                        'opsi_d' => 'Alergi dingin',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Jamban sehat menjaga sanitasi dan mencegah pencemaran air tanah penyebab diare serta cacingan.',
                    ],
                    [
                        'pertanyaan' => 'Manakah kebiasaan yang paling tepat dilakukan sebelum makan dan setelah buang air?',
                        'opsi_a' => 'Membilas ujung jari saja dengan air di baskom',
                        'opsi_b' => 'Mengelap tangan pada pakaian tanpa mencuci',
                        'opsi_c' => 'Mencuci tangan dengan air mengalir dan sabun hingga bersih',
                        'opsi_d' => 'Langsung makan jika tangan terlihat bersih',
                        'jawaban_benar' => 'c',
                        'pembahasan' => 'Kuman tidak terlihat oleh mata, sehingga mencuci tangan memakai air mengalir dan sabun sangat penting.',
                    ],
                ],
            ],
            [
                'slug' => 'pengolahan-sampah',
                'judul' => 'Pengolahan Sampah Limbah Rumah Tangga & Eco Enzyme',
                'kategori' => 'Lingkungan',
                'ringkasan' => 'Teknik praktis pemilahan sampah organik dan anorganik rumah tangga serta panduan lengkap mengolah sisa dapur menjadi Eco Enzyme dan kompos bernilai guna.',
                'video_path' => 'vidio/Tutorial.mp4',
                'urutan' => 2,
                'konten' => '<h3>Prinsip Dasar Pemilahan Sampah Rumah Tangga</h3>
<p>Pengelolaan sampah yang baik dimulai dari rumah dengan memisahkan sampah sejak awal agar tidak menumpuk di tempat pembuangan akhir serta dapat diolah kembali menjadi produk bermanfaat.</p>
<ul>
    <li><strong>Sampah Organik (Hijau):</strong> Sisa sayuran, kulit buah, daun kering, dan sisa makanan yang mudah terurai untuk kompos atau Eco Enzyme.</li>
    <li><strong>Sampah Anorganik Daur Ulang (Kuning):</strong> Botol plastik, kardus, kertas bersih, kaleng, dan kaca yang dapat disetor ke bank sampah.</li>
    <li><strong>Sampah Residu &amp; B3 (Merah):</strong> Baterai bekas, lampu neon, pecahan kaca tajam, atau popok sekali pakai yang harus dipisahkan agar tidak mencemari lingkungan.</li>
</ul>

<h3>Mengenal Eco Enzyme dari Limbah Dapur</h3>
<p>Eco Enzyme adalah cairan serbaguna hasil fermentasi limbah organik dapur (kulit buah dan sisa sayuran segar), gula merah atau molase, serta air bersih dengan perbandingan baku <strong>1 : 3 : 10</strong>.</p>
<ul>
    <li><strong>1 bagian Gula Merah / Molase:</strong> Sumber energi bagi mikroorganisme fermentasi (jangan gunakan gula pasir putih murni).</li>
    <li><strong>3 bagian Bahan Organik Segar:</strong> Kulit jeruk, kulit nanas, kulit pepaya, atau potongan sayur mentah yang bersih dan tidak busuk.</li>
    <li><strong>10 bagian Air Bersih:</strong> Gunakan wadah plastik bertutup rapat yang masih menyisakan minimal 20% ruang kosong untuk gas fermentasi.</li>
</ul>

<h3>Langkah Pembuatan dan Masa Fermentasi</h3>
<ol>
    <li>Larutkan gula merah atau molase ke dalam air bersih di dalam wadah plastik bermulut lebar.</li>
    <li>Masukkan potongan kulit buah dan sayuran segar, aduk merata, lalu tutup rapat dan beri label tanggal pembuatan.</li>
    <li>Pada 2 minggu pertama, buka tutup wadah sebentar setiap 1 sampai 2 hari untuk membuang gas hasil fermentasi agar wadah tidak menggembung.</li>
    <li>Simpan di tempat sejuk, teduh, dan berventilasi baik (tidak terkena sinar matahari langsung) selama <strong>3 bulan (90 hari)</strong>.</li>
    <li>Setelah 90 hari, saring cairan berwarna cokelat keemasan beraroma asam segar; ampasnya dapat digunakan langsung sebagai pupuk kompos tanaman.</li>
</ol>

<h3>Manfaat Eco Enzyme untuk Rumah Tangga &amp; Pertanian</h3>
<p>Cairan Eco Enzyme yang diencerkan dapat dimanfaatkan sebagai pembersih lantai alami, pembersih saluran air mampet, pupuk cair organik untuk tanaman pekarangan, serta penetral bau tak sedap di sekitar kandang atau tempat sampah.</p>',
                'quizzes' => [
                    [
                        'pertanyaan' => 'Berapa perbandingan baku bahan (Gula : Bahan Organik : Air) untuk membuat Eco Enzyme?',
                        'opsi_a' => '1 : 2 : 5',
                        'opsi_b' => '1 : 3 : 10',
                        'opsi_c' => '2 : 3 : 8',
                        'opsi_d' => '1 : 5 : 10',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Formula standar Eco Enzyme adalah 1 bagian gula merah/molase, 3 bagian limbah organik segar, dan 10 bagian air.',
                    ],
                    [
                        'pertanyaan' => 'Berapa lama masa fermentasi yang diperlukan hingga Eco Enzyme siap dipanen?',
                        'opsi_a' => '7 hari',
                        'opsi_b' => '30 hari',
                        'opsi_c' => '90 hari (3 bulan)',
                        'opsi_d' => '1 tahun penuh',
                        'jawaban_benar' => 'c',
                        'pembahasan' => 'Proses fermentasi sempurna Eco Enzyme membutuhkan waktu 3 bulan atau sekitar 90 hari.',
                    ],
                    [
                        'pertanyaan' => 'Jenis sampah manakah yang tepat digunakan sebagai bahan baku Eco Enzyme?',
                        'opsi_a' => 'Kulit buah dan sisa sayuran mentah yang masih segar',
                        'opsi_b' => 'Sisa daging berminyak dan tulang ikan',
                        'opsi_c' => 'Plastik kemasan makanan ringan',
                        'opsi_d' => 'Baterai bekas dan pecahan kaca',
                        'jawaban_benar' => 'a',
                        'pembahasan' => 'Eco Enzyme dibuat dari kulit buah dan sayuran mentah segar, bukan daging, minyak, atau bahan anorganik.',
                    ],
                    [
                        'pertanyaan' => 'Mengapa wadah fermentasi Eco Enzyme disarankan berbahan plastik dan tidak diisi penuh hingga tutup?',
                        'opsi_a' => 'Agar berat wadah menjadi sangat ringan',
                        'opsi_b' => 'Menyisakan ruang kosong untuk gas fermentasi dan mencegah wadah pecah',
                        'opsi_c' => 'Supaya sinar matahari langsung masuk ke cairan',
                        'opsi_d' => 'Agar air cepat menguap habis',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Fermentasi menghasilkan gas; wadah kaca bisa pecah dan ruang kosong minimal 20% mencegah cairan meluap.',
                    ],
                    [
                        'pertanyaan' => 'Apa yang perlu dilakukan pada 2 minggu pertama masa fermentasi Eco Enzyme?',
                        'opsi_a' => 'Menjemur wadah di bawah terik matahari setiap siang',
                        'opsi_b' => 'Membuka tutup sebentar secara berkala untuk membuang gas fermentasi',
                        'opsi_c' => 'Menambahkan deterjen cair ke dalam wadah',
                        'opsi_d' => 'Membuang seluruh air lalu menggantinya setiap hari',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Pada 14 hari pertama produksi gas cukup tinggi, sehingga tutup perlu dibuka sebentar agar tekanan gas keluar.',
                    ],
                    [
                        'pertanyaan' => 'Baterai bekas dan lampu neon rusak termasuk dalam kelompok sampah:',
                        'opsi_a' => 'Sampah organik hijau',
                        'opsi_b' => 'Sampah kompos dapur',
                        'opsi_c' => 'Sampah B3 / Residu (Merah)',
                        'opsi_d' => 'Bahan pembuat pupuk cair',
                        'jawaban_benar' => 'c',
                        'pembahasan' => 'Baterai dan lampu mengandung bahan berbahaya dan beracun (B3) yang harus dipisahkan dari sampah biasa.',
                    ],
                    [
                        'pertanyaan' => 'Apa warna dan aroma ciri khas Eco Enzyme yang berhasil dipanen?',
                        'opsi_a' => 'Hitam pekat dan berbau busuk menyengat',
                        'opsi_b' => 'Cokelat keemasan dengan aroma asam segar fermentasi',
                        'opsi_c' => 'Putih seperti susu dan berbau amis',
                        'opsi_d' => 'Bening seperti air keran tanpa aroma',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Eco Enzyme yang berhasil berwarna cokelat gelap/keemasan dengan aroma asam segar khas buah fermentasi.',
                    ],
                    [
                        'pertanyaan' => 'Dapat dimanfaatkan menjadi apakah ampas sisa saringan Eco Enzyme?',
                        'opsi_a' => 'Harus dibakar agar tidak berbau',
                        'opsi_b' => 'Digunakan langsung sebagai pupuk kompos bagi tanaman',
                        'opsi_c' => 'Dibuang ke aliran sungai desa',
                        'opsi_d' => 'Dijadikan bahan campuran cat tembok',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Ampas Eco Enzyme masih kaya unsur organik sehingga sangat baik dipakai sebagai pupuk kompos tanaman.',
                    ],
                    [
                        'pertanyaan' => 'Di manakah tempat penyimpanan yang ideal untuk wadah fermentasi Eco Enzyme?',
                        'opsi_a' => 'Di ruang sejuk, teduh, dan berventilasi baik tanpa sinar matahari langsung',
                        'opsi_b' => 'Di atas genteng rumah yang terkena panas langsung',
                        'opsi_c' => 'Di dalam freezer kulkas',
                        'opsi_d' => 'Di samping kompor yang menyala setiap hari',
                        'jawaban_benar' => 'a',
                        'pembahasan' => 'Suhu stabil di tempat teduh dan berventilasi menjaga aktivitas mikroorganisme fermentasi berjalan baik.',
                    ],
                    [
                        'pertanyaan' => 'Salah satu manfaat cairan Eco Enzyme yang diencerkan di lingkungan rumah tangga adalah:',
                        'opsi_a' => 'Bahan bakar kendaraan bermotor',
                        'opsi_b' => 'Pembersih lantai alami dan penetral bau tak sedap',
                        'opsi_c' => 'Pengganti minyak goreng di dapur',
                        'opsi_d' => 'Lem perekat kayu bangunan',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Eco Enzyme encer efektif sebagai pembersih lantai ramah lingkungan, pembersih saluran, dan penghilang bau.',
                    ],
                ],
            ],
            [
                'slug' => 'manajemen-keuangan',
                'judul' => 'Manajemen Keuangan Rumah Tangga',
                'kategori' => 'Ekonomi & Keuangan',
                'ringkasan' => 'Panduan menyusun anggaran keluarga dengan metode 50-30-20, membedakan kebutuhan dan keinginan, membangun dana darurat, serta mengelola usaha mikro secara sehat.',
                'video_path' => null,
                'urutan' => 3,
                'konten' => '<h3>Mengapa Pengelolaan Keuangan Keluarga Penting?</h3>
<p>Manajemen keuangan rumah tangga yang terencana membantu keluarga memenuhi kebutuhan pokok bulanan, menghindari jeratan utang konsumtif, serta menyiapkan tabungan pendidikan anak dan dana darurat untuk situasi tak terduga.</p>

<h3>Metode Anggaran Praktis 50 - 30 - 20</h3>
<ul>
    <li><strong>50% untuk Kebutuhan Pokok:</strong> Belanja pangan harian, listrik, air, biaya sekolah anak, transportasi kerja, dan cicilan produktif.</li>
    <li><strong>30% untuk Keinginan &amp; Sosial:</strong> Rekreasi keluarga, hobi, belanja non-primer, atau sumbangan sosial kemasyarakatan yang tetap terkontrol.</li>
    <li><strong>20% untuk Tabungan &amp; Dana Darurat:</strong> Disisihkan di awal saat menerima penghasilan, bukan menunggu sisa di akhir bulan.</li>
</ul>

<h3>Membedakan Kebutuhan dan Keinginan</h3>
<p>Langkah paling sederhana mencegah pemborosan adalah selalu bertanya sebelum membeli: apakah barang ini wajib dimiliki untuk kelangsungan hidup dan pekerjaan (<strong>kebutuhan</strong>), atau hanya sekadar pelengkap gaya hidup (<strong>keinginan</strong>)?</p>

<h3>Membangun Dana Darurat &amp; Pemisahan Keuangan UMKM</h3>
<ol>
    <li><strong>Target Dana Darurat:</strong> Idealnya keluarga menyiapkan dana darurat sebesar 3 sampai 6 kali pengeluaran bulanan pada rekening terpisah yang mudah dicairkan.</li>
    <li><strong>Catat Arus Kas Harian:</strong> Gunakan buku kas sederhana atau aplikasi catatan ponsel untuk mencatat pemasukan dan pengeluaran setiap hari.</li>
    <li><strong>Pisahkan Uang Usaha dan Uang Dapur:</strong> Bagi pelaku UMKM desa, uang modal dagang tidak boleh tercampur dengan belanja rumah tangga agar keuntungan usaha bisa dihitung secara akurat.</li>
    <li><strong>Hindari Pinjaman Online Ilegal:</strong> Jika membutuhkan tambahan modal usaha, prioritaskan lembaga keuangan resmi yang berizin dan hitung kemampuan cicilan maksimal 30% dari penghasilan bulanan.</li>
</ol>',
                'quizzes' => [
                    [
                        'pertanyaan' => 'Dalam metode anggaran 50-30-20, porsi 50% penghasilan dialokasikan untuk:',
                        'opsi_a' => 'Kebutuhan pokok keluarga seperti pangan, listrik, dan pendidikan',
                        'opsi_b' => 'Belanja hiburan dan rekreasi akhir pekan',
                        'opsi_c' => 'Membeli barang mewah secara kredit',
                        'opsi_d' => 'Menyimpan seluruh uang tanpa dibelanjakan',
                        'jawaban_benar' => 'a',
                        'pembahasan' => 'Porsi terbesar (50%) pada rumus 50-30-20 diprioritaskan untuk memenuhi kebutuhan pokok wajib bulanan.',
                    ],
                    [
                        'pertanyaan' => 'Kapan waktu terbaik menyisihkan uang untuk tabungan dan dana darurat?',
                        'opsi_a' => 'Di akhir bulan jika kebetulan masih ada sisa',
                        'opsi_b' => 'Di awal tepat setelah menerima penghasilan',
                        'opsi_c' => 'Hanya setahun sekali saat hari raya',
                        'opsi_d' => 'Setelah seluruh keinginan terpenuhi',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Menyisihkan tabungan di awal gajian atau panen memastikan target simpanan tercapai secara disiplin.',
                    ],
                    [
                        'pertanyaan' => 'Berapa kisaran ideal dana darurat yang disarankan untuk sebuah keluarga?',
                        'opsi_a' => '1 kali pengeluaran harian',
                        'opsi_b' => '1 minggu biaya belanja dapur',
                        'opsi_c' => '3 sampai 6 kali pengeluaran bulanan',
                        'opsi_d' => '50 kali penghasilan tahunan',
                        'jawaban_benar' => 'c',
                        'pembahasan' => 'Dana darurat 3 sampai 6 kali pengeluaran bulanan melindungi keluarga saat terjadi sakit atau kehilangan pendapatan.',
                    ],
                    [
                        'pertanyaan' => 'Manakah contoh yang termasuk kategori KEBUTUHAN pokok rumah tangga?',
                        'opsi_a' => 'Mengganti ponsel baru setiap 6 bulan sekali mengikuti tren',
                        'opsi_b' => 'Membeli bahan makanan pokok dan membayar tagihan listrik rumah',
                        'opsi_c' => 'Membeli sepatu koleksi edisi terbatas',
                        'opsi_d' => 'Berlangganan berbagai layanan hiburan yang jarang dipakai',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Bahan makanan pokok dan listrik adalah kebutuhan dasar untuk menunjang kehidupan sehari-hari.',
                    ],
                    [
                        'pertanyaan' => 'Mengapa pelaku UMKM desa wajib memisahkan uang modal usaha dengan uang belanja dapur?',
                        'opsi_a' => 'Agar keuntungan dan perputaran modal usaha dapat dihitung secara akurat',
                        'opsi_b' => 'Supaya jumlah dompet yang dimiliki lebih banyak',
                        'opsi_c' => 'Agar tidak perlu mencatat pemasukan harian',
                        'opsi_d' => 'Supaya pajak penjualan menjadi nol',
                        'jawaban_benar' => 'a',
                        'pembahasan' => 'Pemisahan kas usaha dan kas rumah tangga mencegah modal dagang habis terpakai tanpa disadari.',
                    ],
                    [
                        'pertanyaan' => 'Dalam aturan kesehatan keuangan, batas aman maksimal total cicilan utang per bulan adalah:',
                        'opsi_a' => '100% dari penghasilan bulanan',
                        'opsi_b' => '75% dari penghasilan bulanan',
                        'opsi_c' => 'Maksimal 30% dari penghasilan bulanan',
                        'opsi_d' => 'Tidak ada batas selama masih bisa meminjam',
                        'jawaban_benar' => 'c',
                        'pembahasan' => 'Menjaga cicilan maksimal 30% penghasilan memastikan arus kas kebutuhan pokok keluarga tetap aman.',
                    ],
                    [
                        'pertanyaan' => 'Apa fungsi utama mencatat pemasukan dan pengeluaran kas harian secara rutin?',
                        'opsi_a' => 'Membuat belanja menjadi semakin boros',
                        'opsi_b' => 'Mengetahui ke mana uang mengalir sehingga kebocoran anggaran mudah dievaluasi',
                        'opsi_c' => 'Menghilangkan kewajiban membayar listrik bulanan',
                        'opsi_d' => 'Menggandakan saldo tabungan secara instan',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Catatan kas harian membantu keluarga melihat pos pengeluaran kecil yang sering membuat anggaran bocor.',
                    ],
                    [
                        'pertanyaan' => 'Di manakah sebaiknya dana darurat rumah tangga disimpan?',
                        'opsi_a' => 'Di rekening terpisah yang aman dan mudah dicairkan sewaktu-waktu',
                        'opsi_b' => 'Pada aset yang sangat sulit dijual dan butuh waktu bertahun-tahun',
                        'opsi_c' => 'Dicampur dengan uang belanja harian di kantong celana',
                        'opsi_d' => 'Dipinjamkan seluruhnya tanpa catatan',
                        'jawaban_benar' => 'a',
                        'pembahasan' => 'Dana darurat harus likuid (mudah dicairkan saat mendesak) namun terpisah dari rekening belanja rutin.',
                    ],
                    [
                        'pertanyaan' => 'Dalam rumus 50-30-20, porsi 20% dialokasikan untuk:',
                        'opsi_a' => 'Belanja impulsif diskon daring',
                        'opsi_b' => 'Tabungan, dana darurat, atau investasi masa depan',
                        'opsi_c' => 'Biaya pulsa hiburan semata',
                        'opsi_d' => 'Pembayaran denda keterlambatan',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Minimal 20% penghasilan disiapkan untuk tabungan, dana darurat, dan tujuan keuangan jangka panjang.',
                    ],
                    [
                        'pertanyaan' => 'Langkah paling bijak sebelum memutuskan mengambil pinjaman modal usaha adalah:',
                        'opsi_a' => 'Memilih pinjaman online ilegal karena syaratnya sangat cepat',
                        'opsi_b' => 'Memilih lembaga resmi berizin dan menghitung kemampuan bayar cicilan',
                        'opsi_c' => 'Meminjam sebesar mungkin tanpa rencana penggunaan dana',
                        'opsi_d' => 'Menggunakan pinjaman modal untuk membeli barang konsumtif',
                        'jawaban_benar' => 'b',
                        'pembahasan' => 'Pinjaman produktif harus melalui lembaga resmi berizin dengan perhitungan cicilan sesuai kemampuan usaha.',
                    ],
                ],
            ],
        ];

        foreach ($modules as $modData) {
            $quizzes = $modData['quizzes'];
            unset($modData['quizzes']);

            $modData['user_id'] = $adminId;
            $modData['estimasi_menit'] = ELearningModule::estimateReadingMinutes($modData['konten']);
            $modData['status'] = 'published';

            $module = ELearningModule::updateOrCreate(
                ['slug' => $modData['slug']],
                $modData
            );

            if ($module->quizzes()->count() === 0) {
                foreach ($quizzes as $idx => $q) {
                    ELearningQuiz::create([
                        'module_id' => $module->id,
                        'urutan' => $idx + 1,
                        'pertanyaan' => $q['pertanyaan'],
                        'opsi_a' => $q['opsi_a'],
                        'opsi_b' => $q['opsi_b'],
                        'opsi_c' => $q['opsi_c'],
                        'opsi_d' => $q['opsi_d'],
                        'jawaban_benar' => $q['jawaban_benar'],
                        'pembahasan' => $q['pembahasan'],
                        'sumber' => 'manual',
                    ]);
                }
            }
        }
    }
}
