# SIDESA Desa Mancagar

Portal resmi **Sistem Informasi Desa (SIDESA) Desa Mancagar**, Kecamatan Lebakwangi, Kabupaten Kuningan, Jawa Barat. Dibangun dengan **Laravel 11**, **Bootstrap 5**, dan **MySQL** untuk transparansi informasi publik, layanan surat mandiri warga, edukasi masyarakat, serta manajemen data desa.

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.2-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)

---

## Fitur Utama

### 1. Portal Publik Desa
- **Beranda Modern & Responsif:** Hero slider profil desa, pita statistik kependudukan otomatis, sambutan Kepala Desa, agenda Desa & Karang Taruna, berita terkini, serta desain yang dioptimalkan untuk pengguna ponsel.
- **Profil & Transparansi:** Visi & Misi, struktur organisasi (SOTK) Aparatur Desa, galeri foto kegiatan, potensi desa, dan infografis kependudukan interaktif berbasis grafik.
- **Katalog Produk UMKM:** Etalase produk lokal warga Desa Mancagar beserta tombol pemesanan langsung via WhatsApp.
- **Chatbot Layanan 24 Jam:** Asisten FAQ otomatis yang dapat dikelola beserta analitik pertanyaannya dari panel admin.

### 2. Autentikasi Warga (NIK) & Pelayanan Surat Mandiri
- **Login Warga Berbasis NIK:** Khusus warga Desa Mancagar yang terdata di basis data penduduk, menggunakan NIK dan sandi awal `TempatLahir + DDMMYYYY`, dilanjutkan penyiapan keamanan wajib 1x (verifikasi 1 nomor WhatsApp OTP + pembuatan sandi pribadi).
- **Pendaftaran Warga Belum Terdata & Lupa Sandi OTP:** Warga yang belum tercatat dapat mengajukan pendataan untuk diverifikasi admin (`/verifikasi-warga`), serta memulihkan akun mandiri via verifikasi identitas KK + OTP WhatsApp.
- **Kunci 1 Kartu Keluarga (KK) & Auto-Fill NIK:** Pengajuan surat hanya diperbolehkan untuk diri sendiri atau anggota dalam 1 KK yang sama, dengan pengisian biodata otomatis.
- **3 Jenis Surat dalam 1 Tabel Ternormalisasi:** SKTM, SKU, dan SKD dikelola dalam 1 tabel `surat` (kolom `jenis_surat` dan `bidang_usaha` opsional) beserta stempel resmi desa, tanda tangan Kepala Desa, dan QR Code verifikasi keaslian publik (`/verifikasi-surat/{token}`).
- **Riwayat & Unduh Mandiri + Notifikasi WhatsApp:** Warga dapat memantau status (`Pending`, `Approve`, `Cancel`) serta mengunduh PDF resmi sendiri. Saat disetujui, sistem mengirim notifikasi WhatsApp otomatis (via Fonnte API jika dikonfigurasi, atau tombol WA Web manual).

### 3. E-Learning Dinamis & Kuis Otomatis 10 Soal
- **Manajemen Modul Dinamis:** Admin Desa dan Karang Taruna dapat menambah, menyunting, dan menerbitkan materi edukasi lengkap dengan gambar cover dan lampiran PDF.
- **Generator Kuis Hybrid:** Pembuatan 10 soal pilihan ganda otomatis menggunakan **Gemini AI** (jika `GEMINI_API_KEY` diisi) atau otomatis beralih ke **Generator Lokal Offline** tanpa koneksi internet, tetap mendukung edit dan tambah soal manual.
- **Kuis Interaktif Terbuka untuk Umum:** Dapat dikerjakan pengunjung umum tanpa login dengan soal dan pilihan acak, umpan balik benar/salah, pembahasan langsung, nilai akhir, dan predikat.

### 4. Panel Pengelolaan Desa
- Manajemen data penduduk (CRUD, import/export Excel, export PDF), aparatur desa, berita, agenda desa & Karang Taruna, galeri, produk UMKM, TTD & stempel Kepala Desa, E-Learning & kuis, FAQ chatbot, serta akun pengguna.

---

## Hak Akses Pengguna

