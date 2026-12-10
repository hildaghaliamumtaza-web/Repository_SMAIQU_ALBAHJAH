<?php
require_once 'header_admin.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM materi WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$materi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$materi) {
    header("Location: index.php");
    exit;
}

$err = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas = $_POST['kelas'] ?? '7';
    $bab = trim($_POST['bab'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $ringkasan = trim($_POST['ringkasan'] ?? '');
    $isi_materi = $_POST['isi_materi'] ?? '';
    $file_name = $materi['file_lampiran'];

    if ($bab === '' || $judul === '' || $ringkasan === '' || $isi_materi === '') {
        $err = "Semua kolom wajib harus diisi.";
    } else {
        if (!empty($_FILES['file_lampiran']['name'])) {
            $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['file_lampiran']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $err = "Format file tidak didukung.";
            } elseif ($_FILES['file_lampiran']['size'] > 10 * 1024 * 1024) {
                $err = "Ukuran file maksimal 10MB.";
            } else {
                if (!empty($file_name) && file_exists(__DIR__ . '/../assets/uploads/materi/' . $file_name)) {
                    unlink(__DIR__ . '/../assets/uploads/materi/' . $file_name);
                }
                $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $_FILES['file_lampiran']['name']);
                move_uploaded_file($_FILES['file_lampiran']['tmp_name'], __DIR__ . '/../assets/uploads/materi/' . $file_name);
            }
        }

        if ($err === "") {
            $upd = mysqli_prepare($conn, "UPDATE materi SET kelas=?, bab=?, judul=?, ringkasan=?, isi_materi=?, file_lampiran=? WHERE id=?");
            mysqli_stmt_bind_param($upd, "ssssssi", $kelas, $bab, $judul, $ringkasan, $isi_materi, $file_name, $id);
            mysqli_stmt_execute($upd);
            echo "<script>alert('Materi berhasil diperbarui!'); window.location='index.php';</script>";
            exit;
        }
    }
}
?>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-warning text-dark fw-bold py-3">
    <i class="bi bi-pencil-square me-1"></i>Edit Materi: <?= e($materi['judul']) ?>
  </div>
  <div class="card-body p-4">
    <?php if ($err !== ""): ?>
      <div class="alert alert-danger"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="row g-3 mb-3">
        <div class="col-md-4">
          <label class="form-label fw-semibold">Jenjang Kelas *</label>
          <select name="kelas" class="form-select" required>
            <option value="7" <?= $materi['kelas'] === '7' ? 'selected' : '' ?>>Kelas 7 SMP</option>
            <option value="8" <?= $materi['kelas'] === '8' ? 'selected' : '' ?>>Kelas 8 SMP</option>
            <option value="9" <?= $materi['kelas'] === '9' ? 'selected' : '' ?>>Kelas 9 SMP</option>
          </select>
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold">Bab / Kategori Topik *</label>
          <input type="text" name="bab" class="form-control" value="<?= e($materi['bab']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Judul Materi *</label>
        <input type="text" name="judul" class="form-control" value="<?= e($materi['judul']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Ringkasan Singkat *</label>
        <textarea name="ringkasan" class="form-control" rows="2" required><?= e($materi['ringkasan']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Isi Materi Lengkap (HTML & MathJax) *</label>
        <textarea name="isi_materi" class="form-control font-monospace" rows="10" required><?= e($materi['isi_materi']) ?></textarea>
      </div>

      <div class="mb-4">
        <label class="form-label fw-semibold">Ganti File Lampiran (Opsional)</label>
        <?php if (!empty($materi['file_lampiran'])): ?>
          <div class="small text-muted mb-1">File saat ini: <strong><?= e($materi['file_lampiran']) ?></strong></div>
        <?php endif; ?>
        <input type="file" name="file_lampiran" class="form-control">
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require_once 'footer_admin.php'; ?>
