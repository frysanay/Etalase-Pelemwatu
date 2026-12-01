<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin — EtalasePelemwatu</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/admin.css">
  <link rel="stylesheet" href="assets/css/galeri.css">
  <script>
    (function () {
      var savedTheme = localStorage.getItem('ep_admin_theme') || 'light';
      document.documentElement.setAttribute('data-theme', savedTheme);

      function toLogin() {
        ['adminLoggedIn', 'adminUser', 'ep_admin_session'].forEach(function (k) { localStorage.removeItem(k); });
        sessionStorage.removeItem('ep_admin_session');
        window.location.replace('/login?unauthorized=true');
      }
      var token = null;
      try {
        var raw = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
        if (raw) token = JSON.parse(raw).token || null;
      } catch (e) {}
      if (localStorage.getItem('adminLoggedIn') !== 'true' || !token) { toLogin(); return; }
      // Flag di localStorage bisa dipalsukan; sesi sebenarnya harus disahkan server.
      fetch('/api/auth/verify', { headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token } })
        .then(function (r) { if (r.status === 401) toLogin(); })
        .catch(function () { /* server tidak terjangkau: biarkan, tiap aksi tetap dicek server */ });
    })();
  </script>
  <style>
    /* ── Pengaturan Menu Rows ── */
    .peng-menu-row {
      width:100%;display:flex;align-items:center;gap:.85rem;padding:.85rem 1rem;
      background:none;border:none;cursor:pointer;text-align:left;transition:background .15s;
      border-radius:0;
    }
    .peng-menu-row:hover { background:var(--adm-pill-bg, rgba(9,74,116,.05)); }
    .peng-menu-icon {
      width:36px;height:36px;border-radius:9px;display:flex;align-items:center;
      justify-content:center;font-size:1rem;flex-shrink:0;
    }
    .peng-menu-label { flex:1;font-size:.9rem;font-weight:600;color:var(--adm-text-title, #094a74); }
    .peng-menu-arrow { font-size:.75rem;color:var(--adm-text-light, #aaa); }
    .peng-menu-divider { height:1px;background:var(--adm-card-border, #e5e7eb);margin:0 1rem; }
    /* Password eye toggle */
    .peng-eye-btn {
      position:absolute;right:.75rem;top:50%;transform:translateY(-50%);
      background:none;border:none;color:var(--adm-text-light, #aaa);cursor:pointer;padding:.25rem .4rem;font-size:1rem;line-height:1;
    }
    .peng-eye-btn:hover { color:var(--clr-orange, #f2630f); }
    /* Password strength bar */
    .peng-strength-bar { display:flex;gap:4px;margin-top:.5rem; }
    .peng-strength-seg { flex:1;height:5px;border-radius:3px;background:var(--adm-card-border, #e5e7eb);transition:background .3s; }
    /* Modal Profil Admin layout */
    .mp-left { display:flex;flex-direction:column;align-items:center;gap:.5rem;min-width:120px; }
    .mp-avatar-wrap { position:relative;width:90px;height:90px; }
    .mp-avatar-circle {
      width:90px;height:90px;border-radius:50%;background:var(--adm-pill-bg, #f4f7fb);
      border:2px solid var(--adm-card-border, #e5e7eb);display:flex;align-items:center;
      justify-content:center;overflow:hidden;
    }
    .mp-avatar-plus {
      position:absolute;bottom:0;right:0;width:26px;height:26px;border-radius:50%;
      background:var(--clr-orange, #f2630f);border:2px solid var(--adm-card-bg, #fff);color:#fff;
      font-size:.75rem;display:flex;align-items:center;justify-content:center;cursor:pointer;
      padding:0;
    }
    .mp-divider { width:1px;background:var(--adm-card-border, #e5e7eb);align-self:stretch;min-height:140px;flex-shrink:0; }
  </style>
</head>
<body class="admin-page">

<div id="sidebarOverlay" class="sidebar-overlay"></div>

<!-- ============================================================  SIDEBAR  -->
<aside class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-header">
    <div class="sidebar-logo">
      <div class="sidebar-logo-text">
        <span class="site-name">EtalasePelemwatu</span>
        <span class="site-sub">Panel Admin</span>
      </div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="sidebar-nav-section">MENU UTAMA</div>
    <button class="sidebar-nav-item active" data-section="dashboard">
      <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </button>
    <button class="sidebar-nav-item" data-section="kelola-potensi">
      <i class="bi bi-grid"></i><span>Kelola Potensi</span><span class="nav-badge" id="potensiBadge"></span>
    </button>
    <button class="sidebar-nav-item" data-section="verifikasi">
      <i class="bi bi-clipboard-check"></i><span>Verifikasi</span>
      <span class="nav-badge" id="verifikasiBadge"></span>
    </button>
    <button class="sidebar-nav-item" data-section="permintaan-hapus">
      <i class="bi bi-trash"></i><span>Permintaan Hapus</span>
      <span class="nav-badge" id="deletionBadge" style="display:none;"></span>
    </button>
    <div class="sidebar-nav-section">DATA DESA</div>
    <button class="sidebar-nav-item" data-section="galeri">
      <i class="bi bi-images"></i><span>Galeri Kegiatan</span>
    </button>
    <button class="sidebar-nav-item" data-section="perangkat">
      <i class="bi bi-person-badge"></i><span>Perangkat Desa</span>
    </button>
    <button class="sidebar-nav-item" data-section="warga">
      <i class="bi bi-people"></i><span>Akun Warga</span>
      <span class="nav-badge" id="wargaBadge" style="display:none;"></span>
    </button>
    <button class="sidebar-nav-item" data-section="profil-desa-admin">
      <i class="bi bi-info-circle"></i><span>Profil Desa</span>
    </button>
    <div class="sidebar-nav-section">PENGATURAN</div>
    <button class="sidebar-nav-item" data-section="pengaturan">
      <i class="bi bi-gear"></i><span>Pengaturan</span>
    </button>
    <a href="/" class="sidebar-nav-item" style="text-decoration:none;">
      <i class="bi bi-house-door"></i><span>Kembali ke Website</span>
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-user-avatar">A</div>
      <div class="sidebar-user-info">
        <span class="uname">Administrator</span>
        <span class="urole">Admin Desa</span>
      </div>
    </div>
  </div>
</aside>

<!-- ============================================================  MAIN  -->
<div class="admin-main" id="adminMain">
  <div class="admin-topbar">
    <div class="admin-topbar-left">
      <button class="btn p-1" id="sidebarToggle"
              style="font-size:1.3rem;border:none;background:none;color:var(--adm-text-title);"
              title="Buka / Tutup Menu">
        <i class="bi bi-list"></i>
      </button>
      <div class="admin-header-greeting">
        <h1 class="admin-header-title">
          Welcome, <span id="adminGreetingName">Admin</span>
        </h1>
        <p class="admin-header-subtitle">
          Panel Kendali &bull; EtalasePelemwatu
        </p>
        <span id="adminPageTitle" class="d-none">Dashboard</span>
      </div>
    </div>
    <div class="admin-topbar-right">
      <div class="admin-topbar-capsule">
        <!-- Quick Search Trigger -->
        <button type="button" class="admin-tool-btn" id="btnSearchTopbar" title="Cari data" onclick="var s = document.getElementById('searchPotensi'); if(s && s.offsetParent !== null){ s.focus(); } else { switchSection('kelola-potensi'); setTimeout(function(){ var inp = document.getElementById('searchPotensi'); if(inp) inp.focus(); }, 200); }">
          <i class="bi bi-search"></i>
        </button>

        <!-- Dark / Light Mode Toggle -->
        <button type="button" class="admin-tool-btn" id="themeToggleBtn" title="Ganti Mode Tampilan (Terang / Gelap)" aria-label="Toggle Dark / Light Mode">
          <i class="bi bi-moon-stars" id="themeToggleIcon"></i>
        </button>

        <!-- Notification Bell -->
        <div class="position-relative" id="notifBellWrap">
          <button id="btnNotifBell" class="admin-tool-btn position-relative" title="Notifikasi" aria-expanded="false">
            <i class="bi bi-bell"></i>
            <span id="notifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                  style="background:var(--clr-orange);font-size:.6rem;">0</span>
          </button>

          <!-- Panel Notifikasi -->
          <div id="notifPanel"
               style="display:none;position:absolute;top:calc(100% + 10px);right:0;width:320px;
                      background:var(--adm-card-bg,#fff);border:1px solid var(--adm-card-border,#e0e7ef);border-radius:16px;
                      box-shadow:var(--adm-card-shadow-hover,0 12px 32px rgba(9,74,116,.15));z-index:9999;">
            <div style="display:flex;align-items:center;justify-content:space-between;
                        padding:.85rem 1.1rem .7rem;border-bottom:1px solid var(--adm-card-border,#f0f4f8);">
              <span style="font-weight:700;font-size:.92rem;color:var(--adm-text-title,var(--clr-blue));">
                <i class="bi bi-bell-fill me-1" style="color:var(--clr-orange);"></i>Notifikasi
              </span>
              <button id="btnNotifTandaiSemua"
                      style="font-size:.75rem;color:var(--clr-orange);background:none;border:none;
                             padding:0;cursor:pointer;font-weight:600;">
                Tandai semua dibaca
              </button>
            </div>
            <ul id="notifList" style="list-style:none;margin:0;padding:.4rem 0;max-height:320px;overflow-y:auto;">
              <li id="notifLoadingRow" style="padding:.85rem 1rem;text-align:center;font-size:.82rem;color:var(--adm-text-muted,#6b7a8d);">Memuat notifikasi…</li>
              <li style="padding:.65rem 1rem;text-align:center;">
                <button id="btnNotifLihatSemua"
                        style="font-size:.8rem;color:var(--adm-text-title,var(--clr-blue));background:none;border:none;
                               cursor:pointer;font-weight:600;padding:0;">
                  Lihat semua di Verifikasi &rarr;
                </button>
              </li>
            </ul>
          </div>
        </div>

        <!-- Date Capsule Pill -->
        <div class="admin-date-pill d-none d-lg-flex" id="topbarDate">
          <i class="bi bi-calendar3"></i> <span></span>
        </div>

        <!-- Admin Profile Pill Dropdown -->
        <div class="dropdown">
          <button class="admin-profile-pill dropdown-toggle" type="button" id="adminProfileMenuBtn" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="admin-profile-avatar">
              <span id="adminAvatarInitial">A</span>
            </div>
            <span class="d-none d-md-inline" id="adminTopName">Admin</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end admin-dropdown-menu" aria-labelledby="adminProfileMenuBtn">
            <li class="dropdown-header">Akun Administrator</li>
            <li><button type="button" class="dropdown-item" onclick="openProfilModal()"><i class="bi bi-person-gear me-2"></i>Profil Admin</button></li>
            <li><button type="button" class="dropdown-item" onclick="switchSection('pengaturan')"><i class="bi bi-shield-lock me-2"></i>Keamanan &amp; Sandi</button></li>
            <li><a class="dropdown-item" href="/"><i class="bi bi-house me-2"></i>Lihat Website</a></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li>
              <button type="button" class="dropdown-item text-danger" id="btnLogoutTopbar">
                <i class="bi bi-box-arrow-right me-2"></i>Keluar (Logout)
              </button>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Sub-navigation Horizontal Pill Tabs (Matching Reference) -->
  <div class="admin-quick-tabs">
    <button type="button" class="admin-tab-pill active" data-tab-section="dashboard">
      <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
    </button>
    <button type="button" class="admin-tab-pill" data-tab-section="kelola-potensi">
      <i class="bi bi-grid"></i> <span>Kelola Potensi</span>
    </button>
    <button type="button" class="admin-tab-pill" data-tab-section="verifikasi">
      <i class="bi bi-clipboard-check"></i> <span>Verifikasi</span>
    </button>
    <button type="button" class="admin-tab-pill" data-tab-section="permintaan-hapus">
      <i class="bi bi-trash"></i> <span>Permintaan Hapus</span>
    </button>
    <button type="button" class="admin-tab-pill" data-tab-section="galeri">
      <i class="bi bi-images"></i> <span>Galeri</span>
    </button>
    <button type="button" class="admin-tab-pill" data-tab-section="perangkat">
      <i class="bi bi-person-badge"></i> <span>Perangkat Desa</span>
    </button>
    <button type="button" class="admin-tab-pill" data-tab-section="warga">
      <i class="bi bi-people"></i> <span>Akun Warga</span>
    </button>
    <button type="button" class="admin-tab-pill" data-tab-section="pengaturan">
      <i class="bi bi-gear"></i> <span>Pengaturan</span>
    </button>
  </div>

  <div class="admin-content">

    <!-- ─── DASHBOARD ─── -->
    <div class="admin-section active" id="section-dashboard">
      <div class="admin-page-header">
        <h2>Dashboard</h2>
        <p>Selamat datang di Panel Admin EtalasePelemwatu. Pantau dan kelola data potensi lokal Desa Pelemwatu.</p>
      </div>
      <!-- KPI Row (Harmonious equal-height cards matching homepage colors) -->
      <div class="row g-3 mb-4 kpi-row">
        <div class="col-sm-6 col-xl-3">
          <div class="kpi-card">
            <div class="kpi-icon-wrap icon-orange">
              <i class="bi bi-grid"></i>
            </div>
            <div class="kpi-data">
              <div class="kpi-label">Total Potensi</div>
              <div class="kpi-num" id="kpiTotal">–</div>
              <div class="kpi-trend">Semua usaha terdaftar</div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="kpi-card">
            <div class="kpi-icon-wrap icon-yellow">
              <i class="bi bi-clock-history"></i>
            </div>
            <div class="kpi-data">
              <div class="kpi-label">Menunggu Verifikasi</div>
              <div class="kpi-num" id="kpiPending">–</div>
              <div class="kpi-trend" style="color:var(--clr-yellow,#FFC20B);">Perlu ditinjau</div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="kpi-card">
            <div class="kpi-icon-wrap icon-green">
              <i class="bi bi-check-circle"></i>
            </div>
            <div class="kpi-data">
              <div class="kpi-label">Terverifikasi</div>
              <div class="kpi-num" id="kpiVerified">–</div>
              <div class="kpi-trend up"><i class="bi bi-arrow-up-short"></i> Aktif ditampilkan</div>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-xl-3">
          <div class="kpi-card">
            <div class="kpi-icon-wrap icon-blue">
              <i class="bi bi-tags"></i>
            </div>
            <div class="kpi-data">
              <div class="kpi-label">Kategori Usaha</div>
              <div class="kpi-num" id="kpiCategories">–</div>
              <div class="kpi-trend">Kuliner, Jasa, dsb.</div>
            </div>
          </div>
        </div>
      </div><!-- /kpi row -->

      <div class="row g-4 align-items-stretch">
        <div class="col-lg-8">
          <div class="admin-card h-100">
            <div class="admin-card-header">
              <h5><i class="bi bi-clock-history me-2" style="color:var(--clr-orange);"></i>Pendaftaran Terbaru</h5>
              <button class="btn btn-sm btn-outline-secondary" id="btnLihatSemua">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </div>
            <div class="table-responsive">
              <table class="table admin-table mb-0">
                <thead>
                  <tr><th>No</th><th>Nama Potensi</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody id="dashboardRecentTbody">
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">Memuat data...</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="admin-card h-100">
            <div class="admin-card-header">
              <h5><i class="bi bi-lightning me-2" style="color:var(--clr-orange);"></i>Aksi Cepat</h5>
            </div>
            <div class="admin-card-body d-flex flex-column gap-2">
              <a href="/daftar-potensi" class="quick-action">
                <i class="bi bi-plus-circle"></i><span>Tambah Potensi</span>
              </a>
              <button class="quick-action" id="btnExport">
                <i class="bi bi-download"></i><span>Export Data</span>
              </button>
              <button class="quick-action" id="btnGoSettings">
                <i class="bi bi-gear"></i><span>Pengaturan</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /dashboard -->

    <!-- â”€â”€â”€ KELOLA POTENSI â”€â”€â”€ -->
    <div class="admin-section" id="section-kelola-potensi">
      <div class="admin-page-header">
        <h2>Kelola Potensi</h2>
        <p>Daftar seluruh potensi lokal yang terdaftar di EtalasePelemwatu.</p>
      </div>
      <div class="admin-card">
        <div class="admin-card-header">
          <h5><i class="bi bi-grid me-2" style="color:var(--clr-orange);"></i>Daftar Potensi</h5>
          <div class="potensi-toolbar">
            <div class="admin-search-bar">
              <input type="text" placeholder="Cari nama potensi..." id="searchPotensi">
              <select class="form-select form-select-sm" style="width:auto;" id="filterKategori" hidden tabindex="-1" aria-hidden="true">
                <option value="all">Semua Kategori</option>
                <option value="usaha">Usaha &amp; Produk</option>
                <option value="jasa">Jasa</option>
                <option value="hunian">Hunian</option>
                <option value="barang">Barang Warga</option>
              </select>
              <div class="kat-dropdown" id="katDropdown">
                <button type="button" class="kat-dropdown-toggle"
                        id="katDropdownToggle" aria-haspopup="listbox"
                        aria-expanded="false" aria-label="Filter kategori">
                  <span class="kat-dropdown-label">Semua Kategori</span>
                  <i class="bi bi-chevron-down kat-dropdown-caret"></i>
                </button>
                <ul class="kat-dropdown-menu" id="katDropdownMenu" role="listbox"
                    hidden></ul>
              </div>
            </div>
            <a href="/daftar-potensi" class="btn-tambah-potensi">
              <i class="bi bi-plus-lg"></i> Tambah Potensi
            </a>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table admin-table mb-0" id="tabelPotensi">
            <thead>
              <tr><th>No</th><th>Nama Potensi</th><th>Kategori</th><th>Status</th><th>Tgl Daftar</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
              <tr class="empty-row text-center"><td colspan="6" class="py-4 text-muted">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>
        <div class="admin-card-body pt-2 pb-3">
          <div class="admin-pagination">
            <!-- pagination buttons rendered by JS -->
          </div>
        </div>
      </div>
    </div><!-- /kelola-potensi -->

    <!-- â”€â”€â”€ VERIFIKASI â”€â”€â”€ -->
    <div class="admin-section" id="section-verifikasi">
      <div class="admin-page-header">
        <h2>Verifikasi Pendaftaran</h2>
        <p>Tinjau dan verifikasi pendaftaran potensi lokal yang masuk dari masyarakat.</p>
      </div>
      <div class="admin-alert warning mb-4" id="warningVerifikasi">
        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
        <span>Terdapat <strong id="pendingCount">0</strong> pendaftaran yang menunggu verifikasi.</span>
      </div>
      <div id="verifikasiList"></div>
      <div class="text-center py-4" id="verifikasiEmpty" style="display:none;color:var(--adm-text-muted);">
        <i class="bi bi-check2-circle fs-1 d-block mb-2"></i>Tidak ada pendaftaran yang menunggu verifikasi.
      </div>
    </div><!-- /verifikasi -->

    <!-- ─── PERMINTAAN HAPUS ─── -->
    <div class="admin-section" id="section-permintaan-hapus">
      <div class="admin-page-header">
        <h2>Permintaan Penghapusan</h2>
        <p>Warga mengajukan permintaan penghapusan untuk potensi yang sudah disetujui. Tinjau dan putuskan.</p>
      </div>
      <div id="deletionRequestList"></div>
      <div class="text-center py-5" id="deletionEmpty" style="display:none;color:var(--adm-text-muted);">
        <i class="bi bi-check2-circle fs-1 d-block mb-2"></i>Tidak ada permintaan penghapusan.
      </div>
    </div><!-- /permintaan-hapus -->

    <!-- â”€â”€â”€ GALERI KEGIATAN â”€â”€â”€ -->
    <div class="admin-section" id="section-galeri">
      <div class="admin-page-header">
        <h2>Galeri Kegiatan</h2>
        <p>Kelola foto kegiatan desa yang ditampilkan di halaman utama website.</p>
      </div>
      <div class="admin-card">
        <div class="admin-card-header">
          <h5><i class="bi bi-images me-2" style="color:var(--clr-orange);"></i>Foto Kegiatan</h5>
          <label class="btn btn-sm btn-primary" id="btnTambahFoto"
                 style="background:var(--clr-orange);border-color:var(--clr-orange);cursor:pointer;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Foto
            <input type="file" id="galeriFileInput" accept="image/*" multiple style="display:none;">
          </label>
        </div>
        <div class="admin-card-body">
          <div class="galeri-admin-grid" id="galeriAdminGrid">
            <!-- Tombol tambah foto -->
            <label class="galeri-add-btn" for="galeriFileInput">
              <i class="bi bi-plus-circle"></i>
              <span>Tambah Foto</span>
            </label>
          </div>
        </div>
        <div class="admin-card-body pt-0 pb-3">
          <small style="color:var(--text-light);">
            <i class="bi bi-info-circle me-1"></i>
            Hover pada foto untuk opsi edit kegiatan atau hapus. Klik "Tambah Foto" untuk mengunggah kegiatan baru.
          </small>
        </div>
      </div>

      <!-- Modal Edit Judul Galeri -->
      <div class="modal fade" id="modalEditGaleri" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
              <h5 class="modal-title" style="color:var(--clr-blue);">
                <i class="bi bi-pencil me-2" style="color:var(--clr-orange);"></i>Edit Kegiatan Galeri
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="editGaleriId">
              <label class="form-label fw-semibold" style="color:var(--clr-blue);">Judul Kegiatan</label><input type="text" class="form-control" id="editGaleriCaption" placeholder="Masukkan judul kegiatan">
              <label class="form-label fw-semibold mt-3" style="color:var(--clr-blue);">Deskripsi Kegiatan</label>
              <textarea class="form-control" id="editGaleriDesc" rows="3" placeholder="Deskripsi singkat kegiatan..."></textarea>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
              <button type="button" class="btn-outline-custom" data-bs-dismiss="modal">Batal</button>
              <button type="button" class="btn-primary-custom" id="btnSimpanJudulGaleri">
                <i class="bi bi-save me-1"></i>Simpan
              </button>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /galeri -->

    <!-- Modal Edit Potensi -->
    <div class="modal fade" id="modalEditPotensi" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header" style="border-bottom:1px solid var(--border);">
            <h5 class="modal-title" style="color:var(--clr-blue);">
              <i class="bi bi-pencil me-2" style="color:var(--clr-orange);"></i>Edit Potensi
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="editPotensiId">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Nama Potensi <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="editPotensiName" placeholder="Nama potensi/usaha" maxlength="100">
                <div class="invalid-feedback" id="editPotensiNameErr"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Nama Pemilik <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="editPotensiOwner" placeholder="Nama lengkap pemilik" maxlength="100">
                <div class="invalid-feedback" id="editPotensiOwnerErr"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Kategori</label>
                <select class="form-control" id="editPotensiCategory">
                  <option value="">-- Pilih Kategori --</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Nomor WhatsApp <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="editPotensiWa" placeholder="08xxxxxxxxxx" maxlength="20">
                <div class="form-text text-muted" style="font-size: .8rem;">Nomor ini akan ditampilkan di halaman publik agar pembeli dapat menghubungi Anda.</div>
                <div class="invalid-feedback" id="editPotensiWaErr"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Email</label>
                <input type="text" class="form-control" id="editPotensiEmail" placeholder="opsional" maxlength="100">
                <div class="invalid-feedback" id="editPotensiEmailErr"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Status</label>
                <select class="form-control" id="editPotensiStatus">
                  <option value="">-- Pilih Status --</option>
                  <option value="approved">Aktif / Disetujui</option>
                  <option value="pending">Menunggu</option>
                  <option value="rejected">Ditolak</option>
                </select>
              </div>
              <div class="col-12 d-none" id="editPotensiRejectReasonWrap">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Alasan Penolakan <span class="text-danger">*</span></label>
                <textarea class="form-control" id="editPotensiRejectReason" rows="3" maxlength="1000" placeholder="Tuliskan alasan penolakan..."></textarea>
                <div class="invalid-feedback" id="editPotensiRejectReasonErr"></div>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Alamat <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="editPotensiAddress" placeholder="Alamat lengkap" maxlength="255">
                <div class="invalid-feedback" id="editPotensiAddressErr"></div>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Deskripsi <span class="text-danger">*</span></label>
                <textarea class="form-control" id="editPotensiDesc" rows="3" placeholder="Deskripsi potensi..." maxlength="1000"></textarea>
                <div class="invalid-feedback" id="editPotensiDescErr"></div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Lokasi</label>
                <input type="text" class="form-control" id="editPotensiLocation" placeholder="opsional" maxlength="255">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Jenis</label>
                <input type="text" class="form-control" id="editPotensiJenis" placeholder="opsional" maxlength="100">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Jam Operasional</label>
                <input type="text" class="form-control" id="editPotensiJam" placeholder="opsional" maxlength="100">
              </div>
            </div>
          </div>
          <div class="modal-footer" style="border-top:1px solid var(--border);">
            <button type="button" class="btn-outline-custom" data-bs-dismiss="modal">Batal</button>
            <button type="button" class="btn-primary-custom" id="btnSimpanPotensi">
              <i class="bi bi-save me-1"></i>Simpan
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- /modal edit potensi -->

    <!-- Modal Detail Potensi Admin -->
    <div class="modal fade" id="modalDetailPotensiAdmin" tabindex="-1" aria-labelledby="modalDetailPotensiAdminLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
              <div style="width:36px;height:36px;border-radius:10px;background:rgba(9,74,116,0.1);color:var(--clr-blue);display:flex;align-items:center;justify-content:center;font-size:1.1rem;">
                <i class="bi bi-eye-fill"></i>
              </div>
              <div>
                <h5 class="modal-title mb-0 fw-bold" id="modalDetailPotensiAdminLabel" style="font-size:1.05rem;">Detail Potensi Desa</h5>
                <small class="text-muted" style="font-size:.8rem;">Informasi lengkap potensi dan data pemilik</small>
              </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body p-4">
            <!-- Banner / Status Bar -->
            <div class="adm-detail-banner mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
              <div class="d-flex align-items-center gap-2">
                <span class="potensi-badge badge-usaha" id="admDetailCat">-</span>
                <span class="status-badge status-aktif" id="admDetailStatus">Aktif</span>
              </div>
              <small class="text-muted fw-semibold" id="admDetailDate"><i class="bi bi-calendar3 me-1"></i> -</small>
            </div>

            <!-- Foto Potensi Preview -->
            <div class="mb-4" id="admDetailPhotoWrap">
              <label class="adm-detail-label mb-2"><i class="bi bi-images me-1"></i> Foto Potensi</label>
              <div id="admDetailPhotoList" class="d-flex gap-2 flex-wrap align-items-center">
                <!-- dynamic photos -->
              </div>
            </div>

            <!-- Grid Info -->
            <div class="row g-3">
              <div class="col-md-6">
                <div class="adm-detail-box h-100">
                  <span class="adm-detail-label">Nama Potensi / Usaha</span>
                  <div class="adm-detail-value" id="admDetailName">-</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="adm-detail-box h-100">
                  <span class="adm-detail-label">Nama Pemilik / Warga</span>
                  <div class="adm-detail-value" id="admDetailOwner">-</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="adm-detail-box h-100">
                  <span class="adm-detail-label">Kontak WhatsApp</span>
                  <div class="adm-detail-value" id="admDetailWa">-</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="adm-detail-box h-100">
                  <span class="adm-detail-label">Email</span>
                  <div class="adm-detail-value text-break" id="admDetailEmail">-</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="adm-detail-box h-100">
                  <span class="adm-detail-label">Jenis Usaha</span>
                  <div class="adm-detail-value" id="admDetailJenis">-</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="adm-detail-box h-100">
                  <span class="adm-detail-label">Jam Operasional</span>
                  <div class="adm-detail-value" id="admDetailJam">-</div>
                </div>
              </div>
              <div class="col-12">
                <div class="adm-detail-box">
                  <span class="adm-detail-label">Alamat &amp; Lokasi</span>
                  <div class="adm-detail-value" id="admDetailAddress">-</div>
                  <div id="admDetailLocation" class="text-muted mt-1 small" style="display:none;"></div>
                </div>
              </div>
              <div class="col-12">
                <div class="adm-detail-box">
                  <span class="adm-detail-label">Deskripsi Potensi</span>
                  <p class="adm-detail-value fw-normal mb-0 text-break" style="white-space:pre-line;line-height:1.6;" id="admDetailDesc">-</p>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer d-flex justify-content-between align-items-center">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius:50px;padding:.45rem 1.25rem;">Tutup</button>
            <button type="button" class="btn btn-warning text-dark fw-bold" id="btnEditFromDetail" style="border-radius:50px;padding:.45rem 1.35rem;background:#FFC20B;border:none;">
              <i class="bi bi-pencil me-1"></i> Edit Potensi
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- /modal detail potensi admin -->

    <!-- â”€â”€â”€ PERANGKAT â”€â”€â”€ -->
    <div class="admin-section" id="section-perangkat">
      <div class="admin-page-header"><h2>Perangkat Desa</h2><p>Data perangkat Desa Pelemwatu.</p></div>
      <div class="admin-card">
        <div class="admin-card-header">
          <h5><i class="bi bi-person-badge me-2" style="color:var(--clr-orange);"></i>Daftar Perangkat Desa</h5>
          <button type="button" class="btn-tambah-potensi" id="btnTambahPerangkat">
            <i class="bi bi-plus-lg"></i> Tambah Perangkat
          </button>
        </div>
        <div class="table-responsive">
          <table class="table admin-table mb-0" id="tabelPerangkat">
            <thead>
              <tr><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Urutan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
              <tr class="empty-row text-center"><td colspan="5" class="py-4 text-muted">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal Perangkat Desa -->
      <div class="modal fade" id="modalPerangkat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
              <h5 class="modal-title" id="modalPerangkatTitle" style="color:var(--clr-blue);">
                <i class="bi bi-person-badge me-2" style="color:var(--clr-orange);"></i>Tambah Perangkat Desa
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="perangkatEditId">
              <div class="mb-3">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Nama <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="perangkatNama" placeholder="Nama perangkat desa" maxlength="100">
                <div class="invalid-feedback" id="perangkatNamaErr"></div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Jabatan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="perangkatJabatan" placeholder="Jabatan" maxlength="100">
                <div class="invalid-feedback" id="perangkatJabatanErr"></div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Urutan</label>
                <input type="number" class="form-control" id="perangkatUrutan" placeholder="Opsional" min="0" max="9999">
                <div class="form-text text-muted" style="font-size:.8rem;">Angka kecil tampil lebih dulu. Kosongkan untuk ditaruh paling akhir.</div>
                <div class="invalid-feedback" id="perangkatUrutanErr"></div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Foto</label>
                <input type="file" class="form-control" id="perangkatFoto" accept=".jpg,.jpeg,.png,.webp">
                <div class="form-text text-muted" style="font-size:.8rem;">Opsional. JPG/PNG/WebP, maks 2 MB.</div>
                <div class="invalid-feedback" id="perangkatFotoErr"></div>
              </div>
              <div class="mb-0" id="perangkatFotoPreviewWrap" style="display:none;">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Foto Saat Ini</label>
                <div class="mb-2"><img id="perangkatFotoPreview" class="perangkat-thumb-preview" alt="Foto perangkat"></div>
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" id="perangkatHapusFoto">
                  <label class="form-check-label" for="perangkatHapusFoto" style="font-size:.88rem;">Hapus foto</label>
                </div>
              </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
              <button type="button" class="btn-outline-custom" data-bs-dismiss="modal">Batal</button>
              <button type="button" class="btn-primary-custom" id="btnSimpanPerangkat">
                <i class="bi bi-save me-1"></i>Simpan
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="admin-section" id="section-warga">
      <div class="admin-page-header">
        <h2>Akun Warga</h2>
        <p>Kelola akun warga yang terdaftar, termasuk reset sandi bagi warga yang lupa.</p>
      </div>
      <div class="admin-card">
        <div class="admin-card-header">
          <h5><i class="bi bi-people me-2" style="color:var(--clr-orange);"></i>Daftar Akun Warga</h5>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="btn-group btn-group-sm" role="group" aria-label="Filter akun warga">
              <button type="button" class="btn btn-outline-primary active" id="filterWargaAll" aria-pressed="true">Semua</button>
              <button type="button" class="btn btn-outline-primary" id="filterWargaRequests" aria-pressed="false">Permintaan Reset (<span id="wargaResetCount">0</span>)</button>
            </div>
            <input type="search" class="form-control" id="searchWarga" placeholder="Cari nama atau nomor HP..." aria-label="Cari nama atau nomor HP" style="max-width:320px;">
          </div>
        </div>
        <div class="table-responsive">
          <table class="table admin-table mb-0" id="tabelWarga">
            <thead>
              <tr><th>No</th><th>Nama</th><th>Nomor HP</th><th>Email</th><th>Terdaftar</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              <tr class="text-center"><td colspan="6" class="py-4 text-muted" id="wargaStatus">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-between align-items-center gap-2 p-3">
          <span id="wargaPageInfo" class="text-muted small"></span>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="wargaPrev" disabled>Sebelumnya</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="wargaNext" disabled>Berikutnya</button>
          </div>
        </div>
      </div>
    </div>

    <!-- â”€â”€â”€ PROFIL DESA â”€â”€â”€ -->
    <div class="admin-section" id="section-profil-desa-admin">
      <div class="admin-page-header"><h2>Profil Desa</h2><p>Kelola informasi profil Desa Pelemwatu yang ditampilkan di website.</p></div>
      <div class="admin-card">
        <div class="admin-card-header d-flex justify-content-between align-items-center">
          <h5><i class="bi bi-building me-2" style="color:var(--clr-orange);"></i>Data Profil Desa</h5>
          <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/#kontak-section') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="font-size:.8rem;">
              <i class="bi bi-box-arrow-up-right"></i> Lihat di website
            </a>
            <span class="status-badge status-aktif" id="badgeStatusProfil">Data Tersimpan</span>
          </div>
        </div>
        <div class="admin-card-body">
          <form id="formProfilDesa" onsubmit="return false;">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Nama Desa</label>
                <input type="text" class="form-control" value="Pelemwatu" readonly style="background:var(--clr-bg);">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Kecamatan</label>
                <input type="text" class="form-control" value="Menganti" readonly style="background:var(--clr-bg);">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Kabupaten</label>
                <input type="text" class="form-control" value="Gresik" readonly style="background:var(--clr-bg);">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Provinsi</label>
                <input type="text" class="form-control" value="Jawa Timur" readonly style="background:var(--clr-bg);">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Alamat Lengkap</label>
                <input type="text" class="form-control" id="admDesaAlamat" name="desa_alamat"
                       placeholder="Jl. Raya Pelemwatu No. 128, Kecamatan Menganti, Kabupaten Gresik, Jawa Timur">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Kode Pos</label>
                <input type="text" class="form-control" id="admDesaKodePos" name="desa_kode_pos" placeholder="Contoh: 61174" maxlength="5">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Telepon Kantor</label>
                <input type="tel" class="form-control" id="admDesaTelepon" name="desa_telepon" placeholder="Nomor telepon kantor">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Email Resmi</label>
                <input type="email" class="form-control" id="admDesaEmail" name="desa_email" placeholder="info@etalasepelemwatu.id">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Jam Operasional</label>
                <input type="text" class="form-control" id="admDesaJam" name="desa_jam_operasional" placeholder="Contoh: Senin – Jumat, 08.00 – 16.00 WIB">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">WhatsApp Resmi</label>
                <input type="tel" class="form-control" id="admDesaWa" name="desa_whatsapp" placeholder="Contoh: 0822-4573-0256">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Instagram Resmi</label>
                <input type="text" class="form-control" id="admDesaIg" name="desa_instagram" placeholder="Contoh: official_pelemwatu atau @official_pelemwatu">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Nama Kepala Desa</label>
                <input type="text" class="form-control" id="admDesaKepala" name="desa_kepala" placeholder="Nama kepala desa">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Jumlah KK</label>
                <input type="number" class="form-control" id="admDesaJmlKK" name="desa_jumlah_kk" min="0" placeholder="Contoh: 850">
              </div>
              <div class="col-12 mt-4 pt-3 border-top">
                <h6 class="fw-bold" style="color:var(--clr-blue);"><i class="bi bi-layout-text-window-reverse me-2" style="color:var(--clr-orange);"></i>Teks Halaman Utama (Beranda)</h6>
                <p class="text-muted small mb-3">Sesuaikan teks judul, deskripsi, dan pengenalan yang tampil di halaman depan website.</p>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Judul Hero Beranda</label>
                <textarea class="form-control" id="admDesaHeroJudul" name="desa_hero_judul" rows="2" placeholder="Contoh: Selamat Datang di&#10;Desa Pelemwatu"></textarea>
                <div class="form-text small">Maksimal 150 karakter. Tekan Enter untuk membuat baris baru.</div>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Deskripsi Hero Beranda</label>
                <textarea class="form-control" id="admDesaHeroDeskripsi" name="desa_hero_deskripsi" rows="3" placeholder="Deskripsi singkat yang tampil di bawah judul hero"></textarea>
                <div class="form-text small">Maksimal 500 karakter.</div>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Tentang Etalase — Paragraf 1</label>
                <textarea class="form-control" id="admDesaTentangP1" name="desa_tentang_p1" rows="3" placeholder="Teks lanjutan setelah kata 'EtalasePelemwatu'"></textarea>
                <div class="form-text small">Maksimal 1000 karakter. Kata depan 'EtalasePelemwatu' tetap dicetak tebal secara otomatis.</div>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Tentang Etalase — Paragraf 2</label>
                <textarea class="form-control" id="admDesaTentangP2" name="desa_tentang_p2" rows="3" placeholder="Paragraf kedua penjelasan mengenai etalase"></textarea>
                <div class="form-text small">Maksimal 1000 karakter.</div>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold" style="color:var(--clr-blue);">Deskripsi Footer</label>
                <textarea class="form-control" id="admDesaFooterDeskripsi" name="desa_footer_deskripsi" rows="2" placeholder="Deskripsi ringkas pada footer website"></textarea>
                <div class="form-text small">Maksimal 500 karakter.</div>
              </div>
              <div class="col-12 mt-2">
                <button type="button" class="btn-primary-custom" id="saveProfileBtn">
                  <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
                <button type="button" class="btn-outline-custom ms-2" id="btnBatalProfil">Batal</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div><!-- /profil-desa-admin -->

    <!-- â”€â”€â”€ PENGATURAN â”€â”€â”€ -->
    <div class="admin-section" id="section-pengaturan">
      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           HALAMAN UTAMA PENGATURAN
           â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
      <div id="peng-home">
        <div class="admin-page-header"><h2>Pengaturan</h2><p>Konfigurasi platform EtalasePelemwatu.</p></div>

        <!-- Kelompok: Akun -->
        <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-light);padding:.5rem .25rem .4rem;">Akun</div>
        <div class="peng-menu-card">
          <button class="peng-menu-row" id="peng-open-profil">
            <span class="peng-menu-icon" style="background:rgba(242,99,15,.1);color:var(--clr-orange);"><i class="bi bi-person-fill"></i></span>
            <span class="peng-menu-label">Profil Admin</span>
            <i class="bi bi-chevron-right peng-menu-arrow"></i>
          </button>
          <div class="peng-menu-divider"></div>
          <button class="peng-menu-row" id="peng-open-keamanan">
            <span class="peng-menu-icon" style="background:rgba(9,74,116,.1);color:var(--clr-blue);"><i class="bi bi-shield-lock-fill"></i></span>
            <span class="peng-menu-label">Keamanan</span>
            <i class="bi bi-chevron-right peng-menu-arrow"></i>
          </button>
        </div>

        <!-- Kelompok: Tampilan Website -->
        <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-light);padding:.5rem .25rem .4rem;">Tampilan Website</div>
        <div class="peng-menu-card">
          <button class="peng-menu-row" id="peng-open-tampilan">
            <span class="peng-menu-icon" style="background:rgba(104,147,75,.1);color:var(--clr-green);"><i class="bi bi-display-fill"></i></span>
            <span class="peng-menu-label">Tampilan &amp; Maintenance</span>
            <i class="bi bi-chevron-right peng-menu-arrow"></i>
          </button>
          <div class="peng-menu-divider"></div>
          <button class="peng-menu-row" id="peng-open-logo">
            <span class="peng-menu-icon" style="background:rgba(242,99,15,.1);color:var(--clr-orange);"><i class="bi bi-image-fill"></i></span>
            <span class="peng-menu-label">Logo &amp; Identitas</span>
            <i class="bi bi-chevron-right peng-menu-arrow"></i>
          </button>
        </div>

        <!-- Kelompok: Notifikasi -->
        <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-light);padding:.5rem .25rem .4rem;">Notifikasi</div>
        <div class="peng-menu-card">
          <button class="peng-menu-row" id="peng-open-notif">
            <span class="peng-menu-icon" style="background:rgba(255,194,11,.18);color:#b8860b;"><i class="bi bi-bell-fill"></i></span>
            <span class="peng-menu-label">Notifikasi</span>
            <i class="bi bi-chevron-right peng-menu-arrow"></i>
          </button>
        </div>

        <!-- Kelompok: Lainnya -->
        <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-light);padding:.5rem .25rem .4rem;">Lainnya</div>
        <div class="peng-menu-card">
          <button class="peng-menu-row" id="peng-open-tentang">
            <span class="peng-menu-icon" style="background:rgba(9,74,116,.08);color:var(--clr-blue);"><i class="bi bi-info-circle-fill"></i></span>
            <span class="peng-menu-label">Tentang Aplikasi</span>
            <i class="bi bi-chevron-right peng-menu-arrow"></i>
          </button>

        </div>
      </div><!-- /peng-home -->

      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           PANEL KEDUA â€” template dibuat oleh JS
           â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
      <div id="peng-panel" style="display:none;">
        <!-- Header panel -->
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;">
          <button id="peng-back-btn" style="background:none;border:1px solid var(--border);border-radius:8px;padding:.35rem .6rem;color:var(--clr-blue);cursor:pointer;font-size:1rem;display:flex;align-items:center;">
            <i class="bi bi-arrow-left"></i>
          </button>
          <h4 id="peng-panel-title" style="margin:0;font-size:1.05rem;font-weight:700;color:var(--clr-blue);"></h4>
        </div>
        <!-- Konten panel diisi oleh JS -->
        <div id="peng-panel-body"></div>
      </div><!-- /peng-panel -->

      <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
           KONTEN TERSEMBUNYI UNTUK TIAP PANEL
           â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->

      <!-- TEMPLATE: Tampilan & Maintenance -->
      <div id="tmpl-tampilan" style="display:none;">
        <div class="admin-card" style="padding:1.25rem;">
          <div class="settings-row">
            <div class="settings-row-info"><h6>Mode Maintenance</h6><p>Tampilkan halaman maintenance saat website dalam pemeliharaan.</p></div>
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="toggleMaintenance"></div>
          </div>
          <div class="settings-row" style="border-bottom:none;">
            <div class="settings-row-info"><h6>Tampilkan Banner Statistik</h6><p>Tampilkan keterangan tambahan pada bagian ringkasan statistik platform.</p></div>
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="toggleDemo" checked></div>
          </div>
        </div>
      </div>

      <!-- TEMPLATE: Notifikasi -->
      <div id="tmpl-notif" style="display:none;">
        <div class="admin-card" style="padding:1.25rem;">
          <div class="settings-row">
            <div class="settings-row-info"><h6>Notifikasi Pendaftaran Baru</h6><p>Terima notifikasi saat ada pendaftaran potensi baru masuk.</p></div>
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="toggleNotifDaftar" checked></div>
          </div>
          <div class="settings-row" style="border-bottom:none;">
            <div class="settings-row-info"><h6>Notifikasi Email</h6><p>Kirim notifikasi melalui email saat ada pendaftaran atau perubahan data.</p></div>
            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="toggleNotifEmail"></div>
          </div>
        </div>
      </div>

      <!-- TEMPLATE: Logo & Identitas -->
      <div id="tmpl-logo" style="display:none;">
        <div class="admin-card" style="padding:1.4rem;">

          <!-- Label + keterangan -->
          <div style="margin-bottom:1.1rem;">
            <div style="font-size:.95rem;font-weight:700;color:var(--clr-blue);margin-bottom:.2rem;">Logo Beranda</div>
            <div style="font-size:.8rem;color:var(--text-mid);">Logo ini tampil di navbar dan footer beranda.</div>
          </div>

          <!-- Preview logo saat ini -->
          <div style="margin-bottom:1.25rem;">
            <div style="font-size:.8rem;font-weight:600;color:var(--text-mid);margin-bottom:.5rem;text-transform:uppercase;letter-spacing:.04em;">Logo Saat Ini</div>
            <div style="display:inline-block;padding:8px 14px;border-radius:10px;border:1px solid var(--border,#e5e7ef);background:#f8fafc;">
              <img id="logoCurrentPreview" src="/assets/img/logo-desa.png" alt="Logo saat ini"
                   style="height:56px;object-fit:contain;display:block;">
            </div>
          </div>

          <!-- Dropzone -->
          <div id="logoDropzone"
               style="border:2px dashed var(--border,#c9d6e3);border-radius:12px;padding:2.2rem 1.5rem;text-align:center;cursor:pointer;transition:border-color .2s,background .2s;background:#fafcff;margin-bottom:1rem;">
            <input type="file" id="logoFileInput" accept="image/jpeg,image/jpg,image/png,image/webp" style="display:none;">
            <div id="logoDropContent">
              <i class="bi bi-image" style="font-size:2rem;color:var(--clr-blue);opacity:.5;display:block;margin-bottom:.6rem;"></i>
              <div style="font-size:.95rem;font-weight:700;color:var(--clr-blue);margin-bottom:.35rem;">Pilih file atau seret ke sini</div>
              <div style="font-size:.8rem;color:var(--text-mid);margin-bottom:1rem;">JPG, PNG, WebP, hingga 10 MB</div>
              <button type="button" id="logoBtnTelusuri"
                      style="display:inline-block;padding:.42rem 1.3rem;border-radius:999px;border:1.5px solid var(--clr-blue,#094a74);background:#fff;color:var(--clr-blue,#094a74);font-size:.85rem;font-weight:600;cursor:pointer;transition:background .15s,color .15s;">
                Telusuri file
              </button>
            </div>
            <!-- Preview setelah file dipilih -->
            <div id="logoPickedWrap" style="display:none;">
              <img id="logoPickedPreview" src="" alt="Preview"
                   style="max-height:120px;border-radius:8px;border:2px solid var(--clr-orange,#f2630f);object-fit:contain;margin-bottom:.75rem;">
              <div style="font-size:.82rem;color:var(--clr-blue);font-weight:600;" id="logoPickedName"></div>
              <div style="font-size:.78rem;color:var(--text-mid);margin-bottom:.6rem;" id="logoPickedSize"></div>
              <button type="button" id="logoBtnHapusPilihan"
                      style="font-size:.8rem;padding:.28rem .9rem;border-radius:999px;border:1.5px solid #ccc;background:#fff;color:#666;cursor:pointer;">
                <i class="bi bi-x-circle me-1"></i>Hapus pilihan
              </button>
            </div>
          </div>

          <!-- Tombol aksi -->
          <div style="display:flex;gap:.7rem;flex-wrap:wrap;">
            <button type="button" id="logoBtnBatalkan" class="btn btn-outline-secondary" style="font-size:.88rem;">
              Batalkan
            </button>
            <button type="button" id="btnSimpanLogo" class="btn-primary-custom" style="font-size:.88rem;" disabled>
              <i class="bi bi-cloud-upload me-1"></i> Simpan Logo
            </button>
          </div>

        </div>
      </div>

      <!-- TEMPLATE: Tentang Aplikasi -->
      <div id="tmpl-tentang" style="display:none;">
        <div class="admin-card" style="padding:1.5rem;text-align:center;">
          <div style="width:72px;height:72px;border-radius:18px;background:linear-gradient(135deg,var(--clr-orange),#ff7b2b);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;box-shadow:0 6px 18px rgba(242,99,15,.3);">
            <i class="bi bi-shop-window" style="font-size:2rem;color:#fff;"></i>
          </div>
          <div style="font-size:1.2rem;font-weight:800;color:var(--clr-blue);margin-bottom:.35rem;">Etalase Pelemwatu</div>
          <div style="font-size:.85rem;color:var(--text-mid);max-width:380px;margin:0 auto 1.25rem;line-height:1.6;">
            Platform digital potensi lokal Desa Pelemwatu, Kecamatan Menganti, Kabupaten Gresik, Jawa Timur. Memperkenalkan dan memasarkan produk, jasa, serta potensi warga desa secara digital.
          </div>
          <div style="display:inline-flex;align-items:center;gap:.5rem;background:var(--clr-bg);border-radius:8px;padding:.5rem 1rem;font-size:.82rem;color:var(--text-mid);">
            <i class="bi bi-patch-check-fill" style="color:var(--clr-green);"></i> Versi 1.0.0 &nbsp;·&nbsp; <i class="bi bi-circle-fill" style="color:var(--clr-green);font-size:.5rem;"></i>&nbsp; Aktif &amp; Online
          </div>
        </div>
      </div>

      <!-- TEMPLATE: Keamanan (Ganti Password) -->
      <div id="tmpl-keamanan" style="display:none;">
        <div class="admin-card" style="padding:1.5rem;">
          <!-- Header kartu -->
          <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;padding-bottom:1.1rem;border-bottom:1px solid var(--border);">
            <div style="width:48px;height:48px;border-radius:12px;background:var(--clr-bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="bi bi-shield-lock-fill" style="font-size:1.4rem;color:var(--clr-blue);"></i>
            </div>
            <div>
              <div style="font-weight:700;font-size:.98rem;color:var(--clr-blue);">Ganti Password</div>
              <div style="font-size:.82rem;color:var(--text-mid);">Perbarui kata sandi untuk keamanan akun yang lebih baik.</div>
            </div>
          </div>

          <!-- Field: Password Lama -->
          <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.87rem;color:var(--clr-blue);">Password Lama <span style="color:#b02a37;">*</span></label>
            <div style="position:relative;">
              <input type="password" id="secCurrentPass" class="form-control" placeholder="Masukkan password saat ini" style="padding-right:2.75rem;">
              <button type="button" class="peng-eye-btn" data-target="secCurrentPass"><i class="bi bi-eye" id="eyeSecCurrent"></i></button>
            </div>
          </div>

          <!-- Field: Password Baru -->
          <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.87rem;color:var(--clr-blue);">Password Baru <span style="color:#b02a37;">*</span></label>
            <div style="position:relative;">
              <input type="password" id="secNewPass" class="form-control" placeholder="Minimal 8 karakter" style="padding-right:2.75rem;">
              <button type="button" class="peng-eye-btn" data-target="secNewPass"><i class="bi bi-eye" id="eyeSecNew"></i></button>
            </div>
          </div>

          <!-- Field: Konfirmasi + tombol Bersihkan -->
          <div class="mb-2">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.35rem;">
              <label class="form-label fw-semibold mb-0" style="font-size:.87rem;color:var(--clr-blue);">Konfirmasi Password Baru <span style="color:#b02a37;">*</span></label>
              <button type="button" id="secBtnBersihkan" style="background:none;border:none;font-size:.8rem;color:var(--clr-orange);cursor:pointer;font-weight:600;padding:0;">Bersihkan</button>
            </div>
            <div style="position:relative;">
              <input type="password" id="secConfirmPass" class="form-control" placeholder="Ulangi password baru" style="padding-right:2.75rem;">
              <button type="button" class="peng-eye-btn" data-target="secConfirmPass"><i class="bi bi-eye" id="eyeSecConfirm"></i></button>
            </div>
          </div>

          <!-- Bar kekuatan password -->
          <div style="display:flex;gap:5px;margin:1rem 0 .5rem;">
            <div class="pass-strength-bar" id="strengthBar1" style="flex:1;height:4px;border-radius:2px;background:#e0e7ef;transition:background .3s;"></div>
            <div class="pass-strength-bar" id="strengthBar2" style="flex:1;height:4px;border-radius:2px;background:#e0e7ef;transition:background .3s;"></div>
            <div class="pass-strength-bar" id="strengthBar3" style="flex:1;height:4px;border-radius:2px;background:#e0e7ef;transition:background .3s;"></div>
          </div>
          <div id="strengthLabel" style="font-size:.78rem;color:var(--text-light);margin-bottom:.85rem;"></div>

          <!-- Checklist syarat -->
          <div style="display:flex;flex-direction:column;gap:.35rem;margin-bottom:1.25rem;font-size:.83rem;">
            <div class="pass-req" id="req-len"><i class="bi bi-x-circle-fill" style="color:#aaa;margin-right:.4rem;"></i>Minimal 8 karakter</div>
            <div class="pass-req" id="req-upper"><i class="bi bi-x-circle-fill" style="color:#aaa;margin-right:.4rem;"></i>Minimal 1 huruf besar</div>
            <div class="pass-req" id="req-num"><i class="bi bi-x-circle-fill" style="color:#aaa;margin-right:.4rem;"></i>Minimal 1 angka</div>
          </div>

          <!-- Tombol aksi -->
          <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <button type="button" id="secBtnBatal" class="btn-outline-custom" style="flex:1;min-width:120px;justify-content:center;">
              Batalkan
            </button>
            <button type="button" id="secBtnTerapkan" class="btn-primary-custom" style="flex:2;min-width:160px;justify-content:center;" disabled>
              Terapkan Perubahan
            </button>
          </div>
        </div>
      </div><!-- /tmpl-keamanan -->

      <!-- HIDDEN: id yg dibutuhkan JS lama (agar tidak error) -->
      <div style="display:none;">
        <button id="btnSavePengaturan"></button>
        <button id="btnSimpanProfil"></button>
        <button id="btnGantiPassword"></button>
        <input id="profileName"><input id="profileEmail">
        <input id="profileCurrentPass"><input id="profileNewPass"><input id="profileConfirmPass">
        <div id="logoBerandaCard"></div>
        <div id="profileAdminCard"></div>
      </div>

    </div><!-- /pengaturan -->

  </div><!-- /admin-content -->
</div><!-- /admin-main -->

<!-- â”€â”€ Modal Profil Admin â”€â”€ -->
<div class="modal fade" id="modalProfilAdmin" tabindex="-1" aria-labelledby="modalProfilAdminLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:520px;">
    <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 50px rgba(0,0,0,.18);">
      <div class="modal-header" style="border-bottom:1px solid var(--border,#e5e7eb);padding:1.1rem 1.4rem;">
        <h5 class="modal-title fw-bold" id="modalProfilAdminLabel" style="color:var(--clr-blue,#094a74);font-size:1.05rem;">Profil Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" style="padding:1.5rem;">
        <div style="display:flex;gap:1.5rem;align-items:flex-start;flex-wrap:wrap;">
          <!-- Kiri: avatar -->
          <div class="mp-left">
            <div class="mp-avatar-wrap">
              <div class="mp-avatar-circle">
                <i class="bi bi-person-fill" id="mpAvatarIcon" style="font-size:2.8rem;color:#aaa;"></i>
                <img id="mpAvatarImg" src="" alt="Avatar" style="display:none;width:100%;height:100%;object-fit:cover;">
              </div>
              <button type="button" class="mp-avatar-plus" id="mpBtnPilihFotoPlus" title="Pilih foto">
                <i class="bi bi-plus"></i>
              </button>
            </div>
            <div style="font-size:.82rem;font-weight:600;color:var(--clr-blue,#094a74);">Unggah Foto</div>
            <div style="font-size:.75rem;color:#aaa;">Ukuran maks. 10 MB</div>
            <button type="button" class="btn btn-sm btn-outline-secondary mt-1" id="mpBtnPilihFoto" style="font-size:.8rem;padding:.3rem .9rem;">Pilih Foto</button>
            <input type="file" id="mpAvatarInput" accept="image/jpeg,image/jpg,image/png,image/webp" style="display:none;">
          </div>
          <!-- Pemisah vertikal -->
          <div class="mp-divider"></div>
          <!-- Kanan: form -->
          <div style="flex:1;min-width:200px;">
            <div class="mb-3">
              <label class="form-label fw-semibold" style="font-size:.87rem;color:var(--clr-blue,#094a74);">
                Nama <span style="color:#b02a37;">*</span>
              </label>
              <input type="text" id="mpName" class="form-control" placeholder="Nama admin">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold" style="font-size:.87rem;color:var(--clr-blue,#094a74);">
                Email <span style="color:#b02a37;">*</span>
              </label>
              <input type="email" id="mpEmail" class="form-control" placeholder="Email admin">
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid var(--border,#e5e7eb);padding:.9rem 1.4rem;gap:.6rem;">
        <button type="button" class="btn btn-outline-secondary" id="mpBtnBatal" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="mpBtnSimpan" style="background:var(--clr-blue,#094a74);border-color:var(--clr-blue,#094a74);">Simpan Perubahan</button>
      </div>
    </div>
  </div>
</div>

<div id="toastContainer"></div>

<script>
'use strict';

/* â”€â”€ Toast â”€â”€ */
function showAdminToast(msg, type) {
  type = type || 'info';
  var c = document.getElementById('toastContainer');
  var colors = {success:'#537839',error:'#B02A37',info:'var(--clr-blue)',warning:'#E0AA08'};
  var icons  = {success:'bi-check-circle-fill',error:'bi-x-circle-fill',info:'bi-info-circle-fill',warning:'bi-exclamation-triangle-fill'};
  var t = document.createElement('div');
  t.className = 'custom-toast ' + type;
  var icon = document.createElement('i');
  icon.className = 'bi ' + (icons[type] || icons.info);
  icon.style.color = colors[type] || colors.info;
  icon.style.fontSize = '1.2rem';
  icon.style.flexShrink = '0';
  var message = document.createElement('span');
  message.textContent = msg == null ? '' : String(msg);
  t.appendChild(icon);
  t.appendChild(message);
  c.appendChild(t);
  setTimeout(function(){t.style.opacity='0';t.style.transform='translateX(40px)';t.style.transition='all .35s ease';setTimeout(function(){t.remove();},380);},3500);
}

/* ── Section Switch ── */
function switchSection(name) {
  document.querySelectorAll('.sidebar-nav-item[data-section]').forEach(function(i){i.classList.remove('active');});
  document.querySelectorAll('.admin-tab-pill[data-tab-section]').forEach(function(t){t.classList.remove('active');});
  document.querySelectorAll('.admin-section').forEach(function(s){s.classList.remove('active');});
  var item = document.querySelector('.sidebar-nav-item[data-section="'+name+'"]');
  if (item) item.classList.add('active');
  var tab = document.querySelector('.admin-tab-pill[data-tab-section="'+name+'"]');
  if (tab) tab.classList.add('active');
  var sec = document.getElementById('section-'+name);
  if (sec) sec.classList.add('active');
  var lbl = item && item.querySelector('span') ? item.querySelector('span').textContent : name;
  var titleEl = document.getElementById('adminPageTitle');
  if (titleEl) titleEl.textContent = lbl;
  if (window.innerWidth < 992) {
    document.getElementById('adminSidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('show');
  }
  var contentEl = document.querySelector('.admin-content');
  if (contentEl) {
    contentEl.scrollTop = 0;
  }
  window.scrollTo({top:0,behavior:'smooth'});
  try {
    if (history.replaceState) {
      history.replaceState(null, '', '#' + name);
    }
  } catch (e) {}
}

/* ── Nav items ── */
document.querySelectorAll('.sidebar-nav-item[data-section]').forEach(function(item){
  item.addEventListener('click', function(){switchSection(this.dataset.section);});
});

/* ── Sub-navigation quick tab items ── */
document.querySelectorAll('.admin-tab-pill[data-tab-section]').forEach(function(tab){
  tab.addEventListener('click', function(){switchSection(this.dataset.tabSection);});
});

/* ── Dark / Light Mode Toggle ── */
(function initAdminTheme() {
  var saved = localStorage.getItem('ep_admin_theme') || 'light';
  function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('ep_admin_theme', theme);
    var icon = document.getElementById('themeToggleIcon');
    if (icon) {
      if (theme === 'dark') {
        icon.className = 'bi bi-sun-fill text-warning';
      } else {
        icon.className = 'bi bi-moon-stars';
      }
    }
  }
  applyTheme(saved);
  var btn = document.getElementById('themeToggleBtn');
  if (btn) {
    btn.addEventListener('click', function() {
      var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
      var next = current === 'dark' ? 'light' : 'dark';
      applyTheme(next);
      if (typeof showAdminToast === 'function') {
        showAdminToast('Mode ' + (next === 'dark' ? 'Gelap (Dark)' : 'Terang (Light)') + ' diaktifkan.', 'info');
      }
    });
  }
})();

/* ── Topbar Date Pill ── */
(function initTopbarDate() {
  var el = document.getElementById('topbarDate');
  if (!el) return;
  var now = new Date();
  var str = now.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
  var sp = el.querySelector('span');
  if (sp) sp.textContent = str;
})();

/* ── Admin User Info Sync ── */
(function syncAdminUserInfo() {
  try {
    var raw = localStorage.getItem('adminUser');
    if (raw) {
      var u = JSON.parse(raw);
      if (u.name) {
        var g = document.getElementById('adminGreetingName');
        if (g) g.textContent = u.name;
        var topName = document.getElementById('adminTopName');
        if (topName) topName.textContent = u.name;
        var initial = document.getElementById('adminAvatarInitial');
        if (initial) initial.textContent = u.name.charAt(0).toUpperCase();
        var sidebarUname = document.querySelector('.sidebar-user-info .uname');
        if (sidebarUname) sidebarUname.textContent = u.name;
        var sidebarAvatar = document.querySelector('.sidebar-user-avatar');
        if (sidebarAvatar) sidebarAvatar.textContent = u.name.charAt(0).toUpperCase();
      }
    }
  } catch (e) {}
})();

/* â”€â”€ Mobile toggle â”€â”€ */
document.getElementById('sidebarToggle').addEventListener('click', function(){
  document.getElementById('adminSidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('show');
});
document.getElementById('sidebarOverlay').addEventListener('click', function(){
  document.getElementById('adminSidebar').classList.remove('open');
  this.classList.remove('show');
});


/* ── Hash-based section routing ── */
(function () {
  var VALID_SECTIONS = ['dashboard','kelola-potensi','verifikasi','permintaan-hapus','galeri','perangkat','warga','profil-desa-admin','pengaturan'];
  function routeFromHash() {
    var hash = window.location.hash.replace('#', '');
    if (hash && VALID_SECTIONS.indexOf(hash) !== -1) {
      switchSection(hash);
    }
  }
  routeFromHash();
  window.addEventListener('hashchange', routeFromHash);
})();

/* ── Dashboard shortcuts ── */
document.getElementById('btnLihatSemua').addEventListener('click',function(){switchSection('verifikasi');});
document.getElementById('btnGoSettings').addEventListener('click',function(){switchSection('pengaturan');});
document.getElementById('btnExport').addEventListener('click', async function () {
  var btn = this;
  var span = btn.querySelector('span');
  var origText = span ? span.textContent : 'Export Data';
  btn.disabled = true;
  if (span) span.textContent = 'Mengunduh...';

  var apiBase = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  var tok = null;
  try {
    var sess = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
    if (sess) tok = JSON.parse(sess).token || null;
  } catch (e) {}

  try {
    var res = await fetch(apiBase + '/admin/export/potensi', {
      method: 'GET',
      headers: { 'Accept': 'text/csv', 'Authorization': tok ? 'Bearer ' + tok : '' }
    });

    if (res.status === 401) { showAdminToast('Sesi habis, silakan login ulang.', 'error'); return; }
    if (res.status === 403) { showAdminToast('Anda tidak punya akses untuk mengekspor data.', 'error'); return; }
    if (res.status === 429) { showAdminToast('Terlalu sering mengekspor, coba lagi sebentar.', 'error'); return; }
    if (!res.ok) { showAdminToast('Gagal mengekspor data. Coba lagi.', 'error'); return; }

    var disposition = res.headers.get('Content-Disposition') || '';
    var match = disposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
    var fname = match ? match[1].replace(/['"]/g, '') : 'potensi.csv';

    var blob = await res.blob();
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url; a.download = fname; a.style.display = 'none';
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
    URL.revokeObjectURL(url);
    showAdminToast('Data berhasil diekspor.', 'success');
  } catch (err) {
    showAdminToast('Gagal mengekspor data. Coba lagi.', 'error');
  } finally {
    btn.disabled = false;
    if (span) span.textContent = origText;
  }
});
var btnHubungiPengelola = document.getElementById('btnHubungiPengelola');
if (btnHubungiPengelola) {
  btnHubungiPengelola.addEventListener('click', function () {
    switchSection('profil-desa-admin');
  });
}

/* \u2500\u2500 Notifikasi Bell \u2500\u2500 */
(function () {
  'use strict';

  var API_BASE = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  var bell      = document.getElementById('btnNotifBell');
  var panel     = document.getElementById('notifPanel');
  var badge     = document.getElementById('notifBadge');
  var btnAll    = document.getElementById('btnNotifTandaiSemua');
  var btnVerif  = document.getElementById('btnNotifLihatSemua');
  var list      = document.getElementById('notifList');

  var STORAGE_KEY = 'ep_notif_read';
  var MAX_IDS     = 200;
  var _items      = [];           // cache data terakhir
  var _loadTimer  = null;
  var _autoTimer  = null;

  /* ── localStorage helpers ── */
  function getReadIds() {
    try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); } catch (e) { return []; }
  }
  function saveReadIds(ids) {
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(ids.slice(-MAX_IDS))); } catch (e) {}
  }
  function markRead(id) {
    var ids = getReadIds();
    if (ids.indexOf(id) === -1) { ids.push(id); saveReadIds(ids); }
  }
  function isRead(id) { return getReadIds().indexOf(id) !== -1; }

  /* ── Waktu relatif ── */
  var MONTHS = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
  function relTime(str) {
    if (!str) return '';
    try {
      var d   = new Date(str);
      if (isNaN(d.getTime())) return '';
      var now = new Date();
      var diff = Math.floor((now - d) / 1000);
      if (diff < 0)   diff = 0;
      if (diff < 60)  return 'baru saja';
      if (diff < 3600) return Math.floor(diff / 60) + ' menit lalu';
      if (diff < 86400) return Math.floor(diff / 3600) + ' jam lalu';
      var days = Math.floor(diff / 86400);
      if (days < 30)  return days + ' hari lalu';
      return d.getDate() + ' ' + MONTHS[d.getMonth()] + ' ' + d.getFullYear();
    } catch (e) { return ''; }
  }

  /* ── Badge ── */
  function updateBadge() {
    var ids = getReadIds();
    var unread = _items.filter(function (p) { return ids.indexOf(p.id) === -1; }).length;
    if (!badge) return;
    if (unread === 0) {
      badge.style.display = 'none';
      badge.textContent   = '';
    } else {
      badge.textContent   = unread > 9 ? '9+' : String(unread);
      badge.style.display = '';
    }
  }

  /* ── Render list ── */
  function render() {
    // Hapus semua kecuali <li> tombol (last child)
    var btnLi = list.lastElementChild;
    while (list.firstElementChild !== btnLi) {
      list.removeChild(list.firstElementChild);
    }

    var ids = getReadIds();

    if (_items.length === 0) {
      var emptyLi = document.createElement('li');
      emptyLi.style.cssText = 'padding:.85rem 1rem;text-align:center;font-size:.82rem;color:#6b7a8d;';
      emptyLi.textContent = 'Tidak ada notifikasi baru';
      list.insertBefore(emptyLi, btnLi);
      updateBadge();
      return;
    }

    _items.forEach(function (p) {
      var read     = ids.indexOf(p.id) !== -1;
      var timeStr  = relTime(p.created_at);
      var subLabel = p.status === 'pending'
        ? 'Menunggu verifikasi' + (timeStr ? ' \u00b7 ' + timeStr : '')
        : 'Baru terdaftar'     + (timeStr ? ' \u00b7 ' + timeStr : '');

      var li = document.createElement('li');
      li.className = read ? 'notif-item' : 'notif-item notif-unread';
      li.style.cssText = 'display:flex;gap:.75rem;padding:.7rem 1rem;cursor:pointer;border-bottom:1px solid #f5f7fa;'
                       + (read ? '' : 'background:rgba(242,99,15,.04);');
      li.dataset.notifId     = p.id;
      li.dataset.notifStatus = p.status || '';

      // Ikon
      var iconWrap = document.createElement('div');
      iconWrap.style.cssText = 'flex-shrink:0;width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1rem;'
                             + (read
                               ? 'background:rgba(9,74,116,.10);color:#6b7a8d;'
                               : 'background:rgba(242,99,15,.12);color:var(--clr-orange);');
      var icon = document.createElement('i');
      icon.className = 'bi bi-person-plus-fill';
      iconWrap.appendChild(icon);
      li.appendChild(iconWrap);

      // Teks
      var textWrap = document.createElement('div');
      textWrap.style.cssText = 'flex:1;min-width:0;';

      var title = document.createElement('div');
      title.style.cssText = 'font-size:.82rem;font-weight:600;color:var(--clr-blue);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;';
      title.textContent = 'Pendaftaran baru: ' + (p.name || '');
      textWrap.appendChild(title);

      var sub = document.createElement('div');
      sub.style.cssText = 'font-size:.77rem;color:#6b7a8d;margin-top:.15rem;';
      sub.textContent = subLabel;
      textWrap.appendChild(sub);
      li.appendChild(textWrap);

      // Titik oranye (hanya jika belum dibaca)
      if (!read) {
        var dot = document.createElement('span');
        dot.style.cssText = 'width:8px;height:8px;border-radius:50%;background:var(--clr-orange);flex-shrink:0;margin-top:5px;';
        li.appendChild(dot);
      }

      list.insertBefore(li, btnLi);
    });

    updateBadge();
  }

  /* ── Load dari API ── */
  function load(showLoading) {
    if (document.hidden) return;
    if (showLoading && _items.length === 0) {
      // Tampilkan loading row
      var btnLi = list.lastElementChild;
      while (list.firstElementChild !== btnLi) list.removeChild(list.firstElementChild);
      var loadLi = document.createElement('li');
      loadLi.id = 'notifLoadingRow';
      loadLi.style.cssText = 'padding:.85rem 1rem;text-align:center;font-size:.82rem;color:#6b7a8d;';
      loadLi.textContent = 'Memuat notifikasi\u2026';
      list.insertBefore(loadLi, btnLi);
    }

    clearTimeout(_loadTimer);
    _loadTimer = setTimeout(function () {
      var _tok = null;
      try {
        var _s = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
        if (_s) _tok = JSON.parse(_s).token || null;
      } catch (e) {}
      fetch(API_BASE + '/potensi?per_page=50', { headers: _tok ? { 'Accept': 'application/json', 'Authorization': 'Bearer ' + _tok } : { 'Accept': 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res && Array.isArray(res.data)) {
            var all = res.data;
            // Hitung pending untuk verifikasiBadge
            var pendingTotal = all.filter(function (p) { return p.status === 'pending'; }).length;
            var vb = document.getElementById('verifikasiBadge');
            if (vb) vb.textContent = pendingTotal > 0 ? pendingTotal : '';
            var pb = document.getElementById('potensiBadge');
            if (pb) pb.textContent = all.length > 0 ? all.length : '';

            // Ambil 5 teratas bukan rejected
            _items = all.filter(function (p) { return p.status !== 'rejected'; }).slice(0, 5);
          }
          render();
        })
        .catch(function () {
          // Gagal: jika belum ada data, tampilkan pesan error
          if (_items.length === 0) {
            var btnLi = list.lastElementChild;
            while (list.firstElementChild !== btnLi) list.removeChild(list.firstElementChild);
            var errLi = document.createElement('li');
            errLi.style.cssText = 'padding:.85rem 1rem;text-align:center;font-size:.82rem;color:#6b7a8d;';
            errLi.textContent = 'Gagal memuat notifikasi.';
            list.insertBefore(errLi, btnLi);
          }
          // Jika sudah ada data, pertahankan render lama
        });
    }, 120);
  }

  /* ── Buka / tutup panel ── */
  function openPanel() {
    panel.style.display = 'block';
    bell.setAttribute('aria-expanded', 'true');
    load(true);   // muat ulang setiap kali panel dibuka
  }
  function closePanel() {
    panel.style.display = 'none';
    bell.setAttribute('aria-expanded', 'false');
  }

  bell.addEventListener('click', function (e) {
    e.stopPropagation();
    if (panel.style.display === 'block') { closePanel(); } else { openPanel(); }
  });

  // Klik di luar panel \u2192 tutup
  document.addEventListener('click', function (e) {
    if (!document.getElementById('notifBellWrap').contains(e.target)) closePanel();
  });

  /* ── Tandai semua dibaca ── */
  btnAll.addEventListener('click', function () {
    var ids = getReadIds();
    _items.forEach(function (p) { if (ids.indexOf(p.id) === -1) ids.push(p.id); });
    saveReadIds(ids);
    render();
    showAdminToast('Semua notifikasi telah ditandai dibaca.', 'success');
  });

  /* ── Event delegation: klik item ── */
  list.addEventListener('click', function (e) {
    var li = e.target.closest('.notif-item');
    if (!li) return;
    var id     = Number(li.dataset.notifId);
    var status = li.dataset.notifStatus || '';
    if (id) markRead(id);
    render();
    closePanel();
    if (status === 'pending') { switchSection('verifikasi'); }
    else                      { switchSection('kelola-potensi'); }
  });

  /* ── Lihat semua di Verifikasi ── */
  btnVerif.addEventListener('click', function () {
    closePanel();
    switchSection('verifikasi');
  });

  /* ── Muat saat halaman dibuka ── */
  load(true);

  /* ── Auto-refresh 60 detik ── */
  _autoTimer = setInterval(function () {
    if (!document.hidden) load(false);
  }, 60000);

  document.addEventListener('visibilitychange', function () {
    if (!document.hidden && panel.style.display === 'block') load(false);
  });

})();


document.querySelectorAll('.btn-go-verifikasi').forEach(function(b){
  b.addEventListener('click',function(){switchSection('verifikasi');});
});

/* Detail Potensi Admin Handler */
(function () {
  function esc(s) {
    if (s == null) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
  }

  window.openDetailPotensiAdmin = function (item) {
    if (!item) return;
    var modalEl = document.getElementById('modalDetailPotensiAdmin');
    if (!modalEl) return;

    var nameEl = document.getElementById('admDetailName');
    if (nameEl) nameEl.textContent = item.name || '-';

    var ownerEl = document.getElementById('admDetailOwner');
    if (ownerEl) ownerEl.textContent = item.owner_name || '-';

    var catName = (item.category && item.category.name) ? item.category.name : (item.category || '-');
    var catEl = document.getElementById('admDetailCat');
    if (catEl) {
      catEl.textContent = catName;
      catEl.className = 'potensi-badge badge-usaha';
      var lowerCat = String(catName).toLowerCase();
      if (lowerCat.indexOf('jasa') !== -1) catEl.className = 'potensi-badge badge-jasa';
      else if (lowerCat.indexOf('hunian') !== -1) catEl.className = 'potensi-badge badge-hunian';
      else if (lowerCat.indexOf('barang') !== -1) catEl.className = 'potensi-badge badge-barang';
    }

    var st = (item.status || 'pending').toLowerCase();
    var stEl = document.getElementById('admDetailStatus');
    if (stEl) {
      if (st === 'approved' || st === 'aktif') {
        stEl.className = 'status-badge status-aktif';
        stEl.textContent = 'Aktif';
      } else if (st === 'rejected' || st === 'ditolak') {
        stEl.className = 'status-badge status-rejected';
        stEl.textContent = 'Ditolak';
      } else {
        stEl.className = 'status-badge status-pending';
        stEl.textContent = 'Menunggu';
      }
    }

    var dateEl = document.getElementById('admDetailDate');
    if (dateEl) {
      var dStr = item.created_at || '';
      var d = new Date(dStr);
      var BULAN = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
      var formatted = !isNaN(d.getTime()) ? (d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear()) : (dStr || '-');
      dateEl.innerHTML = '<i class="bi bi-calendar3 me-1"></i> Terdaftar: ' + esc(formatted);
    }

    var waEl = document.getElementById('admDetailWa');
    if (waEl) {
      if (item.whatsapp) {
        var num = String(item.whatsapp).replace(/\D/g, '');
        if (num.startsWith('0')) num = '62' + num.substring(1);
        waEl.innerHTML = '<a href="https://wa.me/' + num + '" target="_blank" rel="noopener" class="d-inline-flex align-items-center gap-1 text-decoration-none" style="color:var(--clr-orange);font-weight:600;"><i class="bi bi-whatsapp"></i> ' + esc(item.whatsapp) + '</a>';
      } else {
        waEl.textContent = '-';
      }
    }

    var emailEl = document.getElementById('admDetailEmail');
    if (emailEl) {
      if (item.email) {
        emailEl.innerHTML = '<a href="mailto:' + esc(item.email) + '" class="text-decoration-none" style="color:var(--clr-orange);"><i class="bi bi-envelope me-1"></i>' + esc(item.email) + '</a>';
      } else {
        emailEl.textContent = '-';
      }
    }

    var jenisEl = document.getElementById('admDetailJenis');
    if (jenisEl) jenisEl.textContent = item.jenis || catName || '-';

    var jamEl = document.getElementById('admDetailJam');
    if (jamEl) jamEl.textContent = (item.jam_operasional && item.jam_operasional !== '-') ? item.jam_operasional : '—';

    var addrEl = document.getElementById('admDetailAddress');
    if (addrEl) addrEl.textContent = item.address || '-';

    var locEl = document.getElementById('admDetailLocation');
    if (locEl) {
      if (item.location) {
        locEl.style.display = 'block';
        locEl.innerHTML = '<i class="bi bi-geo-alt me-1 text-danger"></i> ' + esc(item.location);
      } else {
        locEl.style.display = 'none';
        locEl.textContent = '';
      }
    }

    var descEl = document.getElementById('admDetailDesc');
    if (descEl) descEl.textContent = item.description || '-';

    var photoWrap = document.getElementById('admDetailPhotoList');
    if (photoWrap) {
      photoWrap.innerHTML = '';
      var photos = item.images || [];
      if (photos.length > 0) {
        photos.forEach(function (p) {
          var src = (p.path || p.image_path || p);
          if (typeof src === 'string') {
            var img = document.createElement('img');
            var safeSrc = window.sanitizeSrc ? window.sanitizeSrc(src) : src;
            img.src = safeSrc;
            img.alt = item.name || 'Foto Potensi';
            img.style.cssText = 'width:90px;height:90px;object-fit:cover;border-radius:12px;border:1px solid var(--adm-card-border);cursor:pointer;transition:transform .2s;';
            img.addEventListener('mouseover', function () { this.style.transform = 'scale(1.05)'; });
            img.addEventListener('mouseout', function () { this.style.transform = 'scale(1)'; });
            img.addEventListener('click', function () { window.open(safeSrc, '_blank'); });
            photoWrap.appendChild(img);
          }
        });
      } else {
        photoWrap.innerHTML = '<div class="d-flex align-items-center gap-2 text-muted p-2 rounded" style="background:var(--adm-pill-bg);font-size:.84rem;"><i class="bi bi-image" style="font-size:1.3rem;"></i> Tidak ada foto dilampirkan</div>';
      }
    }

    var btnEdit = document.getElementById('btnEditFromDetail');
    if (btnEdit) {
      btnEdit.onclick = function () {
        var modalInst = bootstrap.Modal.getInstance(modalEl);
        if (modalInst) modalInst.hide();
        setTimeout(function () {
          if (typeof window.openEditModal === 'function') window.openEditModal(item);
        }, 350);
      };
    }

    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  };

})();

window.buildWaNotifyLink = function (potensi, status, alasan) {
  var rawPhone = potensi && potensi.owner_phone;
  if (rawPhone == null || String(rawPhone).trim() === '') {
    rawPhone = potensi && potensi.whatsapp;
  }
  var phone = rawPhone == null ? '' : String(rawPhone).replace(/\D/g, '');
  if (!phone) return null;
  if (phone.charAt(0) === '0') phone = '62' + phone.slice(1);
  else if (phone.indexOf('62') !== 0) phone = '62' + phone;

  var nama = (potensi && potensi.owner_name) || 'Bapak/Ibu';
  var namaPotensi = (potensi && potensi.name) || '';
  var pesan;
  if (status === 'approved') {
    pesan = 'Halo ' + nama + ', kabar baik! Potensi "' + namaPotensi + '" Anda telah diverifikasi dan kini tampil di katalog EtalasePelemwatu Desa Pelemwatu. Terima kasih telah mendaftarkan potensi Anda.';
  } else if (status === 'rejected') {
    pesan = 'Halo ' + nama + ', pendaftaran potensi "' + namaPotensi + '" Anda di EtalasePelemwatu belum dapat disetujui. Alasan: ' + (alasan || '') + '. Silakan perbaiki data potensi Anda melalui halaman Profil Warga (menu Potensi Saya); setelah disimpan, data akan diajukan kembali untuk diverifikasi.';
  } else {
    return null;
  }

  return 'https://wa.me/' + phone + '?text=' + encodeURIComponent(pesan);
};

/* -- Verifikasi: lihat blok 'Verifikasi live' di bawah -- */
/* -- Verifikasi live: daftar pending dari API, aksi lewat /potensi/{id}/review -- */
(function () {
  'use strict';
  var API = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');
  var list = document.getElementById('verifikasiList');
  var emptyBox = document.getElementById('verifikasiEmpty');
  var warn = document.getElementById('warningVerifikasi');
  if (!list) return;

  function token() {
    try {
      var s = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (s) return JSON.parse(s).token || null;
    } catch (e) {}
    return null;
  }
  function headers(json) {
    var h = { 'Accept': 'application/json' };
    if (json) h['Content-Type'] = 'application/json';
    var t = token(); if (t) h['Authorization'] = 'Bearer ' + t;
    return h;
  }
  function setText(id, v) { var el = document.getElementById(id); if (el) el.textContent = v; }
  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;   // textContent: aman dari XSS
    return n;
  }
  function fmtDate(iso) {
    if (!iso) return '-';
    var d = new Date(iso);
    return isNaN(d) ? '-' : d.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
  }
  function renderDashboardRecent(items, emptyMessage) {
    var recentTbody = document.getElementById('dashboardRecentTbody');
    if (!recentTbody) return;
    recentTbody.textContent = '';

    if (!items.length) {
      var emptyRow = document.createElement('tr');
      var emptyCell = document.createElement('td');
      emptyCell.colSpan = 6;
      emptyCell.className = 'text-center text-muted py-4';
      emptyCell.textContent = emptyMessage;
      emptyRow.appendChild(emptyCell);
      recentTbody.appendChild(emptyRow);
      return;
    }

    items.slice(0, 5).forEach(function (item, index) {
      var categoryName = (item.category && item.category.name) ? item.category.name : (item.category || '-');
      var categoryText = String(categoryName);
      var categoryLower = categoryText.toLowerCase();
      var categoryClass = 'usaha';
      if (categoryLower.indexOf('jasa') !== -1) categoryClass = 'jasa';
      else if (categoryLower.indexOf('hunian') !== -1) categoryClass = 'hunian';
      else if (categoryLower.indexOf('barang') !== -1) categoryClass = 'barang';

      var status = String(item.status || 'pending').toLowerCase();
      var statusClass = 'status-pending';
      var statusLabel = 'Menunggu';
      if (status === 'approved' || status === 'aktif') {
        statusClass = 'status-aktif';
        statusLabel = 'Aktif';
      } else if (status === 'rejected' || status === 'ditolak') {
        statusClass = 'status-rejected';
        statusLabel = 'Ditolak';
      }

      var row = document.createElement('tr');
      var numberCell = document.createElement('td');
      numberCell.textContent = String(index + 1);
      row.appendChild(numberCell);

      var nameCell = document.createElement('td');
      var name = document.createElement('strong');
      name.textContent = item.name || '-';
      nameCell.appendChild(name);
      row.appendChild(nameCell);

      var categoryCell = document.createElement('td');
      var categoryBadge = document.createElement('span');
      categoryBadge.className = 'potensi-badge badge-' + categoryClass;
      categoryBadge.textContent = categoryText;
      categoryCell.appendChild(categoryBadge);
      row.appendChild(categoryCell);

      var dateCell = document.createElement('td');
      dateCell.textContent = item.created_at ? fmtDate(item.created_at) : '-';
      row.appendChild(dateCell);

      var statusCell = document.createElement('td');
      var statusBadge = document.createElement('span');
      statusBadge.className = 'status-badge ' + statusClass;
      statusBadge.textContent = statusLabel;
      statusCell.appendChild(statusBadge);
      row.appendChild(statusCell);

      var actionCell = document.createElement('td');
      actionCell.className = 'text-end';
      var viewButton = document.createElement('button');
      viewButton.type = 'button';
      viewButton.className = 'btn btn-sm btn-action btn-lihat-db';
      viewButton.title = 'Lihat Detail Potensi';
      var eyeIcon = document.createElement('i');
      eyeIcon.className = 'bi bi-eye';
      viewButton.appendChild(eyeIcon);
      viewButton.addEventListener('click', function () {
        if (window.openDetailPotensiAdmin) window.openDetailPotensiAdmin(item);
      });
      actionCell.appendChild(viewButton);
      row.appendChild(actionCell);
      recentTbody.appendChild(row);
    });
  }
  function field(label, value, cols) {
    var c = el('div', cols || 'col-md-4');
    c.appendChild(el('div', 'preview-label', label));
    c.appendChild(el('div', 'preview-value', value || '-'));
    return c;
  }

  function showOwnerNotifyDialog(potensi, status, alasan) {
    if (document.getElementById('adm-owner-wa-overlay')) return;
    if (!document.getElementById('adm-owner-wa-style')) {
      var style = document.createElement('style');
      style.id = 'adm-owner-wa-style';
      style.textContent = [
        '#adm-owner-wa-overlay{position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,.55);display:flex;align-items:center;justify-content:center;padding:1rem;}',
        '#adm-owner-wa-box{box-sizing:border-box;width:100%;max-width:440px;padding:1.5rem;background:var(--adm-card-bg,#fff);border:1px solid var(--adm-card-border,#e2e8f0);border-radius:1rem;box-shadow:var(--adm-card-shadow-hover,0 10px 30px rgba(15,23,42,.12));text-align:center;}',
        '#adm-owner-wa-icon{font-size:2rem;color:#198754;margin-bottom:.6rem;}',
        '#adm-owner-wa-box h2{margin:0 0 .65rem;font-size:1.1rem;font-weight:700;color:var(--adm-text-title,#094a74);}',
        '#adm-owner-wa-box p{margin:0 0 1.25rem;font-size:.9rem;line-height:1.5;color:var(--adm-text-body,#1e293b);}',
        '#adm-owner-wa-note{display:block;margin-top:.7rem;color:var(--adm-text-muted,#64748b);font-size:.82rem;}',
        '#adm-owner-wa-actions{display:flex;justify-content:center;gap:.65rem;flex-wrap:wrap;}',
        '#adm-owner-wa-actions .btn{min-width:125px;}',
        '#adm-owner-wa-actions .btn:focus-visible{outline:3px solid rgba(37,211,102,.35);outline-offset:2px;}',
        '@media(max-width:420px){#adm-owner-wa-box{padding:1.25rem;}#adm-owner-wa-actions{flex-direction:column;}#adm-owner-wa-actions .btn{width:100%;}}'
      ].join('');
      document.head.appendChild(style);
    }

    var overlay = document.createElement('div');
    overlay.id = 'adm-owner-wa-overlay';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'adm-owner-wa-title');
    overlay.setAttribute('aria-describedby', 'adm-owner-wa-description');

    var box = document.createElement('div');
    box.id = 'adm-owner-wa-box';
    var icon = el('div', 'bi bi-whatsapp');
    icon.id = 'adm-owner-wa-icon';
    icon.setAttribute('aria-hidden', 'true');
    var title = el('h2', '', 'Beritahu Pemilik Potensi?');
    title.id = 'adm-owner-wa-title';
    var description = el('p', '', 'Potensi "' + (potensi.name || '') + '" telah ' + (status === 'approved' ? 'disetujui.' : 'ditolak.'));
    description.id = 'adm-owner-wa-description';
    var actions = el('div');
    actions.id = 'adm-owner-wa-actions';
    var link = window.buildWaNotifyLink(potensi, status, alasan);
    if (link) {
      var waButton = el('a', 'btn btn-success', 'Kirim via WhatsApp');
      waButton.href = link;
      waButton.target = '_blank';
      waButton.rel = 'noopener noreferrer';
      actions.appendChild(waButton);
    } else {
      var disabledButton = el('button', 'btn btn-success', 'Kirim via WhatsApp');
      disabledButton.type = 'button';
      disabledButton.disabled = true;
      actions.appendChild(disabledButton);
    }
    var skipButton = el('button', 'btn btn-outline-secondary', 'Lewati');
    skipButton.type = 'button';
    actions.appendChild(skipButton);
    box.appendChild(icon);
    box.appendChild(title);
    box.appendChild(description);
    box.appendChild(actions);
    if (!link) {
      var note = el('small', '', 'Nomor WhatsApp tidak tersedia.');
      note.id = 'adm-owner-wa-note';
      box.appendChild(note);
    }
    overlay.appendChild(box);
    document.body.appendChild(overlay);

    function closeDialog() {
      document.removeEventListener('keydown', onKeydown);
      overlay.removeEventListener('click', onBackdropClick);
      skipButton.removeEventListener('click', closeDialog);
      if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
    }
    function onKeydown(event) {
      if (event.key === 'Escape') closeDialog();
    }
    function onBackdropClick(event) {
      if (event.target === overlay) closeDialog();
    }

    document.addEventListener('keydown', onKeydown);
    overlay.addEventListener('click', onBackdropClick);
    skipButton.addEventListener('click', closeDialog);
    skipButton.focus();
  }

  function card(p) {
    var wrap = el('div', 'admin-card mb-4');
    var head = el('div', 'admin-card-header');
    var left = el('div');
    var h5 = el('h5', 'mb-0');
    h5.appendChild(el('i', 'bi bi-file-earmark-text me-2'));
    h5.appendChild(document.createTextNode(p.name));
    left.appendChild(h5);
    left.appendChild(el('small', '', 'Pendaftaran masuk: ' + fmtDate(p.created_at)));
    head.appendChild(left);
    var badge = el('span', 'status-badge status-pending', 'Menunggu Verifikasi');
    head.appendChild(badge);
    wrap.appendChild(head);

    var body = el('div', 'admin-card-body');
    var row = el('div', 'row g-3 mb-3');
    row.appendChild(field('Kategori', p.category && p.category.name));
    row.appendChild(field('Pendaftar', p.owner_name));
    row.appendChild(field('WhatsApp', p.whatsapp));
    row.appendChild(field('Email', p.email));
    row.appendChild(field('Jenis', p.jenis));
    row.appendChild(field('Jam Operasional', p.jam_operasional));
    row.appendChild(field('Alamat', p.address, 'col-12'));
    var d = el('div', 'col-12');
    d.appendChild(el('div', 'preview-label', 'Deskripsi Potensi'));
    var pc = el('div', 'preview-card mt-1');
    pc.appendChild(el('p', 'mb-0', p.description || '-'));
    d.appendChild(pc);
    row.appendChild(d);
    body.appendChild(row);

    var actions = el('div', 'd-flex gap-2 flex-wrap');
    var ok = el('button', 'btn btn-success');
    ok.type = 'button';
    ok.appendChild(el('i', 'bi bi-check-circle me-1'));
    ok.appendChild(document.createTextNode('Verifikasi & Aktifkan'));
    var no = el('button', 'btn btn-danger');
    no.type = 'button';
    no.appendChild(el('i', 'bi bi-x-circle me-1'));
    no.appendChild(document.createTextNode('Tolak'));
    actions.appendChild(ok); actions.appendChild(no);
    body.appendChild(actions);
    wrap.appendChild(body);

    function showRejectDialog(namaPotensi, onConfirm, triggerBtn) {
      if (document.getElementById('adm-reject-overlay')) return;
      if (!document.getElementById('adm-reject-style')) {
        var s = document.createElement('style');
        s.id = 'adm-reject-style';
        s.textContent = [
          '#adm-reject-overlay{position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55);display:flex;align-items:center;justify-content:center;padding:1rem;}',
          '#adm-reject-box{background:var(--adm-card-bg,#fff);border:1px solid var(--adm-card-border,#e2e8f0);border-radius:.75rem;box-shadow:var(--adm-card-shadow-hover,0 10px 30px rgba(15,23,42,.12));width:100%;max-width:440px;padding:1.5rem;display:flex;flex-direction:column;gap:.75rem;}',
          '#adm-reject-box h2{margin:0;font-size:1.1rem;font-weight:700;color:var(--adm-text-title,#094a74);}',
          '#adm-reject-box p{margin:0;font-size:.9rem;color:var(--adm-text-muted,#64748b);line-height:1.5;}',
          '#adm-reject-box label{font-size:.85rem;font-weight:600;color:var(--adm-text-body,#1e293b);}',
          '#adm-reject-textarea{width:100%;box-sizing:border-box;padding:.5rem .75rem;border-radius:.5rem;border:1.5px solid var(--adm-input-border,#cbd5e1);background:var(--adm-input-bg,#f8fafc);color:var(--adm-input-text,#0f172a);font-size:.88rem;resize:vertical;min-height:80px;font-family:inherit;}',
          '#adm-reject-textarea:focus{outline:none;border-color:#3b82f6;}',
          '#adm-reject-err{font-size:.8rem;color:#dc2626;min-height:1rem;margin-top:-.25rem;}',
          '#adm-reject-actions{display:flex;gap:.5rem;justify-content:flex-end;flex-wrap:wrap;}',
          '#adm-reject-btn-cancel{padding:.45rem 1rem;border-radius:.5rem;border:1.5px solid var(--adm-card-border,#e2e8f0);background:transparent;color:var(--adm-text-body,#1e293b);font-size:.88rem;cursor:pointer;}',
          '#adm-reject-btn-cancel:hover{background:var(--adm-pill-bg,#f1f5f9);}',
          '#adm-reject-btn-ok{padding:.45rem 1rem;border-radius:.5rem;border:none;background:#dc2626;color:#fff;font-size:.88rem;font-weight:600;cursor:pointer;}',
          '#adm-reject-btn-ok:hover{background:#b91c1c;}'
        ].join('');
        document.head.appendChild(s);
      }

      var overlay = document.createElement('div');
      overlay.id = 'adm-reject-overlay';
      overlay.setAttribute('role', 'dialog');
      overlay.setAttribute('aria-modal', 'true');
      overlay.setAttribute('aria-labelledby', 'adm-reject-title');
      overlay.setAttribute('aria-describedby', 'adm-reject-desc');

      var box = document.createElement('div');
      box.id = 'adm-reject-box';

      var title = document.createElement('h2');
      title.id = 'adm-reject-title';
      title.textContent = 'Tolak Pendaftaran?';

      var desc = document.createElement('p');
      desc.id = 'adm-reject-desc';
      desc.textContent = 'Anda akan menolak pendaftaran ';
      var strong = document.createElement('strong');
      strong.textContent = '\u201c' + namaPotensi + '\u201d';
      desc.appendChild(strong);
      desc.appendChild(document.createTextNode('. Status potensi akan berubah menjadi Ditolak.'));

      var label = document.createElement('label');
      label.setAttribute('for', 'adm-reject-textarea');
      label.textContent = 'Alasan penolakan (wajib diisi)';

      var textarea = document.createElement('textarea');
      textarea.id = 'adm-reject-textarea';
      textarea.maxLength = 1000;
      textarea.rows = 3;

      var errMsg = document.createElement('div');
      errMsg.id = 'adm-reject-err';
      errMsg.setAttribute('aria-live', 'polite');

      var actions = document.createElement('div');
      actions.id = 'adm-reject-actions';

      var btnCancel = document.createElement('button');
      btnCancel.id = 'adm-reject-btn-cancel';
      btnCancel.type = 'button';
      btnCancel.textContent = 'Batal';

      var btnOk = document.createElement('button');
      btnOk.id = 'adm-reject-btn-ok';
      btnOk.type = 'button';
      btnOk.textContent = 'Ya, Tolak';

      actions.appendChild(btnCancel);
      actions.appendChild(btnOk);
      box.appendChild(title);
      box.appendChild(desc);
      box.appendChild(label);
      box.appendChild(textarea);
      box.appendChild(errMsg);
      box.appendChild(actions);
      overlay.appendChild(box);
      document.body.appendChild(overlay);
      textarea.focus();

      function closeDialog() {
        overlay.remove();
        if (triggerBtn) triggerBtn.focus();
      }

      function handleKeydown(e) {
        if (e.key === 'Escape') { closeDialog(); document.removeEventListener('keydown', handleKeydown); }
      }
      document.addEventListener('keydown', handleKeydown);

      overlay.addEventListener('click', function (e) {
        if (e.target === overlay) { closeDialog(); document.removeEventListener('keydown', handleKeydown); }
      });
      btnCancel.addEventListener('click', function () {
        closeDialog(); document.removeEventListener('keydown', handleKeydown);
      });
      btnOk.addEventListener('click', function () {
        var reason = textarea.value.trim();
        if (!reason) { errMsg.textContent = 'Alasan penolakan wajib diisi.'; textarea.focus(); return; }
        errMsg.textContent = '';
        document.removeEventListener('keydown', handleKeydown);
        closeDialog();
        onConfirm(reason);
      });
    }

    function send(status, reason, doneMsg, toastType) {
      ok.disabled = no.disabled = true;
      var payload = { status: status };
      if (reason) payload.reason = reason;
      fetch(API + '/potensi/' + p.id + '/review', { method: 'POST', headers: headers(true), body: JSON.stringify(payload) })
        .then(function (r) { return r.json().then(function (j) { return { r: r, j: j }; }); })
        .then(function (x) {
          if (x.r.ok) {
            showAdminToast(doneMsg, toastType);
            load();
            if (typeof window.reloadPotensiTable === 'function') window.reloadPotensiTable();
            showOwnerNotifyDialog(p, status, reason);
          } else {
            ok.disabled = no.disabled = false;
            var msg = x.r.status === 401 ? 'Sesi berakhir, silakan login ulang.'
              : (x.j && x.j.errors ? Object.values(x.j.errors)[0][0] : 'Gagal memproses pendaftaran.');
            showAdminToast(msg, 'error');
          }
        })
        .catch(function () { ok.disabled = no.disabled = false; showAdminToast('Server tidak dapat dihubungi.', 'error'); });
    }
    ok.addEventListener('click', function () {
      send('approved', null, 'Potensi berhasil diverifikasi dan diaktifkan.', 'success');
    });
    no.addEventListener('click', function () {
      showRejectDialog(p.name, function (reason) {
        send('rejected', reason, 'Pendaftaran telah ditolak.', 'error');
      }, no);
    });
    return wrap;
  }

  function load() {
    // Muat semua halaman agar hitungan KPI akurat
    var page = 1, lastPage = 1, collected = [];
    function fetchPage() {
      fetch(API + '/potensi?per_page=50&page=' + page, { headers: headers(false) })
        .then(function (r) {
          if (r.status === 401) throw new Error('401');
          if (!r.ok) throw new Error('Gagal memuat potensi.');
          return r.json();
        })
        .then(function (res) {
          var rows = (res && Array.isArray(res.data)) ? res.data : [];
          collected = collected.concat(rows);
          lastPage = (res && res.meta && res.meta.last_page) ? res.meta.last_page : 1;
          if (page < lastPage) { page++; fetchPage(); return; }

          var all     = collected;
          var pending  = all.filter(function (p) { return p.status === 'pending'; });
          var verified = all.filter(function (p) { return p.status === 'approved'; });

          setText('kpiTotal', all.length);
          setText('kpiPending', pending.length);
          setText('kpiVerified', verified.length);
          setText('pendingCount', pending.length);
          setText('verifikasiBadge', pending.length > 0 ? pending.length : '');
          setText('potensiBadge', all.length > 0 ? all.length : '');
          if (warn) warn.style.display = pending.length ? '' : 'none';

          list.textContent = '';
          pending.forEach(function (p) { list.appendChild(card(p)); });
          if (emptyBox) emptyBox.style.display = pending.length ? 'none' : '';

          renderDashboardRecent(all, 'Belum ada pendaftaran potensi.');
        })
        .catch(function () {
          list.textContent = '';
          var e = el('div', 'admin-alert warning', 'Gagal memuat daftar verifikasi. Muat ulang halaman atau login ulang.');
          list.appendChild(e);
          renderDashboardRecent([], 'Gagal memuat data. Muat ulang halaman atau login ulang.');
        });
    }
    fetchPage();
  }

  function loadDashboardCategoryCount() {
    fetch(API + '/categories', { headers: headers(false) })
      .then(function (r) {
        if (!r.ok) throw new Error('Gagal memuat kategori.');
        return r.json();
      })
      .then(function (res) {
        if (res && Array.isArray(res.data)) setText('kpiCategories', res.data.length);
      })
      .catch(function () {});
  }

  window.refreshVerifikasi = load;
  load();
  loadDashboardCategoryCount();
  var nav = document.querySelector('[data-section="verifikasi"]');
  if (nav) nav.addEventListener('click', load);
})();

/* -- Permintaan Penghapusan: Load dan Handle -- */
(function () {
  'use strict';
  var API = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  var listEl   = document.getElementById('deletionRequestList');
  var emptyEl  = document.getElementById('deletionEmpty');
  var badge    = document.getElementById('deletionBadge');
  if (!listEl) return;

  function token() {
    try {
      var s = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (s) return JSON.parse(s).token || null;
    } catch(e){}
    return null;
  }
  function hdrs(json) {
    var h = { 'Accept': 'application/json' };
    if (json) h['Content-Type'] = 'application/json';
    var t = token(); if (t) h['Authorization'] = 'Bearer ' + t;
    return h;
  }
  function fmtDate(iso) {
    if (!iso) return '-';
    var d = new Date(iso);
    return isNaN(d) ? '-' : d.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric' });
  }

  function loadDeletionRequests() {
    listEl.innerHTML = '<div class="text-center py-4" style="color:#9ca3af;">Memuat data...</div>';
    if (emptyEl) emptyEl.style.display = 'none';

    fetch(API + '/admin/deletion-requests', { headers: hdrs(false) })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        listEl.innerHTML = '';
        var items = (res && Array.isArray(res.data)) ? res.data : [];

        // Update badge di sidebar
        if (badge) {
          badge.textContent = items.length;
          badge.style.display = items.length ? '' : 'none';
        }

        if (!items.length) {
          if (emptyEl) emptyEl.style.display = '';
          return;
        }

        items.forEach(function(p) {
          var card = document.createElement('div');
          card.className = 'admin-card mb-3';
          card.style.cssText = 'border-left:4px solid #dc3545;';

          var imgHtml = '';
          if (p.images && p.images.length) {
            imgHtml = '<div class="d-flex gap-2 flex-wrap mt-2">';
            p.images.forEach(function(img) {
              var safeImg = window.sanitizeSrc ? window.sanitizeSrc(img.path||'') : escapeHtml(img.path||'');
              imgHtml += '<img src="' + safeImg + '" style="width:60px;height:60px;object-fit:cover;border-radius:6px;border:1px solid #e5e9f0;" onerror="this.style.display=\'none\'">';
            });
            imgHtml += '</div>';
          }

          var safeName = escapeHtml(p.name || '');
          card.innerHTML =
            '<div class="admin-card-body">' +
              '<div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">' +
                '<div class="flex-grow-1">' +
                  '<div style="font-weight:700;color:var(--clr-blue);font-size:.95rem;">' + safeName + '</div>' +
                  '<div style="font-size:.82rem;color:#9ca3af;margin-top:.2rem;">' +
                    'Pemilik: <strong>' + escapeHtml(p.owner_name || '-') + '</strong>' +
                    ' &middot; WA: ' + escapeHtml(p.owner_phone || '-') +
                    ' &middot; Status: <span class="fw-semibold text-success">' + escapeHtml(p.status || '-') + '</span>' +
                  '</div>' +
                  '<div style="font-size:.8rem;color:#9ca3af;margin-top:.15rem;">' +
                    'Diajukan: ' + fmtDate(p.deletion_requested_at) +
                  '</div>' +
                  imgHtml +
                '</div>' +
                '<div class="d-flex gap-2 flex-shrink-0 align-items-center">' +
                  '<button class="btn btn-sm btn-danger btn-approve-del" data-id="' + p.id + '" data-name="' + safeName + '" style="font-size:.82rem;">' +
                    '<i class="bi bi-trash-fill me-1"></i>Setujui Hapus' +
                  '</button>' +
                  '<button class="btn btn-sm btn-outline-secondary btn-reject-del" data-id="' + p.id + '" style="font-size:.82rem;">' +
                    '<i class="bi bi-x-lg me-1"></i>Tolak' +
                  '</button>' +
                '</div>' +
              '</div>' +
            '</div>';

          card.querySelector('.btn-approve-del').addEventListener('click', function() {
            var id   = this.dataset.id;
            var name = this.dataset.name;
            if (!confirm('Setujui penghapusan "' + name + '"? Data akan benar-benar terhapus.')) return;
            fetch(API + '/admin/deletion-requests/' + id + '/approve', { method: 'POST', headers: hdrs(true) })
              .then(function(r) { return r.json(); })
              .then(function(res) {
                if (res && res.status === 'success') { showAdminToast('Potensi berhasil dihapus.', 'success'); loadDeletionRequests(); }
                else showAdminToast(res.message || 'Gagal.', 'error');
              }).catch(function() { showAdminToast('Terjadi kesalahan.', 'error'); });
          });

          card.querySelector('.btn-reject-del').addEventListener('click', function() {
            var id = this.dataset.id;
            if (!confirm('Tolak permintaan penghapusan ini? Potensi akan tetap ada.')) return;
            fetch(API + '/admin/deletion-requests/' + id + '/reject', { method: 'POST', headers: hdrs(true) })
              .then(function(r) { return r.json(); })
              .then(function(res) {
                if (res && res.status === 'success') { showAdminToast('Permintaan penghapusan ditolak.', 'info'); loadDeletionRequests(); }
                else showAdminToast(res.message || 'Gagal.', 'error');
              }).catch(function() { showAdminToast('Terjadi kesalahan.', 'error'); });
          });

          listEl.appendChild(card);
        });
      })
      .catch(function() { listEl.innerHTML = '<div class="text-center py-4 text-danger">Gagal memuat data.</div>'; });
  }

  // Load saat section diklik
  document.querySelectorAll('[data-section="permintaan-hapus"]').forEach(function(btn) {
    btn.addEventListener('click', loadDeletionRequests);
  });

  // Load juga saat init untuk update badge
  loadDeletionRequests();
})();

/* -- Kelola Potensi: Load, Filter, Paginate, Edit, Delete -- */
(function () {
  'use strict';

  var API_BASE = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  var PAGE_SIZE = 8;
  var _allData  = [];
  var _filtered = [];
  var _page     = 1;

  var tbody        = document.querySelector('#tabelPotensi tbody');
  var pagDiv       = document.querySelector('.admin-pagination');
  var searchInput  = document.getElementById('searchPotensi');
  var filterSelect = document.getElementById('filterKategori');

  var BULAN = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

  function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
  }
  function getToken() {
    try {
      var s = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (s) return JSON.parse(s).token || null;
    } catch(e){}
    return null;
  }
  function hdrs(json) {
    var h = { 'Accept': 'application/json' };
    if (json) h['Content-Type'] = 'application/json';
    var t = getToken(); if (t) h['Authorization'] = 'Bearer ' + t;
    return h;
  }
  function katFrom(name) {
    if (!name) return '';
    var n = name.toLowerCase();
    if (n.indexOf('usaha')  !== -1) return 'usaha';
    if (n.indexOf('jasa')   !== -1) return 'jasa';
    if (n.indexOf('hunian') !== -1) return 'hunian';
    if (n.indexOf('barang') !== -1) return 'barang';
    return '';
  }
  function fmtDate(str) {
    if (!str) return '-';
    var d = new Date(str);
    if (isNaN(d.getTime())) return str;
    return ('0'+d.getDate()).slice(-2)+' '+BULAN[d.getMonth()]+' '+d.getFullYear();
  }

  function makeRow(item, no) {
    var catName = (item.category && item.category.name) ? item.category.name : '';
    var kat     = katFrom(catName);
    var katBadge = catName
      ? '<span class="potensi-badge badge-'+(kat||'usaha')+'">'+escapeHtml(catName)+'</span>'
      : '-';
    var st = item.status || '';
    var stClass, stLabel;
    if (st==='approved')                  { stClass='status-aktif';   stLabel='Aktif'; }
    else if (st==='pending')              { stClass='status-pending'; stLabel='Menunggu'; }
    else if (st==='rejected')             { stClass='status-ditolak'; stLabel='Ditolak'; }
    else                                  { stClass='status-pending'; stLabel=escapeHtml(st); }
    var tr = document.createElement('tr');
    tr.dataset.kat = kat; tr.dataset.id = item.id;
    tr.innerHTML =
      '<td>'+no+'</td>'
      +'<td><strong>'+escapeHtml(item.name)+'</strong></td>'
      +'<td>'+katBadge+'</td>'
      +'<td><span class="status-badge '+stClass+'">'+stLabel+'</span></td>'
      +'<td>'+fmtDate(item.created_at)+'</td>'
      +'<td class="text-end">'
        +'<div class="d-inline-flex align-items-center gap-1">'
          +'<button type="button" class="btn btn-sm btn-action btn-lihat-row" title="Lihat Detail Potensi"><i class="bi bi-eye"></i></button>'
          +'<button type="button" class="btn btn-sm btn-action btn-edit-row" title="Edit Potensi"><i class="bi bi-pencil"></i></button>'
          +'<button type="button" class="btn btn-sm btn-action btn-hapus" title="Hapus Potensi"><i class="bi bi-trash"></i></button>'
        +'</div>'
      +'</td>';
    if (st === 'approved' || st === 'rejected') {
      var actions = tr.querySelector('.d-inline-flex');
      var waUrl = window.buildWaNotifyLink(item, st, item.rejection_reason);
      var waAction;
      if (waUrl) {
        waAction = document.createElement('a');
        waAction.href = waUrl;
        waAction.target = '_blank';
        waAction.rel = 'noopener noreferrer';
      } else {
        waAction = document.createElement('button');
        waAction.type = 'button';
        waAction.disabled = true;
        waAction.setAttribute('aria-label', 'Nomor WhatsApp tidak tersedia.');
      }
      waAction.className = 'btn btn-sm btn-action btn-outline-success btn-wa-notify-row';
      waAction.title = 'Beritahu pemilik';
      if (waUrl) waAction.setAttribute('aria-label', 'Beritahu pemilik via WhatsApp');
      var waIcon = document.createElement('i');
      waIcon.className = 'bi bi-whatsapp';
      waAction.appendChild(waIcon);
      actions.appendChild(waAction);
    }
    return tr;
  }

  function renderTable() {
    tbody.innerHTML = '';
    if (_filtered.length === 0) {
      var q   = searchInput ? searchInput.value.trim() : '';
      var etr = document.createElement('tr'); etr.className = 'empty-row text-center';
      var etd = document.createElement('td'); etd.colSpan=6; etd.className='py-4 text-muted';
      etd.innerHTML = q
        ? '<i class="bi bi-search me-2"></i>Tidak ada potensi yang cocok dengan pencarian'
        : 'Belum ada data potensi.';
      etr.appendChild(etd); tbody.appendChild(etr);
      renderPagination(); return;
    }
    var start = (_page-1)*PAGE_SIZE, end = Math.min(start+PAGE_SIZE,_filtered.length);
    for (var i=start;i<end;i++) tbody.appendChild(makeRow(_filtered[i],i+1));
    renderPagination();
  }

  function renderPagination() {
    pagDiv.innerHTML = '';
    var total = Math.max(1, Math.ceil(_filtered.length / PAGE_SIZE));
    if (total >= 2) {
      var inp = document.createElement('input');
      inp.type='number'; inp.min='1'; inp.inputMode='numeric';
      inp.placeholder='Hal.'; inp.id='inputLompatHalaman'; inp.className='page-jump-input';
      var btnJ = document.createElement('button');
      btnJ.className='page-btn'; btnJ.setAttribute('aria-label','Ke halaman');
      btnJ.innerHTML='<i class="bi bi-search"></i>';
      function doJump() {
        var v=inp.value.trim(), n=parseInt(v,10);
        if (!v||isNaN(n)||n<1||n>total||n!==Math.floor(n)) {
          showAdminToast('Halaman tidak valid. Masukkan angka 1 sampai '+total+'.','warning'); return;
        }
        inp.value=''; goPage(n);
      }
      inp.addEventListener('keydown',function(e){if(e.key==='Enter')doJump();});
      btnJ.addEventListener('click',doJump);
      pagDiv.appendChild(inp); pagDiv.appendChild(btnJ);
    }
    var pages=[];
    if (total<=7) { for(var i=1;i<=total;i++) pages.push(i); }
    else {
      pages.push(1);
      var lo=Math.max(2,_page-1), hi=Math.min(total-1,_page+1);
      if (lo>2) pages.push('...');
      for(var i=lo;i<=hi;i++) pages.push(i);
      if (hi<total-1) pages.push('...');
      pages.push(total);
    }
    pages.forEach(function(p) {
      var btn=document.createElement('button');
      btn.className='page-btn'+(p===_page?' active':'');
      if (p==='...') { btn.textContent='...'; btn.disabled=true; btn.style.cursor='default'; }
      else { btn.textContent=p; (function(pg){btn.addEventListener('click',function(){goPage(pg);});})(p); }
      pagDiv.appendChild(btn);
    });
    if (total >= 2) {
      var arr=document.createElement('button');
      arr.className='page-btn'; arr.innerHTML='<i class="bi bi-chevron-right"></i>';
      if (_page>=total) { arr.disabled=true; arr.style.opacity='0.4'; arr.style.cursor='default'; }
      else { (function(pg){arr.addEventListener('click',function(){goPage(pg);});})((_page+1)); }
      pagDiv.appendChild(arr);
    }
  }

  function goPage(n) {
    _page=n; renderTable();
    var tbl=tbody.closest('.table-responsive');
    if (tbl) tbl.scrollIntoView({behavior:'smooth',block:'start'});
  }

  function applyFilter() {
    var q   = searchInput  ? searchInput.value.toLowerCase().trim() : '';
    var sel = filterSelect ? filterSelect.value : 'all';
    _filtered = _allData.filter(function(item) {
      var name=(item.name||'').toLowerCase();
      var kat=katFrom((item.category&&item.category.name)?item.category.name:'');
      return (!q||name.indexOf(q)!==-1||kat.indexOf(q)!==-1)&&(sel==='all'||kat===sel);
    });
    _page=1; renderTable();
  }
  if (searchInput)  searchInput.addEventListener('input',  applyFilter);
  if (filterSelect) filterSelect.addEventListener('change', applyFilter);

  window.reloadPotensiTable = function () { loadPotensi(true); };
  function loadPotensi(keepPage) {
    if (!keepPage) _page=1;
    // Muat semua halaman dari API (per_page maks 50) agar tabel admin selalu lengkap
    var page = 1, lastPage = 1, collected = [];
    function fetchPage() {
      fetch(API_BASE+'/potensi?per_page=50&page='+page,{headers:hdrs(false)})
        .then(function(r){return r.json();})
        .then(function(json){
          var rows = (json&&Array.isArray(json.data))?json.data:[];
          collected = collected.concat(rows);
          lastPage = (json&&json.meta&&json.meta.last_page)?json.meta.last_page:1;
          if (page < lastPage) { page++; fetchPage(); return; }
          _allData = collected;
          applyFilter();
        })
        .catch(function(){
          tbody.innerHTML='<tr class="empty-row text-center"><td colspan="6" class="py-4 text-muted">Gagal memuat data potensi.</td></tr>';
          pagDiv.innerHTML='';
          showAdminToast('Gagal memuat data potensi.','error');
        });
    }
    fetchPage();
  }

  tbody.addEventListener('click',function(e){
    var btnH=e.target.closest('.btn-hapus');
    var btnE=e.target.closest('.btn-edit-row');
    if (btnH) {
      var tr=btnH.closest('tr'), id=tr?tr.dataset.id:null;
      var name=tr&&tr.cells[1]?tr.cells[1].textContent:'';
      if (!id) return;
      if (!confirm('Hapus potensi "'+name.trim()+'"? Data tidak bisa dikembalikan.')) return;
      btnH.disabled=true;
      fetch(API_BASE+'/potensi/'+id,{method:'DELETE',headers:hdrs(false)})
        .then(function(r){
          if (r.status===404){loadPotensi(true);showAdminToast('Data telah dihapus.','error');return;}
          return r.json().then(function(json){
            if (json&&(json.status==='success'||r.ok)){
              _allData=_allData.filter(function(x){return String(x.id)!==String(id);});
              applyFilter();
              var tot=Math.max(1,Math.ceil(_filtered.length/PAGE_SIZE));
              if (_page>tot) _page=tot;
              renderTable();
              showAdminToast('Data telah dihapus.','error');
            } else {btnH.disabled=false;showAdminToast('Gagal menghapus data.','error');}
          });
        })
        .catch(function(){btnH.disabled=false;showAdminToast('Gagal menghapus data.','error');});
    }
    var btnV = e.target.closest('.btn-lihat-row');
    if (btnV) {
      var trV = btnV.closest('tr'), idV = trV ? trV.dataset.id : null;
      if (!idV) return;
      var itemV = _allData.find(function(x){ return String(x.id) === String(idV); });
      if (itemV && window.openDetailPotensiAdmin) window.openDetailPotensiAdmin(itemV);
      return;
    }
    if (btnE) {
      var tr=btnE.closest('tr'), id=tr?tr.dataset.id:null;
      if (!id) return;
      var item=_allData.find(function(x){return String(x.id)===String(id);});
      if (item) openEditModal(item);
    }
  });

  var _categories=[];
  var _editPotensiSnapshot={};

  function normalizeEditWhatsapp(value) {
    var wa=String(value||'').replace(/[\s\-()]/g,'');
    return wa.replace(/^\+?62(?=8)/,'0');
  }

  function editValue(key,value) {
    if(key==='name'||key==='owner_name'||key==='address'||key==='description')return String(value||'').trim();
    if(key==='category_id')return value?Number(value):null;
    if(key==='whatsapp')return normalizeEditWhatsapp(value);
    if(key==='email')return String(value||'').trim().toLowerCase()||null;
    if(key==='location'||key==='jenis'||key==='jam_operasional')return String(value||'').trim()||null;
    return value;
  }

  function updateRejectReasonVisibility() {
    var status=document.getElementById('editPotensiStatus').value;
    var wrap=document.getElementById('editPotensiRejectReasonWrap');
    var reason=document.getElementById('editPotensiRejectReason');
    if(status==='rejected'&&_editPotensiSnapshot.status!=='rejected'){
      wrap.classList.remove('d-none');
    }else{
      wrap.classList.add('d-none');
      reason.value='';
      clrInv('editPotensiRejectReason');
    }
  }

  function loadCategories(cb) {
    if (_categories.length){cb();return;}
    fetch(API_BASE+'/categories',{headers:hdrs(false)})
      .then(function(r){return r.json();})
      .then(function(json){_categories=(json&&Array.isArray(json.data))?json.data:[];cb();})
      .catch(function(){cb();});
  }

  function openEditModal(item) {
    loadCategories(function(){
      var sel=document.getElementById('editPotensiCategory');
      sel.innerHTML='<option value="">-- Pilih Kategori --</option>';
      _categories.forEach(function(c){
        var o=document.createElement('option');o.value=c.id;o.textContent=c.name;sel.appendChild(o);
      });
      document.getElementById('editPotensiId').value      = item.id;
      document.getElementById('editPotensiName').value    = item.name||'';
      document.getElementById('editPotensiOwner').value   = item.owner_name||'';
      document.getElementById('editPotensiWa').value      = item.whatsapp||'';
      document.getElementById('editPotensiEmail').value   = item.email||'';
      document.getElementById('editPotensiAddress').value = item.address||'';
      document.getElementById('editPotensiDesc').value    = item.description||'';
      document.getElementById('editPotensiLocation').value= item.location||'';
      document.getElementById('editPotensiJenis').value   = item.jenis||'';
      document.getElementById('editPotensiJam').value     = item.jam_operasional||'';
      var catId=(item.category_id)||(item.category?item.category.id:'');
      sel.value=catId||'';
      var statusSelect=document.getElementById('editPotensiStatus');
      var allowedStatuses=['approved','pending','rejected'];
      statusSelect.value=allowedStatuses.indexOf(item.status)>=0?item.status:'';
      _editPotensiSnapshot={
        name:editValue('name',item.name),
        owner_name:editValue('owner_name',item.owner_name),
        category_id:editValue('category_id',catId),
        whatsapp:editValue('whatsapp',item.whatsapp),
        email:editValue('email',item.email),
        address:editValue('address',item.address),
        description:editValue('description',item.description),
        location:editValue('location',item.location),
        jenis:editValue('jenis',item.jenis),
        jam_operasional:editValue('jam_operasional',item.jam_operasional),
        status:item.status
      };
      document.getElementById('editPotensiRejectReason').value='';
      ['editPotensiName','editPotensiOwner','editPotensiWa','editPotensiEmail',
       'editPotensiAddress','editPotensiDesc','editPotensiRejectReason'].forEach(function(fid){
        document.getElementById(fid).classList.remove('is-invalid');
        var e=document.getElementById(fid+'Err');if(e)e.textContent='';
      });
      updateRejectReasonVisibility();
      bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditPotensi')).show();
    });
  }
  window.openEditModal = openEditModal;

  function setInv(fid,msg){
    var el=document.getElementById(fid),err=document.getElementById(fid+'Err');
    el.classList.add('is-invalid');if(err)err.textContent=msg;return el;
  }
  function clrInv(fid){
    var el=document.getElementById(fid),err=document.getElementById(fid+'Err');
    el.classList.remove('is-invalid');if(err)err.textContent='';
  }
  ['editPotensiName','editPotensiOwner','editPotensiWa','editPotensiEmail',
   'editPotensiAddress','editPotensiDesc','editPotensiRejectReason'].forEach(function(fid){
    var el=document.getElementById(fid);if(el)el.addEventListener('input',function(){clrInv(fid);});
  });

  document.getElementById('editPotensiStatus').addEventListener('change',updateRejectReasonVisibility);

  function validateEdit(body) {
    var ok=true,first=null;
    ['editPotensiName','editPotensiOwner','editPotensiWa','editPotensiEmail',
     'editPotensiAddress','editPotensiDesc','editPotensiRejectReason'].forEach(clrInv);
    if(Object.prototype.hasOwnProperty.call(body,'name')){
      var nm=body.name;
      if(!nm||nm.length<3||nm.length>100){first=first||setInv('editPotensiName','Nama potensi minimal 3 karakter (maks 100).');ok=false;}
    }
    if(Object.prototype.hasOwnProperty.call(body,'owner_name')){
      var ow=body.owner_name;
      var owRe=/^[\p{L}\s.'\u2019\-]+$/u;
      if(!ow||ow.length<3||ow.length>100||!owRe.test(ow)){first=first||setInv('editPotensiOwner','Nama pemilik minimal 3 huruf dan hanya boleh berisi huruf.');ok=false;}
    }
    if(Object.prototype.hasOwnProperty.call(body,'whatsapp')){
      var wa=body.whatsapp;
      if(!/^08[1-9][0-9]{7,10}$/.test(wa)){first=first||setInv('editPotensiWa','Nomor telepon tidak valid. Contoh: 08123456789.');ok=false;}
      else document.getElementById('editPotensiWa').value=wa;
    }
    if(Object.prototype.hasOwnProperty.call(body,'email')&&body.email){
      var em=body.email,eRe=/^[a-z0-9._%+\-]+@[a-z0-9\-]+(\.[a-z0-9\-]+)*\.[a-z]{2,}$/;
      if(em.length>100||!eRe.test(em)){first=first||setInv('editPotensiEmail','Format email tidak valid. Contoh: nama@gmail.com.');ok=false;}
    }
    if(Object.prototype.hasOwnProperty.call(body,'address')){
      var ad=body.address;
      if(!ad||ad.length<10||ad.length>255){first=first||setInv('editPotensiAddress','Alamat minimal 10 karakter (maks 255).');ok=false;}
    }
    if(Object.prototype.hasOwnProperty.call(body,'description')){
      var ds=body.description;
      if(!ds||ds.length<20||ds.length>1000){first=first||setInv('editPotensiDesc','Deskripsi minimal 20 karakter (maks 1000).');ok=false;}
      else if(/(\p{L})\1{7,}/u.test(ds)){first=first||setInv('editPotensiDesc','Deskripsi tidak boleh berisi huruf yang sama berulang-ulang.');ok=false;}
    }
    if(Object.prototype.hasOwnProperty.call(body,'rejection_reason')){
      var reason=body.rejection_reason;
      if(!reason||reason.length>1000){first=first||setInv('editPotensiRejectReason','Alasan penolakan wajib diisi.');ok=false;}
    }
    if(first)first.focus();
    return ok;
  }

  function adminEditError(res) {
    if(res.status===401)return 'Sesi login habis. Silakan login ulang.';
    if(res.status===403)return 'Anda tidak punya akses untuk mengubah data ini.';
    if(res.status===404)return 'Potensi tidak ditemukan. Muat ulang daftar.';
    if(res.status===429)return 'Terlalu sering. Coba lagi sebentar.';
    return 'Gagal menyimpan perubahan. Periksa koneksi lalu coba lagi.';
  }

  function showEditValidationErrors(json) {
    var fieldIds={
      name:'editPotensiName',
      owner_name:'editPotensiOwner',
      whatsapp:'editPotensiWa',
      email:'editPotensiEmail',
      address:'editPotensiAddress',
      description:'editPotensiDesc',
      rejection_reason:'editPotensiRejectReason'
    };
    var first=null,otherMessage=null,errors=json&&json.errors?json.errors:{};
    Object.keys(errors).forEach(function(key){
      var value=errors[key],message=Array.isArray(value)?value[0]:String(value);
      if(fieldIds[key]){
        var field=setInv(fieldIds[key],message);
        first=first||field;
      }else if(!otherMessage)otherMessage=message;
    });
    if(first)first.focus();
    if(otherMessage)showAdminToast(otherMessage,'error');
    else if(!first)showAdminToast((json&&json.message)||'Gagal menyimpan perubahan.','error');
  }

  var btnSimpan=document.getElementById('btnSimpanPotensi');
  if(btnSimpan){
    btnSimpan.addEventListener('click',function(){
      var id=document.getElementById('editPotensiId').value;
      var catVal=document.getElementById('editPotensiCategory').value;
      var values={
        name:editValue('name',document.getElementById('editPotensiName').value),
        owner_name:editValue('owner_name',document.getElementById('editPotensiOwner').value),
        category_id:editValue('category_id',catVal),
        whatsapp:editValue('whatsapp',document.getElementById('editPotensiWa').value),
        email:editValue('email',document.getElementById('editPotensiEmail').value),
        address:editValue('address',document.getElementById('editPotensiAddress').value),
        description:editValue('description',document.getElementById('editPotensiDesc').value),
        location:editValue('location',document.getElementById('editPotensiLocation').value),
        jenis:editValue('jenis',document.getElementById('editPotensiJenis').value),
        jam_operasional:editValue('jam_operasional',document.getElementById('editPotensiJam').value),
        status:document.getElementById('editPotensiStatus').value
      };
      var body={};
      Object.keys(values).forEach(function(key){
        if(key==='status'){
          if(values.status&&values.status!==_editPotensiSnapshot.status)body.status=values.status;
        }else if(values[key]!==_editPotensiSnapshot[key])body[key]=values[key];
      });
      var rejectWrap=document.getElementById('editPotensiRejectReasonWrap');
      if(!rejectWrap.classList.contains('d-none')&&body.status==='rejected'){
        body.rejection_reason=document.getElementById('editPotensiRejectReason').value.trim();
      }
      if(!Object.keys(body).length){
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditPotensi')).hide();
        showAdminToast('Tidak ada perubahan.','info');
        return;
      }
      if(!validateEdit(body))return;
      btnSimpan.disabled=true;
      fetch(API_BASE+'/potensi/'+id,{method:'PUT',headers:hdrs(true),body:JSON.stringify(body)})
        .then(function(r){return r.json().catch(function(){return{};}).then(function(j){return{ok:r.ok,status:r.status,j:j};});})
        .then(function(res){
          if(res.ok){
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditPotensi')).hide();
            loadPotensi(true);
            showAdminToast('Data potensi berhasil diperbarui.','success');
          }else{
            btnSimpan.disabled=false;
            if(res.status===422)showEditValidationErrors(res.j);
            else showAdminToast(adminEditError(res),'error');
          }
        })
        .catch(function(){btnSimpan.disabled=false;showAdminToast('Gagal menyimpan perubahan.','error');});
    });
    document.getElementById('modalEditPotensi').addEventListener('hidden.bs.modal',function(){
      btnSimpan.disabled=false;
    });
  }

  loadPotensi(false);

})(); /* end Kelola Potensi IIFE */

/* -- Dropdown Kategori Custom -- */
(function () {
  'use strict';

  var sel    = document.getElementById('filterKategori');
  var wrap   = document.getElementById('katDropdown');
  var toggle = document.getElementById('katDropdownToggle');
  var menu   = document.getElementById('katDropdownMenu');
  var label  = toggle ? toggle.querySelector('.kat-dropdown-label') : null;

  if (!sel || !wrap || !toggle || !menu || !label) return;

  /* Build <li> items from <option> */
  function buildItems() {
    menu.innerHTML = '';
    Array.from(sel.options).forEach(function (opt) {
      var li = document.createElement('li');
      li.setAttribute('role', 'option');
      li.dataset.value = opt.value;
      li.setAttribute('tabindex', '-1');

      var txt = document.createElement("span");
      txt.textContent = opt.text;

      var chk = document.createElement('i');
      chk.className = 'bi bi-check2';
      chk.setAttribute('aria-hidden', 'true');

      li.appendChild(txt);
      li.appendChild(chk);

      li.addEventListener('click', function () { choose(opt.value); });
      li.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); choose(opt.value); }
        else if (e.key === 'ArrowDown') { e.preventDefault(); moveFocus(1); }
        else if (e.key === 'ArrowUp')   { e.preventDefault(); moveFocus(-1); }
        else if (e.key === 'Escape')    { closeMenu(); toggle.focus(); }
        else if (e.key === 'Tab')       { closeMenu(); }
      });

      menu.appendChild(li);
    });
    markActive(sel.value);
  }

  function markActive(val) {
    Array.from(menu.children).forEach(function (li) {
      var active = li.dataset.value === val;
      li.classList.toggle('active', active);
      li.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    toggle.classList.toggle('is-filtered', val !== 'all');
  }

  function updateLabel(val) {
    var opt = Array.from(sel.options).find(function (o) { return o.value === val; });
    label.textContent = opt ? opt.text : 'Semua Kategori';
  }

  function openMenu() {
    menu.removeAttribute('hidden');
    wrap.classList.add('open');
    toggle.setAttribute('aria-expanded', 'true');
    /* focus active item or first item */
    var active = menu.querySelector('li.active') || menu.querySelector('li');
    if (active) active.focus();
  }

  function closeMenu() {
    menu.setAttribute('hidden', '');
    wrap.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
  }

  function moveFocus(dir) {
    var items = Array.from(menu.querySelectorAll('li'));
    var cur   = document.activeElement;
    var idx   = items.indexOf(cur);
    var next  = items[Math.max(0, Math.min(items.length - 1, idx + dir))];
    if (next) next.focus();
  }

  function choose(val) {
    var changed = sel.value !== val;
    if (changed) {
      sel.value = val;
      sel.dispatchEvent(new Event('change', { bubbles: true }));
    }
    updateLabel(val);
    markActive(val);
    closeMenu();
    toggle.focus();
  }

  toggle.addEventListener('click', function (e) {
    e.stopPropagation();
    if (menu.hasAttribute('hidden')) { buildItems(); openMenu(); }
    else { closeMenu(); }
  });

  toggle.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown') {
      e.preventDefault();
      buildItems(); openMenu();
    }
  });

  /* Close on outside click */
  document.addEventListener('click', function (e) {
    if (!wrap.contains(e.target)) closeMenu();
  });

  /* Close on Esc from anywhere inside wrap */
  wrap.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeMenu(); toggle.focus(); }
  });

  /* Init label */
  updateLabel(sel.value);
  buildItems();

})(); /* end Dropdown Kategori IIFE */


(function () {
  'use strict';

  /* â”€â”€â”€ Konstanta â”€â”€â”€ */
  const API_BASE = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  /* â”€â”€â”€ Token helper â”€â”€â”€ */
  function getAuthToken() {
    try {
      var s = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (s) return JSON.parse(s).token || null;
    } catch (e) {}
    return null;
  }
  function authHeaders(json) {
    var h = { 'Accept': 'application/json' };
    if (json) h['Content-Type'] = 'application/json';
    var t = getAuthToken(); if (t) h['Authorization'] = 'Bearer ' + t;
    return h;
  }
  function handle401(res) {
    if (res.status === 401) {
      // Gunakan fungsi bersama dari auth.js jika sudah dimuat; fallback manual jika belum.
      if (typeof window.epHandleUnauthorized === 'function') {
        window.epHandleUnauthorized();
      } else {
        ['adminLoggedIn', 'adminUser', 'ep_admin_session'].forEach(function (k) { localStorage.removeItem(k); });
        sessionStorage.removeItem('ep_admin_session');
        window.location.replace('/login?unauthorized=true');
      }
      return true;
    }
    return false;
  }
  function extractApiError(data) {
    if (data && data.errors) {
      var first = Object.values(data.errors)[0];
      if (Array.isArray(first) && first.length) return first[0];
    }
    return null;
  }

  /* â”€â”€â”€ Panel kedua: navigasi â”€â”€â”€ */
  var pengHome  = document.getElementById('peng-home');
  var pengPanel = document.getElementById('peng-panel');
  var pengTitle = document.getElementById('peng-panel-title');
  var pengBody  = document.getElementById('peng-panel-body');
  var pengBack  = document.getElementById('peng-back-btn');

  function openPanel(title, templateId, onOpen) {
    var tmpl = document.getElementById(templateId);
    if (!tmpl) return;
    pengTitle.textContent = title;
    pengBody.innerHTML = '';
    pengBody.appendChild(tmpl.cloneNode(true));
    // Clone tidak perlu display:none — ubah tampilan
    pengBody.firstChild.style.display = '';
    pengHome.style.display  = 'none';
    pengPanel.style.display = '';
    var contentEl = document.querySelector('.admin-content');
    if (contentEl) contentEl.scrollTop = 0;
    if (typeof onOpen === 'function') onOpen();
  }

  function goBack() {
    pengPanel.style.display = 'none';
    pengHome.style.display  = '';
    var contentEl = document.querySelector('.admin-content');
    if (contentEl) contentEl.scrollTop = 0;
  }

  pengBack.addEventListener('click', goBack);

  /* â”€â”€â”€ Tampilan & Maintenance â”€â”€â”€ */
  document.getElementById('peng-open-tampilan').addEventListener('click', function () {
    openPanel('Tampilan & Maintenance', 'tmpl-tampilan', function () {
      bindToggles();
      initMaintenanceToggle();
    });
  });

  /* â”€â”€â”€ Notifikasi â”€â”€â”€ */
  document.getElementById('peng-open-notif').addEventListener('click', function () {
    openPanel('Notifikasi', 'tmpl-notif', function () {
      bindToggles();
    });
  });

  /* â”€â”€â”€ Tentang Aplikasi â”€â”€â”€ */
  document.getElementById('peng-open-tentang').addEventListener('click', function () {
    openPanel('Tentang Aplikasi', 'tmpl-tentang');
  });

  /* â”€â”€â”€ Logo & Identitas â”€â”€â”€ */
  document.getElementById('peng-open-logo').addEventListener('click', function () {
    openPanel('Logo & Identitas', 'tmpl-logo', function () {
      initLogoPanel();
    });
  });

  /* â”€â”€â”€ Toggle change handler â”€â”€â”€ */
  function bindToggles() {
    pengBody.querySelectorAll('.form-check-input[type=checkbox]').forEach(function (cb) {
      if (cb.id === 'toggleMaintenance') return;
      cb.addEventListener('change', function () {
        showAdminToast('Pengaturan diperbarui.', 'info');
      });
    });
  }

  function showMaintenanceDialog(onLanjut, onTidak) {
    if (document.getElementById('ep-mnt-overlay')) return;
    if (!document.getElementById('ep-mnt-dialog-style')) {
      var s = document.createElement('style');
      s.id = 'ep-mnt-dialog-style';
      s.textContent = [
        '#ep-mnt-overlay{position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.55);display:flex;align-items:center;justify-content:center;padding:1rem;}',
        '#ep-mnt-box{background:var(--adm-card-bg,#fff);color:var(--adm-text-title,#0f172a);border-radius:16px;box-shadow:0 8px 40px rgba(0,0,0,.22);padding:1.75rem 1.5rem;width:100%;max-width:420px;font-family:inherit;text-align:center;}',
        '.ep-mnt-icon{width:56px;height:56px;border-radius:50%;background:rgba(242,99,15,.12);display:inline-flex;align-items:center;justify-content:center;margin-bottom:1rem;}',
        '.ep-mnt-icon i{font-size:1.6rem;color:var(--clr-orange,#f2630f);}',
        '#ep-mnt-box h2{margin:0 0 .5rem;font-size:1.1rem;font-weight:700;color:var(--adm-text-title,#0f172a);}',
        '#ep-mnt-box p{margin:0 0 1.5rem;font-size:.9rem;color:var(--adm-text-mid,#475569);line-height:1.55;}',
        '.ep-mnt-actions{display:flex;gap:.75rem;justify-content:center;}',
        '.ep-mnt-actions button{padding:.5rem 1.25rem;border-radius:8px;font-size:.9rem;font-weight:600;cursor:pointer;border:none;transition:opacity .15s;}',
        '#ep-mnt-btn-tidak{background:var(--adm-bg,#f1f5f9);color:var(--adm-text-title,#0f172a);border:1px solid var(--border,#e2e8f0)!important;}',
        '#ep-mnt-btn-lanjut{background:var(--clr-orange,#f2630f);color:#fff;}',
        '#ep-mnt-btn-tidak:hover{opacity:.8;}#ep-mnt-btn-lanjut:hover{opacity:.88;}'
      ].join('');
      document.head.appendChild(s);
    }

    var overlay = document.createElement('div');
    overlay.id = 'ep-mnt-overlay';
    overlay.setAttribute('role', 'alertdialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'ep-mnt-title');
    overlay.setAttribute('aria-describedby', 'ep-mnt-desc');

    overlay.innerHTML = [
      '<div id="ep-mnt-box">',
        '<div class="ep-mnt-icon"><i class="bi bi-tools" aria-hidden="true"></i></div>',
        '<h2 id="ep-mnt-title">Aktifkan Mode Maintenance?</h2>',
        '<p id="ep-mnt-desc">Pengunjung akan melihat halaman pemeliharaan. Panel admin dan halaman login tetap bisa diakses.</p>',
        '<div class="ep-mnt-actions">',
          '<button id="ep-mnt-btn-tidak" type="button">Tidak</button>',
          '<button id="ep-mnt-btn-lanjut" type="button">Lanjut</button>',
        '</div>',
      '</div>'
    ].join('');

    document.body.appendChild(overlay);

    var btnTidak  = document.getElementById('ep-mnt-btn-tidak');
    var btnLanjut = document.getElementById('ep-mnt-btn-lanjut');
    var focusable = [btnTidak, btnLanjut];

    btnTidak.focus();

    function close() {
      document.removeEventListener('keydown', onKey);
      if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
    }

    function onKey(ev) {
      if (ev.key === 'Escape') {
        close();
        if (typeof onTidak === 'function') onTidak();
        return;
      }
      if (ev.key === 'Tab') {
        ev.preventDefault();
        var idx = focusable.indexOf(document.activeElement);
        if (ev.shiftKey) focusable[idx <= 0 ? focusable.length - 1 : idx - 1].focus();
        else focusable[(idx + 1) % focusable.length].focus();
      }
    }
    document.addEventListener('keydown', onKey);

    overlay.addEventListener('click', function (ev) {
      if (ev.target === overlay) { close(); if (typeof onTidak === 'function') onTidak(); }
    });
    btnTidak.addEventListener('click', function () {
      close();
      if (typeof onTidak === 'function') onTidak();
    });
    btnLanjut.addEventListener('click', function () {
      close();
      if (typeof onLanjut === 'function') onLanjut();
    });
  }

  function initMaintenanceToggle() {
    var sw = pengBody.querySelector('#toggleMaintenance');
    if (!sw) return;
    sw.disabled = true;
    fetch(API_BASE + '/admin/maintenance', { headers: authHeaders(false) })
      .then(function (r) {
        if (handle401(r)) return null;
        return r.json();
      })
      .then(function (res) {
        if (!res) return;
        if (res.status === 'success' && res.data) {
          sw.checked = !!res.data.enabled;
        }
        sw.disabled = false;
      })
      .catch(function () {
        sw.disabled = false;
        showAdminToast('Gagal memuat status maintenance.', 'error');
      });

    function kirimStatus(enabled) {
      sw.disabled = true;
      fetch(API_BASE + '/admin/maintenance', {
        method: 'PUT',
        headers: authHeaders(true),
        body: JSON.stringify({ enabled: enabled })
      })
        .then(function (r) {
          if (handle401(r)) { sw.checked = !enabled; sw.disabled = false; return null; }
          return r.json().then(function (j) { return { ok: r.ok, j: j }; });
        })
        .then(function (x) {
          if (!x) return;
          try {
            if (x.ok && x.j && x.j.status === 'success') {
              showAdminToast(enabled ? 'Mode maintenance diaktifkan.' : 'Mode maintenance dinonaktifkan.', 'success');
            } else {
              sw.checked = !enabled;
              showAdminToast(extractApiError(x.j) || 'Gagal mengubah mode maintenance.', 'error');
            }
          } catch (ignore) {}
          sw.disabled = false;
        })
        .catch(function () {
          sw.checked = !enabled;
          sw.disabled = false;
          showAdminToast('Gagal mengubah mode maintenance.', 'error');
        });
    }

    sw.addEventListener('change', function () {
      if (sw.checked) {
        sw.checked = false;
        showMaintenanceDialog(
          function () { sw.checked = true; kirimStatus(true); },
          function () { sw.focus(); }
        );
      } else {
        kirimStatus(false);
      }
    });
  }

  /* ═══════════════════════════════════════════════════════════
     LOGO & IDENTITAS PANEL
     ═══════════════════════════════════════════════════════════ */
  function initLogoPanel() {
    var LOGO_ALLOWED = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    var LOGO_MAX     = 2 * 1024 * 1024; // 2 MB (sesuai upload_max_filesize PHP)

    // Muat logo saat ini dari API
    fetch(API_BASE + '/settings/logo')
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.status === 'success' && res.data && res.data.path) {
          var prev = pengBody.querySelector('#logoCurrentPreview');
          if (prev) prev.src = res.data.path;
        }
      }).catch(function () {});

    var dropzone    = pengBody.querySelector('#logoDropzone');
    var fileInput   = pengBody.querySelector('#logoFileInput');
    var btnTelusuri = pengBody.querySelector('#logoBtnTelusuri');
    var dropContent = pengBody.querySelector('#logoDropContent');
    var pickedWrap  = pengBody.querySelector('#logoPickedWrap');
    var pickedImg   = pengBody.querySelector('#logoPickedPreview');
    var pickedName  = pengBody.querySelector('#logoPickedName');
    var pickedSize  = pengBody.querySelector('#logoPickedSize');
    var btnHapus    = pengBody.querySelector('#logoBtnHapusPilihan');
    var btnBatalkan = pengBody.querySelector('#logoBtnBatalkan');
    var btnSimpan   = pengBody.querySelector('#btnSimpanLogo');

    if (!dropzone || !fileInput) return;

    // Helper: format ukuran file
    function formatSize(bytes) {
      if (bytes < 1024)    return bytes + ' B';
      if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
      return (bytes / 1048576).toFixed(2) + ' MB';
    }

    // Helper: tampilkan file terpilih
    function showPicked(file) {
      var reader = new FileReader();
      reader.onload = function (e) {
        pickedImg.src = e.target.result;
        pickedName.textContent = file.name;
        pickedSize.textContent = formatSize(file.size);
        dropContent.style.display = 'none';
        pickedWrap.style.display  = 'block';
        btnSimpan.disabled = false;
      };
      reader.readAsDataURL(file);
    }

    // Helper: reset pilihan
    function resetPicked() {
      fileInput.value = '';
      pickedImg.src   = '';
      pickedName.textContent = '';
      pickedSize.textContent = '';
      pickedWrap.style.display  = 'none';
      dropContent.style.display = 'block';
      btnSimpan.disabled = true;
      dropzone.style.borderColor = '';
      dropzone.style.background  = '';
    }

    // Validasi file
    function validateFile(file) {
      if (!LOGO_ALLOWED.includes(file.type)) {
        showAdminToast('Format tidak didukung. Gunakan JPG, PNG, atau WebP.', 'error');
        return false;
      }
      if (file.size > LOGO_MAX) {
        showAdminToast('Ukuran file melebihi 2 MB.', 'error');
        return false;
      }
      return true;
    }

    // Klik tombol Telusuri
    btnTelusuri.addEventListener('click', function (e) { e.stopPropagation(); fileInput.click(); });

    // Klik area dropzone
    dropzone.addEventListener('click', function () { fileInput.click(); });

    // Input file change
    fileInput.addEventListener('change', function () {
      var file = this.files[0]; if (!file) return;
      if (!validateFile(file)) { this.value = ''; return; }
      showPicked(file);
    });

    // Drag-and-drop
    dropzone.addEventListener('dragover', function (e) {
      e.preventDefault();
      dropzone.style.borderColor = 'var(--clr-blue,#094a74)';
      dropzone.style.background  = 'rgba(9,74,116,.05)';
    });
    dropzone.addEventListener('dragleave', function () {
      dropzone.style.borderColor = '';
      dropzone.style.background  = '';
    });
    dropzone.addEventListener('drop', function (e) {
      e.preventDefault();
      dropzone.style.borderColor = '';
      dropzone.style.background  = '';
      var file = e.dataTransfer.files[0]; if (!file) return;
      if (!validateFile(file)) return;
      var dt = new DataTransfer(); dt.items.add(file); fileInput.files = dt.files;
      showPicked(file);
    });

    // Tombol Hapus pilihan
    btnHapus.addEventListener('click', function (e) { e.stopPropagation(); resetPicked(); });

    // Tombol Batalkan
    btnBatalkan.addEventListener('click', function () { resetPicked(); });

    // Tombol Simpan Logo
    btnSimpan.addEventListener('click', async function () {
      var file = fileInput.files[0];
      if (!file) { showAdminToast('Pilih file logo terlebih dahulu.', 'error'); return; }
      var btn = this; btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengunggah...';
      var fd = new FormData(); fd.append('logo', file);
      var h = { 'Accept': 'application/json' };
      var t = getAuthToken(); if (t) h['Authorization'] = 'Bearer ' + t;
      try {
        var res = await fetch(API_BASE + '/settings/logo', { method: 'POST', headers: h, body: fd });
        if (handle401(res)) { btn.disabled = false; btn.innerHTML = '<i class="bi bi-cloud-upload me-1"></i> Simpan Logo'; return; }
        var data = await res.json();
        if (res.ok && data.status === 'success') {
          var curPrev = pengBody.querySelector('#logoCurrentPreview');
          if (curPrev) curPrev.src = data.data.path;
          document.querySelectorAll('[data-site-logo]').forEach(function (img) { img.src = data.data.path; });
          resetPicked();
          showAdminToast('Logo berhasil diperbarui.', 'success');
        } else {
          showAdminToast(extractApiError(data) || data.message || 'Gagal mengunggah logo.', 'error');
        }
      } catch (e) { showAdminToast('Tidak dapat terhubung ke server.', 'error'); }
      finally { btn.disabled = false; btn.innerHTML = '<i class="bi bi-cloud-upload me-1"></i> Simpan Logo'; }
    });
  }

  /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     KEAMANAN (Ganti Password) PANEL
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
  document.getElementById('peng-open-keamanan').addEventListener('click', function () {
    openPanel('Keamanan', 'tmpl-keamanan', function () {
      initKeamananPanel();
    });
  });

  function initKeamananPanel() {
    var body        = pengBody;
    var curPass     = body.querySelector('#secCurrentPass');
    var newPass     = body.querySelector('#secNewPass');
    var confirmPass = body.querySelector('#secConfirmPass');
    var btnTerapkan = body.querySelector('#secBtnTerapkan');
    var btnBatal    = body.querySelector('#secBtnBatal');
    var btnBersih   = body.querySelector('#secBtnBersihkan');
    var bar1 = body.querySelector('#strengthBar1');
    var bar2 = body.querySelector('#strengthBar2');
    var bar3 = body.querySelector('#strengthBar3');
    var lbl  = body.querySelector('#strengthLabel');
    var reqLen   = body.querySelector('#req-len');
    var reqUpper = body.querySelector('#req-upper');
    var reqNum   = body.querySelector('#req-num');

    // Eye-toggle
    body.querySelectorAll('.peng-eye-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var inp = body.querySelector('#' + this.dataset.target);
        var ico = this.querySelector('i');
        if (!inp) return;
        if (inp.type === 'password') { inp.type = 'text'; ico.className = 'bi bi-eye-slash'; }
        else { inp.type = 'password'; ico.className = 'bi bi-eye'; }
      });
    });

    // Password strength checker
    function checkStrength() {
      var v = newPass.value;
      var okLen   = v.length >= 8;
      var okUpper = /[A-Z]/.test(v);
      var okNum   = /[0-9]/.test(v);
      var score   = (okLen ? 1 : 0) + (okUpper ? 1 : 0) + (okNum ? 1 : 0);

      function setReq(el, ok) {
        el.querySelector('i').className = ok ? 'bi bi-check-circle-fill' : 'bi bi-x-circle-fill';
        el.querySelector('i').style.color = ok ? 'var(--clr-green)' : '#aaa';
        el.style.color = ok ? 'var(--clr-green)' : 'var(--text-mid)';
      }
      setReq(reqLen,   okLen);
      setReq(reqUpper, okUpper);
      setReq(reqNum,   okNum);

      var colors = ['#e0e7ef', '#e0e7ef', '#e0e7ef'];
      if (score === 1) { colors[0] = '#dc3545'; lbl.textContent = 'Lemah'; lbl.style.color = '#dc3545'; }
      else if (score === 2) { colors[0] = '#ffc107'; colors[1] = '#ffc107'; lbl.textContent = 'Sedang'; lbl.style.color = '#b8860b'; }
      else if (score === 3) { colors[0] = 'var(--clr-green)'; colors[1] = 'var(--clr-green)'; colors[2] = 'var(--clr-green)'; lbl.textContent = 'Kuat'; lbl.style.color = 'var(--clr-green)'; }
      else { lbl.textContent = ''; }
      bar1.style.background = colors[0]; bar2.style.background = colors[1]; bar3.style.background = colors[2];

      var allOk = okLen && okUpper && okNum && confirmPass.value && confirmPass.value === newPass.value;
      btnTerapkan.disabled = !allOk;
    }

    newPass.addEventListener('input', checkStrength);
    confirmPass.addEventListener('input', checkStrength);

    // Bersihkan
    btnBersih.addEventListener('click', function () {
      curPass.value = ''; newPass.value = ''; confirmPass.value = '';
      bar1.style.background = bar2.style.background = bar3.style.background = '#e0e7ef';
      lbl.textContent = '';
      ['req-len','req-upper','req-num'].forEach(function (id) {
        var el = body.querySelector('#' + id);
        el.querySelector('i').className = 'bi bi-x-circle-fill';
        el.querySelector('i').style.color = '#aaa';
        el.style.color = 'var(--text-mid)';
      });
      btnTerapkan.disabled = true;
    });

    // Batalkan
    btnBatal.addEventListener('click', function () {
      btnBersih.click(); goBack();
    });

    // Terapkan Perubahan
    btnTerapkan.addEventListener('click', async function () {
      var current  = curPass.value;
      var password = newPass.value;
      var confirm  = confirmPass.value;
      if (!current) { showAdminToast('Password lama tidak boleh kosong.', 'error'); return; }
      var btn = this; btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';
      try {
        var res = await fetch(API_BASE + '/admin/password', {
          method: 'PUT',
          headers: authHeaders(true),
          body: JSON.stringify({ current_password: current, password: password, password_confirmation: confirm })
        });
        if (handle401(res)) { btn.disabled = false; btn.innerHTML = 'Terapkan Perubahan'; return; }
        var data = await res.json();
        if (res.ok && data.status === 'success') {
          curPass.value = ''; newPass.value = ''; confirmPass.value = '';
          showAdminToast('Password berhasil diperbarui.', 'success');
          setTimeout(goBack, 900);
        } else {
          showAdminToast(extractApiError(data) || data.message || 'Gagal mengganti password.', 'error');
        }
      } catch (e) { showAdminToast('Tidak dapat terhubung ke server.', 'error'); }
      finally { btn.disabled = false; btn.innerHTML = 'Terapkan Perubahan'; checkStrength(); }
    });
  }

  /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     PROFIL ADMIN â€” Modal
     â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
  document.getElementById('peng-open-profil').addEventListener('click', function () {
    openProfilModal();
  });

  function openProfilModal() {
    var modal = document.getElementById('modalProfilAdmin');
    if (modal && typeof bootstrap !== 'undefined') {
      loadProfilData();
      new bootstrap.Modal(modal).show();
    }
  }

  function loadProfilData() {
    var t = getAuthToken();
    if (!t || t.startsWith('ep-local-session') || t.startsWith('ep-session-') || t.startsWith('session-')) {
      fillProfilFromSession(); return;
    }
    fetch(API_BASE + '/admin/profile', { headers: authHeaders() })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.status === 'success' && res.data) {
          document.getElementById('mpName').value  = res.data.name  || '';
          document.getElementById('mpEmail').value = res.data.email || '';
          if (res.data.avatar) {
            document.getElementById('mpAvatarImg').src = res.data.avatar;
            document.getElementById('mpAvatarImg').style.display = '';
            document.getElementById('mpAvatarIcon').style.display = 'none';
          }
        } else { fillProfilFromSession(); }
      }).catch(fillProfilFromSession);
  }

  function fillProfilFromSession() {
    try {
      var u = JSON.parse(localStorage.getItem('adminUser') || '{}');
      if (u.name)  document.getElementById('mpName').value  = u.name;
      if (u.email) document.getElementById('mpEmail').value = u.email;
    } catch (e) {}
  }

  // Bind profil modal events (dipanggil sekali saat DOMContentLoaded)
  (function bindProfilModal() {
    var AVATAR_ALLOWED = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    var AVATAR_MAX     = 10 * 1024 * 1024; // 10 MB (UI), backend max 2MB per php.ini

    var avatarInput = document.getElementById('mpAvatarInput');
    var avatarImg   = document.getElementById('mpAvatarImg');
    var avatarIcon  = document.getElementById('mpAvatarIcon');
    var btnPilih    = document.getElementById('mpBtnPilihFoto');
    var btnBatal    = document.getElementById('mpBtnBatal');
    var btnSimpan   = document.getElementById('mpBtnSimpan');

    if (!avatarInput) return; // modal belum ada di DOM â€” tidak mungkin tapi aman

    btnPilih.addEventListener('click', function () { avatarInput.click(); });

    avatarInput.addEventListener('change', function () {
      var file = this.files[0]; if (!file) return;
      if (!AVATAR_ALLOWED.includes(file.type)) {
        showAdminToast('Format tidak didukung. Gunakan JPG, PNG, atau WebP.', 'error');
        this.value = ''; return;
      }
      if (file.size > AVATAR_MAX) {
        showAdminToast('Ukuran file melebihi 2 MB.', 'error');
        this.value = ''; return;
      }
      var reader = new FileReader();
      reader.onload = function (e) {
        avatarImg.src = e.target.result;
        avatarImg.style.display = '';
        avatarIcon.style.display = 'none';
      };
      reader.readAsDataURL(file);
    });

    btnBatal.addEventListener('click', function () {
      var modal = bootstrap.Modal.getInstance(document.getElementById('modalProfilAdmin'));
      if (modal) modal.hide();
      avatarInput.value = '';
    });

    btnSimpan.addEventListener('click', async function () {
      var name  = document.getElementById('mpName').value.trim();
      var email = document.getElementById('mpEmail').value.trim();
      if (!name)  { showAdminToast('Nama tidak boleh kosong.', 'error'); return; }
      if (!email) { showAdminToast('Email tidak boleh kosong.', 'error'); return; }

      var btn = this; btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>';

      var fd = new FormData();
      fd.append('name', name);
      fd.append('email', email);
      var file = avatarInput.files[0];
      if (file) fd.append('avatar', file);

      var h = { 'Accept': 'application/json' };
      var t = getAuthToken(); if (t) h['Authorization'] = 'Bearer ' + t;

      try {
        var res = await fetch(API_BASE + '/admin/profile', { method: 'POST', headers: h, body: fd });
        if (handle401(res)) { btn.disabled = false; btn.innerHTML = 'Simpan Perubahan'; return; }
        var data = await res.json();
        if (res.ok && data.status === 'success') {
          // Update localStorage
          try { var u = JSON.parse(localStorage.getItem('adminUser') || '{}'); u.name = name; u.email = email; localStorage.setItem('adminUser', JSON.stringify(u)); } catch (e) {}
          // Jika ada avatar di topbar/sidebar, perbarui
          if (data.data && data.data.avatar) {
            document.querySelectorAll('#adminAvatarImg').forEach(function (el) { el.src = data.data.avatar; });
          }
          showAdminToast('Profil berhasil disimpan.', 'success');
          var modal = bootstrap.Modal.getInstance(document.getElementById('modalProfilAdmin'));
          if (modal) modal.hide();
        } else {
          showAdminToast(extractApiError(data) || data.message || 'Gagal menyimpan profil.', 'error');
        }
      } catch (e) { showAdminToast('Tidak dapat terhubung ke server.', 'error'); }
      finally { btn.disabled = false; btn.innerHTML = 'Simpan Perubahan'; }
    });
  })();

  /* â”€â”€ Settings Toggles (di halaman utama â€” tidak ada lagi, tapi jaga-jaga toggle di DOM asli) â”€â”€ */
  document.querySelectorAll('#section-pengaturan > .settings-section .form-check-input[type=checkbox]').forEach(function(cb){
    cb.addEventListener('change', function(){ showAdminToast('Pengaturan diperbarui.','info'); });
  });

})(); /* end Pengaturan IIFE */

