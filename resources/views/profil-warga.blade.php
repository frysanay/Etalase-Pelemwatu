<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Warga — EtalasePelemwatu</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/profil-warga.css">
  <script src="assets/js/utils.js"></script>
</head>
<body class="pw-page-body">

<!-- NAVBAR (Publik — Tidak Diubah) -->
<header id="siteHeader">
  <nav class="navbar navbar-expand-lg" id="mainNavbar">
    <div class="container">
      <a class="navbar-brand-wrap" href="/">
        <img class="brand-logo" src="assets/img/logo-desa.png" alt="Logo" data-site-logo>
        <div class="brand-text-wrap">
          <span class="brand-name">EtalasePelemwatu</span>
          <span class="brand-sub">Desa Pelemwatu</span>
        </div>
      </a>
      <button class="navbar-toggler ms-auto me-2" type="button" data-bs-toggle="collapse" data-bs-target="#navMenuProfil">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenuProfil">
        <ul class="navbar-nav mx-auto gap-1">
          <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="/#katalog">Katalog</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0 ms-lg-2">
          <div class="pw-notification-wrap" id="wargaNotificationWrap" style="display:none;">
            <button type="button" class="pw-notification-bell" id="wargaNotificationBell" aria-label="Notifikasi" aria-expanded="false" aria-controls="wargaNotificationPanel">
              <i class="bi bi-bell"></i>
              <span class="pw-notification-badge" id="wargaNotificationBadge" style="display:none;"></span>
            </button>
            <div class="pw-notification-panel" id="wargaNotificationPanel" role="region" aria-label="Notifikasi warga" hidden>
              <div class="pw-notification-header">Notifikasi</div>
              <div class="pw-notification-list" id="wargaNotificationList" aria-live="polite"></div>
              <button type="button" class="pw-notification-read-all" id="wargaNotificationReadAll">Tandai semua dibaca</button>
            </div>
          </div>
          <div id="navWargaWrap"></div>
          <a href="/daftar-potensi" class="nav-link btn-nav-daftar" id="navBtnDaftar">
            Daftarkan Potensi
            <span class="nav-cta-arrow"><i class="bi bi-arrow-up-right"></i></span>
          </a>
        </div>
      </div>
    </div>
  </nav>
</header>

<!-- MAIN FLOATING CARD WRAPPER -->
<main class="pw-container">
  <div class="pw-card-main">
    
    <!-- BANNER COVER & OVERLAPPING AVATAR -->
    <div class="pw-cover-wrapper">
      <div class="pw-cover"></div>
      <div class="pw-avatar-wrap" id="avatarWrap">
        <span class="pw-avatar-initial">W</span>
      </div>
    </div>

    <!-- USER IDENTITY & TOP ACTIONS -->
    <div class="pw-identity-section">
      <div class="pw-identity-main">
        <div class="pw-name-badge-row">
          <h1 class="pw-profile-name" id="profileName">Memuat...</h1>
        </div>
        <div class="pw-profile-sub">
          <span class="pw-sub-item" id="profilePhone"><i class="bi bi-telephone"></i> -</span>
          <span class="text-muted d-none d-sm-inline">&bull;</span>
          <span class="pw-sub-item text-muted"><i class="bi bi-geo-alt"></i> Desa Pelemwatu, Menganti, Gresik</span>
        </div>
      </div>
      <div class="pw-identity-actions">
        <a href="/#katalog" class="pw-btn-secondary pw-btn-sm" title="Jelajahi Katalog Potensi">
          <i class="bi bi-grid-fill me-1"></i> Lihat Katalog
        </a>
      </div>
    </div>

    <!-- STATISTICS ROW (Separated by Thin Vertical Dividers) -->
    <div class="pw-stats-row">
      <div class="pw-stat-col">
        <div class="pw-stat-label">Potensi Terdaftar</div>
        <div class="pw-stat-val"><span id="statPotensiCount">0</span> Usaha</div>
      </div>
      <div class="pw-stat-divider"></div>
      <div class="pw-stat-col">
        <div class="pw-stat-label">Nomor WhatsApp</div>
        <div class="pw-stat-val" id="statPhone">-</div>
      </div>
      <div class="pw-stat-divider"></div>
      <div class="pw-stat-col">
        <div class="pw-stat-label">Email Terdaftar</div>
        <div class="pw-stat-val" id="statEmail">-</div>
      </div>
      <div class="pw-stat-divider"></div>
      <div class="pw-stat-col">
        <div class="pw-stat-label">Status Warga</div>
        <div class="pw-stat-val" style="color:var(--pw-green);">
          <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi
        </div>
      </div>
    </div>

    <!-- SEGMENTED CONTROL / PILL TABS -->
    <div class="pw-tabs-wrapper">
      <ul class="nav nav-pills pw-segmented-tabs" id="profilTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="tab-profil-btn" data-bs-toggle="tab" data-bs-target="#tab-profil" type="button" role="tab">
            <i class="bi bi-person-gear"></i> Profil Saya
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="tab-potensi-btn" data-bs-toggle="tab" data-bs-target="#tab-potensi" type="button" role="tab">
            <i class="bi bi-shop"></i> Potensi Saya
            <span class="pw-tab-badge" id="potensiCount" style="display:none;"></span>
          </button>
        </li>
      </ul>
    </div>

    <!-- TAB CONTENTS -->
    <div class="tab-content pw-tab-content">

      <!-- TAB: PROFIL (Settings Rows Layout) -->
      <div class="tab-pane fade show active" id="tab-profil" role="tabpanel">

        <!-- Row 1: Data Profil -->
        <div class="pw-settings-row">
          <div class="pw-settings-info">
            <h3 class="pw-settings-title"><i class="bi bi-person-vcard me-1 text-primary"></i> Data Profil</h3>
            <p class="pw-settings-desc">
              Informasi identitas warga. Nama lengkap dan kontak aktif akan memudahkan pembeli dan warga desa menghubungi Anda.
            </p>
          </div>
          <div class="pw-settings-form">
            <div class="alert-inline error" id="editAlert">
              <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
              <span id="editAlertMsg"></span>
            </div>
            <div class="alert-inline success" id="editSuccess">
              <i class="bi bi-check-circle-fill flex-shrink-0"></i>
              <span>Profil berhasil diperbarui.</span>
            </div>
            <form id="formEditProfil">
              <div class="mb-3">
                <label class="pw-label" for="editNama">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control pw-input" id="editNama" maxlength="100" placeholder="Masukkan nama lengkap">
              </div>
              <div class="mb-3">
                <label class="pw-label" for="editPhone">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                <input type="tel" class="form-control pw-input" id="editPhone" maxlength="20" inputmode="tel" placeholder="Contoh: 081234567890">
              </div>
              <div class="mb-4">
                <label class="pw-label" for="editEmail">Alamat Email <span class="pw-hint">(opsional)</span></label>
                <input type="email" class="form-control pw-input" id="editEmail" maxlength="100" placeholder="nama@email.com">
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" class="pw-btn-primary" id="btnSaveProfil">
                  Simpan Perubahan
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="pw-row-divider"></div>

        <!-- Row 2: Keamanan Akun & Password -->
        <div class="pw-settings-row">
          <div class="pw-settings-info">
            <h3 class="pw-settings-title"><i class="bi bi-shield-lock me-1 text-primary"></i> Keamanan Akun</h3>
            <p class="pw-settings-desc">
              Pastikan akun Anda terlindungi dengan menggunakan kata sandi unik minimal 8 karakter.
            </p>
          </div>
          <div class="pw-settings-form">
            <div class="alert-inline error" id="passAlert">
              <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
              <span id="passAlertMsg"></span>
            </div>
            <div class="alert-inline success" id="passSuccess">
              <i class="bi bi-check-circle-fill flex-shrink-0"></i>
              <span>Password berhasil diperbarui.</span>
            </div>
            <form id="formPassword">
              <div class="mb-3">
                <label class="pw-label" for="passLama">Password Lama <span class="text-danger">*</span></label>
                <div class="position-relative">
                  <input type="password" class="form-control pw-input pe-5" id="passLama" maxlength="100" placeholder="Masukkan password saat ini">
                  <button type="button" class="pw-eye-btn" onclick="togglePasswordVisibility('passLama', this)" aria-label="Toggle password">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
              </div>
              <div class="mb-3">
                <label class="pw-label" for="passBaru">Password Baru <span class="text-danger">*</span> <span class="pw-hint">(min. 8 karakter)</span></label>
                <div class="position-relative">
                  <input type="password" class="form-control pw-input pe-5" id="passBaru" maxlength="100" placeholder="Masukkan password baru">
                  <button type="button" class="pw-eye-btn" onclick="togglePasswordVisibility('passBaru', this)" aria-label="Toggle password">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
              </div>
              <div class="mb-4">
                <label class="pw-label" for="passBaruConfirm">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                <div class="position-relative">
                  <input type="password" class="form-control pw-input pe-5" id="passBaruConfirm" maxlength="100" placeholder="Ulangi password baru">
                  <button type="button" class="pw-eye-btn" onclick="togglePasswordVisibility('passBaruConfirm', this)" aria-label="Toggle password">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" class="pw-btn-secondary" id="btnSavePass">
                  Perbarui Password
                </button>
              </div>
            </form>
          </div>
        </div>

      </div><!-- /tab-profil -->

      <!-- TAB: POTENSI SAYA -->
      <div class="tab-pane fade" id="tab-potensi" role="tabpanel">
        <div id="potensi" class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h3 class="pw-settings-title mb-1"><i class="bi bi-shop me-1 text-primary"></i> Daftar Potensi Saya</h3>
            <p class="pw-settings-desc mb-0">Kelola usaha, produk, jasa, atau hunian yang telah Anda daftarkan di desa.</p>
          </div>
          <a id="btnTambahUsaha" href="/daftar-potensi" class="pw-btn-primary pw-btn-sm" style="display:none;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Usaha Baru
          </a>
        </div>

        <div id="potensiLoadingState" class="text-center py-5">
          <div class="spinner-sm"></div> <span style="color:#64748B;font-size:.9rem;margin-left:.6rem;">Memuat data potensi...</span>
        </div>
        
        <div id="potensiEmptyState" class="pw-empty-state" style="display:none;">
          <div class="pw-empty-icon">
            <i class="bi bi-shop-window"></i>
          </div>
          <h4 class="pw-empty-title">Belum Ada Potensi Terdaftar</h4>
          <p class="pw-empty-desc">
            Daftarkan usaha, jasa, produk kuliner, atau hunian Anda agar warga dan tamu desa dapat dengan mudah menemukannya di katalog digital.
          </p>
          <a href="/daftar-potensi" class="pw-btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Daftarkan Sekarang
          </a>
        </div>

        <div id="potensiList" class="d-flex flex-column gap-3"></div>
      </div><!-- /tab-potensi -->

    </div><!-- /tab-content -->

  </div>
