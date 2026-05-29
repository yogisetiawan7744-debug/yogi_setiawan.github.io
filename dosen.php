<?php
/**
 * Halaman Data Dosen — Tabel lengkap dosen program studi
 */
require_once 'config.php';
require_once 'classes/Auth.php';
require_once 'classes/Dosen.php';

session_start();

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$dosenModel = new Dosen();
$dosenList  = $dosenModel->getAll();
$pageTitle  = 'Data Dosen';
$activePage = 'dosen';

require_once 'includes/header.php';
?>

<?php require_once 'includes/navbar.php'; ?>

<main class="main">

  <!-- Breadcrumb & Header -->
  <div class="page-header anim">
    <div class="breadcrumb">
      <a href="dashboard.php">🏠 Dashboard</a>
      <span class="sep">›</span>
      <span>Data Dosen</span>
    </div>
    <h1>Data Dosen</h1>
    <p>Daftar seluruh dosen aktif Program Studi <?= PRODI ?></p>
  </div>

  <!-- Stats Bar -->
  <div class="stats-grid anim anim-1">
    <div class="stat-card">
      <div class="stat-icon si-green">👨‍🏫</div>
      <div class="stat-info">
        <h3><?= $dosenModel->count() ?></h3>
        <p>Total Dosen</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-green">✅</div>
      <div class="stat-info">
        <h3><?= $dosenModel->countByStatus('Aktif') ?></h3>
        <p>Dosen Aktif</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-amber">⏸️</div>
      <div class="stat-info">
        <h3><?= $dosenModel->countByStatus('Cuti') ?></h3>
        <p>Dosen Cuti</p>
      </div>
    </div>
  </div>

  <!-- Tabel Dosen -->
  <div class="card anim anim-2">
    <div class="card-header">
      <h2>👨‍🏫 Tabel Data Dosen</h2>
      <span class="card-badge"><?= $dosenModel->count() ?> dosen</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>ID Dosen</th>
            <th>Foto</th>
            <th>Nama Dosen</th>
            <th>Email Dosen</th>
            <th>Program Studi</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($dosenList as $i => $d): ?>
          <?php
            $isAktif = $d['status'] === 'Aktif';
            $badgeClass = $isAktif ? 'badge-green' : 'badge-amber';
          ?>
          <tr>
            <!-- No urut -->
            <td style="font-weight:600;color:var(--gray400);font-size:.8rem;"><?= $i + 1 ?></td>

            <!-- ID Dosen -->
            <td>
              <code style="background:var(--g50);color:var(--g700);
                           padding:.2rem .5rem;border-radius:5px;
                           font-size:.78rem;font-weight:700;">
                <?= htmlspecialchars($d['id']) ?>
              </code>
            </td>

            <!-- Foto -->
            <td>
              <img
                src="<?= htmlspecialchars($d['foto']) ?>"
                alt="Foto <?= htmlspecialchars($d['nama']) ?>"
                class="dosen-avatar"
                loading="lazy"
              />
            </td>

            <!-- Nama -->
            <td>
              <span style="font-weight:600;color:var(--gray800);">
                <?= htmlspecialchars($d['nama']) ?>
              </span>
              <br>
              <span style="font-size:.72rem;color:var(--gray400);">
                NIDN: <?= htmlspecialchars($d['nidn']) ?>
              </span>
            </td>

            <!-- Email -->
            <td>
              <a href="mailto:<?= htmlspecialchars($d['email']) ?>"
                 style="color:var(--g700);font-size:.83rem;font-weight:500;">
                ✉️ <?= htmlspecialchars($d['email']) ?>
              </a>
            </td>

            <!-- Program Studi -->
            <td style="font-size:.85rem;">
              <?= htmlspecialchars($d['prodi']) ?>
            </td>

            <!-- Status -->
            <td>
              <span class="badge <?= $badgeClass ?>">
                <?= htmlspecialchars($d['status']) ?>
              </span>
            </td>

            <!-- Aksi -->
            <td>
              <div class="btn-row">
                <button class="btn-sm btn-view" onclick="alert('Detail: <?= htmlspecialchars(addslashes($d['nama'])) ?>')">
                  👁 Detail
                </button>
                <?php if ($auth->isAdmin()): ?>
                <button class="btn-sm btn-edit" onclick="alert('Edit: <?= htmlspecialchars(addslashes($d['nama'])) ?>')">
                  ✏️ Edit
                </button>
                <button class="btn-sm btn-del" onclick="return confirm('Hapus <?= htmlspecialchars(addslashes($d['nama'])) ?>?')">
                  🗑️ Hapus
                </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div><!-- /.table-wrap -->
  </div><!-- /.card -->

  <?php if (!$auth->isAdmin()): ?>
  <p class="anim anim-3" style="font-size:.8rem;color:var(--gray400);margin-top:-.75rem;">
    ℹ️ Login sebagai <strong>admin</strong> untuk mengakses fitur edit dan hapus.
  </p>
  <?php endif; ?>

</main>

<?php require_once 'includes/footer.php'; ?>