/* ── Galeri Admin Dinamis ── */
(function () {
  'use strict';
  var API = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  var grid = document.getElementById('galeriAdminGrid');
  var fileInput = document.getElementById('galeriFileInput');
  var editModalEl = document.getElementById('modalEditGaleri');
  var btnSimpan = document.getElementById('btnSimpanJudulGaleri');
  if (!grid) return;

  function getToken() {
    try {
      var s = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (s) return JSON.parse(s).token || null;
    } catch (e) {}
    return null;
  }

  function getHeaders(isJson) {
    var h = { 'Accept': 'application/json' };
    if (isJson) h['Content-Type'] = 'application/json';
    var t = getToken();
    if (t) h['Authorization'] = 'Bearer ' + t;
    return h;
  }

  function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function loadGaleriAdmin(onLoaded) {
    fetch(API + '/galeri', { headers: getHeaders(false) })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        var items = (res && Array.isArray(res.data)) ? res.data : [];
        renderGaleriGrid(items);
        if (typeof onLoaded === 'function') onLoaded(items);
      })
      .catch(function() {
        showAdminToast('Gagal memuat data galeri.', 'error');
      });
  }

  function renderGaleriGrid(items) {
    grid.innerHTML = '';

    if (items.length === 0) {
      var emptyDiv = document.createElement('div');
      emptyDiv.className = 'col-12 py-5 text-center text-muted';
      emptyDiv.style.gridColumn = '1 / -1';
      emptyDiv.id = 'galeriEmptyMsg';
      emptyDiv.innerHTML = '<i class="bi bi-images me-2"></i>Belum ada foto kegiatan.';
      grid.appendChild(emptyDiv);
    } else {
      items.forEach(function(g) {
        var div = document.createElement('div');
        div.className = 'galeri-admin-item';
        div.dataset.galeriId = g.id;
        div.dataset.galeriDesc = g.description || '';
        var safeSrc = window.sanitizeSrc ? window.sanitizeSrc(g.image_path) : escapeHtml(g.image_path);
        div.innerHTML =
          '<div class="galeri-admin-thumb">' +
            '<img src="' + safeSrc + '" alt="' + escapeHtml(g.caption) + '">' +
            '<div class="galeri-admin-actions">' +
              '<button type="button" class="btn btn-sm btn-warning btn-galeri-edit" data-id="' + g.id + '" style="font-size:.78rem;padding:.3rem .75rem;">' +
                '<i class="bi bi-pencil me-1"></i>Edit' +
              '</button>' +
              '<button type="button" class="btn btn-sm btn-danger btn-galeri-hapus" data-id="' + g.id + '" style="font-size:.78rem;padding:.3rem .75rem;">' +
                '<i class="bi bi-trash me-1"></i>Hapus' +
              '</button>' +
            '</div>' +
          '</div>' +
          '<div class="galeri-admin-info">' +
            '<div class="galeri-caption">' + escapeHtml(g.caption) + '</div>' +
            '<p class="galeri-admin-desc">' + escapeHtml(g.description || 'Belum ada deskripsi kegiatan.') + '</p>' +
          '</div>';

        // Bind Edit
        div.querySelector('.btn-galeri-edit').addEventListener('click', function() {
          document.getElementById('editGaleriId').value = g.id;
          document.getElementById('editGaleriCaption').value = g.caption || '';
          document.getElementById('editGaleriDesc').value = g.description || '';
          bootstrap.Modal.getOrCreateInstance(editModalEl).show();
        });

        // Bind Hapus
        div.querySelector('.btn-galeri-hapus').addEventListener('click', function() {
          if (!confirm('Hapus foto ini dari galeri?')) return;
          var btn = this;
          btn.disabled = true;
          fetch(API + '/galeri/' + g.id, {
            method: 'DELETE',
            headers: getHeaders(false)
          })
            .then(function(r) { return r.json().then(function(data){ return { ok: r.ok, data: data }; }); })
            .then(function(res) {
              if (res.ok && res.data.status === 'success') {
                showAdminToast(res.data.message || 'Foto galeri berhasil dihapus.', 'success');
                loadGaleriAdmin();
              } else {
                btn.disabled = false;
                showAdminToast((res.data && res.data.message) ? res.data.message : 'Gagal menghapus foto.', 'error');
              }
            })
            .catch(function() {
              btn.disabled = false;
              showAdminToast('Server tidak dapat dihubungi.', 'error');
            });
        });

        grid.appendChild(div);
      });
    }

    // Tombol tambah foto
    var addBtn = document.createElement('label');
    addBtn.className = 'galeri-add-btn';
    addBtn.htmlFor = 'galeriFileInput';
    addBtn.id = 'galeriAddBtn';
    addBtn.innerHTML = '<i class="bi bi-plus-circle"></i><span>Tambah Foto</span>';
    grid.appendChild(addBtn);
  }

  // Upload handler
  if (fileInput) {
    fileInput.addEventListener('change', function() {
      var files = Array.from(this.files);
      if (!files.length) return;

      var uploads = files.map(function(file) {
        if (!file.type.startsWith('image/')) {
          showAdminToast('File "' + file.name + '" bukan gambar yang valid.', 'error');
          return Promise.resolve();
        }

        var caption = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]/g, ' ');
        caption = caption.charAt(0).toUpperCase() + caption.slice(1);

        var fd = new FormData();
        fd.append('image', file);
        fd.append('caption', caption);
        fd.append('description', '');

        return fetch(API + '/galeri', {
          method: 'POST',
          headers: getHeaders(false),
          body: fd
        })
          .then(function(r) { return r.json().then(function(data){ return { ok: r.ok, data: data }; }); })
          .then(function(res) {
            if (res.ok && res.data.status === 'success') {
              showAdminToast(res.data.message || 'Foto "' + caption + '" berhasil ditambahkan.', 'success');
              return res.data.data;
            } else {
              showAdminToast((res.data && res.data.message) ? res.data.message : 'Gagal menambahkan foto.', 'error');
              return null;
            }
          })
          .catch(function() {
            showAdminToast('Server tidak dapat dihubungi.', 'error');
            return null;
          });
      });

      Promise.all(uploads).then(function(results) {
        var added = results.filter(Boolean);
        loadGaleriAdmin(function() {
          if (added.length === 1 && added[0]) {
            var item = added[0];
            document.getElementById('editGaleriId').value = item.id;
            document.getElementById('editGaleriCaption').value = item.caption;
            document.getElementById('editGaleriDesc').value = item.description || '';
            bootstrap.Modal.getOrCreateInstance(editModalEl).show();
          }
        });
      });

      this.value = '';
    });
  }

  // Simpan edit galeri
  if (btnSimpan) {
    btnSimpan.addEventListener('click', function() {
      var id   = document.getElementById('editGaleriId').value;
      var cap  = document.getElementById('editGaleriCaption').value.trim();
      var desc = document.getElementById('editGaleriDesc').value.trim();

      if (!cap) {
        showAdminToast('Judul kegiatan wajib diisi.', 'error');
        return;
      }

      btnSimpan.disabled = true;
      fetch(API + '/galeri/' + id, {
        method: 'PUT',
        headers: getHeaders(true),
        body: JSON.stringify({ caption: cap, description: desc })
      })
        .then(function(r) { return r.json().then(function(data){ return { ok: r.ok, data: data }; }); })
        .then(function(res) {
          btnSimpan.disabled = false;
          if (res.ok && res.data.status === 'success') {
            var modalInst = bootstrap.Modal.getInstance(editModalEl);
            if (modalInst) modalInst.hide();
            showAdminToast(res.data.message || 'Judul dan deskripsi foto berhasil diperbarui.', 'success');
            loadGaleriAdmin();
          } else {
            showAdminToast((res.data && res.data.message) ? res.data.message : 'Gagal memperbarui kegiatan.', 'error');
          }
        })
        .catch(function() {
          btnSimpan.disabled = false;
          showAdminToast('Server tidak dapat dihubungi.', 'error');
        });
    });
  }

  window.loadGaleriAdmin = loadGaleriAdmin;
  var navGaleri = document.querySelector('[data-section="galeri"]');
  if (navGaleri) {
    navGaleri.addEventListener('click', function() {
      loadGaleriAdmin();
    });
  }

  loadGaleriAdmin();
})();

