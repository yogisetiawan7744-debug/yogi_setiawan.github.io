<?php
/**
 * Header HTML bersama — muat di awal setiap halaman yang perlu layout.
 * Variabel yang harus didefinisikan sebelum include ini:
 *   $pageTitle   : string  — judul halaman (ditampilkan di <title>)
 *   $activePage  : string  — 'dashboard'|'dosen'|'matkul'|'audit'
 */
$pageTitle  = $pageTitle  ?? APP_NAME;
$activePage = $activePage ?? '';
$user       = $_SESSION[SESSION_KEY] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle) ?> — SIAKAD</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
  <style>
    /* =============================================
       CSS Reset & Variables
    ============================================= */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --g50:  #f0fdf4; --g100: #dcfce7; --g200: #bbf7d0;
      --g300: #86efac; --g400: #4ade80; --g500: #22c55e;
      --g600: #16a34a; --g700: #15803d; --g800: #166534; --g900: #14532d;
      --white: #ffffff;
      --gray50:  #f9fafb; --gray100: #f3f4f6; --gray200: #e5e7eb;
      --gray400: #9ca3af; --gray600: #4b5563; --gray700: #374151;
      --gray800: #1f2937; --gray900: #111827;
      --red100: #fee2e2; --red600: #dc2626; --red700: #b91c1c;
      --blue100: #dbeafe; --blue700: #1d4ed8;
      --amber100: #fef3c7; --amber700: #b45309;
      --shadow-sm: 0 1px 3px rgba(0,0,0,.08);
      --shadow-md: 0 4px 16px rgba(0,0,0,.10);
      --shadow-lg: 0 10px 32px rgba(0,0,0,.14);
      --radius-sm: 8px; --radius-md: 12px; --radius-lg: 16px; --radius-xl: 20px;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--g50);
      color: var(--gray800);
      min-height: 100vh;
      font-size: 15px;
      line-height: 1.6;
    }

    a { color: inherit; text-decoration: none; }
    img { display: block; max-width: 100%; }

    /* =============================================
       NAVBAR
    ============================================= */
    .navbar {
      background: linear-gradient(135deg, var(--g900) 0%, var(--g700) 60%, var(--g600) 100%);
      position: sticky; top: 0; z-index: 200;
      box-shadow: 0 4px 24px rgba(20,83,45,.35);
      height: 68px;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 1.75rem;
    }

    .nav-brand {
      display: flex; align-items: center; gap: 12px;
      text-decoration: none; flex-shrink: 0;
    }
    .nav-brand-icon {
      width: 44px; height: 44px;
      background: rgba(255,255,255,.18);
      border: 1.5px solid rgba(255,255,255,.3);
      border-radius: var(--radius-sm);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem; transition: background .2s;
    }
    .nav-brand:hover .nav-brand-icon { background: rgba(255,255,255,.26); }
    .nav-brand-text { line-height: 1.2; }
    .nav-brand-name {
      font-size: .95rem; font-weight: 700; color: white; display: block;
    }
    .nav-brand-sub {
      font-size: .68rem; color: rgba(255,255,255,.7); font-weight: 400;
    }

    .nav-right { display: flex; align-items: center; gap: .5rem; }

    .nav-user {
      display: flex; align-items: center; gap: .6rem;
      color: rgba(255,255,255,.85); font-size: .8rem; font-weight: 500;
      padding: .35rem .75rem;
      background: rgba(255,255,255,.1);
      border-radius: 999px;
    }
    .nav-user-avatar {
      width: 28px; height: 28px; border-radius: 6px;
      background: rgba(255,255,255,.25);
      display: flex; align-items: center; justify-content: center;
      font-size: .85rem; font-weight: 700; color: white; flex-shrink: 0;
    }

    /* hamburger */
    .hamburger {
      display: none; flex-direction: column; gap: 5px; cursor: pointer;
      border: none; background: transparent; padding: 6px; border-radius: 6px;
      transition: background .2s;
    }
    .hamburger:hover { background: rgba(255,255,255,.12); }
    .hamburger span {
      display: block; width: 22px; height: 2px;
      background: white; border-radius: 2px; transition: all .3s;
    }
    .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .hamburger.open span:nth-child(2) { opacity: 0; }
    .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    /* nav menu */
    .nav-menu {
      display: flex; align-items: center; gap: .2rem;
      list-style: none;
    }
    .nav-menu a {
      display: flex; align-items: center; gap: .45rem;
      color: rgba(255,255,255,.82); font-size: .82rem; font-weight: 500;
      padding: .45rem .9rem; border-radius: var(--radius-sm);
      transition: all .2s; white-space: nowrap;
    }
    .nav-menu a:hover { background: rgba(255,255,255,.14); color: white; }
    .nav-menu a.active {
      background: rgba(255,255,255,.2); color: white; font-weight: 600;
    }
    .nav-menu .nav-logout a {
      color: rgba(255,255,255,.75);
      border: 1px solid rgba(255,255,255,.2);
    }
    .nav-menu .nav-logout a:hover {
      background: rgba(220,38,38,.5); border-color: transparent; color: white;
    }

    /* Overlay for mobile */
    .nav-overlay {
      display: none; position: fixed; inset: 0; z-index: 150;
      background: rgba(0,0,0,.35); backdrop-filter: blur(2px);
    }
    .nav-overlay.show { display: block; }

    /* Responsive navbar */
    @media (max-width: 768px) {
      .hamburger { display: flex; }
      .nav-user { display: none; }
      .nav-menu {
        position: fixed; top: 0; left: -100%; z-index: 190;
        width: 270px; height: 100vh;
        background: linear-gradient(160deg, var(--g900), var(--g800));
        flex-direction: column; align-items: flex-start;
        padding: 5rem 1.25rem 2rem;
        gap: .25rem; transition: left .3s cubic-bezier(.4,0,.2,1);
        box-shadow: 6px 0 32px rgba(0,0,0,.3);
      }
      .nav-menu.open { left: 0; }
      .nav-menu a { width: 100%; padding: .75rem 1rem; font-size: .9rem; }
    }

    /* =============================================
       LAYOUT
    ============================================= */
    .main {
      max-width: 1280px; margin: 0 auto;
      padding: 2rem 1.75rem 3rem;
      animation: fadeUp .4s ease-out;
    }

    @media (max-width: 640px) { .main { padding: 1.25rem 1rem 2rem; } }

    /* =============================================
       PAGE HEADER
    ============================================= */
    .page-header { margin-bottom: 1.75rem; }
    .breadcrumb {
      display: flex; align-items: center; gap: .4rem;
      font-size: .78rem; color: var(--gray400); margin-bottom: .4rem;
    }
    .breadcrumb a { color: var(--g600); }
    .breadcrumb a:hover { text-decoration: underline; }
    .breadcrumb .sep { color: var(--gray400); }
    .page-header h1 {
      font-family: 'Fraunces', serif;
      font-size: 1.65rem; font-weight: 700; color: var(--g900);
    }
    .page-header p { color: var(--gray600); font-size: .875rem; margin-top: .2rem; }

    /* =============================================
       STAT CARDS
    ============================================= */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
      gap: 1.15rem; margin-bottom: 2rem;
    }
    .stat-card {
      background: white; border-radius: var(--radius-lg);
      padding: 1.35rem 1.25rem;
      box-shadow: var(--shadow-sm); border: 1px solid var(--gray200);
      display: flex; align-items: center; gap: 1rem;
      transition: transform .22s, box-shadow .22s;
    }
    .stat-card:hover {
      transform: translateY(-3px); box-shadow: var(--shadow-md);
    }
    .stat-icon {
      width: 52px; height: 52px; border-radius: var(--radius-md);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.4rem; flex-shrink: 0;
    }
    .si-green  { background: var(--g100); }
    .si-blue   { background: var(--blue100); }
    .si-amber  { background: var(--amber100); }
    .si-red    { background: var(--red100); }
    .stat-info h3 {
      font-size: 1.75rem; font-weight: 800; color: var(--g900); line-height: 1;
    }
    .stat-info p { font-size: .78rem; color: var(--gray600); margin-top: .2rem; font-weight: 500; }

    /* =============================================
       CARDS
    ============================================= */
    .card {
      background: white; border-radius: var(--radius-xl);
      box-shadow: var(--shadow-sm); border: 1px solid var(--gray200);
      overflow: hidden; margin-bottom: 1.75rem;
    }
    .card-header {
      padding: 1.1rem 1.5rem;
      border-bottom: 1px solid var(--gray100);
      display: flex; align-items: center; justify-content: space-between;
      background: linear-gradient(90deg, #fafffe, white);
    }
    .card-header h2 {
      font-size: 1rem; font-weight: 700; color: var(--g900);
      display: flex; align-items: center; gap: .5rem;
    }
    .card-header .card-badge {
      background: var(--g100); color: var(--g700);
      font-size: .72rem; font-weight: 600;
      padding: .2rem .6rem; border-radius: 999px;
    }
    .card-body { padding: 1.5rem; }

    /* =============================================
       TABLE
    ============================================= */
    .table-wrap { overflow-x: auto; border-radius: var(--radius-lg); }
    table { width: 100%; border-collapse: collapse; font-size: .85rem; min-width: 600px; }
    thead tr {
      background: linear-gradient(135deg, var(--g900), var(--g600));
      color: white;
    }
    thead th {
      padding: .9rem 1.1rem; text-align: left;
      font-weight: 600; font-size: .75rem;
      text-transform: uppercase; letter-spacing: .06em; white-space: nowrap;
    }
    tbody tr { border-bottom: 1px solid var(--gray100); transition: background .15s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: var(--g50); }
    tbody td { padding: .9rem 1.1rem; color: var(--gray700); vertical-align: middle; }

    /* =============================================
       AVATAR
    ============================================= */
    .dosen-avatar {
      width: 52px; height: 52px; border-radius: var(--radius-sm);
      object-fit: cover; object-position: top center; border: 2px solid var(--g200); box-shadow: var(--shadow-sm);
    }

    /* =============================================
       BADGES
    ============================================= */
    .badge {
      display: inline-flex; align-items: center; gap: .3rem;
      padding: .22rem .7rem; border-radius: 999px;
      font-size: .72rem; font-weight: 600; white-space: nowrap;
    }
    .badge::before {
      content: ''; width: 6px; height: 6px; border-radius: 50%;
      display: inline-block; flex-shrink: 0;
    }
    .badge-green  { background: var(--g100);    color: var(--g700);    }
    .badge-green::before  { background: var(--g600); }
    .badge-red    { background: var(--red100);  color: var(--red700);  }
    .badge-red::before    { background: var(--red600); }
    .badge-amber  { background: var(--amber100);color: var(--amber700);}
    .badge-amber::before  { background: var(--amber700); }
    .badge-blue   { background: var(--blue100); color: var(--blue700); }
    .badge-blue::before   { background: var(--blue700); }
    .badge-gray   { background: var(--gray100); color: var(--gray600); }
    .badge-gray::before   { background: var(--gray400); }

    /* =============================================
       ACTION BUTTONS
    ============================================= */
    .btn-row { display: flex; gap: .4rem; flex-wrap: wrap; }
    .btn-sm {
      display: inline-flex; align-items: center; gap: .3rem;
      padding: .28rem .65rem; border-radius: 6px;
      font-size: .72rem; font-weight: 600; border: none; cursor: pointer;
      transition: all .15s; font-family: inherit;
    }
    .btn-edit   { background: var(--blue100);  color: var(--blue700);  }
    .btn-edit:hover  { background: #bfdbfe; }
    .btn-del    { background: var(--red100);   color: var(--red700);   }
    .btn-del:hover   { background: #fecaca; }
    .btn-view   { background: var(--g100);     color: var(--g700);     }
    .btn-view:hover  { background: var(--g200); }

    /* =============================================
       PROFILE HERO (Dashboard)
    ============================================= */
    .profile-hero {
      background: linear-gradient(135deg, var(--g900) 0%, var(--g800) 45%, var(--g600) 100%);
      border-radius: var(--radius-xl); padding: 2.5rem;
      color: white; position: relative; overflow: hidden;
      margin-bottom: 2rem;
      box-shadow: 0 8px 32px rgba(20,83,45,.3);
    }
    .profile-hero::before {
      content: ''; position: absolute; top: -40%; right: -5%;
      width: 380px; height: 380px;
      background: rgba(255,255,255,.06); border-radius: 50%;
    }
    .profile-hero::after {
      content: ''; position: absolute; bottom: -60%; left: 20%;
      width: 280px; height: 280px;
      background: rgba(255,255,255,.04); border-radius: 50%;
    }
    .profile-inner {
      display: flex; align-items: center; gap: 2rem;
      position: relative; z-index: 1;
    }
    .profile-emblem {
      width: 96px; height: 96px; flex-shrink: 0;
      background: rgba(255,255,255,.15);
      border: 2px solid rgba(255,255,255,.3);
      border-radius: var(--radius-xl);
      display: flex; align-items: center; justify-content: center;
      font-size: 3rem;
    }
    .profile-text h1 {
      font-family: 'Fraunces', serif;
      font-size: 1.7rem; font-weight: 700; color: white; margin-bottom: .3rem;
    }
    .profile-text .dept {
      font-size: .95rem; color: rgba(255,255,255,.82);
      margin-bottom: .85rem; font-weight: 500;
    }
    .profile-tags { display: flex; gap: .5rem; flex-wrap: wrap; }
    .profile-tag {
      background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.25);
      color: rgba(255,255,255,.9); font-size: .72rem; font-weight: 600;
      padding: .25rem .75rem; border-radius: 999px;
    }

    @media (max-width: 600px) {
      .profile-inner { flex-direction: column; text-align: center; gap: 1.25rem; }
      .profile-emblem { width: 76px; height: 76px; font-size: 2.2rem; }
      .profile-text h1 { font-size: 1.35rem; }
      .profile-tags { justify-content: center; }
    }

    /* =============================================
       INFO GRID (Dashboard)
    ============================================= */
    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.15rem; margin-top: 1.5rem;
    }
    .info-card {
      background: white; border-radius: var(--radius-lg);
      padding: 1.35rem 1.25rem;
      box-shadow: var(--shadow-sm); border: 1px solid var(--gray200);
    }
    .info-card h3 {
      font-size: .75rem; font-weight: 700; color: var(--gray400);
      text-transform: uppercase; letter-spacing: .06em;
      margin-bottom: .65rem; display: flex; align-items: center; gap: .4rem;
    }
    .info-card p { font-size: .875rem; color: var(--gray700); line-height: 1.7; }
    .info-card .highlight {
      font-weight: 700; color: var(--g700);
    }

    /* =============================================
       AUDIT LOG
    ============================================= */
    .audit-grid {
      display: flex; flex-direction: column; gap: .75rem;
    }
    .audit-item {
      display: flex; align-items: flex-start; gap: 1rem;
      background: white; border-radius: var(--radius-md);
      padding: 1.15rem 1.25rem;
      border-left: 4px solid var(--g500);
      box-shadow: var(--shadow-sm); border-top: 1px solid var(--gray100);
      border-right: 1px solid var(--gray100); border-bottom: 1px solid var(--gray100);
      transition: transform .2s, box-shadow .2s;
    }
    .audit-item:hover { transform: translateX(4px); box-shadow: var(--shadow-md); }
    .audit-item.absent { border-left-color: var(--red600); }

    .audit-time-block {
      min-width: 72px; text-align: center; flex-shrink: 0;
    }
    .audit-time-block .jam {
      font-size: .82rem; font-weight: 700; color: var(--g800);
      white-space: nowrap;
    }
    .audit-time-block .tgl {
      font-size: .68rem; color: var(--gray400); margin-top: .2rem;
    }

    .audit-dot {
      width: 10px; height: 10px; border-radius: 50%; margin-top: 5px;
      background: var(--g500); flex-shrink: 0;
    }
    .audit-item.absent .audit-dot { background: var(--red600); }

    .audit-body { flex: 1; }
    .audit-body .dosen { font-weight: 600; color: var(--gray800); font-size: .875rem; }
    .audit-body .activity {
      font-size: .8rem; color: var(--gray600); margin-top: .2rem;
      display: flex; align-items: center; gap: .4rem;
    }
    .audit-body .room {
      font-size: .75rem; color: var(--gray400); margin-top: .2rem;
    }

    /* =============================================
       FOOTER
    ============================================= */
    .footer {
      text-align: center; padding: 1.5rem;
      color: var(--gray400); font-size: .78rem;
      border-top: 1px solid var(--gray200); margin-top: 2.5rem;
    }
    .footer span { color: var(--g600); font-weight: 600; }

    /* =============================================
       ANIMATIONS
    ============================================= */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(12px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .anim { animation: fadeUp .4s ease-out both; }
    .anim-1 { animation-delay: .08s; }
    .anim-2 { animation-delay: .16s; }
    .anim-3 { animation-delay: .24s; }
    .anim-4 { animation-delay: .32s; }

    /* =============================================
       LOGIN PAGE
    ============================================= */
    .login-bg {
      min-height: 100vh;
      background: linear-gradient(145deg, var(--g900) 0%, var(--g700) 55%, var(--g500) 100%);
      display: flex; align-items: center; justify-content: center;
      padding: 1.5rem; position: relative; overflow: hidden;
    }
    .login-bg::before {
      content: ''; position: absolute; top: -25%; left: -10%;
      width: 550px; height: 550px;
      background: rgba(255,255,255,.06); border-radius: 50%;
    }
    .login-bg::after {
      content: ''; position: absolute; bottom: -30%; right: -5%;
      width: 420px; height: 420px;
      background: rgba(255,255,255,.04); border-radius: 50%;
    }
    .login-card {
      background: white; border-radius: 24px;
      padding: 2.75rem 2.5rem;
      width: 100%; max-width: 430px;
      box-shadow: 0 30px 70px rgba(0,0,0,.25);
      position: relative; z-index: 1;
      animation: fadeUp .5s ease-out;
    }
    .login-emblem {
      width: 66px; height: 66px; margin: 0 auto 1.5rem;
      background: linear-gradient(135deg, var(--g900), var(--g600));
      border-radius: 18px;
      display: flex; align-items: center; justify-content: center;
      font-size: 2rem; box-shadow: 0 8px 24px rgba(20,83,45,.35);
    }
    .login-card h1 {
      font-family: 'Fraunces', serif;
      font-size: 1.55rem; font-weight: 700; color: var(--g900);
      text-align: center; margin-bottom: .3rem;
    }
    .login-card .login-sub {
      text-align: center; color: var(--gray600); font-size: .85rem;
      margin-bottom: 2rem;
    }
    .form-group { margin-bottom: 1.15rem; }
    .form-group label {
      display: block; font-size: .82rem; font-weight: 600;
      color: var(--gray700); margin-bottom: .45rem;
    }
    .form-input {
      width: 100%; padding: .75rem 1rem;
      border: 1.5px solid var(--gray200); border-radius: var(--radius-sm);
      font-size: .9rem; color: var(--gray800); font-family: inherit;
      transition: border-color .2s, box-shadow .2s; outline: none;
      background: var(--gray50);
    }
    .form-input:focus {
      border-color: var(--g600);
      box-shadow: 0 0 0 3px rgba(22,163,74,.15);
      background: white;
    }
    .btn-login {
      width: 100%; padding: .85rem;
      background: linear-gradient(135deg, var(--g900), var(--g600));
      color: white; border: none; border-radius: var(--radius-sm);
      font-size: .95rem; font-weight: 700; cursor: pointer;
      transition: all .22s; font-family: inherit; margin-top: .5rem;
      letter-spacing: .02em;
    }
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(22,163,74,.4);
    }
    .btn-login:active { transform: translateY(0); }
    .alert-err {
      background: var(--red100); color: var(--red700);
      padding: .75rem 1rem; border-radius: var(--radius-sm);
      font-size: .83rem; margin-bottom: 1.15rem;
      display: flex; align-items: center; gap: .5rem;
      border: 1px solid #fecaca;
    }
    .cred-hint {
      background: var(--g50); border: 1px solid var(--g200);
      border-radius: var(--radius-sm); padding: .85rem 1rem;
      margin-top: 1.25rem; font-size: .78rem; color: var(--g700);
    }
    .cred-hint strong {
      display: block; margin-bottom: .5rem; color: var(--g900);
      font-size: .8rem;
    }
    .cred-hint code {
      background: white; border: 1px solid var(--g200);
      border-radius: 5px; padding: .1rem .45rem;
      font-family: monospace; font-size: .8rem;
    }

    /* =============================================
       RESPONSIVE HELPERS
    ============================================= */
    @media (max-width: 480px) {
      .stats-grid { grid-template-columns: 1fr 1fr; }
      .stat-card { padding: 1rem; }
      .stat-icon { width: 42px; height: 42px; font-size: 1.2rem; }
      .stat-info h3 { font-size: 1.4rem; }
    }
    @media (max-width: 360px) {
      .stats-grid { grid-template-columns: 1fr; }
    }

    /* Separator line */
    .sep-line {
      border: none; border-top: 1px solid var(--gray200); margin: 1.5rem 0;
    }

    /* SKS badge */
    .sks-badge {
      display: inline-flex; align-items: center;
      background: var(--g100); color: var(--g700);
      font-size: .78rem; font-weight: 700;
      padding: .22rem .65rem; border-radius: var(--radius-sm);
    }
  </style>
</head>
<body>
<?php
