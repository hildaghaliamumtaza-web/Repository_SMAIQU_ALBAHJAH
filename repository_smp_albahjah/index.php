<?php
$page_title = "Beranda Materi Matematika";
require_once 'header.php';

$kelas_filter = isset($_GET['kelas']) && in_array($_GET['kelas'], ['7', '8', '9']) ? $_GET['kelas'] : '';
$keyword = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM materi WHERE 1=1";
$params = [];
$types = "";

if ($kelas_filter !== '') {
    $sql .= " AND kelas = ?";
    $params[] = $kelas_filter;
    $types .= "s";
}

if ($keyword !== '') {
    $sql .= " AND (judul LIKE ? OR bab LIKE ? OR ringkasan LIKE ?)";
    $like = "%" . $keyword . "%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= "sss";
}

$sql .= " ORDER BY kelas ASC, id ASC";
$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<section class="hero-banner py-4 py-md-5">
  <div class="container">
    <div class="row align-items-center gy-3">
      <div class="col-lg-8">
        <span class="badge bg-success mb-2 px-3 py-2">Repositori Pembelajaran Matematika</span>
        <h1 class="fw-bold text-primary mb-2"><?= e($sekolah['nama_sekolah']) ?></h1>
        <p class="lead mb-3 text-secondary"><?= e($sekolah['deskripsi_singkat']) ?></p>
        <div class="d-inline-block rounded-3 px-3 py-2 badge-alamat small">
          <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e($sekolah['alamat_sekolah']) ?>
        </div>
      </div>
      <div class="col-lg-4 text-center">
        <img src="assets/uploads/logo/<?= e($sekolah['logo']) ?>" alt="Logo <?= e($sekolah['nama_sekolah']) ?>" class="img-fluid rounded-circle shadow-sm bg-white p-2 border border-3 border-warning" style="max-height: 150px;">
      </div>
    </div>
  </div>
</section>

<section class="container my-4">
  <!-- Filter & Pencarian -->
  <div class="card border-0 shadow-sm mb-4" style="background-color: #FAF5E4;">
    <div class="card-body">
      <form method="GET" action="index.php" class="row g-2 align-items-center">
        <div class="col-md-3">
          <select name="kelas" class="form-select border-primary">
            <option value="">Semua Kelas (7, 8, 9)</option>
            <option value="7" <?= $kelas_filter === '7' ? 'selected' : '' ?>>Kelas 7 SMP</option>
            <option value="8" <?= $kelas_filter === '8' ? 'selected' : '' ?>>Kelas 8 SMP</option>
            <option value="9" <?= $kelas_filter === '9' ? 'selected' : '' ?>>Kelas 9 SMP</option>
          </select>
        </div>
        <div class="col-md-7">
          <input type="text" name="q" class="form-control border-primary" placeholder="Cari judul materi, bab, atau topik (misal: Pythagoras, Aljabar, Kuadrat)..." value="<?= e($keyword) ?>">
        </div>
        <div class="col-md-2 d-grid">
          <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-search me-1"></i>Cari</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Tab Navigasi Cepat Kelas -->
  <div class="d-flex flex-wrap gap-2 mb-4">
    <a href="index.php" class="btn btn-sm <?= $kelas_filter === '' ? 'btn-dark' : 'btn-outline-dark' ?>">Semua Materi</a>
    <a href="index.php?kelas=7" class="btn btn-sm <?= $kelas_filter === '7' ? 'btn-primary' : 'btn-outline-primary' ?>">Kelas 7 SMP</a>
    <a href="index.php?kelas=8" class="btn btn-sm <?= $kelas_filter === '8' ? 'btn-success' : 'btn-outline-success' ?>">Kelas 8 SMP</a>
    <a href="index.php?kelas=9" class="btn btn-sm <?= $kelas_filter === '9' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-warning text-dark' ?>">Kelas 9 SMP</a>
  </div>

  <!-- Daftar Materi -->
  <div class="row g-4">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow-sm card-materi kelas-<?= e($row['kelas']) ?>">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge badge-kelas-<?= e($row['kelas']) ?> px-2 py-1">Kelas <?= e($row['kelas']) ?></span>
                <small class="text-muted fw-semibold"><?= e($row['bab']) ?></small>
              </div>
              <h5 class="card-title fw-bold text-dark mb-2"><?= e($row['judul']) ?></h5>
              <p class="card-text text-secondary small flex-grow-1"><?= e($row['ringkasan']) ?></p>
              <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted"><i class="bi bi-person-check me-1"></i><?= e($row['penulis']) ?></small>
                <a href="materi_detail.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-primary fw-semibold">
                  Pelajari <i class="bi bi-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-warning text-center py-4">
          <i class="bi bi-info-circle fs-4 d-block mb-2"></i>
          Materi tidak ditemukan untuk kata kunci atau filter kelas tersebut.
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once 'footer.php'; ?>
