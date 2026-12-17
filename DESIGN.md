# DESIGN.md: Sistem Desain SIDESA Desa Mancagar (Opsi B: Modern & Dinamis)

## Identitas & Arah Desain (Design Read)
Reading this as: Portal layanan publik pemerintahan desa modern dan ruang kerja administrasi internal untuk warga serta aparatur Desa Mancagar (Kecamatan Lebakwangi, Kabupaten Kuningan), dalam bahasa visual **Editorial Civic Nusantara** yang hangat, jernih, dan berwibawa, dial **ENERGY 2 / RHYTHM 2 / MOTION 2**.

- **Dial:** `ENERGY 2 / RHYTHM 2 / MOTION 2`
  - **ENERGY 2 (Balanced):** Modern, hangat, dan informatif tanpa terkesan kaku seperti template 2016 maupun berlebihan seperti situs agensi eksperimental.
  - **RHYTHM 2 (Consistent with intentional breaks):** Komposisi antarbagian bervariasi sesuai fungsi konten (hero asimetris, strip data tipografis, layanan unggulan horizontal + daftar terstruktur, grid katalog UMKM, dan dasbor admin berbasis prioritas surat), bukan cetakan 3 kartu identik berulang.
  - **MOTION 2 (Purposeful transitions):** Transisi halus pada perpindahan tab, drawer mobile, modal detail, filter pencarian, dan scroll-reveal terarah; seluruh gerak non-esensial berhenti otomatis saat `prefers-reduced-motion: reduce`, dan nol animasi berulang tanpa henti (`infinite`).

## Palet Warna (R-01, R-25, R-29)
Dibatasi pada **2 warna inti + 1 warna aksen + netral hangat** (seluruh pasangan terverifikasi lulus WCAG AA >= `4.5:1` teks normal dan >= `3:1` non-teks):

| Peran | Light Mode (Default) | Dark Mode | Alasan (R-31) |
|---|---|---|---|
| Canvas utama | `#F7F5F0` | `#0F172A` | Kertas arsip hangat membedakan portal desa dari putih-abu SaaS generik; gelap slate untuk kenyamanan baca malam. |
| Permukaan kartu | `#FFFFFF` | `#1E293B` | Memisahkan blok konten dari canvas memakai batas struktural tanpa bayangan berlebihan. |
| Permukaan sekunder | `#EFECE4` | `#273449` | Memberi kedalaman halus pada strip informasi dan field baca-saja. |
| Garis batas | `#D9D4C9` | `#334155` | Menjaga batas komponen >= 3:1 terhadap permukaan utama pada kontrol aktif. |
| Teks utama | `#141C2B` (`15.66:1`) | `#F1F5F9` (`16.30:1`) | Keterbacaan tinggi untuk semua kelompok usia warga desa. |
| Teks sekunder | `#4A5568` (`6.91:1`) | `#CBD5E1` (`9.85:1`) | Metadata tetap jelas terbaca di layar ponsel luar ruangan. |
| Inti 1: Civic Navy | `#162C4E` (`13.96:1` vs putih) | `#93C5FD` (aksen teks) / `#162C4E` (header) | Kewibawaan institusi Pemerintah Desa Mancagar. |
| Inti 2: Earth Forest | `#1E5631` (`8.64:1` vs putih) | `#86EFAC` (`10.42:1` vs `#1E293B`) | Karakter agraris Kuningan; khusus untuk pertanian, lingkungan, dan status disetujui. |
| Aksen tunggal: Burnt Amber | `#B45309` (`5.02:1` vs putih, `4.61:1` vs `#F7F5F0`) | `#FBBF24` (`8.76:1` vs `#1E293B`, `10.69:1` vs `#0F172A`) | Menandai aksi utama warga (Ajukan Surat) dan antrean surat yang membutuhkan tindakan admin. |

## Tipografi (R-06, R-31)
- **Judul Editorial & Sambutan:** `Georgia, Cambria, 'Times New Roman', serif` untuk menghadirkan wibawa dokumen resmi desa sekaligus kontras visual yang jelas dengan antarmuka fungsional.
- **Antarmuka & Teks Isi:** `'Segoe UI', system-ui, -apple-system, sans-serif` (nol script pihak ketiga pemblokir render sesuai R-40) dengan `font-variant-numeric: tabular-nums` pada angka statistik, harga UMKM, dan NIK/No. KK agar kolom angka sejajar presisi.
- **Skala Responsif:** Memakai `clamp()` pada judul utama (`clamp(1.75rem, 3.2vw, 2.75rem)`) sehingga tidak pernah terpotong di layar `375px`.

## Motif Identitas, Radius & Elevasi (R-11, R-12, R-31)
- **Motif Identitas:** Garis tipis struktural (`1px solid`) dan penomoran indeks bergaya arsip surat desa (`01 /`, `02 /`) tanpa garis kiri dekoratif warna-warni, tanpa kapsul eyebrow di atas `<h1>`, dan tanpa emoji dekoratif.
- **Skala Radius:** `6px` untuk input & tombol standar, `10px` untuk kartu & panel, `999px` khusus lencana status nyata (misalnya `Menunggu`, `Disetujui`).
- **Elevasi:** Kartu reguler duduk datar memakai garis tepi; bayangan hanya dipakai pada elemen melayang (modal, drawer mobile, panel chatbot, dan status hover fokus).

## Standar Aksesibilitas & Mobile (R-03, R-26, R-32, R-39, R-40)
- Target sentuh minimum `44x44px` di seluruh tombol, tab, chip filter, dan navigasi mobile.
- Navigasi desktop 1 baris bersih (`<= 7` item utama); mobile memakai tombol `"Menu"` berlabel jelas + slide-over drawer yang bisa ditutup dengan `Escape`.
- Semua gambar menyertakan `alt` bermakna serta dimensi/`aspect-ratio` eksplisit; gambar hero memakai `<img>` HTML dengan `fetchpriority="high"`.
- Fokus keyboard (`:focus-visible`) kontras tinggi di mode terang maupun gelap, nol `outline: none` tanpa pengganti.
