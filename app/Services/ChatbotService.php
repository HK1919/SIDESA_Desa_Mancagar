<?php

namespace App\Services;

use App\Models\ChatbotFaq;
use App\Models\ChatbotConversation;
use App\Models\Berita;
use App\Models\Agenda;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    const INTENTS = [
        'berita_terbaru' => ['berita', 'news', 'info terbaru', 'update', 'kabar'],
        'agenda' => ['agenda', 'kegiatan', 'acara', 'event', 'jadwal'],
        'layanan_surat' => ['surat', 'pengajuan', 'sktm', 'sku', 'domisili', 'layanan'],
        'produk' => ['produk', 'jual', 'beli', 'umkm', 'dagangan', 'katalog'],
        'profil_desa' => ['profil', 'desa', 'alamat', 'lokasi', 'visi', 'misi'],
        'kontak' => ['kontak', 'hubungi', 'telepon', 'wa', 'whatsapp', 'email'],
        'jam_operasional' => ['jam', 'buka', 'operasional', 'kapan', 'waktu'],
        'bantuan' => ['bantuan', 'help', 'tolong', 'cara', 'panduan'],
    ];

    const STATIC_RESPONSES = [
        'sapaan' => [
            'halo', 'hi', 'hey', 'selamat pagi', 'selamat siang', 
            'selamat sore', 'selamat malam', 'assalamualaikum'
        ],
        'terimakasih' => [
            'terima kasih', 'thanks', 'makasih', 'thank you', 'tq'
        ],
    ];

    public function processMessage(string $message, string $sessionId, ?int $userId = null): array
    {
        $message = strtolower(trim($message));
        $intent = $this->detectIntent($message);
        $response = $this->generateResponse($intent, $message);
        $this->saveConversation($sessionId, $userId, $message, $response['text'], $intent['type']);

        return $response;
    }

    private function detectIntent(string $message): array
    {
        foreach (self::STATIC_RESPONSES['sapaan'] as $sapaan) {
            if (strpos($message, $sapaan) !== false) {
                return ['type' => 'sapaan', 'confidence' => 1.0];
            }
        }

        foreach (self::STATIC_RESPONSES['terimakasih'] as $thanks) {
            if (strpos($message, $thanks) !== false) {
                return ['type' => 'terimakasih', 'confidence' => 1.0];
            }
        }

        $faqs = ChatbotFaq::active()->get();
        foreach ($faqs as $faq) {
            if ($faq->keywords) {
                foreach ($faq->keywords as $keyword) {
                    if (strpos($message, strtolower($keyword)) !== false) {
                        return [
                            'type' => 'faq',
                            'faq_id' => $faq->id,
                            'confidence' => 0.9
                        ];
                    }
                }
            }
        }

        foreach (self::INTENTS as $intent => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($message, $keyword) !== false) {
                    return ['type' => $intent, 'confidence' => 0.8];
                }
            }
        }

        return ['type' => 'unknown', 'confidence' => 0.0];
    }

    private function generateResponse(array $intent, string $message): array
    {
        switch ($intent['type']) {
            case 'sapaan':
                return [
                    'text' => $this->getGreetingResponse(),
                    'type' => 'text',
                    'suggestions' => ['Berita terbaru', 'Agenda desa', 'Layanan surat', 'Produk UMKM']
                ];

            case 'terimakasih':
                return [
                    'text' => 'Sama-sama. Jika ada yang ingin ditanyakan lagi, silakan hubungi layanan ini kapan saja.',
                    'type' => 'text',
                    'suggestions' => []
                ];

            case 'faq':
                $faq = ChatbotFaq::find($intent['faq_id']);
                return [
                    'text' => $faq ? $faq->answer : $this->getUnknownResponse(),
                    'type' => 'text',
                    'suggestions' => $this->getRelatedSuggestions($faq->category ?? 'umum')
                ];

            case 'berita_terbaru':
                return $this->getBeritaResponse();

            case 'agenda':
                return $this->getAgendaResponse();

            case 'layanan_surat':
                return $this->getLayananSuratResponse();

            case 'produk':
                return $this->getProdukResponse();

            case 'profil_desa':
                return $this->getProfilResponse();

            case 'kontak':
                return $this->getKontakResponse();

            case 'jam_operasional':
                return [
                    'text' => "**Jam Operasional Kantor Desa**\n\n" .
                              "Senin - Kamis: 08.00 - 14.00 WIB\n" .
                              "Jumat: 08.00 - 11.00 WIB\n\n" .
                              "Layanan informasi otomatis ini tersedia 24 jam untuk pertanyaan dasar.",
                    'type' => 'text',
                    'suggestions' => ['Layanan surat', 'Kontak admin']
                ];

            case 'bantuan':
                return [
                    'text' => "**Panduan Penggunaan Layanan Informasi**\n\n" .
                              "Anda bisa menanyakan:\n" .
                              "- **Berita**: Info terbaru dari desa\n" .
                              "- **Agenda**: Jadwal kegiatan desa\n" .
                              "- **Layanan**: Info pengajuan surat\n" .
                              "- **Produk**: Katalog UMKM desa\n" .
                              "- **Kontak**: Nomor telepon atau WhatsApp\n\n" .
                              "Atau ketik pertanyaan langsung.",
                    'type' => 'text',
                    'suggestions' => ['Berita terbaru', 'Agenda desa', 'Layanan surat']
                ];

            default:
                return [
                    'text' => $this->getUnknownResponse(),
                    'type' => 'text',
                    'suggestions' => ['Bantuan', 'Kontak admin']
                ];
        }
    }

    private function getBeritaResponse(): array
    {
        $berita = Berita::orderBy('created_at', 'desc')->limit(5)->get();
        
        if ($berita->isEmpty()) {
            return [
                'text' => 'Belum ada berita terbaru saat ini.',
                'type' => 'text',
                'suggestions' => ['Agenda desa', 'Produk UMKM']
            ];
        }

        $text = "**Berita Terbaru**\n\n";
        foreach ($berita as $index => $item) {
            $text .= ($index + 1) . ". **{$item->judul}**\n";
            $text .= "   Tanggal: " . $item->created_at->format('d M Y') . "\n";
            $text .= "   [Baca selengkapnya](" . route('berita_detail', $item->slug) . ")\n\n";
        }

        return [
            'text' => $text,
            'type' => 'list',
            'data' => $berita,
            'suggestions' => ['Agenda desa', 'Layanan surat']
        ];
    }

    private function getAgendaResponse(): array
    {
        $agenda = Agenda::where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->limit(5)
            ->get();

        $heading = "**Agenda Mendatang**\n\n";

        if ($agenda->isEmpty()) {
            $agenda = Agenda::orderBy('tanggal', 'desc')
                ->limit(5)
                ->get();
            $heading = "**Agenda Desa Terbaru**\n\n";
        }

        if ($agenda->isEmpty()) {
            return [
                'text' => 'Belum ada agenda desa yang tercatat saat ini.',
                'type' => 'text',
                'suggestions' => ['Berita terbaru', 'Produk UMKM']
            ];
        }

        $text = $heading;
        foreach ($agenda as $index => $item) {
            $judul = $item->judul ?: ($item->acara ?: 'Agenda Desa');
            $kategoriLabel = $item->kategori === Agenda::KATEGORI_KARANGTARUNA ? 'Karang Taruna' : 'Desa';
            $tanggal = $item->tanggal ? Carbon::parse($item->tanggal)->format('d M Y') : '-';
            $text .= ($index + 1) . ". **{$judul}** ({$kategoriLabel})\n";
            $text .= "   Tanggal: {$tanggal}";
            if ($item->jam) {
                $text .= " | Pukul {$item->jam}";
            }
            $text .= "\n";
            if ($item->tempat) {
                $text .= "   Lokasi: {$item->tempat}\n";
            }
            $text .= "\n";
        }

        $text .= "[Lihat semua agenda](" . route('agenda_main') . ")";

        return [
            'text' => $text,
            'type' => 'list',
            'data' => $agenda,
            'suggestions' => ['Berita terbaru', 'Layanan surat']
        ];
    }

    private function getLayananSuratResponse(): array
    {
        return [
            'text' => "**Layanan Surat Online**\n\n" .
                      "Kami menyediakan pengajuan surat secara daring:\n\n" .
                      "1. **SKTM** (Surat Keterangan Tidak Mampu)\n" .
                      "2. **SKU** (Surat Keterangan Usaha)\n" .
                      "3. **Surat Domisili**\n\n" .
                      "**Cara mengajukan:**\n" .
                      "1. Login ke akun Anda\n" .
                      "2. Pilih menu Pengajuan Surat\n" .
                      "3. Isi formulir dengan data yang benar\n" .
                      "4. Tunggu konfirmasi via WhatsApp\n\n" .
                      "Estimasi proses: 1-3 hari kerja",
            'type' => 'text',
            'suggestions' => ['Login', 'Daftar akun', 'Jam operasional']
        ];
    }

    private function getProdukResponse(): array
    {
        $produk = Product::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        if ($produk->isEmpty()) {
            return [
                'text' => 'Belum ada produk yang tersedia saat ini.',
                'type' => 'text',
                'suggestions' => ['Berita terbaru', 'Agenda desa']
            ];
        }

        $text = "**Produk UMKM Desa**\n\n";
        foreach ($produk as $index => $item) {
            $text .= ($index + 1) . ". **{$item->nama}**\n";
            $text .= "   Harga: Rp " . number_format($item->harga, 0, ',', '.') . "\n";
            $text .= "   [Lihat detail](" . route('produk.show', $item->slug) . ")\n\n";
        }

        $text .= "Ingin memesan? Buka halaman produk untuk menghubungi penjual via WhatsApp.";

        return [
            'text' => $text,
            'type' => 'list',
            'data' => $produk,
            'suggestions' => ['Lihat semua produk', 'Berita terbaru']
        ];
    }

    private function getProfilResponse(): array
    {
        return [
            'text' => "**Profil Desa Mancagar**\n\n" .
                      "Selamat datang di Sistem Informasi Desa Mancagar.\n\n" .
                      "**Layanan yang tersedia:**\n" .
                      "- Informasi berita dan agenda\n" .
                      "- Pengajuan surat daring\n" .
                      "- Katalog produk UMKM\n" .
                      "- Data aparatur desa\n" .
                      "- Galeri kegiatan\n\n" .
                      "[Beranda & lokasi](" . route('indexuser') . ")\n" .
                      "[Visi & Misi](" . url('/visimisi') . ")",
            'type' => 'text',
            'suggestions' => ['Kontak', 'Layanan surat', 'Agenda desa']
        ];
    }

    private function getKontakResponse(): array
    {
        $whatsapp = config('services.whatsapp.number', '628xxxxxxxxxx');
        
        return [
            'text' => "**Kontak Kantor Desa**\n\n" .
                      "Butuh bantuan lebih lanjut?\n\n" .
                      "**WhatsApp:** [Chat sekarang](https://wa.me/{$whatsapp})\n" .
                      "**Email:** admin@desa.go.id\n" .
                      "**Alamat:** Kantor Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan\n\n" .
                      "Jam operasional: Senin-Jumat (08.00-14.00 WIB)",
            'type' => 'text',
            'suggestions' => ['Jam operasional', 'Layanan surat']
        ];
    }

    private function getGreetingResponse(): string
    {
        $hour = now()->hour;
        
        if ($hour >= 5 && $hour < 11) {
            $greeting = 'Selamat pagi';
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = 'Selamat siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat sore';
        } else {
            $greeting = 'Selamat malam';
        }

        return "{$greeting}.\n\n" .
               "Saya asisten layanan informasi Desa Mancagar yang tersedia 24 jam.\n\n" .
               "Ada yang bisa saya bantu? Anda dapat menanyakan:\n" .
               "- Berita terbaru\n" .
               "- Agenda kegiatan\n" .
               "- Layanan surat\n" .
               "- Produk UMKM\n" .
               "- Informasi lainnya";
    }

    private function getUnknownResponse(): string
    {
        $responses = [
            "Maaf, saya belum memahami pertanyaan Anda.\n\n" .
            "Coba ketik **bantuan** untuk melihat panduan penggunaan.",
            
            "Maaf, saya belum dapat menjawab pertanyaan tersebut.\n\n" .
            "Silakan ketik **bantuan** atau hubungi admin kantor desa.",
            
            "Pertanyaan Anda belum dikenali.\n\n" .
            "Ketik **bantuan** untuk melihat topik yang tersedia.",
        ];

        return $responses[array_rand($responses)];
    }

    private function getRelatedSuggestions(string $category): array
    {
        $suggestions = [
            'umum' => ['Berita terbaru', 'Agenda desa', 'Bantuan'],
            'layanan' => ['SKTM', 'SKU', 'Surat domisili'],
            'produk' => ['Lihat katalog', 'Cara pesan'],
            'berita' => ['Agenda desa', 'Produk UMKM'],
        ];

        return $suggestions[$category] ?? ['Bantuan'];
    }

    private function saveConversation(string $sessionId, ?int $userId, string $message, string $response, string $intent): void
    {
        try {
            ChatbotConversation::create([
                'session_id' => $sessionId,
                'user_id' => $userId,
                'user_message' => $message,
                'bot_response' => $response,
                'intent_detected' => $intent,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to save chatbot conversation: ' . $e->getMessage());
        }
    }

    public function getHistory(string $sessionId): array
    {
        $conversations = ChatbotConversation::getHistory($sessionId);
        
        $history = [];
        foreach ($conversations as $conv) {
            $history[] = [
                'role' => 'user',
                'message' => $conv->user_message,
                'time' => $conv->created_at->format('H:i'),
            ];
            $history[] = [
                'role' => 'bot',
                'message' => $conv->bot_response,
                'time' => $conv->created_at->format('H:i'),
            ];
        }

        return $history;
    }
}