</main>

<!-- MODAL EDIT POTENSI (Struktur & ID Utuh Sesuai Aslinya) -->
<div class="modal fade" id="modalEditPotensi" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="border-radius:24px;border:1px solid #E2E8F0;box-shadow:0 12px 36px rgba(9,74,116,.15);">
      <div class="modal-header" style="border-bottom:1px solid #E2E8F0;padding:1.25rem 1.5rem;">
        <h5 class="modal-title fw-bold" style="color:var(--pw-blue);font-size:1.15rem;">
          <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Data Potensi
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="alert-inline error" id="editPotensiAlert" style="margin-bottom:1rem;">
          <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i><span id="editPotensiAlertMsg"></span>
        </div>
        <input type="hidden" id="editPotensiId">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="pw-label">Nama Potensi <span class="text-danger">*</span></label>
            <input type="text" class="form-control pw-input" id="epNama" maxlength="100">
          </div>
          <div class="col-md-6">
            <label class="pw-label">Kategori</label>
            <select class="form-select pw-input" id="epKategori"><option value="">-- Pilih --</option></select>
          </div>
          <div class="col-12">
            <label class="pw-label">Deskripsi <span class="text-danger">*</span></label>
            <textarea class="form-control pw-input" id="epDeskripsi" rows="4" maxlength="1000" style="height:auto !important;border-radius:14px !important;"></textarea>
            <div class="form-text" style="font-size:.78rem;">Minimal 20 karakter.</div>
          </div>
          <div class="col-md-6">
            <label class="pw-label">Nomor Telepon / WA <span class="text-danger">*</span></label>
            <input type="tel" class="form-control pw-input" id="epWa" maxlength="20" inputmode="tel">
          </div>
          <div class="col-md-6">
            <label class="pw-label">Jenis / Subkategori</label>
            <input type="text" class="form-control pw-input" id="epJenis" maxlength="100">
          </div>
          <div class="col-12">
            <label class="pw-label">Alamat / Lokasi Usaha</label>
            <input type="text" class="form-control pw-input" id="epLokasi" maxlength="255">
          </div>
          <div class="col-md-6">
            <label class="pw-label">Jam Operasional</label>
            <input type="text" class="form-control pw-input" id="epJam" maxlength="100">
          </div>
          <div class="col-12">
            <label class="pw-label">Foto Baru <span class="pw-hint">(opsional, ganti semua foto lama)</span></label>
            <input type="file" class="form-control pw-input" id="epFoto" accept="image/jpeg,image/jpg,image/png,image/webp" multiple style="padding-top:.45rem;">
            <div class="form-text" style="font-size:.78rem;">Maks. 3 foto, 2 MB per foto. JPG/PNG/WebP.</div>
          </div>
          <div class="col-12" id="currentPhotoWrap" style="display:none;">
            <label class="pw-label">Foto Saat Ini</label>
            <div id="currentPhotos" class="d-flex gap-2 flex-wrap"></div>
            <div class="form-text" style="font-size:.78rem;">Klik × untuk hapus foto individual.</div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top:1px solid #E2E8F0;padding:1rem 1.5rem;gap:.5rem;">
        <button type="button" class="pw-btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="pw-btn-primary" id="btnSavePotensi">
          Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</div>

<script src="assets/js/warga-auth.js"></script>
<script>
'use strict';
var API_BASE = window.epWarga ? window.epWarga.apiBase : '/api';

/* ── Guard: redirect jika belum login (warga-auth.js sudah handle, ini fallback) ── */
if (!window.epWarga || !window.epWarga.isLoggedIn()) {
  window.location.replace('/register?next=profil-warga');
}

var currentUser = window.epWarga.getUser();
var categories  = [];

/* ── Toggle password eye ── */
function togglePasswordVisibility(id, btn) {
  var inp = document.getElementById(id);
  if (!inp) return;
  var isPass = inp.type === 'password';
  inp.type = isPass ? 'text' : 'password';
  var icon = btn.querySelector('i');
  if (icon) {
    icon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
  }
}

/* ── Render header profil ── */
function renderProfileHeader() {
  var name = currentUser.name || 'Warga';
  var initial = name.trim().charAt(0).toUpperCase() || 'W';
  var avatarWrap = document.getElementById('avatarWrap');
  if (avatarWrap) {
    if (currentUser.avatar || currentUser.photo) {
      avatarWrap.innerHTML = '<img src="' + sanitizeSrc(currentUser.avatar || currentUser.photo) + '" alt="' + escapeHtml(name) + '" class="pw-avatar-img">';
    } else {
      avatarWrap.innerHTML = '<span class="pw-avatar-initial">' + escapeHtml(initial) + '</span>';
    }
  }

  var pName = document.getElementById('profileName');
  if (pName) pName.textContent = name;
  var pPhone = document.getElementById('profilePhone');
  if (pPhone) pPhone.innerHTML = '<i class="bi bi-telephone me-1"></i> ' + escapeHtml(currentUser.phone || '-');

  var sPhone = document.getElementById('statPhone');
  if (sPhone) sPhone.textContent = currentUser.phone || '-';
  var sEmail = document.getElementById('statEmail');
  if (sEmail) sEmail.textContent = currentUser.email || 'Belum diatur';

  var eNama = document.getElementById('editNama');
  if (eNama) eNama.value = currentUser.name || '';
  var ePhone = document.getElementById('editPhone');
  if (ePhone) ePhone.value = currentUser.phone || '';
  var eEmail = document.getElementById('editEmail');
  if (eEmail) eEmail.value = currentUser.email || '';
}