/* ─── PROFIL DESA ADMIN ─── */
(function() {
  var API = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  function getHeaders(json) {
    var h = { 'Accept': 'application/json' };
    if (json) h['Content-Type'] = 'application/json';
    var tok = null;
    try {
      var raw = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (raw) tok = JSON.parse(raw).token || null;
      if (!tok) tok = localStorage.getItem('token');
    } catch(e) {}
    if (tok) h['Authorization'] = 'Bearer ' + tok;
    return h;
  }

  var _serverData = {};

  function populateForm(data) {
    if (!data) return;
    var elAlamat = document.getElementById('admDesaAlamat');
    var elKodePos = document.getElementById('admDesaKodePos');
    var elTelepon = document.getElementById('admDesaTelepon');
    var elEmail = document.getElementById('admDesaEmail');
    var elKepala = document.getElementById('admDesaKepala');
    var elJam = document.getElementById('admDesaJam');
    var elWa = document.getElementById('admDesaWa');
    var elIg = document.getElementById('admDesaIg');
    var elJmlKK = document.getElementById('admDesaJmlKK');
    var elHeroJudul = document.getElementById('admDesaHeroJudul');
    var elHeroDeskripsi = document.getElementById('admDesaHeroDeskripsi');
    var elTentangP1 = document.getElementById('admDesaTentangP1');
    var elTentangP2 = document.getElementById('admDesaTentangP2');
    var elFooterDeskripsi = document.getElementById('admDesaFooterDeskripsi');

    if (elAlamat) elAlamat.value = data.desa_alamat || '';
    if (elKodePos) elKodePos.value = data.desa_kode_pos || '';
    if (elTelepon) elTelepon.value = data.desa_telepon || '';
    if (elEmail) elEmail.value = data.desa_email || '';
    if (elKepala) elKepala.value = data.desa_kepala || '';
    if (elJam) elJam.value = data.desa_jam_operasional || '';
    if (elWa) elWa.value = data.desa_whatsapp || '';
    if (elIg) elIg.value = data.desa_instagram || '';
    if (elJmlKK) elJmlKK.value = (data.desa_jumlah_kk !== undefined && data.desa_jumlah_kk !== null) ? data.desa_jumlah_kk : '';
    if (elHeroJudul) elHeroJudul.value = data.desa_hero_judul || '';
    if (elHeroDeskripsi) elHeroDeskripsi.value = data.desa_hero_deskripsi || '';
    if (elTentangP1) elTentangP1.value = data.desa_tentang_p1 || '';
    if (elTentangP2) elTentangP2.value = data.desa_tentang_p2 || '';
    if (elFooterDeskripsi) elFooterDeskripsi.value = data.desa_footer_deskripsi || '';
  }

  function loadProfilDesa() {
    fetch(API + '/admin/profil-desa', {
      headers: getHeaders(false)
    })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        if (res.status === 'success' && res.data) {
          _serverData = Object.assign({}, res.data);
          populateForm(_serverData);
          var badge = document.getElementById('badgeStatusProfil');
          if (badge) {
            badge.textContent = 'Data Tersimpan';
          }
        }
      })
      .catch(function() {
        // Abaikan kegagalan jaringan saat load awal
      });
  }

  var btnSimpan = document.getElementById('saveProfileBtn');
  var btnBatal = document.getElementById('btnBatalProfil');

  if (btnSimpan) {
    btnSimpan.addEventListener('click', function() {
      var payload = {
        desa_alamat: (document.getElementById('admDesaAlamat') ? document.getElementById('admDesaAlamat').value : '').trim(),
        desa_kode_pos: (document.getElementById('admDesaKodePos') ? document.getElementById('admDesaKodePos').value : '').trim(),
        desa_telepon: (document.getElementById('admDesaTelepon') ? document.getElementById('admDesaTelepon').value : '').trim(),
        desa_email: (document.getElementById('admDesaEmail') ? document.getElementById('admDesaEmail').value : '').trim(),
        desa_jam_operasional: (document.getElementById('admDesaJam') ? document.getElementById('admDesaJam').value : '').trim(),
        desa_whatsapp: (document.getElementById('admDesaWa') ? document.getElementById('admDesaWa').value : '').trim(),
        desa_instagram: (document.getElementById('admDesaIg') ? document.getElementById('admDesaIg').value : '').trim(),
        desa_kepala: (document.getElementById('admDesaKepala') ? document.getElementById('admDesaKepala').value : '').trim(),
        desa_jumlah_kk: (document.getElementById('admDesaJmlKK') ? document.getElementById('admDesaJmlKK').value : '').trim(),
        desa_hero_judul: (document.getElementById('admDesaHeroJudul') ? document.getElementById('admDesaHeroJudul').value : '').trim(),
        desa_hero_deskripsi: (document.getElementById('admDesaHeroDeskripsi') ? document.getElementById('admDesaHeroDeskripsi').value : '').trim(),
        desa_tentang_p1: (document.getElementById('admDesaTentangP1') ? document.getElementById('admDesaTentangP1').value : '').trim(),
        desa_tentang_p2: (document.getElementById('admDesaTentangP2') ? document.getElementById('admDesaTentangP2').value : '').trim(),
        desa_footer_deskripsi: (document.getElementById('admDesaFooterDeskripsi') ? document.getElementById('admDesaFooterDeskripsi').value : '').trim()
      };

      btnSimpan.disabled = true;
      var originalHtml = btnSimpan.innerHTML;
      btnSimpan.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...';

      fetch(API + '/admin/profil-desa', {
        method: 'PUT',
        headers: getHeaders(true),
        body: JSON.stringify(payload)
      })
        .then(function(r) { return r.json().then(function(data) { return { ok: r.ok, status: r.status, data: data }; }); })
        .then(function(res) {
          btnSimpan.disabled = false;
          btnSimpan.innerHTML = originalHtml;

          if (res.ok && res.data.status === 'success') {
            _serverData = Object.assign({}, res.data.data);
            populateForm(_serverData);
            showAdminToast(res.data.message || 'Profil desa berhasil diperbarui.', 'success');
            var badge = document.getElementById('badgeStatusProfil');
            if (badge) badge.textContent = 'Baru saja disimpan';
          } else {
            var errMsg = 'Gagal menyimpan profil desa.';
            if (res.data && res.data.errors) {
              var firstKey = Object.keys(res.data.errors)[0];
              if (firstKey && res.data.errors[firstKey].length) {
                errMsg = res.data.errors[firstKey][0];
              }
            } else if (res.data && res.data.message) {
              errMsg = res.data.message;
            }
            showAdminToast(errMsg, 'error');
          }
        })
        .catch(function() {
          btnSimpan.disabled = false;
          btnSimpan.innerHTML = originalHtml;
          showAdminToast('Server tidak dapat dihubungi.', 'error');
        });
    });
  }

  if (btnBatal) {
    btnBatal.addEventListener('click', function() {
      populateForm(_serverData);
      showAdminToast('Perubahan dibatalkan.', 'info');
    });
  }

  window.loadProfilDesa = loadProfilDesa;

  var navProfil = document.querySelector('[data-section="profil-desa-admin"]');
  if (navProfil) {
    navProfil.addEventListener('click', function() {
      loadProfilDesa();
    });
  }

  loadProfilDesa();
})();

