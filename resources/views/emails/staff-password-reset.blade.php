<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pemulihan Kata Sandi Pengelola - SIDESA Desa Mancagar</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:'Segoe UI',Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #dbe3ee;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#1b365d;padding:22px 28px;color:#ffffff;">
                <div style="font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:#fbbf24;font-weight:700;">SIDESA Desa Mancagar</div>
                <div style="font-size:19px;font-weight:700;margin-top:4px;">Pemulihan Kata Sandi Pengelola</div>
            </td>
        </tr>
        <tr>
            <td style="padding:26px 28px;font-size:14px;line-height:1.65;color:#334155;">
                <p style="margin:0 0 12px;">Yth. <strong>{{ $user->name }}</strong> ({{ $user->level === 'admin' ? 'Admin Desa' : 'Karang Taruna' }}),</p>
                <p style="margin:0 0 16px;">Kami menerima permintaan untuk membuat kata sandi baru pada akun pengelola SIDESA Desa Mancagar yang terhubung dengan email <strong>{{ $user->email }}</strong>.</p>
                <p style="margin:22px 0;text-align:center;">
                    <a href="{{ $resetUrl }}" style="display:inline-block;background:#1b365d;color:#ffffff;text-decoration:none;font-weight:700;padding:12px 24px;border-radius:8px;">
                        Buat Kata Sandi Baru
                    </a>
                </p>
                <p style="margin:0 0 12px;font-size:13px;color:#475569;">
                    Tautan ini hanya berlaku selama <strong>{{ $expiresMinutes }} menit</strong> dan hanya dapat digunakan satu kali. Apabila Anda tidak merasa mengajukan permintaan ini, silakan abaikan email ini karena kata sandi Anda tetap aman.
                </p>
                <p style="margin:0 0 12px;font-size:12.5px;color:#64748b;background:#f8fafc;border:1px dashed #cbd5e1;padding:10px 12px;border-radius:8px;">
                    <strong>Catatan Keamanan:</strong> SIDESA tidak pernah mengirimkan kata sandi melalui email atau WhatsApp.
                </p>
                <p style="margin:14px 0 0;font-size:12px;color:#64748b;word-break:break-all;">
                    Jika tombol di atas tidak berfungsi, salin tautan berikut ke peramban Anda:<br>
                    <a href="{{ $resetUrl }}" style="color:#1b365d;">{{ $resetUrl }}</a>
                </p>
            </td>
        </tr>
        <tr>
            <td style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:14px 28px;font-size:12px;color:#64748b;text-align:center;">
                Pemerintah Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan
            </td>
        </tr>
    </table>
</body>
</html>
