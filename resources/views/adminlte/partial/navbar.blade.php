@php
    $isAdmin = Auth::check() && Auth::user()->isAdmin();
    $unreadTotal = ($surat_ktm ?? 0) + ($surat_ku ?? 0) + ($surat_domisili ?? 0);
    $notifList = $notifications ?? collect();
    $userName = Auth::user()->name ?? 'Pengguna';
    $initials = strtoupper(substr(trim($userName), 0, 1));
@endphp

<nav class="main-header navbar navbar-expand sidesa-navbar px-3" aria-label="Bilah Atas Panel Admin">
    <ul class="navbar-nav align-items-center gap-2">
        <li class="nav-item">
            <button type="button" id="sidesaSidebarToggle" class="btn sidesa-sidebar-toggle" aria-expanded="true" aria-controls="sidesaAdminSidebar" aria-label="Buka atau tutup menu samping" title="Buka/Tutup Menu">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('/') }}" target="_blank" class="sidesa-site-btn text-decoration-none" title="Buka Portal Publik SIDESA">
                <i class="fas fa-external-link-alt" aria-hidden="true"></i> Lihat Website
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ms-auto align-items-center gap-2">
        @if($isAdmin)
            <li class="nav-item dropdown">
                <button type="button" class="btn sidesa-notif-btn position-relative" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi pengajuan surat" title="Notifikasi Pengajuan Surat">
                    <i class="far fa-bell" aria-hidden="true"></i>
                    @if($unreadTotal > 0)
                        <span id="notification-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-warning">
                            {{ $unreadTotal }}
                        </span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow-sm p-0" style="min-width: 310px; border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden;">
                    <div class="px-3 py-2 fw-bold border-bottom bg-light" style="color: #1b365d; font-size: 13px;">
                        <i class="fas fa-inbox me-1" aria-hidden="true"></i>
                        {{ $unreadTotal > 0 ? $unreadTotal . ' Pengajuan Surat Belum Dibaca' : 'Notifikasi Surat' }}
                    </div>
                    @if($notifList->count() > 0)
                        @foreach($notifList->take(6) as $notification)
                            @php
                                if ($notification->jenis_surat === App\Models\Surat::JENIS_SKU) {
                                    $notifUrl = route('surat_keteranganusahaindex');
                                    $notifLabel = 'SKU';
                                    $notifBadge = 'text-bg-warning';
                                } elseif ($notification->jenis_surat === App\Models\Surat::JENIS_SKD) {
                                    $notifUrl = route('surat_keterangandomisiliindex');
                                    $notifLabel = 'Domisili';
                                    $notifBadge = 'text-bg-success';
                                } else {
                                    $notifUrl = route('suratindex');
                                    $notifLabel = 'SKTM';
                                    $notifBadge = 'text-bg-info';
                                }
                            @endphp
                            <a href="{{ $notifUrl }}" class="dropdown-item notification-item py-2 border-bottom" data-id="{{ $notification->id }}">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <span class="fw-bold text-truncate" style="max-width: 185px; font-size: 13px;">
                                        <span class="badge {{ $notifBadge }} me-1">{{ $notifLabel }}</span>
                                        {{ $notification->nama }}
                                    </span>
                                    <small class="text-muted text-nowrap">
                                        {{ $notification->created_at ? $notification->created_at->locale('id')->diffForHumans() : '' }}
                                    </small>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="px-3 py-3 text-center text-muted" style="font-size: 13px;">
                            <i class="fas fa-check-circle text-success me-1" aria-hidden="true"></i> Semua pengajuan surat sudah terbaca
                        </div>
                    @endif
                    <a href="{{ route('suratindex') }}" class="dropdown-item text-center fw-bold py-2 bg-light" style="color: #1b365d; font-size: 13px;">
                        Lihat Daftar Surat Masuk
                    </a>
                </div>
            </li>
        @endif

        <li class="nav-item">
            <div class="sidesa-user-pill">
                <span class="sidesa-user-avatar">{{ $initials }}</span>
                <div>
                    <span class="sidesa-user-name">{{ $userName }}</span>
                </div>
                <span class="sidesa-role-tag {{ $isAdmin ? 'sidesa-role-admin' : 'sidesa-role-kt' }}">
                    {{ $isAdmin ? 'Admin Desa' : 'Karang Taruna' }}
                </span>
            </div>
        </li>

        <li class="nav-item">
            <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1"
                    style="border-radius: 9px; font-size: 12.5px; font-weight: 600; padding: 6px 11px; border-color: #cbd5e1; color: #1b365d;"
                    data-bs-toggle="modal" data-bs-target="#modalGantiSandiPengelola"
                    title="Ganti Kata Sandi Akun">
                <i class="fas fa-key" aria-hidden="true"></i>
                <span class="d-none d-md-inline">Ganti Sandi</span>
            </button>
        </li>

        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="sidesa-logout-btn" title="Keluar dari panel">
                    <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Keluar</span>
                </button>
            </form>
        </li>
    </ul>
</nav>