/* ── Alert helpers ── */
function showInlineAlert(id, msg) {
  var el = document.getElementById(id);
  var msgEl = document.getElementById(id + 'Msg');
  if (el) el.classList.add('show');
  if (msgEl) msgEl.textContent = msg;
}
function hideInlineAlert(id) {
  var el = document.getElementById(id); if (el) el.classList.remove('show');
}

/* ── API helper ── */
async function apiCall(method, path, body, isJson, skipUnauthorizedLogout) {
  var token = window.epWarga.getToken();
  var headers = { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token };
  var opts = { method: method, headers: headers };
  if (body) {
    if (isJson !== false && !(body instanceof FormData)) {
      headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(body);
    } else {
      opts.body = body;
    }
  }
  var res = await fetch(API_BASE + path, opts);
  if (res.status === 401 && !skipUnauthorizedLogout) { window.epWarga.logout(); return null; }
  return { status: res.status, ok: res.ok, data: await res.json() };
}

/* ── Edit profil ── */
document.getElementById('formEditProfil').addEventListener('submit', async function(e) {
  e.preventDefault();
  hideInlineAlert('editAlert');
  hideInlineAlert('editSuccess');

  var nama  = document.getElementById('editNama').value.trim();
  var phone = document.getElementById('editPhone').value.trim().replace(/[\s\-()]/g,'').replace(/^\+?62(?=8)/,'0');
  var email = document.getElementById('editEmail').value.trim().toLowerCase() || null;

  if (!nama)  return showInlineAlert('editAlert', 'Nama wajib diisi.');
  if (!phone || !/^08[1-9][0-9]{7,10}$/.test(phone)) return showInlineAlert('editAlert', 'Nomor HP tidak valid.');

  document.getElementById('btnSaveProfil').disabled = true;
  var res = await apiCall('POST', '/warga/profile', { name: nama, phone: phone, email: email });
  document.getElementById('btnSaveProfil').disabled = false;

  if (!res) return;
  if (res.ok) {
    var newUser = Object.assign({}, currentUser, { name: nama, phone: phone, email: email });
    window.epWarga.saveSession(window.epWarga.getToken(), newUser);
    currentUser = newUser;
    renderProfileHeader();
    document.getElementById('editSuccess').classList.add('show');
    setTimeout(function() { hideInlineAlert('editSuccess'); }, 3000);
  } else {
    var msg = res.data.message || 'Gagal menyimpan.';
    if (res.data.errors) {
      var k = Object.keys(res.data.errors)[0];
      if (k) msg = res.data.errors[k][0];
    }
    showInlineAlert('editAlert', msg);
  }
});

/* ── Ganti password ── */
document.getElementById('formPassword').addEventListener('submit', async function(e) {
  e.preventDefault();
  hideInlineAlert('passAlert');
  hideInlineAlert('passSuccess');

  var lama   = document.getElementById('passLama').value;
  var baru   = document.getElementById('passBaru').value;
  var konfirm = document.getElementById('passBaruConfirm').value;

  if (!lama) return showInlineAlert('passAlert', 'Password lama wajib diisi.');
  if (!baru || baru.length < 8) return showInlineAlert('passAlert', 'Password baru minimal 8 karakter.');
  if (baru !== konfirm) return showInlineAlert('passAlert', 'Konfirmasi password tidak cocok.');

  document.getElementById('btnSavePass').disabled = true;
  var res = await apiCall('PUT', '/warga/password', {
    current_password: lama, password: baru, password_confirmation: konfirm
  });
  document.getElementById('btnSavePass').disabled = false;

  if (!res) return;
  if (res.ok) {
    document.getElementById('formPassword').reset();
    document.getElementById('passSuccess').classList.add('show');
    setTimeout(function() { hideInlineAlert('passSuccess'); }, 3000);
  } else {
    var msg = res.data.message || 'Gagal.';
    if (res.data.errors) {
      var k = Object.keys(res.data.errors)[0];
      if (k) msg = res.data.errors[k][0];
    }
    showInlineAlert('passAlert', msg);
  }
});

/* ── Wajib ganti sandi sementara ── */
var mustChangePasswordDialog = null;
var mustChangePasswordCleared = false;

