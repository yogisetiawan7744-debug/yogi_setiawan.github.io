<?php
/**
 * Halaman Audit — Log aktivitas dosen saat jam mengajar
 */
require_once 'config.php';
require_once 'classes/Auth.php';
require_once 'classes/AuditLog.php';

session_start();

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$auditModel = new AuditLog();
$logs       = $auditModel->getAll();
$pageTitle  = 'Audit Aktivitas';
$activePage = 'audit';

require_once 'includes/header.php';
?>

<?php require_once 'includes/navbar.php'; ?>

<main class="main">

  <!-- Breadcrumb & Header -->
  <div class="page-header anim">
    <div class="breadcrumb">
      <a href="dashboard.php">🏠 Dashboard</a>
      <span class="sep">›</span>
      <span>Audit</span>
    </div>
    <h1>Audit Aktivitas Dosen</h1>
    <p>Rekam jejak aktivitas seluruh dosen selama jam mengajar</p>
  </div>

  <!-- Statistik Audit -->
  <div class="stats-grid anim anim-1">
    <div class="stat-card">
      <div class="stat-icon si-green">📋</div>
      <div class="stat-info">
        <h3><?= $auditModel->count() ?></h3>
        <p>Total Aktivitas</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-green">✅</div>
      <div class="stat-info">
        <h3><?= $auditModel->countByStatus('Hadir') ?></h3>
        <p>Hadir</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-red">❌</div>
      <div class="stat-info">
        <h3><?= $auditModel->countByStatus('Tidak Hadir') ?></h3>
        <p>Tidak Hadir</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-amber">📊</div>
      <div class="stat-info">
        <h3><?= $auditModel->attendanceRate() ?>%</h3>
        <p>Kehadiran</p>
      </div>
    </div>
  </div>

  <!-- Progress Bar Kehadiran -->
  <div class="card anim anim-2" style="margin-bottom:1.5rem;">
    <div class="card-body" style="padding:1.25rem 1.5rem;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.6rem;">
        <span style="font-size:.875rem;font-weight:600;color:var(--g800);">📈 Tingkat Kehadiran Dosen</span>
        <span style="font-size:.875rem;font-weight:700;color:var(--g700);"><?= $auditModel->attendanceRate() ?>%</span>
      </div>
      <div style="background:var(--gray200);border-radius:999px;height:10px;overflow:hidden;">
        <div style="width:<?= $auditModel->attendanceRate() ?>%;
                    background:linear-gradient(90deg,var(--g700),var(--g400));
                    height:100%;border-radius:999px;transition:width 1s ease;">
        </div>
      </div>
      <p style="font-size:.75rem;color:var(--gray400);margin-top:.5rem;">
        <?= $auditModel->countByStatus('Hadir') ?> hadir dari <?= $auditModel->count() ?> total sesi
      </p>
    </div>
  </div>

  <!-- Tabel Log Audit -->
  <div class="card anim anim-2">
    <div class="card-header">
      <h2>📋 Log Aktivitas</h2>
      <span class="card-badge"><?= $auditModel->count() ?> entri</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>ID Dosen</th>
            <th>Nama Dosen</th>
            <th>Aktivitas</th>
            <th>Ruangan</th>
            <th>Waktu</th>
            <th>Tanggal</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($logs as $i => $log):
            $isAbsent    = $log['status'] === 'Tidak Hadir';
            $statusClass = $isAbsent ? 'badge-red' : 'badge-green';
          ?>
          <tr style="<?= $isAbsent ? 'background:#fff8f8;' : '' ?>">
            <td style="color:var(--gray400);font-weight:600;font-size:.8rem;"><?= $i + 1 ?></td>
            <td>
              <code style="background:var(--g50);color:var(--g700);
                           padding:.2rem .5rem;border-radius:5px;
                           font-size:.78rem;font-weight:700;">
                <?= htmlspecialchars($log['id_dosen']) ?>
              </code>
            </td>
            <td style="font-weight:600;color:var(--gray800);font-size:.875rem;">
              <?= htmlspecialchars($log['nama_dosen']) ?>
            </td>
            <td style="color:var(--gray700);font-size:.85rem;">
              <?= htmlspecialchars($log['aktivitas']) ?>
            </td>
            <td style="font-size:.8rem;color:var(--gray600);">
              📍 <?= htmlspecialchars($log['ruangan']) ?>
            </td>
            <td style="font-size:.82rem;font-weight:600;color:var(--g800);white-space:nowrap;">
              🕐 <?= $log['jam_mulai'] ?>–<?= $log['jam_selesai'] ?>
            </td>
            <td style="font-size:.8rem;color:var(--gray600);white-space:nowrap;">
              📅 <?= date('d M Y', strtotime($log['tanggal'])) ?>
            </td>
            <td>
              <span class="badge <?= $statusClass ?>">
                <?= htmlspecialchars($log['status']) ?>
              </span>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Timeline View -->
  <div class="card anim anim-3">
    <div class="card-header">
      <h2>🕐 Timeline Aktivitas</h2>
    </div>
    <div class="card-body">
      <div class="audit-grid">
        <?php foreach ($logs as $log):
          $isAbsent    = $log['status'] === 'Tidak Hadir';
          $statusBadge = $isAbsent
            ? '<span class="badge badge-red">Tidak Hadir</span>'
            : '<span class="badge badge-green">Hadir</span>';
        ?>
        <div class="audit-item <?= $isAbsent ? 'absent' : '' ?>">
          <div class="audit-time-block">
            <div class="jam"><?= $log['jam_mulai'] ?>–<?= $log['jam_selesai'] ?></div>
            <div class="tgl"><?= date('d/m', strtotime($log['tanggal'])) ?></div>
          </div>
          <div class="audit-dot"></div>
          <div class="audit-body">
            <div class="dosen">
              <code style="background:var(--g50);color:var(--g700);
                           padding:.1rem .4rem;border-radius:4px;
                           font-size:.72rem;margin-right:.4rem;">
                <?= $log['id_dosen'] ?>
              </code>
              <?= htmlspecialchars($log['nama_dosen']) ?>
            </div>
            <div class="activity">
              📖 <?= htmlspecialchars($log['aktivitas']) ?>
              &nbsp;<?= $statusBadge ?>
            </div>
            <div class="room">📍 <?= htmlspecialchars($log['ruangan']) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</main>

<?php require_once 'includes/footer.php'; ?>
