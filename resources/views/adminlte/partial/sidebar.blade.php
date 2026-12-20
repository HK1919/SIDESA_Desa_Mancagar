@php
    $isAdmin = Auth::check() && Auth::user()->isAdmin();
    $cntSktm = $surat_ktm ?? 0;
    $cntSku = $surat_ku ?? 0;
    $cntDomisili = $surat_domisili ?? 0;
    $cntWargaPending = $isAdmin && \Illuminate\Support\Facades\Schema::hasTable('warga_registrations')
        ? \App\Models\WargaRegistration::where('status', 'pending')->count()
        : 0;
    $sideUserName = Auth::user()->name ?? 'Pengguna';
    $sideInitials = strtoupper(substr(trim($sideUserName), 0, 1));
@endphp

<div class="sidebar">
    <div class="sidesa-sidebar-mobile-meta d-md-none">
        <div class="sidesa-sidebar-user-box">
            <span class="sidesa-sidebar-user-avatar" aria-hidden="true">{{ $sideInitials }}</span>
            <div style="min-width: 0;">
                <div class="sidesa-sidebar-user-name text-truncate">{{ $sideUserName }}</div>
                <div class="sidesa-sidebar-user-role">{{ $isAdmin ? 'Admin Desa' : 'Karang Taruna' }}</div>
            </div>
        </div>
        <a href="{{ url('/') }}" target="_blank" class="sidesa-sidebar-site-link">
            <i class="fas fa-external-link-alt" aria-hidden="true"></i> Lihat Website Publik
        </a>
    </div>

    <nav class="mt-2 pb-4" aria-label="Menu Samping Panel Admin">
        <ul class="nav nav-pills nav-sidebar flex-column">

            <li class="nav-header">UTAMA</li>
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-tachometer-alt" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            @if($isAdmin)
                <li class="nav-header">PELAYANAN SURAT</li>
                <li class="nav-item">
                    <a href="{{ route('suratindex') }}" class="nav-link {{ request()->routeIs('surat*') && !request()->routeIs('surat_keterangan*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt" aria-hidden="true"></i>
                        <span>Surat Tidak Mampu</span>
                        @if($cntSktm > 0)
                            <span class="badge text-bg-warning ms-auto">{{ $cntSktm }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('surat_keteranganusahaindex') }}" class="nav-link {{ request()->routeIs('surat_keteranganusaha*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-store-alt" aria-hidden="true"></i>
                        <span>Surat Ket. Usaha</span>
                        @if($cntSku > 0)
                            <span class="badge text-bg-warning ms-auto">{{ $cntSku }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('surat_keterangandomisiliindex') }}" class="nav-link {{ request()->routeIs('surat_keterangandomisili*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-map-marked-alt" aria-hidden="true"></i>
                        <span>Surat Ket. Domisili</span>
                        @if($cntDomisili > 0)
                            <span class="badge text-bg-warning ms-auto">{{ $cntDomisili }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-header">DATA &amp; KEPENDUDUKAN</li>
                <li class="nav-item">
                    <a href="{{ route('pendudukindex') }}" class="nav-link {{ request()->routeIs('penduduk*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users" aria-hidden="true"></i>
                        <span>Data Penduduk</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.warga-registrations.index') }}" class="nav-link {{ request()->routeIs('admin.warga-registrations.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-check" aria-hidden="true"></i>
                        <span>Verifikasi Warga Baru</span>
                        @if($cntWargaPending > 0)
                            <span class="badge text-bg-warning ms-auto">{{ $cntWargaPending }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('aparaturindex') }}" class="nav-link {{ request()->routeIs('aparatur*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-sitemap" aria-hidden="true"></i>
                        <span>Aparatur &amp; SOTK</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kepaladesaindex') }}" class="nav-link {{ request()->routeIs('kepaladesa*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-stamp" aria-hidden="true"></i>
                        <span>TTD &amp; Stempel Desa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('potensi_desaindex') }}" class="nav-link {{ request()->routeIs('potensi_desa*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-seedling" aria-hidden="true"></i>
                        <span>Potensi Desa</span>
                    </a>
                </li>
            @endif

            <li class="nav-header">{{ $isAdmin ? 'KONTEN, AGENDA & UMKM' : 'PUBLIKASI & KEGIATAN' }}</li>
            <li class="nav-item">
                <a href="{{ route('beritaindex') }}" class="nav-link {{ request()->routeIs('berita*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-newspaper" aria-hidden="true"></i>
                    <span>Berita Desa</span>
                </a>
            </li>

            @if($isAdmin)
                <li class="nav-item">
                    <a href="{{ route('agendaindex') }}" class="nav-link {{ request()->routeIs('agenda*') && !request()->routeIs('agenda_karangtaruna*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-calendar-alt" aria-hidden="true"></i>
                        <span>Agenda Desa</span>
                    </a>
                </li>
            @endif

            <li class="nav-item">
                <a href="{{ route('agenda_karangtarunaindex') }}" class="nav-link {{ request()->routeIs('agenda_karangtaruna*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-calendar-check" aria-hidden="true"></i>
                    <span>Agenda Karang Taruna</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.elearning.index') }}" class="nav-link {{ request()->routeIs('admin.elearning.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-graduation-cap" aria-hidden="true"></i>
                    <span>E-Learning &amp; Kuis</span>
                </a>
            </li>

            @if($isAdmin)
                <li class="nav-item">
                    <a href="{{ route('galeryindex') }}" class="nav-link {{ request()->routeIs('galery*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-images" aria-hidden="true"></i>
                        <span>Galeri Foto</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-shopping-bag" aria-hidden="true"></i>
                        <span>Produk UMKM</span>
                    </a>
                </li>

                <li class="nav-header">CHATBOT &amp; SISTEM</li>
                <li class="nav-item">
                    <a href="{{ route('chatbot.faq.index') }}" class="nav-link {{ request()->routeIs('chatbot.faq.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-comments" aria-hidden="true"></i>
                        <span>Chatbot FAQ</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('chatbot.analytics') }}" class="nav-link {{ request()->routeIs('chatbot.analytics') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-line" aria-hidden="true"></i>
                        <span>Analitik Chatbot</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('userindex') }}" class="nav-link {{ request()->routeIs('user*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-shield" aria-hidden="true"></i>
                        <span>Kelola Akun User</span>
                    </a>
                </li>
            @endif

        </ul>
    </nav>
</div>
