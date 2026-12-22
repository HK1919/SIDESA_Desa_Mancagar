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

{{-- Modal Ganti Kata Sandi Mandiri Pengelola (Admin Desa & Karang Taruna) --}}
<div class="modal fade" id="modalGantiSandiPengelola" tabindex="-1" aria-labelledby="modalGantiSandiPengelolaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 14px; border: 1px solid #e2e8f0;">
      <div class="modal-header border-bottom-0 pb-1">
        <div>
          <h5 class="modal-title fw-bold" id="modalGantiSandiPengelolaLabel" style="color: #1b365d; font-size: 17px;">
            <i class="fas fa-key me-1" style="color: #b45309;"></i> Ganti Kata Sandi Pengelola
          </h5>
          <div class="small text-muted">Perbarui kata sandi akun {{ Auth::user()->email ?? '' }} secara berkala demi keamanan.</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form id="formGantiSandiStaff">
        <div class="modal-body pt-2" style="font-size: 13.5px;">
          <div id="staffPwAlert" class="alert d-none py-2 px-3 mb-3" style="font-size: 12.5px; border-radius: 8px;"></div>

          <div class="mb-3">
            <label for="staffCurPw" class="form-label fw-semibold mb-1">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" id="staffCurPw" class="form-control" placeholder="Masukkan sandi saat ini" required autocomplete="current-password">
              <button type="button" class="btn btn-outline-secondary staff-pw-eye" data-target="staffCurPw" aria-label="Tampilkan sandi saat ini">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label for="staffNewPw" class="form-label fw-semibold mb-1">Kata Sandi Baru <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" id="staffNewPw" class="form-control" placeholder="Minimal 8 karakter" minlength="8" required autocomplete="new-password">
              <button type="button" class="btn btn-outline-secondary staff-pw-eye" data-target="staffNewPw" aria-label="Tampilkan sandi baru">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="mb-2">
            <label for="staffNewPwConf" class="form-label fw-semibold mb-1">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" id="staffNewPwConf" class="form-control" placeholder="Ulangi kata sandi baru" minlength="8" required autocomplete="new-password">
              <button type="button" class="btn btn-outline-secondary staff-pw-eye" data-target="staffNewPwConf" aria-label="Tampilkan konfirmasi sandi baru">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top-0 pt-1">
          <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" id="btnSaveStaffPw" class="btn btn-sm btn-primary px-3 fw-semibold" style="background: #1b365d; border-color: #1b365d;">
            <i class="fas fa-save me-1"></i> Simpan Sandi Baru
          </button>
        </div>
      </form>
    </div>
  </div>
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

  // Toggle visibilitas kata sandi pada modal Ganti Sandi Pengelola
  document.querySelectorAll('.staff-pw-eye').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.getAttribute('data-target'));
      if (!input) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      var icon = btn.querySelector('i');
      if (icon) icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
    });
  });

  var formStaffPw = document.getElementById('formGantiSandiStaff');
  var staffPwAlert = document.getElementById('staffPwAlert');
  var btnSaveStaffPw = document.getElementById('btnSaveStaffPw');

  if (formStaffPw) {
    formStaffPw.addEventListener('submit', function (e) {
      e.preventDefault();
      if (staffPwAlert) {
        staffPwAlert.className = 'alert d-none py-2 px-3 mb-3';
        staffPwAlert.textContent = '';
      }
      var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      btnSaveStaffPw.disabled = true;
      btnSaveStaffPw.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...';

      fetch(@json(route('staff.password.change')), {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({
          current_password: document.getElementById('staffCurPw')?.value || '',
          new_password: document.getElementById('staffNewPw')?.value || '',
          new_password_confirmation: document.getElementById('staffNewPwConf')?.value || ''
        })
      })
      .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
      .then(function (result) {
        if (!result.ok || !result.data.success) {
          var errMsg = result.data.message || (result.data.errors ? Object.values(result.data.errors)[0][0] : 'Gagal memperbarui kata sandi.');
          staffPwAlert.className = 'alert alert-danger py-2 px-3 mb-3';
          staffPwAlert.textContent = errMsg;
          return;
        }
        staffPwAlert.className = 'alert alert-success py-2 px-3 mb-3';
        staffPwAlert.textContent = result.data.message || 'Kata sandi berhasil diperbarui.';
        formStaffPw.reset();
      })
      .catch(function () {
        staffPwAlert.className = 'alert alert-danger py-2 px-3 mb-3';
        staffPwAlert.textContent = 'Terjadi gangguan koneksi. Coba beberapa saat lagi.';
      })
      .finally(function () {
        btnSaveStaffPw.disabled = false;
        btnSaveStaffPw.innerHTML = '<i class="fas fa-save me-1"></i> Simpan Sandi Baru';
      });
    });
  }
});
</script>

@stack('script')
</body>
</html>
