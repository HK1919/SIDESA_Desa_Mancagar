@php
    $isHome = request()->is('/');
    $isProfil = request()->is('aparatur', 'visimisi', 'potensidesa', 'infografis');
    $isInfo = request()->is('userberita', 'berita/*', 'useragenda', 'agenda/*', 'useragenda_karangtaruna', 'agenda_karangtaruna/*', 'galery');
    $isLayanan = request()->is('surat', 'panduan', 'kontak');
    $isProduk = request()->is('produk', 'produk/*');
    $isElearning = request()->is('e-learning', 'e-learning/*');
@endphp

<div class="sidesa-topbar">
    <div class="container">
        <div class="sidesa-topbar-inner">
            <span class="sidesa-topbar-item">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan, Jawa Barat
            </span>
            <div class="sidesa-topbar-contacts">
                <a href="tel:08235803445">
                    <i class="fa fa-phone" aria-hidden="true"></i>
                    08235803445
                </a>
                <a href="mailto:mancagar123@gmail.com">
                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                    mancagar123@gmail.com
                </a>
            </div>
        </div>
    </div>
</div>

<header id="header" class="sidesa-header">
    <div class="container">
        <div class="sidesa-nav-inner">
            <a href="/" class="sidesa-brand" aria-label="Beranda SIDESA Desa Mancagar">
                <img src="{{ asset('site-assets/logomancagar.png') }}" alt="Logo SIDESA Desa Mancagar" width="220" height="54">
            </a>

            <nav aria-label="Navigasi Utama Portal Desa">
                <ul class="sidesa-desktop-nav">
                    <li class="sidesa-nav-item">
                        <a href="/" class="sidesa-nav-link {{ $isHome ? 'is-active' : '' }}">Beranda</a>
                    </li>

                    <li class="sidesa-nav-item" data-sidesa-dropdown>
                        <button type="button" class="sidesa-nav-trigger {{ $isProfil ? 'is-active' : '' }}" aria-expanded="false" aria-haspopup="true">
                            Profil Desa
                            <i class="fa fa-angle-down sidesa-nav-chevron" aria-hidden="true"></i>
                        </button>
                        <ul class="sidesa-dropdown-panel">
                            <li>
                                <a href="/aparatur" class="sidesa-dropdown-link {{ request()->is('aparatur') ? 'is-active' : '' }}">
                                    <i class="fa fa-sitemap" aria-hidden="true"></i> Aparatur Desa
                                </a>
                            </li>
                            <li>
                                <a href="/visimisi" class="sidesa-dropdown-link {{ request()->is('visimisi') ? 'is-active' : '' }}">
                                    <i class="fa fa-compass" aria-hidden="true"></i> Visi dan Misi
                                </a>
                            </li>
                            <li>
                                <a href="/potensidesa" class="sidesa-dropdown-link {{ request()->is('potensidesa') ? 'is-active' : '' }}">
                                    <i class="fa fa-leaf" aria-hidden="true"></i> Potensi Desa
                                </a>
                            </li>
                            <li>
                                <a href="/infografis" class="sidesa-dropdown-link {{ request()->is('infografis') ? 'is-active' : '' }}">
                                    <i class="fa fa-bar-chart" aria-hidden="true"></i> Data Infografis
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidesa-nav-item" data-sidesa-dropdown>
                        <button type="button" class="sidesa-nav-trigger {{ $isInfo ? 'is-active' : '' }}" aria-expanded="false" aria-haspopup="true">
                            Informasi
                            <i class="fa fa-angle-down sidesa-nav-chevron" aria-hidden="true"></i>
                        </button>
                        <ul class="sidesa-dropdown-panel">
                            <li>
                                <a href="/userberita" class="sidesa-dropdown-link {{ request()->is('userberita', 'berita/*') ? 'is-active' : '' }}">
                                    <i class="fa fa-newspaper-o" aria-hidden="true"></i> Berita Desa
                                </a>
                            </li>
                            <li>
                                <a href="/useragenda" class="sidesa-dropdown-link {{ request()->is('useragenda', 'agenda/*') ? 'is-active' : '' }}">
                                    <i class="fa fa-calendar" aria-hidden="true"></i> Agenda Desa
                                </a>
                            </li>
                            <li>
                                <a href="/useragenda_karangtaruna" class="sidesa-dropdown-link {{ request()->is('useragenda_karangtaruna', 'agenda_karangtaruna/*') ? 'is-active' : '' }}">
                                    <i class="fa fa-users" aria-hidden="true"></i> Agenda Karang Taruna
                                </a>
                            </li>
                            <li>
                                <a href="/galery" class="sidesa-dropdown-link {{ request()->is('galery') ? 'is-active' : '' }}">
                                    <i class="fa fa-picture-o" aria-hidden="true"></i> Galeri Foto
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidesa-nav-item" data-sidesa-dropdown>
                        <button type="button" class="sidesa-nav-trigger {{ $isLayanan ? 'is-active' : '' }}" aria-expanded="false" aria-haspopup="true">
                            Layanan
                            <i class="fa fa-angle-down sidesa-nav-chevron" aria-hidden="true"></i>
                        </button>
                        <ul class="sidesa-dropdown-panel">
                            <li>
                                <a href="{{ route('surat') }}" class="sidesa-dropdown-link {{ request()->is('surat') ? 'is-active' : '' }}">
                                    <i class="fa fa-file-text-o" aria-hidden="true"></i> Buat Surat Daring
                                </a>
                            </li>
                            <li>
                                <a href="/panduan" class="sidesa-dropdown-link {{ request()->is('panduan') ? 'is-active' : '' }}">
                                    <i class="fa fa-book" aria-hidden="true"></i> Panduan Layanan
                                </a>
                            </li>
                            <li>
                                <a href="/kontak" class="sidesa-dropdown-link {{ request()->is('kontak') ? 'is-active' : '' }}">
                                    <i class="fa fa-phone" aria-hidden="true"></i> Kontak Kami
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidesa-nav-item">
                        <a href="/produk" class="sidesa-nav-link {{ $isProduk ? 'is-active' : '' }}">Produk</a>
                    </li>

                    <li class="sidesa-nav-item">
                        <a href="/e-learning" class="sidesa-nav-link {{ $isElearning ? 'is-active' : '' }}">E-Learning</a>
                    </li>
                </ul>
            </nav>

            <div class="sidesa-nav-actions">
                <div class="sidesa-nav-actions--desktop">
                    @guest
                        <a href="{{ route('login') }}" class="sidesa-auth-btn">
                            <i class="fa fa-sign-in" aria-hidden="true"></i> Masuk
                        </a>
                    @else
                        <div class="sidesa-nav-item" data-sidesa-dropdown>
                            <button type="button" class="sidesa-user-trigger" aria-expanded="false" aria-haspopup="true">
                                <i class="fa fa-user-circle" aria-hidden="true"></i>
                                <span>{{ \Illuminate\Support\Str::limit(Auth::user()->name, 14) }}</span>
                                <i class="fa fa-angle-down sidesa-nav-chevron" aria-hidden="true"></i>
                            </button>
                            <ul class="sidesa-dropdown-panel sidesa-dropdown-panel--right">
                                @if(Auth::user()->isAdmin() || Auth::user()->isKarangTaruna())
                                    <li>
                                        <a href="{{ route('dashboard') }}" class="sidesa-dropdown-link">
                                            <i class="fa fa-dashboard" aria-hidden="true"></i> Dashboard
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a href="{{ route('surat') }}" class="sidesa-dropdown-link">
                                        <i class="fa fa-file-text-o" aria-hidden="true"></i> Buat Surat
                                    </a>
                                </li>
                                <li class="sidesa-dropdown-divider" role="separator"></li>
                                <li>
                                    <button type="button" class="sidesa-dropdown-link sidesa-dropdown-link--danger"
                                        onclick="document.getElementById('frontend-logout-form').submit();">
                                        <i class="fa fa-sign-out" aria-hidden="true"></i> Keluar
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <form id="frontend-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @endguest
                </div>

                <button type="button" id="sidesaMobileToggle" class="sidesa-mobile-toggle" aria-expanded="false" aria-controls="sidesaMobileDrawer">
                    <i class="fa fa-bars" aria-hidden="true"></i>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </div>