/* ── Akun Warga ── */
(function () {
  'use strict';
  var API_BASE = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  var tbody = document.querySelector('#tabelWarga tbody');
  if (!tbody) return;

  var searchInput = document.getElementById('searchWarga');
  var pageInfo = document.getElementById('wargaPageInfo');
  var prevButton = document.getElementById('wargaPrev');
  var nextButton = document.getElementById('wargaNext');
  var badge = document.getElementById('wargaBadge');
  var requestCount = document.getElementById('wargaResetCount');
  var filterAllButton = document.getElementById('filterWargaAll');
  var filterRequestsButton = document.getElementById('filterWargaRequests');
  var currentPage = 1;
  var lastPage = 1;
  var total = 0;
  var statusFilter = '';
  var searchTimer = null;

  function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
  }
  function getToken() {
    try {
      var s = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (s) return JSON.parse(s).token || null;
    } catch(e){}
    return null;
  }
  function hdrs(json) {
    var h = { 'Accept': 'application/json' };
    if (json) h['Content-Type'] = 'application/json';
    var t = getToken(); if (t) h['Authorization'] = 'Bearer ' + t;
    return h;
  }
  function showRequestError(response, body) {
    if (response.status === 401) {
      showAdminToast('Sesi admin habis. Silakan login kembali.', 'error');
    } else if (response.status === 403) {
      showAdminToast('Anda tidak memiliki izin untuk mengelola akun warga.', 'error');
    } else if (response.status === 404) {
      showAdminToast('Akun warga tidak ditemukan.', 'error');
    } else if (response.status === 429) {
      showAdminToast('Terlalu sering melakukan permintaan. Silakan coba lagi nanti.', 'warning');
    } else {
      showAdminToast(escapeHtml((body && body.message) || 'Permintaan gagal diproses.'), 'error');
    }
  }
  function updateRequestCount(count) {
    count = Number(count) || 0;
    requestCount.textContent = String(count);
    if (badge) {
      badge.textContent = String(count);
      badge.style.display = count ? '' : 'none';
    }
  }
  function setStatusFilter(status) {
    statusFilter = status;
    filterAllButton.classList.toggle('active', statusFilter === '');
    filterAllButton.setAttribute('aria-pressed', statusFilter === '' ? 'true' : 'false');
    filterRequestsButton.classList.toggle('active', statusFilter === 'permintaan');
    filterRequestsButton.setAttribute('aria-pressed', statusFilter === 'permintaan' ? 'true' : 'false');
    loadWarga(1);
  }
  function relativeRequestTime(value) {
    if (!value) return '';
    var timestamp = String(value);
    if (!/(?:[zZ]|[+-]\d{2}:\d{2})$/.test(timestamp)) {
      timestamp = timestamp.replace(' ', 'T') + 'Z';
    }
    var requestedAt = new Date(timestamp);
    if (isNaN(requestedAt.getTime())) return '';
    var minutes = Math.max(0, Math.floor((Date.now() - requestedAt.getTime()) / 60000));
    if (minutes < 1) return 'Baru saja';
    if (minutes < 60) return minutes + ' menit lalu';
    var hours = Math.floor(minutes / 60);
    if (hours < 24) return hours + ' jam lalu';
    return Math.floor(hours / 24) + ' hari lalu';
  }
  function showEmpty(message) {
    tbody.innerHTML = '<tr class="text-center"><td colspan="6" class="py-4 text-muted">' + escapeHtml(message) + '</td></tr>';
  }
  function renderRows(users) {
    if (!users.length) {
      showEmpty(statusFilter === 'permintaan' ? 'Tidak ada permintaan reset.' : (searchInput.value.trim() ? 'Tidak ada hasil.' : 'Belum ada akun warga.'));
      return;
    }
    tbody.innerHTML = users.map(function(user, index) {
      var safeName = escapeHtml(user.name);
      var safePhone = escapeHtml(user.phone || '');
      var requestTime = user.password_reset_requested_iso || user.password_reset_requested_at || '';
      var requested = user.reset_requested ? '<span class="warga-request-badge">Meminta reset sandi</span> <span class="warga-request-time" data-iso="' + escapeHtml(requestTime) + '">' + escapeHtml(relativeRequestTime(requestTime)) + '</span>' : '';
      var temporaryPassword = user.must_change_password === true ? '<span class="warga-temp-badge">Sandi sementara, belum diganti</span>' : '';
      var markers = requested || temporaryPassword ? '<div class="warga-request-marker">' + requested + temporaryPassword + '</div>' : '';
      var dismissButton = user.reset_requested ? '<button type="button" class="btn btn-sm btn-outline-secondary btnDismissReset" data-id="' + escapeHtml(user.id) + '" data-name="' + safeName + '">Abaikan</button>' : '';
      return '<tr' + (user.reset_requested ? ' class="warga-reset-requested"' : '') + '><td>' + ((currentPage - 1) * 15 + index + 1) + '</td>' +
        '<td>' + safeName + markers + '</td>' +
        '<td>' + escapeHtml(user.phone || '-') + '</td>' +
        '<td>' + escapeHtml(user.email || '-') + '</td>' +
        '<td>' + escapeHtml(user.created_at || '-') + '</td>' +
        '<td><div class="d-flex gap-1 flex-wrap"><button type="button" class="btn btn-sm btn-outline-danger btnResetSandi" data-id="' + escapeHtml(user.id) + '" data-name="' + safeName + '" data-phone="' + safePhone + '">Reset Sandi</button>' + dismissButton + '</div></td></tr>';
    }).join('');
  }
  function loadWarga(page) {
    currentPage = page;
    showEmpty('Memuat data...');
    pageInfo.textContent = '';
    prevButton.disabled = true;
    nextButton.disabled = true;
    var params = new URLSearchParams({ page: String(page) });
    if (searchInput.value.trim()) params.set('q', searchInput.value.trim());
    if (statusFilter) params.set('status', statusFilter);
    fetch(API_BASE + '/admin/warga?' + params.toString(), { headers: hdrs(false) })
      .then(function(response) {
        return response.json().then(function(body) {
          if (!response.ok) {
            showRequestError(response, body);
            throw new Error('Request failed');
          }
          return body;
        });
      })
      .then(function(result) {
        var users = result && Array.isArray(result.data) ? result.data : [];
        currentPage = result.meta.current_page;
        lastPage = result.meta.last_page;
        total = result.meta.total;
        updateRequestCount(result.meta.reset_requests);
        if (currentPage > lastPage) {
          loadWarga(lastPage);
          return;
        }
        renderRows(users);
        pageInfo.textContent = total ? 'Halaman ' + currentPage + ' dari ' + lastPage + ' (' + total + ' akun)' : '';
        prevButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= lastPage;
      })
      .catch(function(error) {
        if (error.message !== 'Request failed') {
          showAdminToast('Server tidak dapat dihubungi. Periksa koneksi Anda.', 'error');
        }
        showEmpty('Gagal memuat data.');
      });
  }
  function makeDialog(titleText, isResult) {
    var dialog = document.createElement('dialog');
    dialog.className = 'warga-password-dialog';
    dialog.setAttribute('aria-modal', 'true');
    dialog.setAttribute('aria-labelledby', 'wargaPasswordDialogTitle');
    var panel = document.createElement('div');
    panel.className = 'warga-password-panel';
    var title = document.createElement('h3');
    title.id = 'wargaPasswordDialogTitle';
    title.className = 'warga-password-title';
    title.textContent = titleText;
    panel.appendChild(title);
    dialog.appendChild(panel);
    dialog.addEventListener('close', function() {
      if (isResult) {
        var secret = dialog.querySelector('.warga-temporary-password');
        if (secret) secret.textContent = '';
      }
      dialog.remove();
    });
    document.body.appendChild(dialog);
    dialog.showModal();
    return { dialog: dialog, panel: panel };
  }
  function showConfirm(user, onConfirm) {
    var refs = makeDialog('Reset Sandi Warga?', false);
    var paragraph = document.createElement('p');
    paragraph.className = 'warga-dialog-copy';
    paragraph.appendChild(document.createTextNode('Sandi akun "'));
    var name = document.createElement('strong');
    name.textContent = user.name || '';
    paragraph.appendChild(name);
    paragraph.appendChild(document.createTextNode('" ('));
    var phone = document.createElement('strong');
    phone.textContent = user.phone || '-';
    paragraph.appendChild(phone);
    paragraph.appendChild(document.createTextNode(') akan diganti dengan sandi sementara dan semua sesi login warga ini akan diakhiri. Pastikan yang meminta reset benar-benar pemilik akun.'));
    refs.panel.appendChild(paragraph);
    var actions = document.createElement('div');
    actions.className = 'warga-dialog-actions';
    var cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.className = 'btn btn-outline-secondary';
    cancel.textContent = 'Batal';
    var confirm = document.createElement('button');
    confirm.type = 'button';
    confirm.className = 'btn btn-danger';
    confirm.textContent = 'Ya, Reset Sandi';
    actions.appendChild(cancel);
    actions.appendChild(confirm);
    refs.panel.appendChild(actions);
    refs.dialog.addEventListener('click', function(event) {
      if (event.target === refs.dialog) refs.dialog.close();
    });
    cancel.addEventListener('click', function() { refs.dialog.close(); });
    confirm.addEventListener('click', function() {
      refs.dialog.close();
      onConfirm();
    });
  }
  function showDismissConfirm(user, onConfirm) {
    var refs = makeDialog('Abaikan Permintaan Reset?', false);
    var paragraph = document.createElement('p');
    paragraph.className = 'warga-dialog-copy';
    paragraph.appendChild(document.createTextNode('Permintaan reset sandi dari "'));
    var name = document.createElement('strong');
    name.textContent = user.name || '';
    paragraph.appendChild(name);
    paragraph.appendChild(document.createTextNode('" akan dihapus tanpa mengubah sandinya.'));
    refs.panel.appendChild(paragraph);
    var actions = document.createElement('div');
    actions.className = 'warga-dialog-actions';
    var cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.className = 'btn btn-outline-secondary';
    cancel.textContent = 'Batal';
    var dismiss = document.createElement('button');
    dismiss.type = 'button';
    dismiss.className = 'btn btn-warning';
    dismiss.textContent = 'Ya, Abaikan';
    actions.appendChild(cancel);
    actions.appendChild(dismiss);
    refs.panel.appendChild(actions);
    refs.dialog.addEventListener('click', function(event) {
      if (event.target === refs.dialog) refs.dialog.close();
    });
    cancel.addEventListener('click', function() { refs.dialog.close(); });
    dismiss.addEventListener('click', function() {
      refs.dialog.close();
      onConfirm();
    });
  }
  function showResult(user, temporaryPassword) {
    var refs = makeDialog('Sandi Sementara', true);
    var passwordBox = document.createElement('div');
    passwordBox.className = 'warga-password-box';
    var password = document.createElement('code');
    password.className = 'warga-temporary-password';
    password.textContent = temporaryPassword;
    passwordBox.appendChild(password);
    refs.panel.appendChild(passwordBox);
    var warning = document.createElement('p');
    warning.className = 'warga-password-warning';
    warning.textContent = 'Sandi ini hanya ditampilkan sekali. Salin atau kirim sekarang.';
    refs.panel.appendChild(warning);
    var actions = document.createElement('div');
    actions.className = 'warga-dialog-actions warga-result-actions';
    var copy = document.createElement('button');
    copy.type = 'button';
    copy.className = 'btn btn-outline-secondary';
    copy.textContent = 'Salin';
    var whatsapp = document.createElement('button');
    whatsapp.type = 'button';
    whatsapp.className = 'btn btn-success';
    whatsapp.textContent = 'Kirim via WhatsApp';
    whatsapp.disabled = !user.phone;
    var done = document.createElement('button');
    done.type = 'button';
    done.className = 'btn btn-primary';
    done.textContent = 'Selesai';
    actions.appendChild(copy);
    actions.appendChild(whatsapp);
    actions.appendChild(done);
    refs.panel.appendChild(actions);
    copy.addEventListener('click', function() {
      function fallbackCopy() {
        var input = document.createElement('textarea');
        input.value = password.textContent;
        input.setAttribute('readonly', '');
        input.style.position = 'fixed';
        input.style.opacity = '0';
        refs.panel.appendChild(input);
        input.select();
        var copied = document.execCommand('copy');
        input.remove();
        if (!copied) throw new Error('Clipboard copy failed');
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(password.textContent).then(function() {
          showAdminToast('Sandi sementara berhasil disalin.', 'success');
        }).catch(function() {
          try {
            fallbackCopy();
            showAdminToast('Sandi sementara berhasil disalin.', 'success');
          } catch(e) {
            showAdminToast('Tidak dapat menyalin sandi. Silakan salin secara manual.', 'error');
          }
        });
      } else {
        try {
          fallbackCopy();
          showAdminToast('Sandi sementara berhasil disalin.', 'success');
        } catch(e) {
          showAdminToast('Tidak dapat menyalin sandi. Silakan salin secara manual.', 'error');
        }
      }
    });
    whatsapp.addEventListener('click', function() {
      var phoneNumber = String(user.phone || '').replace(/\D/g, '');
      if (phoneNumber.indexOf('0') === 0) phoneNumber = '62' + phoneNumber.slice(1);
      else if (phoneNumber.indexOf('62') !== 0) phoneNumber = '62' + phoneNumber;
      var message = 'Halo ' + (user.name || '') + ', sandi sementara akun EtalasePelemwatu Anda: ' + password.textContent + '. Silakan login lalu segera ganti sandi Anda.';
      window.open('https://wa.me/' + phoneNumber + '?text=' + encodeURIComponent(message), '_blank', 'noopener');
    });
    done.addEventListener('click', function() {
      temporaryPassword = '';
      refs.dialog.close();
    });
  }
  function resetPassword(user) {
    var buttons = tbody.querySelectorAll('.btnResetSandi');
    buttons.forEach(function(button) { button.disabled = true; });
    fetch(API_BASE + '/admin/warga/' + encodeURIComponent(user.id) + '/reset-password', {
      method: 'POST',
      headers: hdrs(true),
      body: JSON.stringify({})
    }).then(function(response) {
      return response.json().then(function(body) {
        if (!response.ok) {
          showRequestError(response, body);
          throw new Error('Request failed');
        }
        return body;
      });
    }).then(function(result) {
      showResult(result.data, result.data.temporary_password);
      loadWarga(currentPage);
    }).catch(function(error) {
      if (error.message !== 'Request failed') {
        showAdminToast('Server tidak dapat dihubungi. Periksa koneksi Anda.', 'error');
      }
    }).then(function() {
      buttons.forEach(function(button) { button.disabled = false; });
    });
  }
  function dismissResetRequest(user) {
    fetch(API_BASE + '/admin/warga/' + encodeURIComponent(user.id) + '/dismiss-reset', {
      method: 'POST',
      headers: hdrs(true),
      body: JSON.stringify({})
    }).then(function(response) {
      return response.json().then(function(body) {
        if (!response.ok) {
          showRequestError(response, body);
          throw new Error('Request failed');
        }
        return body;
      });
    }).then(function(result) {
      showAdminToast(result.message || 'Permintaan reset diabaikan.', 'success');
      loadWarga(currentPage);
    }).catch(function(error) {
      if (error.message !== 'Request failed') {
        showAdminToast('Server tidak dapat dihubungi. Periksa koneksi Anda.', 'error');
      }
    });
  }

  tbody.addEventListener('click', function(event) {
    var button = event.target.closest('.btnResetSandi, .btnDismissReset');
    if (!button) return;
    var user = {
      id: button.getAttribute('data-id'),
      name: button.getAttribute('data-name'),
      phone: button.getAttribute('data-phone') || ''
    };
    if (button.classList.contains('btnDismissReset')) {
      showDismissConfirm(user, function() { dismissResetRequest(user); });
    } else {
      showConfirm(user, function() { resetPassword(user); });
    }
  });
  searchInput.addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() { loadWarga(1); }, 400);
  });
  filterAllButton.addEventListener('click', function() { setStatusFilter(''); });
  filterRequestsButton.addEventListener('click', function() { setStatusFilter('permintaan'); });
  prevButton.addEventListener('click', function() { if (currentPage > 1) loadWarga(currentPage - 1); });
  nextButton.addEventListener('click', function() { if (currentPage < lastPage) loadWarga(currentPage + 1); });
  document.querySelectorAll('[data-section="warga"],[data-tab-section="warga"]').forEach(function(button) {
    button.addEventListener('click', function() { loadWarga(1); });
  });
  setInterval(function() {
    var timeElements = tbody.querySelectorAll('.warga-request-time[data-iso]');
    if (!timeElements.length) return;
    timeElements.forEach(function(element) {
      element.textContent = relativeRequestTime(element.getAttribute('data-iso'));
    });
  }, 60000);

  var dialogStyles = document.createElement('style');
  dialogStyles.textContent = '.warga-password-dialog{width:min(92vw,520px);max-width:520px;padding:0;border:1px solid var(--adm-card-border,#e2e8f0);border-radius:16px;background:var(--adm-card-bg,#fff);color:var(--adm-text-body,#1e293b);box-shadow:0 24px 70px rgba(0,0,0,.28)}.warga-password-dialog::backdrop{background:rgba(15,23,42,.62)}.warga-password-panel{padding:1.5rem}.warga-password-title{margin:0 0 1rem;color:var(--adm-text-title,#094a74);font-size:1.25rem;font-weight:800}.warga-dialog-copy{margin:0;color:var(--adm-text-body,#1e293b);line-height:1.65}.warga-dialog-copy strong{color:var(--adm-text-title,#094a74)}.warga-dialog-actions{display:flex;justify-content:flex-end;gap:.65rem;margin-top:1.5rem;flex-wrap:wrap}.warga-password-box{padding:1rem;border:1px solid var(--adm-card-border,#e2e8f0);border-radius:10px;background:rgba(100,116,139,.08);text-align:center}.warga-temporary-password{font-family:ui-monospace,SFMono-Regular,Consolas,monospace;font-size:1.35rem;font-weight:800;letter-spacing:.1em;color:var(--adm-text-title,#094a74);user-select:all;overflow-wrap:anywhere}.warga-password-warning{margin:1rem 0 0;color:var(--adm-text-muted,#64748b);font-size:.92rem}.warga-result-actions{justify-content:space-between}.warga-result-actions button{flex:1}.warga-password-dialog button:focus-visible{outline:3px solid #f59e0b;outline-offset:2px}.warga-reset-requested td{background:rgba(255,194,11,.08)!important}.warga-request-marker{display:flex;align-items:center;gap:.45rem;flex-wrap:wrap;margin-top:.3rem}.warga-request-badge{display:inline-block;padding:.12rem .45rem;border-radius:20px;background:rgba(255,194,11,.22);color:var(--clr-orange,#9a6700);font-size:.72rem;font-weight:700}.warga-temp-badge{display:inline-block;padding:.12rem .45rem;border-radius:20px;background:rgba(59,130,246,.15);color:var(--adm-text-title,#094a74);font-size:.72rem;font-weight:700}.warga-request-time{color:var(--adm-text-muted,#64748b);font-size:.75rem}@media(max-width:520px){.warga-password-panel{padding:1.15rem}.warga-result-actions{flex-direction:column}.warga-result-actions button{width:100%}}';
  document.head.appendChild(dialogStyles);
  loadWarga(1);
})(); /* end Akun Warga IIFE */

