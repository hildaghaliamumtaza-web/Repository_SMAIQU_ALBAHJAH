<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin/index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, username, nama, password FROM admin WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($res);

        // Pemeriksaan password plain text tanpa enkripsi sesuai spesifikasi
        if ($admin && $password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama'] = $admin['nama'];
            header("Location: admin/index.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}

$page_title = "Login Guru / Admin";
require_once 'header.php';
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow border-0 rounded-4 overflow-hidden">
        <div class="card-header text-center text-white py-3" style="background: linear-gradient(135deg, #0A4D8C, #198754);">
          <img src="assets/uploads/logo/<?= e($sekolah['logo']) ?>" alt="Logo" class="logo-sekolah mb-2">
          <h5 class="mb-0 fw-bold">Login Guru / Admin</h5>
          <small class="text-warning"><?= e($sekolah['nama_sekolah']) ?></small>
        </div>
        <div class="card-body p-4 bg-white">
          <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle me-1"></i><?= e($error) ?></div>
          <?php endif; ?>

          <form method="POST" action="login.php">
            <div class="mb-3">
              <label class="form-label fw-semibold">Username</label>
              <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label fw-semibold">Password</label>
              <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
              </div>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary fw-bold py-2">Masuk ke Dashboard</button>
            </div>
          </form>
        </div>
        <div class="card-footer text-center bg-light py-2">
          <a href="index.php" class="text-decoration-none small text-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda Siswa</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'footer.php'; ?>