function showMustChangePasswordDialog() {
  if (mustChangePasswordDialog) return;
  var notificationBell = document.getElementById('wargaNotificationBell');
  var notificationPanel = document.getElementById('wargaNotificationPanel');
  if (notificationBell) {
    notificationBell.disabled = true;
    notificationBell.setAttribute('aria-expanded', 'false');
  }
  if (notificationPanel) notificationPanel.hidden = true;

  if (!document.getElementById('pw-force-password-style')) {
    var style = document.createElement('style');
    style.id = 'pw-force-password-style';
    style.textContent = [
      '#pw-force-password-overlay{position:fixed;inset:0;z-index:100000;background:rgba(0,0,0,.62);display:flex;align-items:center;justify-content:center;padding:1rem;overflow-y:auto;}',
      '#pw-force-password-dialog{box-sizing:border-box;width:100%;max-width:480px;max-height:calc(100vh - 2rem);overflow-y:auto;padding:1.75rem 1.5rem;background:var(--pw-card-bg,#fff);border:1px solid var(--pw-card-border,#E8EEF5);border-radius:20px;box-shadow:0 12px 40px rgba(0,0,0,.24);}',
      '#pw-force-password-dialog h2{margin:0 0 .65rem;color:var(--pw-text-title,#0F172A);font-size:1.25rem;font-weight:700;text-align:center;}',
      '#pw-force-password-dialog .pw-force-intro{margin:0 0 1.25rem;color:var(--pw-text-body,#334155);font-size:.9rem;line-height:1.55;text-align:center;}',
      '#pw-force-password-dialog .pw-force-field{margin-bottom:1rem;}',
      '#pw-force-password-dialog .pw-force-label{display:block;margin-bottom:.4rem;color:var(--pw-text-title,#0F172A);font-size:.86rem;font-weight:600;}',
      '#pw-force-password-dialog .pw-force-input-wrap{position:relative;}',
      '#pw-force-password-dialog .pw-force-input{width:100%;padding-right:3rem;}',
      '#pw-force-password-dialog .pw-force-eye{position:absolute;top:50%;right:.65rem;transform:translateY(-50%);padding:.25rem;background:none;border:0;color:var(--pw-text-muted,#64748B);cursor:pointer;}',
      '#pw-force-password-dialog .pw-force-eye:focus-visible,#pw-force-password-dialog button:focus-visible{outline:3px solid var(--pw-orange-ring,rgba(242,99,15,.3));outline-offset:2px;}',
      '#pw-force-password-error{display:none;margin:0 0 1rem;padding:.7rem .85rem;border:1px solid rgba(239,68,68,.25);border-radius:10px;background:var(--pw-red-soft,rgba(239,68,68,.1));color:var(--pw-red,#EF4444);font-size:.85rem;line-height:1.45;}',
      '#pw-force-password-actions{display:flex;justify-content:center;gap:.75rem;flex-wrap:wrap;}',
      '#pw-force-password-actions button{min-width:150px;}',
      '@media(max-width:480px){#pw-force-password-dialog{padding:1.4rem 1.1rem;border-radius:16px;}#pw-force-password-actions{flex-direction:column-reverse;gap:.6rem;}#pw-force-password-actions button{width:100%;}}'
    ].join('');
    document.head.appendChild(style);
  }

  var returnFocus = document.activeElement;
  var previousOverflow = document.body.style.overflow;
  var inertStates = [];
  var overlay = document.createElement('div');
  overlay.id = 'pw-force-password-overlay';
  overlay.setAttribute('role', 'alertdialog');
  overlay.setAttribute('aria-modal', 'true');
  overlay.setAttribute('aria-labelledby', 'pw-force-password-title');
  overlay.setAttribute('aria-describedby', 'pw-force-password-description');

  var dialog = document.createElement('section');
  dialog.id = 'pw-force-password-dialog';
  var title = document.createElement('h2');
  title.id = 'pw-force-password-title';
  title.textContent = 'Ganti Sandi Sementara';
  var description = document.createElement('p');
  description.id = 'pw-force-password-description';
  description.className = 'pw-force-intro';
  description.textContent = 'Anda masuk memakai sandi sementara dari admin desa. Demi keamanan akun, buat sandi baru sebelum melanjutkan.';

  var form = document.createElement('form');
  form.id = 'pw-force-password-form';
  form.noValidate = true;
  var error = document.createElement('div');
  error.id = 'pw-force-password-error';
  error.setAttribute('role', 'alert');
  error.setAttribute('aria-live', 'assertive');

  function addPasswordField(id, labelText, placeholder) {
    var field = document.createElement('div');
    field.className = 'pw-force-field';
    var label = document.createElement('label');
    label.className = 'pw-force-label';
    label.htmlFor = id;
    label.textContent = labelText;
    var inputWrap = document.createElement('div');
    inputWrap.className = 'pw-force-input-wrap';
    var input = document.createElement('input');
    input.type = 'password';
    input.id = id;
    input.className = 'form-control pw-input pw-force-input';
    input.maxLength = 100;
    input.autocomplete = 'new-password';
    input.placeholder = placeholder;
    var eye = document.createElement('button');
    eye.type = 'button';
    eye.className = 'pw-force-eye';
    eye.setAttribute('aria-label', 'Tampilkan sandi');
    var eyeIcon = document.createElement('i');
    eyeIcon.className = 'bi bi-eye';
    eye.appendChild(eyeIcon);
    eye.addEventListener('click', function() {
      var isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      eyeIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
      eye.setAttribute('aria-label', isPassword ? 'Sembunyikan sandi' : 'Tampilkan sandi');
    });
    inputWrap.appendChild(input);
    inputWrap.appendChild(eye);
    field.appendChild(label);
    field.appendChild(inputWrap);
    form.appendChild(field);
    return input;
  }

  var currentPassword = addPasswordField('pw-force-current-password', 'Sandi sementara', 'Masukkan sandi saat ini');
  var newPassword = addPasswordField('pw-force-new-password', 'Sandi baru (min. 8 karakter)', 'Buat sandi baru');
  var confirmPassword = addPasswordField('pw-force-confirm-password', 'Konfirmasi sandi baru', 'Ulangi sandi baru');
  currentPassword.autocomplete = 'current-password';
  var actions = document.createElement('div');
  actions.id = 'pw-force-password-actions';
  var logoutButton = document.createElement('button');
  logoutButton.type = 'button';
  logoutButton.className = 'pw-btn-secondary';
  logoutButton.textContent = 'Keluar';
  var submitButton = document.createElement('button');
  submitButton.type = 'submit';
  submitButton.className = 'pw-btn-primary';
  submitButton.textContent = 'Simpan Sandi Baru';
  actions.appendChild(logoutButton);
  actions.appendChild(submitButton);
  form.appendChild(error);
  form.appendChild(actions);
  dialog.appendChild(title);
  dialog.appendChild(description);
  dialog.appendChild(form);
  overlay.appendChild(dialog);
  document.body.appendChild(overlay);

  Array.prototype.forEach.call(document.body.children, function(child) {
    if (child === overlay) return;
    inertStates.push({
      element: child,
      inert: child.hasAttribute('inert'),
      ariaHidden: child.getAttribute('aria-hidden')
    });
    child.setAttribute('inert', '');
    child.setAttribute('aria-hidden', 'true');
  });
  document.body.style.overflow = 'hidden';

  var closed = false;
  var state = { close: closeDialog };
  mustChangePasswordDialog = state;

  function closeDialog() {
    if (closed) return;
    closed = true;
    document.removeEventListener('keydown', onKeyDown, true);
    overlay.removeEventListener('click', onBackdropClick);
    form.removeEventListener('submit', onSubmit);
    logoutButton.removeEventListener('click', onLogout);
    currentPassword.value = '';
    newPassword.value = '';
    confirmPassword.value = '';
    if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
    inertStates.forEach(function(saved) {
      if (!saved.inert) saved.element.removeAttribute('inert');
      if (saved.ariaHidden === null) saved.element.removeAttribute('aria-hidden');
      else saved.element.setAttribute('aria-hidden', saved.ariaHidden);
    });
    document.body.style.overflow = previousOverflow;
    if (mustChangePasswordDialog === state) mustChangePasswordDialog = null;
    if (notificationBell) notificationBell.disabled = false;
    if (returnFocus && typeof returnFocus.focus === 'function') returnFocus.focus();
  }

  function showError(message) {
    error.textContent = message;
    error.style.display = 'block';
  }

  function onBackdropClick(event) {
    if (event.target === overlay) event.preventDefault();
  }

  function onKeyDown(event) {
    if (event.key === 'Escape') {
      event.preventDefault();
      event.stopPropagation();
      return;
    }
    if (event.key !== 'Tab') return;
    var focusable = dialog.querySelectorAll('input:not(:disabled),button:not(:disabled)');
    if (!focusable.length) return;
    var currentIndex = Array.prototype.indexOf.call(focusable, document.activeElement);
    var nextIndex;
    if (currentIndex === -1) nextIndex = event.shiftKey ? focusable.length - 1 : 0;
    else nextIndex = (currentIndex + (event.shiftKey ? -1 : 1) + focusable.length) % focusable.length;
    event.preventDefault();
    focusable[nextIndex].focus();
  }

  function onLogout() {
    closeDialog();
    window.epWarga.logout();
  }

  async function onSubmit(event) {
    event.preventDefault();
    error.textContent = '';
    error.style.display = 'none';
    var current = currentPassword.value;
    var next = newPassword.value;
    var confirmation = confirmPassword.value;
    if (!current || !next || !confirmation) return showError('Semua kolom sandi wajib diisi.');
    if (next.length < 8) return showError('Sandi baru minimal 8 karakter.');
    if (next !== confirmation) return showError('Konfirmasi sandi baru tidak cocok.');
    if (next === current) return showError('Sandi baru harus berbeda dari sandi sementara.');

    submitButton.disabled = true;
    submitButton.textContent = 'Menyimpan...';
    try {
      var response = await apiCall('PUT', '/warga/password', {
        current_password: current,
        password: next,
        password_confirmation: confirmation
      }, true, true);
      if (closed) return;
      if (!response) {
        showError('Permintaan gagal. Coba lagi.');
      } else if (response.status === 401) {
        closeDialog();
        window.epWarga.clearSession();
        window.location.replace('/register?tab=masuk');
        return;
      } else if (response.ok && response.data && response.data.status === 'success') {
        mustChangePasswordCleared = true;
        currentUser = Object.assign({}, currentUser, { must_change_password: false });
        window.epWarga.saveSession(window.epWarga.getToken(), currentUser);
        closeDialog();
        var successText = document.querySelector('#passSuccess span');
        if (successText) successText.textContent = 'Sandi berhasil diperbarui.';
        document.getElementById('passSuccess').classList.add('show');
        setTimeout(function() { hideInlineAlert('passSuccess'); }, 3000);
        loadWargaNotifications();
        return;
      } else if (response.status === 429) {
        showError((response.data && response.data.message) || 'Terlalu banyak permintaan. Coba lagi nanti.');
      } else {
        var responseData = response.data || {};
        var message = responseData.message || 'Gagal memperbarui sandi.';
        if (responseData.errors) {
          var keys = Object.keys(responseData.errors);
          if (keys.length && responseData.errors[keys[0]] && responseData.errors[keys[0]][0]) {
            message = responseData.errors[keys[0]][0];
          }
        }
        showError(message);
      }
    } catch (requestError) {
      if (!closed) showError('Server tidak dapat dihubungi. Coba lagi.');
    } finally {
      if (!closed) {
        submitButton.disabled = false;
        submitButton.textContent = 'Simpan Sandi Baru';
      }
    }
  }

  document.addEventListener('keydown', onKeyDown, true);
  overlay.addEventListener('click', onBackdropClick);
  form.addEventListener('submit', onSubmit);
  logoutButton.addEventListener('click', onLogout);
  currentPassword.focus();
}