/* ── Perangkat Desa CRUD ── */
(function () {
  'use strict';
  var API_BASE = (window.location.protocol === 'file:' || window.location.port === '5500')
    ? 'http://localhost:8000/api'
    : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');

  var tbody = document.querySelector('#tabelPerangkat tbody');
  if (!tbody) return;

  var modalEl    = document.getElementById('modalPerangkat');
  var modalTitle = document.getElementById('modalPerangkatTitle');
  var btnTambah  = document.getElementById('btnTambahPerangkat');
  var btnSimpan  = document.getElementById('btnSimpanPerangkat');

  var fId        = document.getElementById('perangkatEditId');
  var fNama      = document.getElementById('perangkatNama');
  var fJabatan   = document.getElementById('perangkatJabatan');
  var fUrutan    = document.getElementById('perangkatUrutan');
  var fFoto      = document.getElementById('perangkatFoto');
  var fHapusFoto = document.getElementById('perangkatHapusFoto');
  var previewW   = document.getElementById('perangkatFotoPreviewWrap');
  var previewImg = document.getElementById('perangkatFotoPreview');

  function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;').replace(/'/g,'&#39;');
  }
  function getToken() {
    try {
      var s = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (s) return JSON.parse(s).token || null;
    } catch(e){}
    return null;
  }
  function hdrs(json) {
    var h = { 'Accept': 'application/json' };
    if (json) h['Content-Type'] = 'application/json';
    var t = getToken(); if (t) h['Authorization'] = 'Bearer ' + t;
    return h;
  }

  var _data = [];

  function loadPerangkat() {
    tbody.innerHTML = '<tr class="empty-row text-center"><td colspan="5" class="py-4 text-muted">Memuat data...</td></tr>';
    fetch(API_BASE + '/perangkat-desa', { headers: hdrs(false) })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        _data = (res && Array.isArray(res.data)) ? res.data : [];
        renderTable();
      })
      .catch(function() {
        tbody.innerHTML = '<tr class="text-center"><td colspan="5" class="py-4 text-danger">Gagal memuat data.</td></tr>';
      });
  }

  function renderTable() {
    tbody.innerHTML = '';
    if (!_data.length) {
      tbody.innerHTML = '<tr class="empty-row text-center"><td colspan="5" class="py-4 text-muted">Belum ada data perangkat desa.</td></tr>';
      return;
    }
    _data.forEach(function(p) {
      var tr = document.createElement('tr');
      var safeSrc = p.foto ? (window.sanitizeSrc ? window.sanitizeSrc(p.foto) : p.foto) : '';
      var fotoTd = safeSrc
        ? '<img src="' + escapeHtml(safeSrc) + '" class="perangkat-thumb-circle" alt="' + escapeHtml(p.nama) + '" onerror="this.outerHTML=\'<i class=\\\'bi bi-person-circle perangkat-thumb-icon\\\'></i>\'">'
        : '<i class="bi bi-person-circle perangkat-thumb-icon"></i>';
      tr.innerHTML =
        '<td>' + fotoTd + '</td>' +
        '<td>' + escapeHtml(p.nama) + '</td>' +
        '<td>' + escapeHtml(p.jabatan) + '</td>' +
        '<td>' + p.sort_order + '</td>' +
        '<td class="text-end">' +
          '<button type="button" class="btn btn-sm btn-action btn-edit-perangkat" data-id="' + p.id + '" title="Edit"><i class="bi bi-pencil"></i></button>' +
          '<button type="button" class="btn btn-sm btn-action btn-hapus-perangkat" data-id="' + p.id + '" data-nama="' + escapeHtml(p.nama) + '" title="Hapus"><i class="bi bi-trash"></i></button>' +
        '</td>';
      tbody.appendChild(tr);
    });
  }

  // Delegated click on table
  tbody.addEventListener('click', function(e) {
    var btnE = e.target.closest('.btn-edit-perangkat');
    var btnH = e.target.closest('.btn-hapus-perangkat');

    if (btnE) {
      var id = parseInt(btnE.dataset.id);
      var item = _data.find(function(d) { return d.id === id; });
      if (item) openModal(item);
    }
    if (btnH) {
      var hId = btnH.dataset.id;
      var nama = btnH.dataset.nama;
      if (!confirm('Hapus perangkat desa "' + nama + '"? Data tidak bisa dikembalikan.')) return;
      btnH.disabled = true;
      fetch(API_BASE + '/perangkat-desa/' + hId, { method: 'DELETE', headers: hdrs(true) })
        .then(function(r) { return r.json().then(function(j) { return { r: r, j: j }; }); })
        .then(function(x) {
          if (x.r.ok) {
            showAdminToast('Perangkat desa berhasil dihapus.', 'success');
            loadPerangkat();
          } else {
            btnH.disabled = false;
            showAdminToast(x.j.message || 'Gagal menghapus.', 'error');
          }
        })
        .catch(function() { btnH.disabled = false; showAdminToast('Server tidak dapat dihubungi.', 'error'); });
    }
  });

  // Modal
  function resetModal() {
    fId.value = '';
    fNama.value = '';
    fJabatan.value = '';
    fUrutan.value = '';
    fFoto.value = '';
    fHapusFoto.checked = false;
    previewW.style.display = 'none';
    previewImg.src = '';
    clearErrors();
  }
  function clearErrors() {
    [fNama, fJabatan, fUrutan, fFoto].forEach(function(el) { el.classList.remove('is-invalid'); });
    document.querySelectorAll('#modalPerangkat .invalid-feedback').forEach(function(el) { el.textContent = ''; });
  }
  function setError(el, errEl, msg) {
    el.classList.add('is-invalid');
    document.getElementById(errEl).textContent = msg;
  }

  function openModal(item) {
    resetModal();
    if (item) {
      modalTitle.innerHTML = '<i class="bi bi-person-badge me-2" style="color:var(--clr-orange);"></i>Edit Perangkat Desa';
      fId.value = item.id;
      fNama.value = item.nama;
      fJabatan.value = item.jabatan;
      fUrutan.value = item.sort_order;
      if (item.foto) {
        previewW.style.display = '';
        var safeSrc = window.sanitizeSrc ? window.sanitizeSrc(item.foto) : item.foto;
        previewImg.src = safeSrc;
      }
    } else {
      modalTitle.innerHTML = '<i class="bi bi-person-badge me-2" style="color:var(--clr-orange);"></i>Tambah Perangkat Desa';
    }
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }

  btnTambah.addEventListener('click', function() { openModal(null); });

  modalEl.addEventListener('hidden.bs.modal', function() { resetModal(); });

  // Validasi & Simpan
  btnSimpan.addEventListener('click', function() {
    clearErrors();
    var valid = true;
    var nama = fNama.value.trim();
    var jabatan = fJabatan.value.trim();
    var urutanRaw = fUrutan.value.trim();
    var file = fFoto.files[0] || null;

    if (!nama || nama.length < 3) {
      setError(fNama, 'perangkatNamaErr', 'Nama minimal 3 karakter.');
      valid = false;
    } else if (nama.length > 100) {
      setError(fNama, 'perangkatNamaErr', 'Nama maksimal 100 karakter.');
      valid = false;
    }
    if (!jabatan || jabatan.length < 2) {
      setError(fJabatan, 'perangkatJabatanErr', 'Jabatan minimal 2 karakter.');
      valid = false;
    } else if (jabatan.length > 100) {
      setError(fJabatan, 'perangkatJabatanErr', 'Jabatan maksimal 100 karakter.');
      valid = false;
    }
    if (urutanRaw !== '') {
      var urutanNum = parseInt(urutanRaw, 10);
      if (isNaN(urutanNum) || urutanNum < 0 || urutanNum > 9999 || String(urutanNum) !== urutanRaw) {
        setError(fUrutan, 'perangkatUrutanErr', 'Urutan harus bilangan bulat 0–9999.');
        valid = false;
      }
    }
    if (file) {
      var ext = file.name.split('.').pop().toLowerCase();
      if (['jpg','jpeg','png','webp'].indexOf(ext) === -1) {
        setError(fFoto, 'perangkatFotoErr', 'Format gambar harus JPG, PNG, atau WebP.');
        valid = false;
      } else if (file.size > 2 * 1024 * 1024) {
        setError(fFoto, 'perangkatFotoErr', 'Ukuran gambar maksimal 2 MB.');
        valid = false;
      }
    }
    if (!valid) return;

    var fd = new FormData();
    fd.append('nama', nama);
    fd.append('jabatan', jabatan);
    if (urutanRaw !== '') fd.append('sort_order', urutanRaw);
    if (file) fd.append('foto', file);
    if (fId.value && fHapusFoto.checked) fd.append('hapus_foto', '1');

    var editId = fId.value;
    var url = editId ? (API_BASE + '/perangkat-desa/' + editId) : (API_BASE + '/perangkat-desa');

    btnSimpan.disabled = true;
    var h = hdrs(false);
    // Don't set Content-Type for FormData
    fetch(url, { method: 'POST', headers: h, body: fd })
      .then(function(r) { return r.json().then(function(j) { return { r: r, j: j }; }); })
      .then(function(x) {
        btnSimpan.disabled = false;
        if (x.r.ok) {
          bootstrap.Modal.getOrCreateInstance(modalEl).hide();
          showAdminToast(editId ? 'Data perangkat desa berhasil diperbarui.' : 'Perangkat desa berhasil ditambahkan.', 'success');
          loadPerangkat();
        } else if (x.r.status === 422 && x.j.errors) {
          var errs = x.j.errors;
          if (errs.nama)      setError(fNama,    'perangkatNamaErr',    errs.nama[0]);
          if (errs.jabatan)   setError(fJabatan,  'perangkatJabatanErr', errs.jabatan[0]);
          if (errs.sort_order) setError(fUrutan,  'perangkatUrutanErr',  errs.sort_order[0]);
          if (errs.foto)      setError(fFoto,     'perangkatFotoErr',    errs.foto[0]);
        } else if (x.r.status === 401) {
          showAdminToast('Sesi berakhir, silakan login ulang.', 'error');
        } else if (x.r.status === 403) {
          showAdminToast('Akses ditolak.', 'error');
        } else {
          showAdminToast(x.j.message || 'Gagal menyimpan.', 'error');
        }
      })
      .catch(function() { btnSimpan.disabled = false; showAdminToast('Server tidak dapat dihubungi.', 'error'); });
  });

  // Load on nav click & initial
  document.querySelectorAll('[data-section="perangkat"],[data-tab-section="perangkat"]').forEach(function(btn) {
    btn.addEventListener('click', function() { loadPerangkat(); });
  });
  loadPerangkat();
})(); /* end Perangkat Desa IIFE */
</script>
<script src="assets/js/utils.js"></script>
<script src="assets/js/auth.js"></script>
</body>
</html>
