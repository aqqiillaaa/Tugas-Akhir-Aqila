<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'UPAPP') ?> | Sistem Manajemen Aset UPAPP</title>
  <!-- CSRF meta tag — wajib untuk AJAX CI4 -->
  <meta name="csrf-name"  content="<?= csrf_token() ?>">
  <meta name="csrf-token" content="<?= csrf_hash() ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- BASE_URL global untuk JS -->
  <script>
    window.BASE_URL  = "<?= rtrim(base_url(), '/') ?>";
    window.USER_ROLE = "<?= session()->get('role') ?>";
  </script>
  <style>
    :root {
      --sidebar-width: 260px;
      --primary: #1e40af;
      --primary-dark: #1e3a8a;
      --sidebar-bg: #0f172a;
      --sidebar-text: #94a3b8;
      --sidebar-active: #1e40af;
    }
    * { font-family: 'Inter', sans-serif; }
    body { background: #f1f5f9; }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-width);
      min-height: 100vh;
      background: var(--sidebar-bg);
      position: fixed;
      top: 0; left: 0;
      z-index: 1000;
      transition: all .3s;
      overflow-y: auto;
    }
    .sidebar-brand {
      padding: 1.5rem 1rem;
      border-bottom: 1px solid rgba(255,255,255,.08);
    }
    .sidebar-brand .brand-title { color: #fff; font-weight: 700; font-size: 1.1rem; }
    .sidebar-brand .brand-sub   { color: var(--sidebar-text); font-size: .75rem; }
    .sidebar-nav { padding: .75rem 0; }
    .nav-section-title {
      padding: .5rem 1.25rem;
      font-size: .65rem;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #475569;
      font-weight: 600;
    }
    .nav-item .nav-link {
      color: var(--sidebar-text);
      padding: .55rem 1.25rem;
      border-radius: 0;
      display: flex;
      align-items: center;
      gap: .75rem;
      font-size: .875rem;
      transition: all .2s;
      text-decoration: none;
    }
    .nav-item .nav-link:hover { color: #fff; background: rgba(255,255,255,.06); }
    .nav-item .nav-link.active { color: #fff; background: var(--sidebar-active); }
    .nav-item .nav-link i { width: 1.2rem; text-align: center; font-size: .875rem; }

    /* Sub-menu */
    .nav-submenu { display: none; background: rgba(0,0,0,.15); }
    .nav-submenu .nav-link { padding-left: 3rem; font-size: .825rem; }
    .nav-submenu.show { display: block; }
    .nav-link[data-bs-toggle="collapse"] .arrow {
      margin-left: auto;
      transition: transform .2s;
      font-size: .7rem;
    }
    .nav-link[aria-expanded="true"] .arrow { transform: rotate(90deg); }

    /* Main content */
    .main-content {
      margin-left: var(--sidebar-width);
      min-height: 100vh;
      transition: all .3s;
    }
    .topbar {
      background: #fff;
      border-bottom: 1px solid #e2e8f0;
      padding: .75rem 1.5rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .topbar .btn-sidebar-toggle { display: none; }
    .page-content { padding: 1.5rem; }

    /* Cards */
    .stat-card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    .stat-card .icon-box {
      width: 48px; height: 48px;
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.25rem;
    }

    /* Table */
    .table-card { border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    .table thead th { background: #f8fafc; font-size: .8rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #64748b; border: none; }
    .table td { vertical-align: middle; font-size: .875rem; }

    /* Badge status */
    .badge-menunggu     { background: #fef3c7; color: #92400e; }
    .badge-diverifikasi { background: #dbeafe; color: #1e40af; }
    .badge-ditolak      { background: #fee2e2; color: #991b1b; }
    .badge-ditugaskan   { background: #ede9fe; color: #5b21b6; }
    .badge-perbaikan    { background: #fff7ed; color: #9a3412; }
    .badge-selesai      { background: #dcfce7; color: #166534; }
    .badge-selesai-diperbaiki { background: #bbf7d0; color: #065f46; }

    /* Priority badge */
    .badge-rendah  { background: #f1f5f9; color: #475569; }
    .badge-sedang  { background: #dbeafe; color: #1d4ed8; }
    .badge-tinggi  { background: #fef9c3; color: #854d0e; }
    .badge-urgent  { background: #fee2e2; color: #b91c1c; }

    /* Kondisi aset */
    .badge-baik         { background: #dcfce7; color: #166534; }
    .badge-rusak-ringan { background: #fef9c3; color: #854d0e; }
    .badge-rusak-sedang { background: #fed7aa; color: #9a3412; }
    .badge-rusak-berat  { background: #fee2e2; color: #991b1b; }
    .badge-dalam-perbaikan { background: #ede9fe; color: #5b21b6; }

    /* Stok */
    .stok-menipis { background: #fee2e2; color: #991b1b; }
    .stok-normal  { background: #dcfce7; color: #166534; }

    /* Alert custom */
    .alert-flash { border-radius: 10px; border: none; }

    @media (max-width: 991px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.show { transform: translateX(0); }
      .main-content { margin-left: 0; }
      .topbar .btn-sidebar-toggle { display: block; }
      .sidebar-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,.5);
        z-index: 999;
      }
      .sidebar-overlay.show { display: block; }
    }
  </style>
  <?= $this->renderSection('styles') ?>
</head>
<body>

<!-- Overlay mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="d-flex align-items-center gap-2">
      <div style="background:#1e40af;width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <i class="fas fa-tools text-white" style="font-size:.9rem;"></i>
      </div>
      <div>
        <div class="brand-title">UPAPP</div>
        <div class="brand-sub">Manajemen Aset</div>
      </div>
    </div>
  </div>

  <?= $this->renderSection('sidebar') ?>
</nav>

<!-- Main content -->
<div class="main-content">
  <!-- Topbar -->
  <div class="topbar">
    <button class="btn btn-sm btn-light btn-sidebar-toggle" onclick="toggleSidebar()">
      <i class="fas fa-bars"></i>
    </button>
    <div class="ms-auto d-flex align-items-center gap-3">
      <!-- Notifikasi -->
      <a href="<?= base_url(session()->get('role').'/notifikasi') ?>" class="position-relative text-secondary text-decoration-none" id="notifBellLink">
        <i class="fas fa-bell" id="notifBellIcon"></i>
        <span id="notifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;<?= (isset($notif_count) && $notif_count > 0) ? '' : 'display:none;' ?>">
          <?= isset($notif_count) ? $notif_count : 0 ?>
        </span>
      </a>
      <!-- User dropdown -->
      <div class="dropdown">
        <button class="btn btn-sm btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
          <?php $foto = session()->get('foto'); ?>
          <?php if ($foto): ?>
            <img src="<?= base_url('uploads/profil/'.$foto) ?>" class="rounded-circle" width="28" height="28" style="object-fit:cover;">
          <?php else: ?>
            <div style="width:28px;height:28px;border-radius:50%;background:#1e40af;display:flex;align-items:center;justify-content:center;">
              <i class="fas fa-user text-white" style="font-size:.7rem;"></i>
            </div>
          <?php endif; ?>
          <span class="d-none d-md-inline" style="font-size:.875rem;font-weight:500;"><?= esc(session()->get('nama')) ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
          <li><a class="dropdown-item" href="<?= base_url(session()->get('role').'/profil') ?>"><i class="fas fa-user-circle me-2 text-muted"></i>Profil</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Flash messages -->
  <div class="px-4 pt-3">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success alert-flash alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger alert-flash alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
      <div class="alert alert-warning alert-flash alert-dismissible fade show" role="alert">
        <ul class="mb-0">
          <?php foreach (session()->getFlashdata('errors') as $err): ?>
            <li><?= esc($err) ?></li>
          <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
  </div>

  <!-- Page content -->
  <div class="page-content">
    <?= $this->renderSection('content') ?>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

<!-- Toast container untuk notifikasi real-time -->
<div id="toastContainer" style="position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem;"></div>

<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('sidebarOverlay').classList.toggle('show');
  }
  function closeSidebar() {
    document.getElementById('sidebar').classList.remove('show');
    document.getElementById('sidebarOverlay').classList.remove('show');
  }

  /* ─── Real-time notifikasi polling ─────────────────────────────────── */
  (function () {
    const role       = window.USER_ROLE || '';
    const pollUrl    = window.BASE_URL + '/' + role + '/notifikasi/poll';
    const badge      = document.getElementById('notifBadge');
    const bellIcon   = document.getElementById('notifBellIcon');

    // Jumlah notif saat halaman dimuat
    let prevCount = parseInt(badge ? badge.textContent.trim() : '0', 10) || 0;

    function showToast(judul, pesan) {
      const container = document.getElementById('toastContainer');
      const id = 'toast_' + Date.now();
      const el = document.createElement('div');
      el.id = id;
      el.style.cssText = 'background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,.12);padding:1rem 1.25rem;min-width:280px;max-width:340px;animation:slideIn .3s ease;';
      el.innerHTML = `
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:.5rem;">
          <div>
            <div style="font-weight:600;font-size:.875rem;color:#1e40af;margin-bottom:.25rem;">
              <i class="fas fa-bell me-1"></i>${judul}
            </div>
            <div style="font-size:.8rem;color:#475569;line-height:1.4;">${pesan}</div>
          </div>
          <button onclick="document.getElementById('${id}').remove()" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1rem;padding:0;flex-shrink:0;">&times;</button>
        </div>`;
      container.appendChild(el);
      // Auto dismiss setelah 6 detik
      setTimeout(() => { if (document.getElementById(id)) el.remove(); }, 6000);
    }

    function updateBadge(count) {
      if (!badge) return;
      if (count > 0) {
        badge.textContent = count;
        badge.style.display = '';
        // Animasi bel bergetar
        if (bellIcon) {
          bellIcon.style.animation = 'bellRing .4s ease 2';
          setTimeout(() => { bellIcon.style.animation = ''; }, 900);
        }
      } else {
        badge.style.display = 'none';
      }
    }

    function poll() {
      if (!role) return;
      fetch(pollUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
        .then(r => r.ok ? r.json() : null)
        .then(data => {
          if (!data) return;
          const newCount = data.count || 0;
          updateBadge(newCount);

          // Tampilkan toast hanya jika ada notif baru sejak polling terakhir
          if (newCount > prevCount && data.items && data.items.length > 0) {
            // Tampilkan notif terbaru saja (tidak spam semua)
            const latest = data.items[0];
            showToast(latest.judul, latest.pesan);
          }
          prevCount = newCount;
        })
        .catch(() => {}); // abaikan error jaringan
    }

    // Mulai polling setelah 5 detik, lalu setiap 30 detik
    if (role) {
      setTimeout(() => { poll(); setInterval(poll, 30000); }, 5000);
    }
  })();
</script>
<style>
  @keyframes bellRing {
    0%   { transform: rotate(0); }
    25%  { transform: rotate(15deg); }
    75%  { transform: rotate(-15deg); }
    100% { transform: rotate(0); }
  }
  @keyframes slideIn {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
  }
</style>
<?= $this->renderSection('scripts') ?>
</body>
</html>
