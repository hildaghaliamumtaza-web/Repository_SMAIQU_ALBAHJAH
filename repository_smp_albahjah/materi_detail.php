<?php
require_once 'config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM materi WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$materi = mysqli_fetch_assoc($res);

if (!$materi) {
    header("Location: index.php");
    exit;
}

$page_title = $materi['judul'];
require_once 'header.php';
?>

<div class="container my-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
      <li class="breadcrumb-item"><a href="index.php?kelas=<?= e($materi['kelas']) ?>">Kelas <?= e($materi['kelas']) ?></a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($materi['judul']) ?></li>
    </ol>
  </nav>

  <div class="materi-content-box p-4 p-md-5 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <span class="badge badge-kelas-<?= e($materi['kelas']) ?> me-2 px-3 py-2">Kelas <?= e($materi['kelas']) ?> SMP</span>
        <span class="badge bg-light text-dark border px-3 py-2"><?= e($materi['bab']) ?></span>
      </div>
      <small class="text-muted">Penyusun: <strong><?= e($materi['penulis']) ?></strong></small>
    </div>

    <h2 class="fw-bold text-primary mb-3"><?= e($materi['judul']) ?></h2>
    <div class="alert alert-info border-0" style="background-color: #EBF5FF;">
      <strong>Ringkasan Topik:</strong> <?= e($materi['ringkasan']) ?>
    </div>

    <hr class="my-4">

    <!-- Konten Materi dengan Rumus MathJax -->
    <div class="konten-matematika">
      <?= $materi['isi_materi'] ?>
    </div>

    <?php if (!empty($materi['file_lampiran'])): ?>
      <div class="mt-4 p-3 rounded-3 border bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
          <i class="bi bi-file-earmark-arrow-down-fill text-success fs-4 me-2"></i>
          <strong>File Lampiran Pendukung:</strong> <?= e($materi['file_lampiran']) ?>
        </div>
        <a href="assets/uploads/materi/<?= e($materi['file_lampiran']) ?>" target="_blank" class="btn btn-success btn-sm">
          <i class="bi bi-download me-1"></i>Unduh / Buka Lampiran
        </a>
      </div>
    <?php endif; ?>

    <div class="mt-4 pt-3 border-top d-flex justify-content-between">
      <a href="index.php?kelas=<?= e($materi['kelas']) ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Materi
      </a>
      <button onclick="window.print()" class="btn btn-outline-primary">
        <i class="bi bi-printer me-1"></i>Cetak Materi
      </button>
    </div>
  </div>
</div>

<?php require_once 'footer.php'; ?>