| Peran | Akses Utama |
| :--- | :--- |
| **Pengunjung Umum** | Membaca profil, berita, agenda, galeri, infografis, katalog UMKM, E-Learning + kuis interaktif, chatbot, dan verifikasi QR surat. |
| **Warga (Login)** | Mengajukan surat daring (auto-fill NIK), memantau status pengajuan, serta mengunduh dan mencetak PDF surat yang sudah disetujui. |
| **Karang Taruna** | Dashboard, pengelolaan Berita Desa, Agenda Karang Taruna, serta Modul E-Learning & Kuis. |
| **Admin Desa** | Akses penuh seluruh modul: verifikasi & persetujuan surat, TTD & stempel desa, kependudukan, SOTK, UMKM, E-Learning, chatbot FAQ, dan akun user. |

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 11
- **Frontend:** Blade Template, Bootstrap 5.2, FontAwesome, Vite
- **Database:** MySQL / MariaDB
- **Dokumen & Utilitas:**
  - `barryvdh/laravel-dompdf` (Cetak PDF surat A4 dan laporan penduduk)
  - `chillerlan/php-qrcode` (Pembuatan QR Code verifikasi keaslian surat)
  - `maatwebsite/excel` (Import dan export data penduduk Excel)

---

## Panduan Instalasi Lokal

### 1. Prasyarat
- PHP >= 8.2 (ekstensi `gd`, `zip`, `pdo_mysql` aktif)
- Composer
- Node.js & npm
- MySQL / MariaDB (misalnya via Laragon atau XAMPP)

### 2. Clone dan Install Dependensi

```bash
git clone https://github.com/HK1919/SIDESA_Desa_Mancagar.git
cd SIDESA_Desa_Mancagar
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`, lalu buat application key:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database MySQL pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sidesa
DB_USERNAME=root
DB_PASSWORD=
```

*(Opsional)* Untuk mengaktifkan generator kuis E-Learning berbasis Gemini AI dan pengiriman OTP/notifikasi WhatsApp otomatis via Fonnte, isi pada `.env`:

```env
FONNTE_TOKEN=isi_token_fonnte_anda
GEMINI_API_KEY=isi_api_key_gemini_anda
GEMINI_MODEL=gemini-2.0-flash
```

*(Jika `FONNTE_TOKEN` kosong, OTP tetap dapat diuji pada Mode Uji Lokal dan notifikasi surat memakai tautan WA Web manual.)*

### 4. Siapkan Database & Data Awal

Buat database `db_sidesa` di MySQL, lalu jalankan migrasi skema dan seeder data awal (menggunakan data penduduk dummy sintetis yang aman untuk pengembangan):

```bash
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=AparaturDesaSeeder
php artisan db:seed --class=PendudukDummySeeder
php artisan db:seed --class=ELearningSeeder
php artisan db:seed --class=ChatbotFaqSeeder
php artisan db:seed --class=PotensiDesaSeeder
php artisan db:seed --class=ProductCategorySeeder
php artisan db:seed --class=ProductSeeder
```

### 5. Hubungkan Storage dan Jalankan Server

```bash
php artisan storage:link
php artisan serve
```

Pada terminal terpisah (jika ingin menjalankan asset dev server):

```bash
npm run dev
```

Buka aplikasi di `http://127.0.0.1:8000`.

---

## Struktur Direktori

```text
SIDESA_Desa_Mancagar/
├── app/
│   ├── Http/Controllers/     # Controller publik, panel admin, surat, dan E-Learning
│   ├── Models/               # Model Eloquent (Penduduk, Surat, ELearningModule, dll.)
│   └── Services/             # QuizGeneratorService & SuratDocumentService (PDF + QR)
├── database/
│   ├── migrations/           # Skema migrasi database Laravel
│   └── seeders/              # Seeder data awal & data dummy sintetis aman
├── docs/                     # Dokumentasi teknis, panduan setup, & deployment
├── public/
│   ├── constra/              # Aset tampilan publik & sidesa-modern.css
│   ├── adminlte/             # Aset panel admin & sidesa-admin.css
│   └── site-assets/          # Logo desa & stempel resmi default
├── resources/views/          # Template Blade frontend, panel admin, & PDF surat
└── routes/web.php            # Definisi rute publik, warga, Karang Taruna, & admin
```

---

## Dokumentasi Tambahan

- [Panduan Setup Lengkap](docs/SETUP_GUIDE.md)
- [Dokumentasi Teknis Aplikasi](docs/DOCUMENTATION.md)
- [Panduan Deployment Railway](docs/DEPLOY_RAILWAY.md)

---

## Pemecahan Masalah Umum

- **Error `This password does not use the Bcrypt algorithm`:** Pastikan password akun di tabel `users` sudah di-hash memakai `Hash::make()`. Anda dapat mereset password akun admin lewat `php artisan tinker` dengan menjalankan `App\Models\User::where('email', 'admin@gmail.com')->update(['password' => bcrypt('password_baru')])`.
- **Gambar/PDF unggahan tidak muncul:** Jalankan `php artisan storage:link` dan pastikan folder `storage/` memiliki izin tulis.
- **Perubahan tampilan Blade belum terlihat:** Jalankan `php artisan optimize:clear`.
