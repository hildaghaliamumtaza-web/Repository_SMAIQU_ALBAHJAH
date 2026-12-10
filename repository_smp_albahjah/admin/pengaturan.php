<?php
require_once 'header_admin.php';

$msg = "";
$err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_sekolah = trim($_POST['nama_sekolah'] ?? '');
    $alamat_sekolah = trim($_POST['alamat_sekolah'] ?? '');
    $deskripsi_singkat = trim($_POST['deskripsi_singkat'] ?? '');
    $logo_baru = $sekolah['logo'];

    if ($nama_sekolah === '' || $alamat_sekolah === '') {
        $err = "Nama sekolah dan alamat sekolah wajib diisi.";
    } else {
        if (!empty($_FILES['logo']['name'])) {
            $allowed = ['png', 'jpg', 'jpeg', 'svg', 'webp'];
            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $err = "Format logo harus PNG, JPG, SVG, atau WEBP.";
            } else {
                $logo_baru = "logo_" . time() . "." . $ext;
                move_uploaded_file($_FILES['logo']['tmp_name'], __DIR__ . '/../assets/uploads/logo/' . $logo_baru);
            }
        }

        if ($err === "") {
            $upd = mysqli_prepare($conn, "UPDATE pengaturan SET nama_sekolah=?, alamat_sekolah=?, deskripsi_singkat=?, logo=? WHERE id=1");
            mysqli_stmt_bind_param($upd, "ssss", $nama_sekolah, $alamat_sekolah, $deskripsi_singkat, $logo_baru);
            mysqli_stmt_execute($upd);

            $sekolah['nama_sekolah'] = $nama_sekolah;
            $sekolah['alamat_sekolah'] = $alamat_sekolah;
            $sekolah['deskripsi_singkat'] = $deskripsi_singkat;
            $sekolah['logo'] = $logo_baru;
            $msg = "Logo dan identitas sekolah berhasil diperbarui!";
        }
    }
}
?>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-primary text-white fw-bold py-3">
    <i class="bi bi-building-gear me-1"></i>Pengaturan Logo & Identitas Sekolah
  </div>
  <div class="card-body p-4">
    <?php if ($msg !== ""): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err !== ""): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="row g-4 align-items-center mb-4">
        <div class="col-md-3 text-center">
          <img id="previewLogo" src="../assets/uploads/logo/<?= e($sekolah['logo']) ?>" alt="Logo Sekolah" class="img-thumbnail rounded-circle shadow-sm" style="width: 140px; height: 140px; object-fit: contain;">
          <div class="small text-muted mt-2">Pratinjau Logo</div>
        </div>
        <div class="col-md-9">
          <label class="form-label fw-semibold">Unggah Logo Baru (PNG, JPG, SVG, WEBP)</label>
          <input type="file" name="logo" id="inputLogo" class="form-control" accept=".png,.jpg,.jpeg,.svg,.webp">
          <div class="form-text">Logo ini akan tampil di header beranda, halaman login, dan dashboard guru/admin.</div>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Nama Sekolah *</label>
        <input type="text" name="nama_sekolah" class="form-control" value="<?= e($sekolah['nama_sekolah']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Alamat Lengkap Sekolah *</label>
        <textarea name="alamat_sekolah" class="form-control" rows="2" required><?= e($sekolah['alamat_sekolah']) ?></textarea>
      </div>

      <div class="mb-4">
        <label class="form-label fw-semibold">Deskripsi Singkat Halaman Utama</label>
        <textarea name="deskripsi_singkat" class="form-control" rows="2"><?= e($sekolah['deskripsi_singkat']) ?></textarea>
      </div>

      <button type="submit" class="btn btn-success fw-semibold px-4"><i class="bi bi-check-circle me-1"></i>Simpan Pengaturan</button>
    </form>
  </div>
</div>

<?php require_once 'footer_admin.php'; ?>
