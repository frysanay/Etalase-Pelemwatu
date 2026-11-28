<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <meta http-equiv="refresh" content="60">
  <title>Pemeliharaan Website | EtalasePelemwatu</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background: linear-gradient(135deg, #094A74 0%, #063553 50%, #041f33 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      text-align: center;
      color: #1e293b;
      line-height: 1.6;
    }
    .maint-card {
      background: #ffffff;
      max-width: 520px;
      width: 100%;
      border-radius: 16px;
      padding: 2.5rem 2rem 2rem;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    }
    .maint-logo {
      display: block;
      margin: 0 auto 1.25rem;
      width: 72px;
      height: 72px;
    }
    .maint-icon {
      display: block;
      margin: 0 auto 1.25rem;
      width: 56px;
      height: 56px;
      animation: maint-spin 6s linear infinite;
    }
    @keyframes maint-spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    @media (prefers-reduced-motion: reduce) {
      .maint-icon { animation: none; }
    }
    .maint-title {
      font-size: 1.35rem;
      font-weight: 800;
      color: #094A74;
      margin-bottom: 0.5rem;
    }
    .maint-text {
      font-size: 0.92rem;
      color: #64748b;
      margin-bottom: 1.25rem;
      max-width: 420px;
      margin-left: auto;
      margin-right: auto;
    }
    .maint-pill {
      display: inline-block;
      background: rgba(242, 99, 15, 0.1);
      color: #f2630f;
      font-size: 0.78rem;
      font-weight: 700;
      padding: 0.3rem 1rem;
      border-radius: 100px;
      margin-bottom: 1.5rem;
      letter-spacing: 0.02em;
    }
    .maint-btn {
      display: inline-block;
      background: #f2630f;
      color: #ffffff;
      font-size: 0.95rem;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      padding: 0.65rem 1.5rem;
      cursor: pointer;
      transition: background 0.2s;
    }
    .maint-btn:hover { background: #d9560d; }
    .maint-btn:focus-visible {
      outline: 3px solid rgba(242, 99, 15, 0.5);
      outline-offset: 2px;
    }
    .maint-hint {
      font-size: 0.78rem;
      color: #94a3b8;
      margin-top: 0.75rem;
    }
    .maint-footer {
      font-size: 0.75rem;
      color: #94a3b8;
      margin-top: 1.75rem;
      padding-top: 1rem;
      border-top: 1px solid #f1f5f9;
    }
  </style>
</head>
<body>
  <main class="maint-card" role="status" aria-label="Website sedang dalam pemeliharaan">
    <img src="/assets/img/logo-desa.png" alt="Logo Desa Pelemwatu" class="maint-logo"
         width="72" height="72" onerror="this.style.display='none'">

    <svg class="maint-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="#f2630f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" stroke="#f2630f" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    <h1 class="maint-title">Website Sedang Dalam Pemeliharaan</h1>
    <p class="maint-text">
      Kami sedang melakukan pemeliharaan untuk meningkatkan layanan
      EtalasePelemwatu. Silakan kembali beberapa saat lagi.
      Terima kasih atas pengertiannya.
    </p>
    <div class="maint-pill">Kami akan segera kembali</div>
    <div>
      <button type="button" class="maint-btn" onclick="window.location.reload()">Muat Ulang</button>
    </div>
    <div class="maint-hint">Halaman ini dimuat ulang otomatis setiap 1 menit.</div>
    <div class="maint-footer">&copy; {{ date('Y') }} EtalasePelemwatu &mdash; Desa Pelemwatu, Kec. Menganti, Kab. Gresik</div>
  </main>
</body>
</html>