async function refreshWargaPasswordStatus() {
  if (!window.epWarga || !window.epWarga.isLoggedIn()) return;
  if (currentUser && currentUser.must_change_password === true) showMustChangePasswordDialog();
  try {
    var response = await apiCall('GET', '/warga/profile', null, true, true);
    if (!response) return;
    if (response.status === 401) {
      if (mustChangePasswordDialog) mustChangePasswordDialog.close();
      window.epWarga.clearSession();
      window.location.replace('/register?tab=masuk');
      return;
    }
    if (!response.ok || !response.data || response.data.status !== 'success' || !response.data.data) return;
    if (mustChangePasswordCleared) return;
    currentUser = Object.assign({}, currentUser, response.data.data);
    window.epWarga.saveSession(window.epWarga.getToken(), currentUser);
    renderProfileHeader();
    if (currentUser.must_change_password === true) showMustChangePasswordDialog();
    else {
      if (mustChangePasswordDialog) mustChangePasswordDialog.close();
      loadWargaNotifications();
    }
  } catch (requestError) {
    if (typeof showToast === 'function') showToast('error', 'Status sandi tidak dapat diverifikasi. Coba muat ulang halaman.');
  }
}

var wargaNotificationsLoading = false;

function ensureWargaNotificationStyles() {
  if (document.getElementById('pw-notification-style')) return;
  var style = document.createElement('style');
  style.id = 'pw-notification-style';
  style.textContent = [
    '.pw-notification-wrap{position:relative;display:inline-flex;align-items:center;}',
    '.pw-notification-bell{position:relative;width:40px;height:40px;display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:50%;background:transparent;color:var(--pw-text-muted,#64748B);font-size:1.2rem;cursor:pointer;}',
    '.pw-notification-bell:hover{background:var(--pw-orange-soft,rgba(242,99,15,.08));color:var(--pw-orange,#F2630F);}',
    '.pw-notification-bell:focus-visible,.pw-notification-item:focus-visible,.pw-notification-read-all:focus-visible{outline:3px solid var(--pw-orange-ring,rgba(242,99,15,.25));outline-offset:2px;}',
    '.pw-notification-bell:disabled{opacity:.5;cursor:not-allowed;}',
    '.pw-notification-badge{position:absolute;top:0;right:-2px;min-width:18px;height:18px;padding:0 4px;display:inline-flex;align-items:center;justify-content:center;border-radius:50px;background:var(--pw-red,#EF4444);color:#fff;font-size:.66rem;font-weight:700;line-height:1;}',
    '.pw-notification-panel{position:absolute;z-index:1100;top:calc(100% + 8px);right:0;width:360px;max-width:calc(100vw - 2rem);max-height:min(480px,70vh);overflow:hidden;display:flex;flex-direction:column;border:1px solid var(--pw-card-border,#E8EEF5);border-radius:16px;background:var(--pw-card-bg,#fff);box-shadow:0 12px 32px rgba(15,23,42,.18);color:var(--pw-text-body,#334155);}',
    '.pw-notification-panel[hidden]{display:none!important;}',
    '.pw-notification-header{padding:.85rem 1rem;border-bottom:1px solid var(--pw-card-border,#E8EEF5);color:var(--pw-text-title,#0F172A);font-weight:700;}',
    '.pw-notification-list{overflow-y:auto;}',
    '.pw-notification-empty{padding:1.5rem 1rem;text-align:center;color:var(--pw-text-muted,#64748B);font-size:.88rem;}',
    '.pw-notification-item{width:100%;display:flex;align-items:flex-start;gap:.7rem;padding:.8rem 1rem;border:0;border-bottom:1px solid var(--pw-card-border,#E8EEF5);background:transparent;color:var(--pw-text-body,#334155);text-align:left;cursor:pointer;}',
    '.pw-notification-item:hover,.pw-notification-item.unread{background:var(--pw-orange-soft,rgba(242,99,15,.06));}',
    '.pw-notification-icon{flex:0 0 auto;margin-top:.1rem;font-size:1rem;}',
    '.pw-notification-icon.approved{color:var(--pw-green,#2D9E5F);}',
    '.pw-notification-icon.rejected{color:var(--pw-red,#EF4444);}',
    '.pw-notification-item-content{min-width:0;flex:1;}',
    '.pw-notification-message{display:block;font-size:.83rem;line-height:1.45;}',
    '.pw-notification-item.unread .pw-notification-message{font-weight:700;}',
    '.pw-notification-reason{display:block;margin-top:.25rem;color:var(--pw-text-muted,#64748B);font-size:.78rem;line-height:1.4;overflow-wrap:anywhere;}',
    '.pw-notification-time{display:block;margin-top:.35rem;color:var(--pw-text-light,#94A3B8);font-size:.72rem;}',
    '.pw-notification-dot{flex:0 0 auto;width:8px;height:8px;margin-top:.35rem;border-radius:50%;background:var(--pw-orange,#F2630F);}',
    '.pw-notification-read-all{padding:.7rem 1rem;border:0;border-top:1px solid var(--pw-card-border,#E8EEF5);background:var(--pw-card-bg,#fff);color:var(--pw-orange,#F2630F);font-size:.82rem;font-weight:700;cursor:pointer;}',
    '.pw-notification-read-all:disabled{color:var(--pw-text-light,#94A3B8);cursor:default;}',
    '@media(max-width:575px){.pw-notification-panel{left:0;right:auto;}}'
  ].join('');
  document.head.appendChild(style);
}

function closeWargaNotificationPanel() {
  var panel = document.getElementById('wargaNotificationPanel');
  var bell = document.getElementById('wargaNotificationBell');
  if (panel) panel.hidden = true;
  if (bell) bell.setAttribute('aria-expanded', 'false');
}

function formatWargaNotificationTime(iso) {
  var time = new Date(iso).getTime();
  if (isNaN(time)) return '-';
  var minutes = Math.floor(Math.max(0, Date.now() - time) / 60000);
  if (minutes < 1) return 'Baru saja';
  if (minutes < 60) return minutes + ' menit lalu';
  var hours = Math.floor(minutes / 60);
  if (hours < 24) return hours + ' jam lalu';
  return Math.floor(hours / 24) + ' hari lalu';
}

