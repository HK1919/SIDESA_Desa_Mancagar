<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppOtpService
{
    public function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/\D/', '', $raw);
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }
        return $digits;
    }

    public function maskPhone(string $raw): string
    {
        $digits = preg_replace('/\D/', '', $raw);
        $len = strlen($digits);
        if ($len >= 8) {
            return substr($digits, 0, 4) . str_repeat('*', max(3, $len - 7)) . substr($digits, -3);
        }
        return $digits ?: '-';
    }

    public function sendMessage(string $phone, string $message, string $contextLabel = 'Notifikasi SIDESA'): array
    {
        $target = $this->normalizePhone($phone);
        if ($target === '') {
            return [
                'sent' => false,
                'mode' => 'none',
                'error' => 'Nomor WhatsApp tidak valid.',
            ];
        }

        $token = trim((string) config('services.fonnte.token'));
        $endpoint = (string) config('services.fonnte.endpoint', 'https://api.fonnte.com/send');

        if ($token !== '') {
            try {
                $response = Http::timeout(15)
                    ->withHeaders([
                        'Authorization' => $token,
                    ])
                    ->asForm()
                    ->post($endpoint, [
                        'target' => $target,
                        'message' => $message,
                        'countryCode' => '62',
                    ]);

                $body = $response->json();
                if ($response->successful() && (! is_array($body) || ($body['status'] ?? true) !== false)) {
                    return [
                        'sent' => true,
                        'mode' => 'fonnte',
                        'target' => $target,
                        'masked_phone' => $this->maskPhone($phone),
                    ];
                }

                $reason = is_array($body) ? ($body['reason'] ?? 'Gagal mengirim pesan WhatsApp.') : 'Gagal terhubung ke layanan Fonnte.';
                Log::warning('Fonnte message failed', ['context' => $contextLabel, 'target' => $target, 'status' => $response->status(), 'reason' => $reason]);

                return [
                    'sent' => false,
                    'mode' => 'fonnte',
                    'error' => 'Pengiriman WhatsApp gagal (' . $reason . ').',
                ];
            } catch (\Throwable $e) {
                Log::warning('Fonnte message exception', ['context' => $contextLabel, 'target' => $target, 'error' => $e->getMessage()]);

                return [
                    'sent' => false,
                    'mode' => 'fonnte',
                    'error' => 'Layanan WhatsApp Gateway sedang tidak dapat dijangkau.',
                ];
            }
        }

        Log::info("{$contextLabel} (FONNTE_TOKEN belum diatur di .env)", [
            'target' => $target,
            'message' => $message,
        ]);

        return [
            'sent' => false,
            'mode' => 'unconfigured',
            'target' => $target,
            'masked_phone' => $this->maskPhone($phone),
        ];
    }

    public function sendOtp(string $phone, string $nama, string $otp, string $purpose = 'reset_password'): array
    {
        $target = $this->normalizePhone($phone);
        if ($target === '') {
            return [
                'sent' => false,
                'mode' => 'none',
                'error' => 'Nomor WhatsApp tidak valid.',
            ];
        }

        $judulOtp = $purpose === 'verify_wa'
            ? 'Kode verifikasi (OTP) nomor WhatsApp akun warga SIDESA Anda adalah:'
            : 'Kode verifikasi (OTP) reset kata sandi akun warga Anda adalah:';

        $message = "[SIDESA Desa Mancagar]\n\n"
            . "Halo {$nama},\n"
            . "{$judulOtp}\n\n"
            . "*{$otp}*\n\n"
            . "Kode ini berlaku selama 10 menit. Demi keamanan, jangan berikan kode ini kepada siapa pun.";

        $res = $this->sendMessage($phone, $message, 'SIDESA OTP ' . $purpose);
        if ($res['mode'] === 'fonnte') {
            return $res;
        }

        return [
            'sent' => true,
            'mode' => 'demo',
            'masked_phone' => $this->maskPhone($phone),
            'demo_otp' => config('app.debug') ? $otp : null,
        ];
    }
}