</header>

<div id="sidesaMobileBackdrop" class="sidesa-mobile-backdrop" aria-hidden="true"></div>
<aside id="sidesaMobileDrawer" class="sidesa-mobile-drawer" role="dialog" aria-modal="true" aria-label="Menu Navigasi SIDESA">
    <div class="sidesa-mobile-head">
        <span class="sidesa-mobile-title">Menu SIDESA</span>
        <button type="button" id="sidesaMobileClose" class="sidesa-mobile-close" aria-label="Tutup menu">Tutup</button>
    </div>

    <nav class="sidesa-mobile-body" aria-label="Navigasi Seluler">
        <a href="/" class="sidesa-mobile-link {{ $isHome ? 'is-active' : '' }}">Beranda</a>

        <button type="button" class="sidesa-mobile-acc-btn {{ $isProfil ? 'is-active' : '' }}" data-mobile-acc="mob-profil" aria-expanded="{{ $isProfil ? 'true' : 'false' }}">
            <span>Profil Desa</span>
            <i class="fa fa-angle-down" aria-hidden="true"></i>
        </button>
        <div id="mob-profil" class="sidesa-mobile-sub {{ $isProfil ? 'is-open' : '' }}">
            <a href="/aparatur" class="{{ request()->is('aparatur') ? 'is-active' : '' }}">Aparatur Desa</a>
            <a href="/visimisi" class="{{ request()->is('visimisi') ? 'is-active' : '' }}">Visi dan Misi</a>
            <a href="/potensidesa" class="{{ request()->is('potensidesa') ? 'is-active' : '' }}">Potensi Desa</a>
            <a href="/infografis" class="{{ request()->is('infografis') ? 'is-active' : '' }}">Data Infografis</a>
        </div>

        <button type="button" class="sidesa-mobile-acc-btn {{ $isInfo ? 'is-active' : '' }}" data-mobile-acc="mob-info" aria-expanded="{{ $isInfo ? 'true' : 'false' }}">
            <span>Informasi Desa</span>
            <i class="fa fa-angle-down" aria-hidden="true"></i>
        </button>
        <div id="mob-info" class="sidesa-mobile-sub {{ $isInfo ? 'is-open' : '' }}">
            <a href="/userberita" class="{{ request()->is('userberita', 'berita/*') ? 'is-active' : '' }}">Berita Desa</a>
            <a href="/useragenda" class="{{ request()->is('useragenda', 'agenda/*') ? 'is-active' : '' }}">Agenda Desa</a>
            <a href="/useragenda_karangtaruna" class="{{ request()->is('useragenda_karangtaruna', 'agenda_karangtaruna/*') ? 'is-active' : '' }}">Agenda Karang Taruna</a>
            <a href="/galery" class="{{ request()->is('galery') ? 'is-active' : '' }}">Galeri Foto</a>
        </div>

        <button type="button" class="sidesa-mobile-acc-btn {{ $isLayanan ? 'is-active' : '' }}" data-mobile-acc="mob-layanan" aria-expanded="{{ $isLayanan ? 'true' : 'false' }}">
            <span>Layanan</span>
            <i class="fa fa-angle-down" aria-hidden="true"></i>
        </button>
        <div id="mob-layanan" class="sidesa-mobile-sub {{ $isLayanan ? 'is-open' : '' }}">
            <a href="{{ route('surat') }}" class="{{ request()->is('surat') ? 'is-active' : '' }}">Buat Surat Daring</a>
            <a href="/panduan" class="{{ request()->is('panduan') ? 'is-active' : '' }}">Panduan Layanan</a>
            <a href="/kontak" class="{{ request()->is('kontak') ? 'is-active' : '' }}">Kontak Kami</a>
        </div>

        <a href="/produk" class="sidesa-mobile-link {{ $isProduk ? 'is-active' : '' }}">Produk UMKM</a>
        <a href="/e-learning" class="sidesa-mobile-link {{ $isElearning ? 'is-active' : '' }}">E-Learning</a>

        <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 8px;">
            @guest
                <a href="{{ route('login') }}" class="sidesa-auth-btn" style="width: 100%;">
                    <i class="fa fa-sign-in" aria-hidden="true"></i> Masuk ke Akun
                </a>
            @else
                @if(Auth::user()->isAdmin() || Auth::user()->isKarangTaruna())
                    <a href="{{ route('dashboard') }}" class="sidesa-auth-btn" style="width: 100%;">
                        <i class="fa fa-dashboard" aria-hidden="true"></i> Buka Dashboard
                    </a>
                @endif
                <button type="button" class="sidesa-dropdown-link sidesa-dropdown-link--danger" style="justify-content: center; border: 1px solid #fecaca;"
                    onclick="document.getElementById('frontend-logout-form').submit();">
                    <i class="fa fa-sign-out" aria-hidden="true"></i> Keluar ({{ Auth::user()->name }})
                </button>
            @endguest
        </div>
    </nav>

    <div class="sidesa-mobile-footer">
        <div><strong>Desa Mancagar</strong>, Kec. Lebakwangi, Kuningan</div>
        <div>Telp / WA: 08235803445</div>
    </div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var header = document.getElementById('header');
    var dropdowns = Array.prototype.slice.call(document.querySelectorAll('[data-sidesa-dropdown]'));
    var mobileToggle = document.getElementById('sidesaMobileToggle');
    var mobileDrawer = document.getElementById('sidesaMobileDrawer');
    var mobileBackdrop = document.getElementById('sidesaMobileBackdrop');
    var mobileClose = document.getElementById('sidesaMobileClose');

    function closeAllDropdowns(exceptItem) {
        dropdowns.forEach(function (item) {
            if (item === exceptItem) return;
            item.classList.remove('is-open');
            var trigger = item.querySelector('button[aria-expanded]');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        });
    }

    dropdowns.forEach(function (item) {
        var trigger = item.querySelector('button[aria-expanded]');
        if (!trigger) return;

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var willOpen = !item.classList.contains('is-open');
            closeAllDropdowns(willOpen ? item : null);
            item.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', String(willOpen));
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('[data-sidesa-dropdown]')) {
            closeAllDropdowns(null);
        }
    });

    function openMobileMenu() {
        if (!mobileDrawer || !mobileBackdrop) return;
        mobileDrawer.classList.add('is-open');
        mobileBackdrop.classList.add('is-open');
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
        if (mobileClose) mobileClose.focus();
    }

    function closeMobileMenu(restoreFocus) {
        if (!mobileDrawer || !mobileDrawer.classList.contains('is-open')) return;
        mobileDrawer.classList.remove('is-open');
        if (mobileBackdrop) mobileBackdrop.classList.remove('is-open');
        if (mobileToggle) {
            mobileToggle.setAttribute('aria-expanded', 'false');
            if (restoreFocus) mobileToggle.focus();
        }
    }

    if (mobileToggle) mobileToggle.addEventListener('click', openMobileMenu);
    if (mobileClose) mobileClose.addEventListener('click', function () { closeMobileMenu(true); });
    if (mobileBackdrop) mobileBackdrop.addEventListener('click', function () { closeMobileMenu(true); });

    document.querySelectorAll('[data-mobile-acc]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var panel = document.getElementById(btn.getAttribute('data-mobile-acc'));
            if (!panel) return;
            var isOpen = panel.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', String(isOpen));
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllDropdowns(null);
            closeMobileMenu(true);
        }
    });

    window.addEventListener('scroll', function () {
        if (!header) return;
        header.classList.toggle('is-scrolled', window.scrollY > 12);
    }, { passive: true });
});
</script>
