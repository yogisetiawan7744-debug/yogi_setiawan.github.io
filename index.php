<?php
/**
 * Halaman Login — Pintu masuk SIAKAD UNSIQ
 */
require_once 'config.php';
require_once 'classes/Auth.php';

session_start();

$auth  = new Auth();
$error = '';

// Redirect jika sudah login
if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

// Proses form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password tidak boleh kosong.';
    } elseif ($auth->login($username, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password yang Anda masukkan salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — SIAKAD <?= INSTITUTION_SHORT ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:wght@700&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --g50:#f0fdf4;--g100:#dcfce7;--g200:#bbf7d0;--g500:#22c55e;
      --g600:#16a34a;--g700:#15803d;--g800:#166534;--g900:#14532d;
      --gray50:#f9fafb;--gray100:#f3f4f6;--gray200:#e5e7eb;
      --gray400:#9ca3af;--gray600:#4b5563;--gray700:#374151;--gray800:#1f2937;
      --red100:#fee2e2;--red700:#b91c1c;
    }
    body { font-family:'Plus Jakarta Sans',sans-serif; }

    .login-bg {
      min-height: 100vh;
      background: linear-gradient(145deg, var(--g900) 0%, var(--g700) 55%, var(--g500) 100%);
      display: flex; align-items: center; justify-content: center;
      padding: 1.5rem; position: relative; overflow: hidden;
    }
    /* decorative circles */
    .login-bg::before {
      content:''; position:absolute; top:-25%; left:-10%;
      width:550px; height:550px; background:rgba(255,255,255,.06); border-radius:50%;
    }
    .login-bg::after {
      content:''; position:absolute; bottom:-30%; right:-5%;
      width:420px; height:420px; background:rgba(255,255,255,.04); border-radius:50%;
    }
    /* floating grid pattern */
    .grid-pattern {
      position: absolute; inset: 0; z-index: 0;
      background-image:
        linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
      background-size: 40px 40px;
    }

    .login-wrap {
      position: relative; z-index: 1;
      display: flex; gap: 0; align-items: stretch;
      width: 100%; max-width: 860px;
      border-radius: 24px; overflow: hidden;
      box-shadow: 0 40px 80px rgba(0,0,0,.35);
      animation: fadeUp .5s ease-out;
    }

    /* Left panel — branding */
    .login-brand {
      background: rgba(255,255,255,.08);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,.15);
      border-right: none;
      padding: 3rem 2.5rem;
      flex: 1; display: flex; flex-direction: column;
      justify-content: center; gap: 1.5rem;
      min-width: 280px;
    }
    .brand-logo {
      width: 72px; height: 72px;
      background: rgba(255,255,255,.18);
      border: 2px solid rgba(255,255,255,.3);
      border-radius: 20px;
      display: flex; align-items: center; justify-content: center;
      font-size: 2.4rem;
    }
    .brand-name {
      font-family: 'Fraunces', serif;
      font-size: 1.9rem; font-weight: 700;
      color: white; line-height: 1.15;
    }
    .brand-name span { color: rgba(255,255,255,.6); font-size: 1rem; display: block; margin-top: .25rem; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; }
    .brand-desc { color: rgba(255,255,255,.7); font-size: .85rem; line-height: 1.7; }
    .brand-tags { display: flex; flex-direction: column; gap: .5rem; }
    .brand-tag {
      display: flex; align-items: center; gap: .6rem;
      color: rgba(255,255,255,.8); font-size: .8rem;
    }
    .brand-tag-dot {
      width: 7px; height: 7px; border-radius: 50%;
      background: var(--g400); flex-shrink: 0;
    }

    /* Right panel — form */
    .login-card {
      background: white;
      padding: 3rem 2.5rem;
      width: 380px; flex-shrink: 0;
      display: flex; flex-direction: column; justify-content: center;
    }
    .login-card h2 {
      font-family: 'Fraunces', serif;
      font-size: 1.5rem; font-weight: 700;
      color: var(--g900); margin-bottom: .3rem;
    }
    .login-card .sub {
      font-size: .83rem; color: var(--gray600); margin-bottom: 2rem;
    }
    .form-group { margin-bottom: 1.15rem; }
    .form-group label {
      display: block; font-size: .82rem; font-weight: 600;
      color: var(--gray700); margin-bottom: .45rem;
    }
    .form-input {
      width: 100%; padding: .75rem 1rem;
      border: 1.5px solid var(--gray200); border-radius: 8px;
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
      color: white; border: none; border-radius: 8px;
      font-size: .95rem; font-weight: 700; cursor: pointer;
      transition: all .22s; font-family: inherit; margin-top: .5rem;
    }
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(22,163,74,.4);
    }
    .btn-login:active { transform: translateY(0); }
    .alert-err {
      background: var(--red100); color: var(--red700);
      padding: .75rem 1rem; border-radius: 8px; font-size: .83rem;
      margin-bottom: 1.15rem; display: flex; align-items: center;
      gap: .5rem; border: 1px solid #fecaca;
    }
    .login-footer {
      margin-top: 2rem; padding-top: 1.25rem;
      border-top: 1px solid var(--gray200);
      text-align: center; font-size: .75rem; color: var(--gray400);
    }

    @keyframes fadeUp {
      from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}
    }

    /* Responsive: stack on small screens */
    @media (max-width: 700px) {
      .login-wrap { flex-direction: column; max-width: 420px; }
      .login-brand { padding: 2rem 1.75rem; min-width: unset; border-right: 1px solid rgba(255,255,255,.15); border-bottom: none; }
      .login-card { width: 100%; padding: 2rem 1.75rem; }
      .brand-name { font-size: 1.5rem; }
    }
  </style>
</head>
<body>
<div class="login-bg">
  <div class="grid-pattern"></div>

  <div class="login-wrap">
    <!-- Left branding panel -->
    <div class="login-brand">
      <div class="brand-logo">🎓</div>
      <div>
        <div class="brand-name">
          SIAKAD
          <span><?= INSTITUTION_SHORT ?> — <?= PRODI ?></span>
        </div>
        <p class="brand-desc">
          Sistem Informasi Akademik <?= INSTITUTION ?>.
          Kelola data dosen, mata kuliah, dan rekam aktivitas mengajar secara terpadu.
        </p>
      </div>
      <div class="brand-tags">
        <div class="brand-tag"><div class="brand-tag-dot"></div><?= INSTITUTION ?></div>
        <div class="brand-tag"><div class="brand-tag-dot"></div><?= FAKULTAS ?></div>
        <div class="brand-tag"><div class="brand-tag-dot"></div>Akreditasi <?= AKREDITASI ?></div>
        <div class="brand-tag"><div class="brand-tag-dot"></div>Berdiri <?= TAHUN_BERDIRI ?></div>
      </div>
    </div>

    <!-- Right form panel -->
    <div class="login-card">
      <h2>Masuk ke Akun</h2>
      <p class="sub">Silakan masukkan kredensial Anda untuk melanjutkan.</p>

      <?php if ($error): ?>
        <div class="alert-err">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="index.php" autocomplete="off">
        <div class="form-group">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            name="username"
            class="form-input"
            placeholder="Masukkan username…"
            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
            required autofocus
          />
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-input"
            placeholder="Masukkan password…"
            required
          />
        </div>
        <button type="submit" class="btn-login">🔐 Masuk</button>
      </form>

      <div class="login-footer">
        &copy; <?= date('Y') ?> <?= INSTITUTION_SHORT ?> · <?= WEBSITE ?>
      </div>
    </div>
  </div>
</div>
</body>
</html>
