<?php
/**
 * Halaman Mata Kuliah — Tabel daftar mata kuliah program studi
 */
require_once 'config.php';
require_once 'classes/Auth.php';
require_once 'classes/MataKuliah.php';

session_start();

$auth = new Auth();
if (!$auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$mkModel   = new MataKuliah();
$mkList    = $mkModel->getAll();
$pageTitle  = 'Mata Kuliah';
$activePage = 'matkul';

require_once 'includes/header.php';
?>

<?php require_once 'includes/navbar.php'; ?>

<main class="main">

  <!-- Breadcrumb & Header -->
  <div class="page-header anim">
    <div class="breadcrumb">
      <a href="dashboard.php">🏠 Dashboard</a>
      <span class="sep">›</span>
      <span>Mata Kuliah</span>
    </div>
    <h1>Mata Kuliah</h1>
    <p>Daftar mata kuliah yang tersedia di Program Studi <?= PRODI ?></p>
  </div>

  <!-- Stats -->
  <div class="stats-grid anim anim-1">
    <div class="stat-card">
      <div class="stat-icon si-blue">📚</div>
      <div class="stat-info">
        <h3><?= $mkModel->count() ?></h3>
        <p>Total Mata Kuliah</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-green">🎯</div>
      <div class="stat-info">
        <h3><?= $mkModel->totalSKS() ?></h3>
        <p>Total SKS</p>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-amber">📐</div>
      <div class="stat-info">
        <h3><?= $mkModel->count() > 0 ? round($mkModel->totalSKS() / $mkModel->count(), 1) : 0 ?></h3>
        <p>Rata-rata SKS</p>
      </div>
    </div>
  </div>

  <!-- Tabel Mata Kuliah -->
  <div class="card anim anim-2">
    <div class="card-header">
      <h2>📚 Tabel Mata Kuliah</h2>
      <span class="card-badge"><?= $mkModel->count() ?> mata kuliah</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($mkList as $mk): ?>
          <tr>
            <!-- ID -->
            <td style="font-weight:700;color:var(--gray400);font-size:.82rem;">
              <?= $mk['id'] ?>
            </td>

            <!-- Kode -->
            <td>
              <code style="background:var(--blue100);color:var(--blue700);
                           padding:.22rem .55rem;border-radius:5px;
                           font-size:.8rem;font-weight:700;">
                <?= htmlspecialchars($mk['kode']) ?>
              </code>
            </td>

            <!-- Nama -->
            <td>
              <span style="font-weight:600;color:var(--gray800);">
                <?= htmlspecialchars($mk['nama']) ?>
              </span>
            </td>

            <!-- SKS -->
            <td>
              <span class="sks-badge">
                <?= $mk['sks'] ?> SKS
              </span>
            </td>

            <!-- Aksi -->
            <td>
              <div class="btn-row">
                <button class="btn-sm btn-view" onclick="alert('Lihat: <?= htmlspecialchars(addslashes($mk['nama'])) ?>')">
                  👁 Detail
                </button>
                <?php if ($auth->isAdmin()): ?>
                <button class="btn-sm btn-edit" onclick="alert('Edit: <?= htmlspecialchars(addslashes($mk['nama'])) ?>')">
                  ✏️ Edit
                </button>
                <button class="btn-sm btn-del" onclick="return confirm('Hapus <?= htmlspecialchars(addslashes($mk['nama'])) ?>?')">
                  🗑️ Hapus
                </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>

        <!-- Footer total -->
        <tfoot>
          <tr style="background:var(--g50);">
            <td colspan="3" style="padding:.9rem 1.1rem;font-weight:700;color:var(--g800);font-size:.85rem;">
              Total SKS Keseluruhan
            </td>
            <td style="padding:.9rem 1.1rem;">
              <span class="sks-badge" style="background:var(--g200);color:var(--g900);font-size:.85rem;">
                <?= $mkModel->totalSKS() ?> SKS
              </span>
            </td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Keterangan -->
  <div class="card anim anim-3" style="border-left:4px solid var(--g400);">
    <div class="card-body" style="padding:1.1rem 1.5rem;">
      <p style="font-size:.83rem;color:var(--gray600);">
        <strong style="color:var(--g800);">ℹ️ Keterangan:</strong>
        SKS (Satuan Kredit Semester) adalah bobot kredit setiap mata kuliah.
        1 SKS setara dengan 50 menit tatap muka, 60 menit tugas terstruktur,
        dan 60 menit belajar mandiri per minggu.
      </p>
    </div>
  </div>

</main>

<?php require_once 'includes/footer.php'; ?>