function renderWargaNotifications(items, unreadCount) {
  var badge = document.getElementById('wargaNotificationBadge');
  var list = document.getElementById('wargaNotificationList');
  var readAll = document.getElementById('wargaNotificationReadAll');
  if (!badge || !list || !readAll) return;

  unreadCount = Number(unreadCount) || 0;
  badge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
  badge.style.display = unreadCount > 0 ? 'inline-flex' : 'none';
  readAll.disabled = unreadCount === 0;
  list.textContent = '';

  if (!items.length) {
    var empty = document.createElement('div');
    empty.className = 'pw-notification-empty';
    empty.textContent = 'Belum ada notifikasi.';
    list.appendChild(empty);
    return;
  }

  items.forEach(function(item) {
    var row = document.createElement('button');
    row.type = 'button';
    row.className = 'pw-notification-item' + (item.unread ? ' unread' : '');
    row.dataset.id = item.id;

    var icon = document.createElement('i');
    icon.className = 'pw-notification-icon ' + (item.status === 'approved'
      ? 'approved bi bi-check-circle-fill'
      : 'rejected bi bi-x-circle-fill');
    icon.setAttribute('aria-hidden', 'true');

    var content = document.createElement('span');
    content.className = 'pw-notification-item-content';
    var message = document.createElement('span');
    message.className = 'pw-notification-message';
    message.textContent = item.status === 'approved'
      ? 'Potensi "' + (item.name || '') + '" telah disetujui dan tampil di katalog.'
      : 'Potensi "' + (item.name || '') + '" ditolak.';
    content.appendChild(message);

    if (item.status === 'rejected') {
      var reason = document.createElement('span');
      reason.className = 'pw-notification-reason';
      reason.textContent = 'Alasan: ' + (item.rejection_reason || '');
      content.appendChild(reason);
    }

    var time = document.createElement('small');
    time.className = 'pw-notification-time';
    time.textContent = formatWargaNotificationTime(item.reviewed_at);
    content.appendChild(time);

    row.appendChild(icon);
    row.appendChild(content);
    if (item.unread) {
      var dot = document.createElement('span');
      dot.className = 'pw-notification-dot';
      dot.setAttribute('aria-hidden', 'true');
      row.appendChild(dot);
    }
    list.appendChild(row);
  });
}

async function loadWargaNotifications() {
  var wrap = document.getElementById('wargaNotificationWrap');
  if (!wrap || !window.epWarga || !window.epWarga.isLoggedIn() || mustChangePasswordDialog || wargaNotificationsLoading) return;
  wargaNotificationsLoading = true;
  try {
    var response = await apiCall('GET', '/warga/notifikasi');
    if (!response) return;
    if (!response.ok || !response.data || response.data.status !== 'success') {
      var list = document.getElementById('wargaNotificationList');
      if (list) list.textContent = 'Notifikasi gagal dimuat.';
      return;
    }
    if (mustChangePasswordDialog) return;
    renderWargaNotifications(
      Array.isArray(response.data.data) ? response.data.data : [],
      response.data.meta ? response.data.meta.unread_count : 0
    );
  } catch (error) {
    var errorList = document.getElementById('wargaNotificationList');
    if (errorList && !mustChangePasswordDialog) errorList.textContent = 'Notifikasi gagal dimuat.';
  } finally {
    wargaNotificationsLoading = false;
  }
}

function scrollToWargaPotensi() {
  var tabButton = document.getElementById('tab-potensi-btn');
  if (tabButton && !tabButton.classList.contains('active')) {
    if (window.bootstrap && bootstrap.Tab) bootstrap.Tab.getOrCreateInstance(tabButton).show();
    else tabButton.click();
  }
  window.location.hash = 'potensi';
  setTimeout(function() {
    var target = document.getElementById('potensi');
    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, 200);
}

async function markWargaNotificationRead(id) {
  if (mustChangePasswordDialog) return;
  try {
    var response = await apiCall('POST', '/warga/notifikasi/baca', { id: id });
    if (!response) return;
    if (!response.ok) {
      showToast('error', 'Notifikasi gagal ditandai dibaca.');
      return;
    }
    closeWargaNotificationPanel();
    loadWargaNotifications();
    scrollToWargaPotensi();
  } catch (error) {
    showToast('error', 'Server tidak dapat dihubungi.');
  }
}

async function markAllWargaNotificationsRead() {
  if (mustChangePasswordDialog) return;
  try {
    var response = await apiCall('POST', '/warga/notifikasi/baca', {});
    if (!response) return;
    if (!response.ok) {
      showToast('error', 'Notifikasi gagal ditandai dibaca.');
      return;
    }
    loadWargaNotifications();
  } catch (error) {
    showToast('error', 'Server tidak dapat dihubungi.');
  }
}

function initWargaNotifications() {
  var wrap = document.getElementById('wargaNotificationWrap');
  var bell = document.getElementById('wargaNotificationBell');
  var panel = document.getElementById('wargaNotificationPanel');
  var list = document.getElementById('wargaNotificationList');
  var readAll = document.getElementById('wargaNotificationReadAll');
  if (!wrap || !bell || !panel || !list || !readAll || !window.epWarga || !window.epWarga.isLoggedIn()) return;

  ensureWargaNotificationStyles();
  wrap.style.display = 'inline-flex';
  bell.disabled = !!mustChangePasswordDialog;

  bell.addEventListener('click', function() {
    if (bell.disabled || mustChangePasswordDialog) return;
    panel.hidden = !panel.hidden;
    bell.setAttribute('aria-expanded', String(!panel.hidden));
    if (!panel.hidden) loadWargaNotifications();
  });
  list.addEventListener('click', function(event) {
    var item = event.target.closest('.pw-notification-item');
    if (item && item.dataset.id) markWargaNotificationRead(item.dataset.id);
  });
  readAll.addEventListener('click', markAllWargaNotificationsRead);
  document.addEventListener('click', function(event) {
    if (!wrap.contains(event.target)) closeWargaNotificationPanel();
  });
  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') closeWargaNotificationPanel();
  });

  loadWargaNotifications();
  setInterval(function() {
    if (document.visibilityState === 'visible') loadWargaNotifications();
  }, 60000);
}

/* ── Load kategori ── */
async function loadCategories() {
  try {
    var res = await fetch(API_BASE + '/categories');
    var data = await res.json();
    if (data && Array.isArray(data.data)) {
      categories = data.data;
      var sel = document.getElementById('epKategori');
      categories.forEach(function(c) {
        var opt = document.createElement('option');
        opt.value = c.id;
        opt.textContent = c.name;
        sel.appendChild(opt);
      });
    }
  } catch(e) {}
}

