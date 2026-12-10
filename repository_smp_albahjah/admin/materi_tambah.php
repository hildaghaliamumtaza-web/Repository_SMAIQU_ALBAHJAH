<?php
require_once 'header_admin.php';

$err = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kelas = $_POST['kelas'] ?? '7';
    $bab = trim($_POST['bab'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $ringkasan = trim($_POST['ringkasan'] ?? '');
    $isi_materi = $_POST['isi_materi'] ?? '';
    $penulis = $_SESSION['admin_nama'] ?? 'Admin';
    $file_name = null;

    if ($bab === '' || $judul === '' || $ringkasan === '' || $isi_materi === '') {
        $err = "Semua kolom bertanda wajib harus diisi.";
    } else {
        if (!empty($_FILES['file_lampiran']['name'])) {
            $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($_FILES['file_lampiran']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $err = "Format file tidak didukung. Gunakan PDF, DOC/DOCX, PPT/PPTX, atau JPG/PNG.";
            } elseif ($_FILES['file_lampiran']['size'] > 10 * 1024 * 1024) {
                $err = "Ukuran file maksimal 10MB.";
            } else {
                $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $_FILES['file_lampiran']['name']);
                move_uploaded_file($_FILES['file_lampiran']['tmp_name'], __DIR__ . '/../assets/uploads/materi/' . $file_name);
            }
        }

        if ($err === "") {
            $stmt = mysqli_prepare($conn, "INSERT INTO materi (kelas, bab, judul, ringkasan, isi_materi, file_lampiran, penulis) VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssssss", $kelas, $bab, $judul, $ringkasan, $isi_materi, $file_name, $penulis);
            mysqli_stmt_execute($stmt);
            echo "<script>alert('Materi berhasil ditambahkan!'); window.location='index.php';</script>";
            exit;
        }
    }
}
?>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-success text-white fw-bold py-3">
    <i class="bi bi-plus-circle me-1"></i>Tambah Materi Matematika Baru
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
            <option value="7">Kelas 7 SMP</option>
            <option value="8">Kelas 8 SMP</option>
            <option value="9">Kelas 9 SMP</option>
          </select>
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold">Bab / Kategori Topik *</label>
          <input type="text" name="bab" class="form-control" placeholder="Contoh: Bab 1 - Bilangan Bulat" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Judul Materi *</label>
        <input type="text" name="judul" class="form-control" placeholder="Contoh: Operasi Hitung Pecahan Campuran" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Ringkasan Singkat *</label>
        <textarea name="ringkasan" class="form-control" rows="2" placeholder="Deskripsi singkat yang muncul di kartu beranda..." required></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Isi Materi Lengkap (Mendukung HTML & Rumus LaTeX MathJax) *</label>
        <div class="alert alert-info py-2 small">
          <strong>Tips Penulisan Rumus MathJax:</strong> Gunakan <code>$...$</code> untuk rumus sejajar teks (misal <code>$\frac{1}{2}$</code>, <code>$x^2$</code>, <code>$\sqrt{16}$</code>) dan <code>$$...$$</code> untuk rumus blok tengah.
        </div>
        <textarea name="isi_materi" class="form-control font-monospace" rows="9" placeholder="<h4>Subjudul</h4><p>Penjelasan materi dengan rumus $rac{a}{b}$...</p>" required></textarea>
      </div>

      <div class="mb-4">
        <label class="form-label fw-semibold">Unggah File Lampiran (Opsional - PDF/DOCX/PPT/Gambar, maks 10MB)</label>
        <input type="file" name="file_lampiran" class="form-control">
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success fw-semibold px-4"><i class="bi bi-save me-1"></i>Simpan Materi</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require_once 'footer_admin.php'; ?>
