<?php
/**
 * Halaman Dashboard — Profil UNSIQ & Ringkasan Data
 */
require_once 'config.php';
require_once 'classes/Auth.php';
require_once 'classes/Dosen.php';
require_once 'classes/MataKuliah.php';
require_once 'classes/AuditLog.php';

session_start();

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$user       = $auth->getCurrentUser();
$dosen      = new Dosen();
$matkul     = new MataKuliah();
$audit      = new AuditLog();
$pageTitle  = 'Dashboard';
$activePage = 'dashboard';

require_once 'includes/header.php';
?>

<?php require_once 'includes/navbar.php'; ?>

<main class="main">

  <!-- Page Header -->
  <div class="page-header anim">
    <div class="breadcrumb">
      <span>🏠</span><span class="sep">›</span><span>Dashboard</span>
    </div>
    <h1>Dashboard</h1>
    <p>Selamat datang, <strong><?= htmlspecialchars($user['name']) ?></strong> — <?= date('l, d F Y') ?></p>
  </div>

  <!-- Profil Kampus Hero -->
  <div class="profile-hero anim anim-1">
    <div class="profile-inner">
      <div class="profile-emblem">🕌</div>
      <div class="profile-text">
        <h1><?= INSTITUTION ?></h1>
        <p class="dept">📍 <?= FAKULTAS ?> — Program Studi <?= PRODI ?></p>
        <div class="profile-tags">
          <span class="profile-tag">🌟 <?= INSTITUTION_SHORT ?></span>
          <span class="profile-tag">⭐ Akreditasi <?= AKREDITASI ?></span>
          <span class="profile-tag">📅 Berdiri <?= TAHUN_BERDIRI ?></span>
          <span class="profile-tag">📍 Wonosobo, Jawa Tengah</span>
          <span class="profile-tag">🎓 Sarjana Komputer (S.Kom)</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistik -->
  <div class="stats-grid anim anim-2">
    <div class="stat-card">
      <div class="stat-icon si-green">👨‍🏫</div>
      <div class="stat-info"><h3><?= $dosen->count() ?></h3><p>Total Dosen</p></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-green">✅</div>
      <div class="stat-info"><h3><?= $dosen->countByStatus('Aktif') ?></h3><p>Dosen Aktif</p></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-blue">📚</div>
      <div class="stat-info"><h3><?= $matkul->count() ?></h3><p>Mata Kuliah</p></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-amber">🎯</div>
      <div class="stat-info"><h3><?= $matkul->totalSKS() ?></h3><p>Total SKS</p></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-green">📋</div>
      <div class="stat-info"><h3><?= $audit->count() ?></h3><p>Log Aktivitas</p></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-red">📊</div>
      <div class="stat-info"><h3><?= $audit->attendanceRate() ?>%</h3><p>Kehadiran</p></div>
    </div>
  </div>

  <!-- Profil Kampus Detail -->
  <div class="card anim anim-3">
    <div class="card-header">
      <h2>🏛️ Profil <?= INSTITUTION_SHORT ?></h2>
    </div>
    <div class="card-body">
      <div class="info-grid">
        <div class="info-card">
          <h3>🌟 Visi</h3>
          <p>Menjadi universitas Islam yang <span class="highlight">unggul dalam Sains dan Ilmu Al-Quran</span>, menghasilkan lulusan yang beriman, bertaqwa, berilmu, dan berakhlak mulia serta mampu bersaing di era global.</p>
        </div>
        <div class="info-card">
          <h3>🎯 Misi</h3>
          <p>
            Menyelenggarakan pendidikan tinggi berbasis <span class="highlight">integrasi ilmu pengetahuan dan nilai-nilai Al-Quran</span>,
            melaksanakan penelitian serta pengabdian kepada masyarakat yang bermanfaat bagi pengembangan ilmu dan peradaban Islam.
          </p>
        </div>
        <div class="info-card">
          <h3>📍 Informasi Umum</h3>
          <p>
            <strong>Nama Lengkap:</strong> <?= INSTITUTION ?><br>
            <strong>Singkatan:</strong> <span class="highlight"><?= INSTITUTION_SHORT ?></span><br>
            <strong>Fakultas:</strong> <?= FAKULTAS ?><br>
            <strong>Akreditasi:</strong> <span class="highlight"><?= AKREDITASI ?></span><br>
            <strong>Berdiri:</strong> <?= TAHUN_BERDIRI ?><br>
            <strong>Jenjang:</strong> Sarjana (S1) — S.Kom
          </p>
        </div>
        <div class="info-card">
          <h3>📬 Kontak</h3>
          <p>
            <strong>Email:</strong> <?= EMAIL_KAMPUS ?><br>
            <strong>Telepon:</strong> <?= TELP_KAMPUS ?><br>
            <strong>Alamat:</strong> <?= ALAMAT ?><br>
            <strong>Website:</strong> <span class="highlight"><?= WEBSITE ?></span>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Aktivitas Terkini -->
  <div class="card anim anim-4">
    <div class="card-header">
      <h2>🕐 Aktivitas Terkini</h2>
      <a href="audit.php" style="font-size:.8rem;color:var(--g600);font-weight:600;">Lihat semua →</a>
    </div>
    <div class="card-body">
      <div class="audit-grid">
        <?php foreach (array_slice($audit->getAll(), 0, 4) as $log):
          $isAbsent = $log['status'] === 'Tidak Hadir';
          $badge = $isAbsent
            ? '<span class="badge badge-red">Tidak Hadir</span>'
            : '<span class="badge badge-green">Hadir</span>';
        ?>
        <div class="audit-item <?= $isAbsent ? 'absent' : '' ?>">
          <div class="audit-time-block">
            <div class="jam"><?= $log['jam_mulai'] ?>–<?= $log['jam_selesai'] ?></div>
            <div class="tgl"><?= date('d M', strtotime($log['tanggal'])) ?></div>
          </div>
          <div class="audit-dot"></div>
          <div class="audit-body">
            <div class="dosen"><?= htmlspecialchars($log['nama_dosen']) ?></div>
            <div class="activity">📖 <?= htmlspecialchars($log['aktivitas']) ?> &nbsp;<?= $badge ?></div>
            <div class="room">📍 <?= htmlspecialchars($log['ruangan']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</main>

<?php require_once 'includes/footer.php'; ?>
