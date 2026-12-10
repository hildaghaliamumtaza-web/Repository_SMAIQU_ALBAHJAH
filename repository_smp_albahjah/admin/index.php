<?php
require_once 'header_admin.php';

// Proses Hapus Materi
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    $q_file = mysqli_prepare($conn, "SELECT file_lampiran FROM materi WHERE id = ?");
    mysqli_stmt_bind_param($q_file, "i", $id_hapus);
    mysqli_stmt_execute($q_file);
    $res_file = mysqli_stmt_get_result($q_file);
    if ($row_f = mysqli_fetch_assoc($res_file)) {
        if (!empty($row_f['file_lampiran'])) {
            $path = __DIR__ . '/../assets/uploads/materi/' . $row_f['file_lampiran'];
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
    $del = mysqli_prepare($conn, "DELETE FROM materi WHERE id = ?");
    mysqli_stmt_bind_param($del, "i", $id_hapus);
    mysqli_stmt_execute($del);
    echo "<script>alert('Materi berhasil dihapus!'); window.location='index.php';</script>";
    exit;
}

// Statistik Materi per Kelas
$c7 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM materi WHERE kelas='7'"))['total'];
$c8 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM materi WHERE kelas='8'"))['total'];
$c9 = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM materi WHERE kelas='9'"))['total'];

$filter_k = isset($_GET['kelas']) && in_array($_GET['kelas'], ['7', '8', '9']) ? $_GET['kelas'] : '';
if ($filter_k !== '') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM materi WHERE kelas = ? ORDER BY id ASC");
    mysqli_stmt_bind_param($stmt, "s", $filter_k);
    mysqli_stmt_execute($stmt);
    $materi_list = mysqli_stmt_get_result($stmt);
} else {
    $materi_list = mysqli_query($conn, "SELECT * FROM materi ORDER BY kelas ASC, id ASC");
}
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <div>
    <h3 class="fw-bold text-primary mb-0">Kelola Materi Matematika</h3>
    <small class="text-muted">Tambah, ubah, atau hapus materi kelas 7, 8, dan 9</small>
  </div>
  <a href="materi_tambah.php" class="btn btn-success fw-semibold"><i class="bi bi-plus-lg me-1"></i>Tambah Materi Baru</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="p-3 rounded-3 shadow-sm stat-card-blue">
      <div class="small text-muted fw-semibold">Materi Kelas 7</div>
      <div class="fs-3 fw-bold text-primary"><?= $c7 ?> Topik</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="p-3 rounded-3 shadow-sm stat-card-green">
      <div class="small text-muted fw-semibold">Materi Kelas 8</div>
      <div class="fs-3 fw-bold text-success"><?= $c8 ?> Topik</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="p-3 rounded-3 shadow-sm stat-card-yellow">
      <div class="small text-muted fw-semibold">Materi Kelas 9</div>
      <div class="fs-3 fw-bold text-dark"><?= $c9 ?> Topik</div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
    <span class="fw-bold">Daftar Materi Tersimpan</span>
    <div class="btn-group btn-group-sm">
      <a href="index.php" class="btn <?= $filter_k === '' ? 'btn-dark' : 'btn-outline-dark' ?>">Semua</a>
      <a href="index.php?kelas=7" class="btn <?= $filter_k === '7' ? 'btn-primary' : 'btn-outline-primary' ?>">Kelas 7</a>
      <a href="index.php?kelas=8" class="btn <?= $filter_k === '8' ? 'btn-success' : 'btn-outline-success' ?>">Kelas 8</a>
      <a href="index.php?kelas=9" class="btn <?= $filter_k === '9' ? 'btn-warning' : 'btn-outline-warning text-dark' ?>">Kelas 9</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th width="5%">No</th>
          <th width="10%">Kelas</th>
          <th width="20%">Bab / Topik</th>
          <th width="30%">Judul Materi</th>
          <th width="15%">Lampiran</th>
          <th width="20%" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($m = mysqli_fetch_assoc($materi_list)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><span class="badge badge-kelas-<?= e($m['kelas']) ?>">Kelas <?= e($m['kelas']) ?></span></td>
          <td class="small fw-semibold"><?= e($m['bab']) ?></td>
          <td>
            <div class="fw-bold"><?= e($m['judul']) ?></div>
            <small class="text-muted"><?= e(mb_strimwidth($m['ringkasan'], 0, 75, '...')) ?></small>
          </td>
          <td>
            <?php if (!empty($m['file_lampiran'])): ?>
              <a href="../assets/uploads/materi/<?= e($m['file_lampiran']) ?>" target="_blank" class="badge bg-info text-dark text-decoration-none">
                <i class="bi bi-paperclip"></i> File
              </a>
            <?php else: ?>
              <span class="text-muted small">-</span>
            <?php endif; ?>
          </td>
          <td class="text-center">
            <a href="materi_edit.php?id=<?= (int)$m['id'] ?>" class="btn btn-sm btn-warning text-dark fw-semibold">
              <i class="bi bi-pencil-square"></i> Edit
            </a>
            <a href="index.php?hapus=<?= (int)$m['id'] ?>" class="btn btn-sm btn-danger btn-hapus" data-nama="<?= e($m['judul']) ?>">
              <i class="bi bi-trash"></i> Hapus
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'footer_admin.php'; ?>
