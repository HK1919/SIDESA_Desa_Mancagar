<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>SIDESA Mancagar - @yield('title', 'Panel Pengelolaan')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" href="{{ asset('site-assets/logoman.png') }}" type="image/x-icon"/>
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap5/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/sidesa-admin.css') }}?v={{ filemtime(public_path('adminlte/dist/css/sidesa-admin.css')) }}">

  @stack('styles')
</head>
<body class="sidesa-admin-body">
<div class="wrapper sidesa-admin-wrapper" id="sidesaAdminWrapper">
  @include('adminlte.partial.navbar')

  <div id="sidesaAdminBackdrop" class="sidesa-admin-backdrop" aria-hidden="true"></div>

  <aside id="sidesaAdminSidebar" class="main-sidebar sidesa-sidebar" aria-label="Navigasi Panel Pengelolaan">
    <div class="sidesa-brand-row">
      <a href="{{ route('dashboard') }}" class="sidesa-brand-link">
        <img src="{{ asset('site-assets/logoman.png') }}" alt="Logo SIDESA" width="36" height="36">
        <div>
          <span class="sidesa-brand-title">SIDESA MANCAGAR</span>
          <span class="sidesa-brand-sub">{{ Auth::user()->isAdmin() ? 'Panel Admin Desa' : 'Panel Karang Taruna' }}</span>
        </div>
      </a>
      <button type="button" id="sidesaSidebarClose" class="sidesa-sidebar-close d-lg-none" aria-label="Tutup menu samping">
        <i class="fas fa-times" aria-hidden="true"></i>
      </button>
    </div>

    @include('adminlte.partial.sidebar')
  </aside>

  <main class="content-wrapper" id="main-content">
    @yield('content')
  </main>

  @include('adminlte.partial.footer')
</div>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap5/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var body = document.body;
  var toggleBtn = document.getElementById('sidesaSidebarToggle');
  var backdrop = document.getElementById('sidesaAdminBackdrop');
  var closeBtn = document.getElementById('sidesaSidebarClose');

  function closeMobileSidebar() {
    body.classList.remove('sidebar-mobile-open');
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
  }

  if (toggleBtn) {
    toggleBtn.setAttribute('aria-expanded', String(window.innerWidth >= 992));

    toggleBtn.addEventListener('click', function () {
      if (window.innerWidth < 992) {
        var willOpen = !body.classList.contains('sidebar-mobile-open');
        body.classList.toggle('sidebar-mobile-open', willOpen);
        toggleBtn.setAttribute('aria-expanded', String(willOpen));
      } else {
        var willCollapse = !body.classList.contains('sidebar-collapsed');
        body.classList.toggle('sidebar-collapsed', willCollapse);
        toggleBtn.setAttribute('aria-expanded', String(!willCollapse));
      }
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', closeMobileSidebar);
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', function () {
      closeMobileSidebar();
      if (toggleBtn) toggleBtn.focus();
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && body.classList.contains('sidebar-mobile-open')) {
      closeMobileSidebar();
      if (toggleBtn) toggleBtn.focus();
    }
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth >= 992) {
      closeMobileSidebar();
    }
  });
});
</script>

@stack('script')
</body>
</html>