/* ── Load potensi warga ── */
async function loadPotensi() {
  document.getElementById('potensiLoadingState').style.display = '';
  document.getElementById('potensiEmptyState').style.display   = 'none';
  document.getElementById('potensiList').innerHTML = '';
  document.getElementById('btnTambahUsaha').style.display = 'none';
  var potensiBadge = document.getElementById('potensiCount');
  potensiBadge.style.display = 'none';
  potensiBadge.textContent = '';

  var res = await apiCall('GET', '/warga/potensi?per_page=50');
  document.getElementById('potensiLoadingState').style.display = 'none';
  if (!res) return;

  var items = res.data.data || [];
  var total = res.data.meta ? res.data.meta.total : items.length;
  if (Number(total) >= 1) {
    potensiBadge.textContent = total;
    potensiBadge.style.display = '';
  } else {
    potensiBadge.textContent = '';
    potensiBadge.style.display = 'none';
  }
  var statCount = document.getElementById('statPotensiCount');
  if (statCount) statCount.textContent = total;

  if (!items.length) {
    document.getElementById('potensiEmptyState').style.display = '';
    return;
  }

  document.getElementById('btnTambahUsaha').style.display = '';
  var list = document.getElementById('potensiList');
  items.forEach(function(p) {
    var statusHtml = '';
    if (p.status === 'approved') statusHtml = '<span class="status-badge badge-approved"><i class="bi bi-check-circle me-1"></i>Disetujui</span>';
    else if (p.status === 'pending') statusHtml = '<span class="status-badge badge-pending"><i class="bi bi-clock me-1"></i>Menunggu Verifikasi</span>';
    else if (p.status === 'rejected') statusHtml = '<span class="status-badge badge-rejected"><i class="bi bi-x-circle me-1"></i>Ditolak</span>';

    var photosHtml = '';
    if (p.images && p.images.length) {
      photosHtml = '<div class="d-flex gap-2 flex-wrap mt-2">';
      p.images.forEach(function(img) {
        photosHtml += '<img src="' + sanitizeSrc(img.image_path) + '" class="photo-thumb" onerror="this.style.display=\'none\'">';
      });
      photosHtml += '</div>';
    }

    var rejHtml = '';
    if (p.status === 'rejected' && p.rejection_reason) {
      rejHtml = '<div class="rejection-box"><i class="bi bi-info-circle me-1"></i><strong>Alasan penolakan:</strong> ' + escapeHtml(p.rejection_reason) + '</div>';
    }

    var isDeletionPending = !!p.deletion_requested_at;
    var canEdit = (p.status === 'pending' || p.status === 'rejected') && !isDeletionPending;

    // Label status penghapusan
    var delHtml = '';
    if (isDeletionPending) {
      delHtml = '<div class="mt-2"><span class="status-badge" style="background:rgba(220,53,69,.12);color:#8b1a24;border:1px solid rgba(220,53,69,.25);">' +
        '<i class="bi bi-hourglass-split me-1"></i>Menunggu Persetujuan Hapus Admin</span></div>';
    }

    var card = document.createElement('div');
    card.className = 'potensi-card';
    card.innerHTML =
      '<div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">' +
        '<div class="flex-grow-1">' +
          '<div class="potensi-card-title">' + escapeHtml(p.name) + '</div>' +
          '<div class="potensi-card-meta">' +
            (p.category ? escapeHtml(p.category.name) + ' &bull; ' : '') +
            new Date(p.created_at).toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'}) +
          '</div>' +
          statusHtml +
          rejHtml +
          delHtml +
          photosHtml +
        '</div>' +
        '<div class="d-flex gap-1 flex-shrink-0 align-items-start">' +
          (canEdit ? '<button class="btn-ikon-edit" title="Edit Potensi" data-id="' + p.id + '"><i class="bi bi-pencil"></i></button>' : '') +
          (!isDeletionPending
            ? '<button class="btn-ikon-hapus" title="' + (p.status === 'approved' ? 'Ajukan Hapus ke Admin' : 'Hapus Potensi') + '" data-id="' + p.id + '" data-status="' + p.status + '"><i class="bi bi-trash"></i></button>'
            : '<button class="btn-ikon-hapus btn-cancel-del" title="Batalkan Permintaan Hapus" data-id="' + p.id + '" style="color:#f59e0b;border-color:#f59e0b;"><i class="bi bi-x-circle"></i></button>'
          ) +
        '</div>' +
      '</div>';

    card.querySelector('.btn-ikon-edit') && card.querySelector('.btn-ikon-edit').addEventListener('click', function() {
      openEditModal(p);
    });

    var hapusBtn = card.querySelector('.btn-ikon-hapus');
    if (hapusBtn) {
      hapusBtn.addEventListener('click', function() {
        var isCancelDel = this.classList.contains('btn-cancel-del');
        if (isCancelDel) {
          batalkanPermintaanHapus(p.id, p.name);
        } else {
          ajukanHapusPotensi(p.id, p.name, p.status);
        }
      });
    }

    list.appendChild(card);
  });
}

/* ── Ajukan / langsung hapus potensi ── */
function epKonfirmasi(opsi) {
  if (document.getElementById('ep-konfirmasi-overlay')) return Promise.resolve(false);

  if (!document.getElementById('ep-konfirmasi-style')) {
    var style = document.createElement('style');
    style.id = 'ep-konfirmasi-style';
    style.textContent = [
      '#ep-konfirmasi-overlay{position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.55);display:flex;align-items:center;justify-content:center;padding:1rem;}',
      '#ep-konfirmasi-box{box-sizing:border-box;width:100%;max-width:420px;padding:1.75rem 1.5rem;background:var(--pw-card-bg,#fff);border-radius:16px;box-shadow:0 8px 40px rgba(0,0,0,.22);text-align:center;}',
      '#ep-konfirmasi-icon{width:3.5rem;height:3.5rem;margin:0 auto 1rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;}',
      '#ep-konfirmasi-icon.danger{background:rgba(239,68,68,.1);color:var(--pw-red,#EF4444);}',
      '#ep-konfirmasi-icon:not(.danger){background:rgba(242,99,15,.1);color:var(--pw-orange,#F2630F);}',
      '#ep-konfirmasi-title{margin:0 0 .6rem;color:var(--pw-blue,#094A74);font-size:1.1rem;font-weight:700;}',
      '#ep-konfirmasi-message{margin:0 0 1.5rem;color:var(--pw-text-body,#475569);font-size:.9rem;line-height:1.55;white-space:pre-line;}',
      '#ep-konfirmasi-actions{display:flex;justify-content:center;gap:.75rem;}',
      '.ep-konfirmasi-btn{box-sizing:border-box;min-width:90px;min-height:44px;padding:.5rem .85rem;border-radius:8px;font-size:.88rem;font-weight:600;white-space:nowrap;cursor:pointer;transition:opacity .15s,background .15s,border-color .15s;}',
      '.ep-konfirmasi-btn:focus-visible{outline:3px solid rgba(9,74,116,.35);outline-offset:2px;}',
      '.ep-konfirmasi-cancel{background:#F8FAFC;color:#475569;border:1px solid #CBD5E1;}',
      '.ep-konfirmasi-cancel:hover{background:#EEF2F6;}',
      '.ep-konfirmasi-continue{border:1px solid transparent;color:#fff;}',
      '.ep-konfirmasi-continue.danger{background:var(--pw-red,#EF4444);}',
      '.ep-konfirmasi-continue:not(.danger){background:var(--pw-orange,#F2630F);}',
      '.ep-konfirmasi-continue:hover{opacity:.88;}',
      '@media(max-width:360px){#ep-konfirmasi-box{padding:1.5rem 1.1rem;}#ep-konfirmasi-actions{gap:.5rem;}.ep-konfirmasi-btn{min-width:84px;padding:.5rem .65rem;font-size:.84rem;}}'
    ].join('');
    document.head.appendChild(style);
  }

  var returnFocus = document.activeElement;
  var overlay = document.createElement('div');
  overlay.id = 'ep-konfirmasi-overlay';
  overlay.setAttribute('role', 'alertdialog');
  overlay.setAttribute('aria-modal', 'true');
  overlay.setAttribute('aria-labelledby', 'ep-konfirmasi-title');
  overlay.setAttribute('aria-describedby', 'ep-konfirmasi-message');

  var box = document.createElement('div');
  box.id = 'ep-konfirmasi-box';
  var icon = document.createElement('div');
  icon.id = 'ep-konfirmasi-icon';
  if (opsi.bahaya) icon.classList.add('danger');
  icon.setAttribute('aria-hidden', 'true');
  var iconGlyph = document.createElement('i');
  iconGlyph.className = opsi.bahaya ? 'bi bi-trash' : 'bi bi-exclamation-triangle';
  icon.appendChild(iconGlyph);

  var title = document.createElement('h2');
  title.id = 'ep-konfirmasi-title';
  title.textContent = opsi.judul;
  var message = document.createElement('p');
  message.id = 'ep-konfirmasi-message';
  message.textContent = opsi.pesan;

  var actions = document.createElement('div');
  actions.id = 'ep-konfirmasi-actions';
  var cancelButton = document.createElement('button');
  cancelButton.type = 'button';
  cancelButton.className = 'ep-konfirmasi-btn ep-konfirmasi-cancel';
  cancelButton.textContent = opsi.batalLabel;
  var continueButton = document.createElement('button');
  continueButton.type = 'button';
  continueButton.className = 'ep-konfirmasi-btn ep-konfirmasi-continue' + (opsi.bahaya ? ' danger' : '');
  continueButton.textContent = opsi.lanjutLabel;
  actions.appendChild(cancelButton);
  actions.appendChild(continueButton);

  box.appendChild(icon);
  box.appendChild(title);
  box.appendChild(message);
  box.appendChild(actions);
  overlay.appendChild(box);
  document.body.appendChild(overlay);

  return new Promise(function(resolve) {
    var closed = false;
    function finish(confirmed) {
      if (closed) return;
      closed = true;
      document.removeEventListener('keydown', onKeyDown);
      overlay.removeEventListener('click', onOverlayClick);
      cancelButton.removeEventListener('click', onCancel);
      continueButton.removeEventListener('click', onContinue);
      if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
      if (returnFocus && typeof returnFocus.focus === 'function') returnFocus.focus();
      resolve(confirmed);
    }
    function onKeyDown(event) {
      if (event.key === 'Escape') {
        event.preventDefault();
        finish(false);
      } else if (event.key === 'Tab') {
        event.preventDefault();
        if (event.shiftKey) {
          (document.activeElement === cancelButton ? continueButton : cancelButton).focus();
        } else {
          (document.activeElement === continueButton ? cancelButton : continueButton).focus();
        }
      }
    }
    function onOverlayClick(event) {
      if (event.target === overlay) finish(false);
    }
    function onCancel() {
      finish(false);
    }
    function onContinue() {
      finish(true);
    }

    document.addEventListener('keydown', onKeyDown);
    overlay.addEventListener('click', onOverlayClick);
    cancelButton.addEventListener('click', onCancel);
    continueButton.addEventListener('click', onContinue);
    cancelButton.focus();
  });
}

