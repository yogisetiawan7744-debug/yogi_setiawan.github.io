<?php
/**
 * Komponen Navbar — sertakan setelah header.php pada halaman yang sudah login.
 */
$user = $_SESSION[SESSION_KEY] ?? [];
$navItems = [
    ['href' => 'dashboard.php', 'key' => 'dashboard', 'icon' => '🏠', 'label' => 'Dashboard'],
    ['href' => 'dosen.php',     'key' => 'dosen',     'icon' => '👨‍🏫', 'label' => 'Data Dosen'],
    ['href' => 'matkul.php',    'key' => 'matkul',    'icon' => '📚', 'label' => 'Mata Kuliah'],
    ['href' => 'audit.php',     'key' => 'audit',     'icon' => '📋', 'label' => 'Audit'],
];
?>
<nav class="navbar">
  <a href="dashboard.php" class="nav-brand">
    <div class="nav-brand-icon">🎓</div>
    <div class="nav-brand-text">
      <span class="nav-brand-name">SIAKAD <?= INSTITUTION_SHORT ?></span>
      <span class="nav-brand-sub"><?= PRODI ?></span>
    </div>
  </a>

  <div class="nav-right">
    <div class="nav-user">
      <div class="nav-user-avatar"><?= htmlspecialchars($user['avatar'] ?? 'U') ?></div>
      <span><?= htmlspecialchars($user['name'] ?? 'Pengguna') ?></span>
      <span style="background:rgba(255,255,255,.15);border-radius:999px;padding:.1rem .5rem;font-size:.65rem;">
        <?= strtoupper(htmlspecialchars($user['role'] ?? '')) ?>
      </span>
    </div>

    <button class="hamburger" id="hamburger" aria-label="Menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>

  <ul class="nav-menu" id="navMenu">
    <?php foreach ($navItems as $item): ?>
      <li>
        <a href="<?= $item['href'] ?>" class="<?= $activePage === $item['key'] ? 'active' : '' ?>">
          <?= $item['icon'] ?> <?= $item['label'] ?>
        </a>
      </li>
    <?php endforeach; ?>
    <li class="nav-logout">
      <a href="logout.php">🚪 Logout</a>
    </li>
  </ul>
</nav>

<div class="nav-overlay" id="navOverlay"></div>

<script>
  (function () {
    var btn     = document.getElementById('hamburger');
    var menu    = document.getElementById('navMenu');
    var overlay = document.getElementById('navOverlay');
    function toggleMenu(open) {
      btn.classList.toggle('open', open);
      menu.classList.toggle('open', open);
      overlay.classList.toggle('show', open);
      btn.setAttribute('aria-expanded', open);
    }
    btn.addEventListener('click', function () { toggleMenu(!menu.classList.contains('open')); });
    overlay.addEventListener('click', function () { toggleMenu(false); });
  })();
</script>
