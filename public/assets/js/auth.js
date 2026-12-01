/**
 * EtalasePelemwatu — Admin Authentication Module
 * Handles Admin Login, Logout, Session Guard, and Navbar States
 */

'use strict';

(function () {
  const API_BASE = (window.location.protocol === 'file:' || window.location.port === '5500') ? 'http://localhost:8000/api' : (window.location.port === '3000' ? 'http://localhost:3000/api' : '/api');
  const API_LOGIN_URL = API_BASE + '/login';

  // Check login status
  function isAdminLoggedIn() {
    return localStorage.getItem('adminLoggedIn') === 'true';
  }

  // Auth Guard for admin.html and /admin route
  function checkAdminPageGuard() {
    const p = window.location.pathname;
    const isCurrentAdminPage =
      p.endsWith('admin.html') ||
      p.includes('/admin.html') ||
      p === '/admin' ||
      p.endsWith('/admin');
    if (isCurrentAdminPage && !isAdminLoggedIn()) {
      window.location.replace('/login?unauthorized=true');
    }
  }

  // Render Navbar Button (Login vs Logged-In Dropdown)
  function renderNavAdmin() {
    const navWraps = document.querySelectorAll('#navAdminWrap');
    if (!navWraps.length) return;

    const loggedIn = isAdminLoggedIn();

    navWraps.forEach(wrap => {
      if (loggedIn) {
        wrap.innerHTML = `
          <div class="dropdown">
            <button class="btn-nav-admin is-logged-in dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-shield-check me-1 text-success"></i> Panel Admin
            </button>
            <ul class="dropdown-menu dropdown-menu-lg-end shadow-sm" style="border-radius:10px;font-size:.88rem;min-width:180px;">
              <li><a class="dropdown-item py-2" href="/admin"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</a></li>
              <li><a class="dropdown-item py-2" href="/admin#kelola-potensi"><i class="bi bi-shop me-2 text-warning"></i>Kelola Potensi</a></li>
              <li><a class="dropdown-item py-2" href="/admin#galeri"><i class="bi bi-images me-2 text-info"></i>Galeri Kegiatan</a></li>
              <li><hr class="dropdown-divider my-1"></li>
              <li><button class="dropdown-item py-2 text-danger nav-btn-logout" type="button"><i class="bi bi-box-arrow-right me-2"></i>Logout</button></li>
            </ul>
          </div>
        `;
      } else {
        wrap.innerHTML = `
          <button type="button" class="btn-nav-admin" data-bs-toggle="modal" data-bs-target="#modalLoginAdmin">
            <i class="bi bi-person-lock me-1"></i> Login Admin
          </button>
        `;
      }
    });

    // Bind logout buttons in navbar
    document.querySelectorAll('.nav-btn-logout').forEach(btn => {
      btn.addEventListener('click', handleLogout);
    });
  }

  // Fungsi bersama: tangani 401 — hapus semua data sesi dan redirect ke halaman login.
  // Diekspor ke window agar bisa dipakai oleh admin.blade.php dan kode lain.
  function handleUnauthorized() {
    localStorage.removeItem('adminLoggedIn');
    localStorage.removeItem('adminUser');
    localStorage.removeItem('ep_admin_session');
    sessionStorage.removeItem('ep_admin_session');
    window.location.replace('/login?unauthorized=true');
  }
  window.epHandleUnauthorized = handleUnauthorized;

  // Sisipkan style dialog konfirmasi logout (sekali saja)
  function ensureLogoutDialogStyle() {
    if (document.getElementById('ep-logout-dialog-style')) return;
    var s = document.createElement('style');
    s.id = 'ep-logout-dialog-style';
    s.textContent = [
      '#ep-logout-overlay{position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.55);display:flex;align-items:center;justify-content:center;padding:1rem;}',
      '#ep-logout-box{background:var(--adm-card-bg,#fff);color:var(--adm-text-title,#0f172a);border-radius:16px;box-shadow:0 8px 40px rgba(0,0,0,.22);padding:2rem 1.75rem 1.5rem;width:100%;max-width:420px;font-family:inherit;}',
      '#ep-logout-box h2{margin:0 0 .6rem;font-size:1.1rem;font-weight:700;color:var(--adm-text-title,#0f172a);}',
      '#ep-logout-box p{margin:0 0 1.5rem;font-size:.9rem;color:var(--adm-text-mid,#475569);line-height:1.55;}',
      '#ep-logout-box .ep-dlg-actions{display:flex;gap:.75rem;justify-content:flex-end;}',
      '#ep-logout-box button{padding:.5rem 1.25rem;border-radius:8px;font-size:.9rem;font-weight:600;cursor:pointer;border:none;transition:opacity .15s;}',
      '#ep-logout-btn-cancel{background:var(--adm-bg,#f1f5f9);color:var(--adm-text-title,#0f172a);border:1px solid var(--border,#e2e8f0)!important;}',
      '#ep-logout-btn-confirm{background:#dc2626;color:#fff;}',
      '#ep-logout-btn-cancel:hover{opacity:.8;}#ep-logout-btn-confirm:hover{opacity:.88;}'
    ].join('');
    document.head.appendChild(s);
  }

  // Dialog konfirmasi logout kustom
  function showLogoutDialog(trigger, onConfirm) {
    if (document.getElementById('ep-logout-overlay')) return; // cegah ganda
    ensureLogoutDialogStyle();

    var overlay = document.createElement('div');
    overlay.id = 'ep-logout-overlay';
    overlay.setAttribute('role', 'alertdialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'ep-dlg-title');
    overlay.setAttribute('aria-describedby', 'ep-dlg-desc');

    overlay.innerHTML = [
      '<div id="ep-logout-box">',
        '<h2 id="ep-dlg-title">Keluar dari Panel Admin?</h2>',
        '<p id="ep-dlg-desc">Apakah kamu yakin ingin mengakhiri sesi administrator sekarang?</p>',
        '<div class="ep-dlg-actions">',
          '<button id="ep-logout-btn-cancel" type="button">Batal</button>',
          '<button id="ep-logout-btn-confirm" type="button">Ya, Keluar</button>',
        '</div>',
      '</div>'
    ].join('');

    document.body.appendChild(overlay);

    var btnCancel  = document.getElementById('ep-logout-btn-cancel');
    var btnConfirm = document.getElementById('ep-logout-btn-confirm');

    // Fokus awal ke tombol Batal (lebih aman)
    btnCancel.focus();

    function close() {
      if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
      if (trigger && trigger.focus) trigger.focus();
    }

    function onKeyDown(ev) {
      if (ev.key === 'Escape') { document.removeEventListener('keydown', onKeyDown); close(); }
    }
    document.addEventListener('keydown', onKeyDown);

    // Klik di luar kotak = tutup
    overlay.addEventListener('click', function (ev) {
      if (ev.target === overlay) { document.removeEventListener('keydown', onKeyDown); close(); }
    });

    btnCancel.addEventListener('click', function () {
      document.removeEventListener('keydown', onKeyDown);
      close();
    });

    btnConfirm.addEventListener('click', function () {
      document.removeEventListener('keydown', onKeyDown);
      close();
      onConfirm();
    });
  }

  // Logika pelaksana logout (dipanggil setelah konfirmasi)
  function doLogout() {
    // Ambil token SEBELUM sesi dihapus, lalu kirim agar server mencabut token ini.
    var logoutToken = null;
    try {
      var rawSession = localStorage.getItem('ep_admin_session') || sessionStorage.getItem('ep_admin_session');
      if (rawSession) logoutToken = JSON.parse(rawSession).token || null;
    } catch (err) {}
    localStorage.removeItem('adminLoggedIn');
    localStorage.removeItem('adminUser');
    localStorage.removeItem('ep_admin_session');
    sessionStorage.removeItem('ep_admin_session');
    if (logoutToken) {
      try {
        fetch((typeof API_BASE !== 'undefined' ? API_BASE : '/api') + '/auth/logout', {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + logoutToken }
        }).catch(() => {});
      } catch (err) {}
    }

    // If currently on admin page, redirect to index
    if (window.location.pathname.endsWith('admin.html') || window.location.pathname === '/admin' || window.location.pathname.endsWith('/admin')) {
      window.location.replace('/');
    } else {
      // Otherwise re-render navbar and show alert
      renderNavAdmin();
      if (typeof showToast === 'function') {
        showToast('info', 'Anda telah berhasil keluar dari akun admin.');
      } else if (typeof showAdminToast === 'function') {
        showAdminToast('Anda telah berhasil keluar dari akun admin.', 'info');
      }
    }
  }

  // Handle Logout
  function handleLogout(e) {
    if (e) e.preventDefault();
    showLogoutDialog(e ? e.currentTarget : null, doLogout);
  }

  // Bind Login Form
  function initLoginForm() {
    const form = document.getElementById('formLoginAdmin');
    if (!form) return;

    const alertBox = document.getElementById('loginAlertBox');
    const alertMsg = document.getElementById('loginAlertMsg');
    const submitBtn = document.getElementById('btnSubmitLogin');
    const usernameInput = document.getElementById('adminUsername');
    const passwordInput = document.getElementById('adminPassword');
    const togglePassBtn = document.getElementById('btnTogglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    // Toggle password visibility
    if (togglePassBtn && passwordInput) {
      togglePassBtn.addEventListener('click', () => {
        const isPass = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPass ? 'text' : 'password');
        if (eyeIcon) {
          eyeIcon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
        }
      });
    }


    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const username = usernameInput.value.trim();
      const password = passwordInput.value.trim();

      if (!username || !password) {
        if (alertBox && alertMsg) {
          alertMsg.textContent = 'Harap isi username dan kata sandi.';
          alertBox.classList.remove('d-none');
        }
        return;
      }

      // Hide previous alert & show loading
      if (alertBox) alertBox.classList.add('d-none');
      const originalBtnText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Memverifikasi...';

      let loginSuccess = false;
      let authToken = null;
      let userData = { name: 'Administrator', role: 'admin' };
      let errorMsg = 'Email atau password salah.';

      // 1. Try backend API with timeout (10 detik agar server lambat tidak dianggap gagal)
      try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);

        const response = await fetch(API_LOGIN_URL, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email: username, password }),
          signal: controller.signal
        });
        clearTimeout(timeoutId);

        if (response.ok) {
          const resData = await response.json();
          if (resData.status === 'success' && resData.data && resData.data.token) {
            loginSuccess = true;
            authToken = resData.data.token;
            if (resData.data.user) userData = resData.data.user;
          }
        } else if (response.status === 401) {
          errorMsg = 'Email atau password salah.';
        } else if (response.status === 429) {
          errorMsg = 'Terlalu banyak percobaan, coba lagi nanti.';
        }
      } catch (err) {
        // AbortError = timeout; TypeError = jaringan putus — keduanya tampil pesan yang sama
        errorMsg = 'Server tidak dapat dihubungi. Periksa koneksi Anda.';
      }

      // Handle Result
      if (loginSuccess) {
        localStorage.setItem('adminLoggedIn', 'true');
        localStorage.setItem('adminUser', JSON.stringify(userData));
        localStorage.setItem('ep_admin_session', JSON.stringify({ isLoggedIn: true, user: userData, token: authToken }));

        submitBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i> Login Berhasil!';
        submitBtn.classList.remove('btn-primary-custom');
        submitBtn.classList.add('btn-success');

        setTimeout(() => {
          window.location.href = '/admin';
        }, 600);
      } else {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
        if (alertBox && alertMsg) {
          alertMsg.textContent = errorMsg;
          alertBox.classList.remove('d-none');
        }
        if (passwordInput) passwordInput.value = '';
      }
    });
  }

  // Check URL query parameters (auto open login modal if action=login)
  function checkUrlActions() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('action') === 'login' || params.get('login') === 'true') {
      const modalEl = document.getElementById('modalLoginAdmin');
      if (modalEl && typeof bootstrap !== 'undefined') {
        setTimeout(() => {
          const modal = new bootstrap.Modal(modalEl);
          modal.show();
        }, 300);
      }
    }
  }

  // Bind Admin Panel Page Logout Buttons
  function initAdminPageLogout() {
    const logoutBtns = [
      document.getElementById('btnLogoutSidebar'),
      document.getElementById('btnLogoutTopbar'),
      document.getElementById('sidebarNavLogout')
    ];

    logoutBtns.forEach(btn => {
      if (btn) btn.addEventListener('click', handleLogout);
    });
  }

  // Run on DOM ready
  document.addEventListener('DOMContentLoaded', () => {
    checkAdminPageGuard();
    renderNavAdmin();
    initLoginForm();
    checkUrlActions();
    initAdminPageLogout();
  });
})();