async function ajukanHapusPotensi(id, nama, status) {
  var isApproved = (status === 'approved');
  var confirmed = await epKonfirmasi({
    judul: isApproved ? 'Ajukan Penghapusan Potensi?' : 'Hapus Potensi?',
    pesan: isApproved
      ? 'Potensi "' + nama + '" sudah disetujui sehingga tidak bisa langsung dihapus. Permintaan penghapusan akan dikirim ke admin untuk ditinjau.'
      : 'Potensi "' + nama + '" akan dihapus dan tidak dapat dikembalikan.',
    batalLabel: 'Batal',
    lanjutLabel: isApproved ? 'Ya, Ajukan' : 'Ya, Hapus',
    bahaya: !isApproved
  });
  if (!confirmed) return;
  var res = await apiCall('POST', '/warga/potensi/' + id + '/request-deletion');
  if (!res) return;
  if (res.ok) {
    showToast('success', res.data.message || 'Berhasil.');
    loadPotensi();
  } else {
    showToast('error', res.data.message || 'Gagal menghapus potensi.');
  }
}

/* ── Batalkan permintaan hapus ── */
async function batalkanPermintaanHapus(id, nama) {
  var confirmed = await epKonfirmasi({
    judul: 'Batalkan Permintaan Hapus?',
    pesan: 'Permintaan penghapusan untuk "' + nama + '" akan dibatalkan.',
    batalLabel: 'Tidak',
    lanjutLabel: 'Ya, Batalkan',
    bahaya: false
  });
  if (!confirmed) return;
  var res = await apiCall('POST', '/warga/potensi/' + id + '/cancel-deletion');
  if (!res) return;
  if (res.ok) {
    showToast('success', 'Permintaan penghapusan dibatalkan.');
    loadPotensi();
  } else {
    showToast('error', res.data.message || 'Gagal membatalkan.');
  }
}

/* ── Buka modal edit ── */
function openEditModal(p) {
  document.getElementById('editPotensiId').value    = p.id;
  document.getElementById('epNama').value           = p.name     || '';
  document.getElementById('epDeskripsi').value      = p.description || '';
  document.getElementById('epWa').value             = p.whatsapp  || '';
  document.getElementById('epJenis').value          = p.jenis     || '';
  document.getElementById('epLokasi').value         = p.location  || '';
  document.getElementById('epJam').value            = p.jam_operasional || '';
  document.getElementById('epKategori').value       = p.category_id || '';
  document.getElementById('epFoto').value           = '';
  hideInlineAlert('editPotensiAlert');

  // Foto saat ini
  var photoWrap = document.getElementById('currentPhotoWrap');
  var photoDiv  = document.getElementById('currentPhotos');
  photoDiv.innerHTML = '';
  if (p.images && p.images.length) {
    photoWrap.style.display = '';
    p.images.forEach(function(img) {
      var wrap = document.createElement('div');
      wrap.className = 'photo-thumb-wrap';
      wrap.innerHTML =
        '<img src="' + sanitizeSrc(img.image_path) + '" class="photo-thumb" onerror="this.style.display=\'none\'">' +
        '<button class="btn-del-photo" data-imgid="' + img.id + '" data-pid="' + p.id + '" title="Hapus foto">×</button>';
      wrap.querySelector('.btn-del-photo').addEventListener('click', async function() {
        var imgId = this.dataset.imgid;
        var pid   = this.dataset.pid;
        var r = await apiCall('DELETE', '/warga/potensi/' + pid + '/images/' + imgId);
        if (r && r.ok) { this.closest('.photo-thumb-wrap').remove(); }
        else showToast('error', r ? (r.data.message || 'Gagal.') : 'Gagal.');
      });
      photoDiv.appendChild(wrap);
    });
  } else {
    photoWrap.style.display = 'none';
  }

  new bootstrap.Modal(document.getElementById('modalEditPotensi')).show();
}

/* ── Simpan edit potensi ── */
document.getElementById('btnSavePotensi').addEventListener('click', async function() {
  hideInlineAlert('editPotensiAlert');
  var id      = document.getElementById('editPotensiId').value;
  var nama    = document.getElementById('epNama').value.trim();
  var desk    = document.getElementById('epDeskripsi').value.trim();
  var wa      = document.getElementById('epWa').value.trim().replace(/[\s\-()]/g,'').replace(/^\+?62(?=8)/,'0');
  var jenis   = document.getElementById('epJenis').value.trim();
  var lokasi  = document.getElementById('epLokasi').value.trim();
  var jam     = document.getElementById('epJam').value.trim();
  var katId   = document.getElementById('epKategori').value;
  var fotoFiles = document.getElementById('epFoto').files;

  if (!nama) return showInlineAlert('editPotensiAlert', 'Nama potensi wajib diisi.');
  if (!desk || desk.length < 20) return showInlineAlert('editPotensiAlert', 'Deskripsi minimal 20 karakter.');
  if (!wa || !/^08[1-9][0-9]{7,10}$/.test(wa)) return showInlineAlert('editPotensiAlert', 'Nomor telepon tidak valid.');

  var fd = new FormData();
  fd.append('name', nama);
  fd.append('description', desk);
  fd.append('whatsapp', wa);
  if (jenis)  fd.append('jenis', jenis);
  if (lokasi) fd.append('location', lokasi);
  if (jam)    fd.append('jam_operasional', jam);
  if (katId)  fd.append('category_id', katId);
  for (var i = 0; i < Math.min(fotoFiles.length, 3); i++) {
    fd.append('images[' + i + ']', fotoFiles[i]);
  }

  this.disabled = true;
  var res = await apiCall('POST', '/warga/potensi/' + id, fd, false);
  this.disabled = false;

  if (!res) return;
  if (res.ok) {
    bootstrap.Modal.getInstance(document.getElementById('modalEditPotensi')).hide();
    loadPotensi();
  } else {
    var msg = res.data.message || 'Gagal menyimpan.';
    if (res.data.errors) {
      var k = Object.keys(res.data.errors)[0];
      if (k) msg = res.data.errors[k][0];
    }
    showInlineAlert('editPotensiAlert', msg);
  }
});

/* ── Tab potensi: load saat diklik ── */
document.getElementById('tab-potensi-btn').addEventListener('click', function() {
  loadPotensi();
});

/* ── Hash: buka tab potensi langsung ── */
if (window.location.hash === '#potensi') {
  setTimeout(function() { document.getElementById('tab-potensi-btn').click(); }, 100);
}

/* ── Init ── */
document.addEventListener('DOMContentLoaded', function() {
  renderProfileHeader();
  refreshWargaPasswordStatus();
  initWargaNotifications();
  loadCategories();
});
</script>
<script src="assets/js/site-logo.js"></script>
</body>
</html>
