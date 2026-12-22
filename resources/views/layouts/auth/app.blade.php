<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIDESA - Desa Mancagar')</title>
    <link rel="icon" href="{{ asset('site-assets/logoman.png') }}" type="image/x-icon" />
    <link rel="stylesheet" href="{{ asset('constra/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap5/bootstrap.min.css') }}">

    <style>
        :root {
            --sidesa-navy: #1b365d;
            --sidesa-navy-dark: #10233f;
            --sidesa-amber: #b45309;
            --sidesa-amber-bright: #fbbf24;
            --sidesa-ink: #0f172a;
            --sidesa-muted: #475569;
            --sidesa-border: #e2e8f0;
        }

        body.sidesa-auth-page {
            min-height: 100dvh;
            background: linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--sidesa-ink);
            margin: 0;
        }

        .sidesa-auth-shell {
            width: 100%;
            max-width: 960px;
            min-height: 520px;
            background: #ffffff;
            border: 1px solid #dbe3ee;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 46px -12px rgba(15, 29, 53, 0.14), 0 4px 14px rgba(15, 29, 53, 0.05);
            display: grid;
            grid-template-columns: 1fr 1.04fr;
        }

        .sidesa-auth-visual {
            position: relative;
            background: url('{{ asset('constra/images/slider-main/desa.jpg') }}') center/cover no-repeat;
            padding: 32px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
        }

        .sidesa-auth-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(160deg, rgba(16, 35, 63, 0.72) 0%, rgba(27, 54, 93, 0.88) 58%, rgba(16, 35, 63, 0.96) 100%);
        }

        .sidesa-auth-visual > * {
            position: relative;
            z-index: 1;
        }

        .sidesa-auth-visual-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #ffffff;
        }

        .sidesa-auth-visual-brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: rgba(255, 255, 255, 0.95);
            padding: 5px;
            border-radius: 10px;
        }

        .sidesa-auth-brand-name {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.04em;
            line-height: 1.2;
        }

        .sidesa-auth-brand-loc {
            font-size: 11.5px;
            color: #cbd5e1;
            margin-top: 2px;
        }

        .sidesa-auth-visual-copy {
            margin: auto 0;
            padding: 36px 0;
        }

        .sidesa-auth-eyebrow {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--sidesa-amber-bright);
            margin-bottom: 12px;
        }

        .sidesa-auth-visual-title {
            font-size: 27px;
            font-weight: 800;
            line-height: 1.26;
            letter-spacing: -0.02em;
            margin: 0 0 14px;
            color: #ffffff;
        }

        .sidesa-auth-visual-sub {
            font-size: 14.5px;
            line-height: 1.72;
            color: #e2e8f0;
            margin: 0;
            max-width: 390px;
        }

        .sidesa-auth-visual-foot {
            font-size: 12px;
            color: #cbd5e1;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            padding-top: 16px;
        }

        .sidesa-auth-form-col {
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .sidesa-auth-mobile-brand {
            display: none;
            text-align: center;
            margin-bottom: 20px;
        }

        .sidesa-auth-mobile-brand a {
            text-decoration: none;
        }

        .sidesa-auth-mobile-brand img {
            height: 54px;
            width: auto;
            margin-bottom: 8px;
        }

        .sidesa-auth-mobile-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--sidesa-navy);
            letter-spacing: 0.03em;
            margin: 0;
        }

        .sidesa-auth-mobile-sub {
            font-size: 12px;
            color: var(--sidesa-muted);
            margin: 2px 0 0;
        }

        .sidesa-auth-card {
            padding: 28px 34px;
            background: #ffffff;
        }

        .sidesa-auth-back {
            margin-bottom: 10px;
        }

        .sidesa-auth-back a,
        .sidesa-auth-back button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--sidesa-muted);
            text-decoration: none;
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
            transition: color 0.16s ease;
        }

        .sidesa-auth-back a:hover,
        .sidesa-auth-back button:hover {
            color: var(--sidesa-navy);
        }

        .sidesa-auth-card .card-title {
            font-size: 21px;
            font-weight: 800;
            color: var(--sidesa-navy);
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .sidesa-auth-subtitle {
            font-size: 13px;
            color: var(--sidesa-muted);
            margin-bottom: 16px;
            line-height: 1.45;
        }

        .sidesa-auth-card .form-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
        }

        .sidesa-auth-card .form-control,
        .sidesa-auth-card .form-select {
            height: 42px;
            padding: 7px 13px;
            line-height: 1.35;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            color: var(--sidesa-ink);
            background-color: #f8fafc;
            transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
        }

        .sidesa-auth-card .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            white-space: nowrap;
            padding-right: 40px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%231b365d' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px 16px;
        }

        .sidesa-auth-card .form-select::picker-icon {
            display: none;
        }

        .sidesa-auth-card .form-control:focus,
        .sidesa-auth-card .form-select:focus {
            background-color: #ffffff;
            border-color: var(--sidesa-navy);
            box-shadow: 0 0 0 3px rgba(27, 54, 93, 0.12);
        }

        .sidesa-pw-wrap {
            position: relative;
        }

        .sidesa-pw-wrap .form-control {
            padding-right: 48px;
        }

        .sidesa-pw-wrap .form-control.is-invalid {
            background-position: right 48px center;
            padding-right: 76px;
        }

        .sidesa-pw-toggle {
            position: absolute;
            top: 2px;
            right: 4px;
            width: 38px;
            height: 38px;
            border: none;
            background: transparent;
            color: var(--sidesa-muted);
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.16s ease, background-color 0.16s ease;
        }

        .sidesa-pw-toggle:hover {
            color: var(--sidesa-navy);
            background: rgba(27, 54, 93, 0.06);
        }

        .btn-sidesa-primary {
            background-color: var(--sidesa-navy);
            border-color: var(--sidesa-navy);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            height: 42px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.14s ease;
        }

        .btn-sidesa-primary:hover,
        .btn-sidesa-primary:focus {
            background-color: var(--sidesa-amber);
            border-color: var(--sidesa-amber);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .sidesa-auth-links {
            margin-top: 20px;
            text-align: center;
            font-size: 13.5px;
            color: var(--sidesa-muted);
        }

        .sidesa-auth-links a {
            color: var(--sidesa-navy);
            font-weight: 700;
            text-decoration: none;
        }

        .sidesa-auth-links a:hover {
            color: var(--sidesa-amber);
            text-decoration: underline;
        }

        @media (max-width: 991px) {
            body.sidesa-auth-page {
                background: #f8fafc;
                padding: 24px 16px calc(24px + env(safe-area-inset-bottom, 0px));
            }

            .sidesa-auth-shell {
                max-width: 440px;
                min-height: 0;
                grid-template-columns: 1fr;
                background: transparent;
                border: none;
                border-radius: 0;
                box-shadow: none;
                overflow: visible;
            }

            .sidesa-auth-visual {
                display: none;
            }

            .sidesa-auth-form-col {
                background: transparent;
            }

            .sidesa-auth-mobile-brand {
                display: block;
            }

            .sidesa-auth-card {
                padding: 26px 22px;
                border: 1px solid var(--sidesa-border);
                border-radius: 16px;
                box-shadow: 0 10px 28px rgba(15, 29, 53, 0.06);
            }

            .sidesa-auth-card .card-title {
                font-size: 20px;
            }

            .sidesa-auth-card .form-control,
            .sidesa-auth-card .form-select {
                font-size: 16px;
                min-height: 46px;
            }

            .sidesa-auth-back a,
            .sidesa-auth-back button {
                min-height: 44px;
                padding: 6px 0;
            }

            .sidesa-auth-mobile-brand a {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 44px;
                min-height: 44px;
            }

            .sidesa-pw-toggle {
                width: 44px;
                height: 44px;
                top: 1px;
            }

            .btn-sidesa-primary {
                min-height: 46px;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="sidesa-auth-page">
    <main class="sidesa-auth-shell">
        <div class="sidesa-auth-visual">
            <a href="/" class="sidesa-auth-visual-brand" data-auth-home-link>
                <img src="{{ asset('site-assets/logoman.png') }}" alt="Logo Desa Mancagar">
                <div>
                    <div class="sidesa-auth-brand-name">SIDESA DESA MANCAGAR</div>
                    <div class="sidesa-auth-brand-loc">Kec. Lebakwangi, Kab. Kuningan</div>
                </div>
            </a>

            <div class="sidesa-auth-visual-copy">
                <span id="authVisualEyebrow" class="sidesa-auth-eyebrow">@yield('visual_eyebrow', 'Sistem Informasi Desa')</span>
                <h1 id="authVisualTitle" class="sidesa-auth-visual-title">@yield('visual_title', 'Layanan Digital Desa dalam Satu Portal')</h1>
                <p id="authVisualSub" class="sidesa-auth-visual-sub">@yield('visual_subtitle', 'Masuk untuk mengajukan layanan surat daring, mengelola data kependudukan, berita desa, agenda kegiatan, dan katalog UMKM Desa Mancagar.')</p>
                @yield('visual_stepper')
            </div>

            <div class="sidesa-auth-visual-foot">
                &copy; {{ date('Y') }} Pemerintah Desa Mancagar &middot; Pelayanan Publik Berbasis Digital
            </div>
        </div>

        <div class="sidesa-auth-form-col">
            <div class="sidesa-auth-mobile-brand">
                <a href="/" data-auth-home-link>
                    <img src="{{ asset('site-assets/logoman.png') }}" alt="Logo Desa Mancagar">
                </a>
                <p class="sidesa-auth-mobile-title">SIDESA DESA MANCAGAR</p>
                <p class="sidesa-auth-mobile-sub">@yield('mobile_subtitle', 'Kec. Lebakwangi, Kab. Kuningan')</p>
            </div>

            <div class="sidesa-auth-card">
                <div class="sidesa-auth-back">
                    @hasSection('back_link')
                        @yield('back_link')
                    @else
                        <a href="/"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali ke Beranda</a>
                    @endif
                </div>
                @yield('content')
            </div>
        </div>
    </main>

    <script src="{{ asset('vendor/bootstrap5/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.querySelectorAll('[data-pw-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-pw-target'));
                if (!input) return;
                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                btn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                var icon = btn.querySelector('i');
                if (icon) {
                    icon.className = isPassword ? 'fa fa-eye-slash' : 'fa fa-eye';
                }
            });
        });
    </script>
    @stack('script')
</body>

</html>