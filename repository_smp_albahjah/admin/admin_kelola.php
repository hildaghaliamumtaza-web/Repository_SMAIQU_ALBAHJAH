<?php
require_once 'header_admin.php';

$msg = "";
$err = "";

// Tambah Admin Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $nama === '' || $password === '') {
        $err = "Username, Nama, dan Password wajib diisi.";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id FROM admin WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $err = "Username '$username' sudah digunakan. Pilih username lain.";
        } else {
            // Simpan password tanpa enkripsi sesuai permintaan
            $ins = mysqli_prepare($conn, "INSERT INTO admin (username, nama, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($ins, "sss", $username, $nama, $password);
            mysqli_stmt_execute($ins);
            $msg = "Akun guru/admin baru ($nama) berhasil ditambahkan!";
        }
    }
}

// Hapus Admin (tidak bisa menghapus diri sendiri atau akun utama id=1)
if (isset($_GET['hapus'])) {
    $id_adm = (int)$_GET['hapus'];
    if ($id_adm === (int)$_SESSION['admin_id'] || $id_adm === 1) {
        $err = "Akun utama atau akun yang sedang login tidak dapat dihapus.";
    } else {
        $del = mysqli_prepare($conn, "DELETE FROM admin WHERE id = ?");
        mysqli_stmt_bind_param($del, "i", $id_adm);
        mysqli_stmt_execute($del);
        $msg = "Akun admin berhasil dihapus.";
    }
}

$admins = mysqli_query($conn, "SELECT * FROM admin ORDER BY id ASC");
?>

<div class="row g-4">
  <div class="col-md-5">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-primary text-white fw-bold py-3">
        <i class="bi bi-person-plus-fill me-1"></i>Tambah Guru / Admin Baru
      </div>
      <div class="card-body p-4">
        <?php if ($msg !== ""): ?><div class="alert alert-success small"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($err !== ""): ?><div class="alert alert-danger small"><?= e($err) ?></div><?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold">Username *</label>
            <input type="text" name="username" class="form-control" placeholder="Contoh: ahmad_mtk" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap Guru / Admin *</label>
            <input type="text" name="nama" class="form-control" placeholder="Contoh: Ustadz Ahmad Fauzi" required>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold">Password *</label>
            <input type="text" name="password" class="form-control" placeholder="Masukkan password" required>
            <div class="form-text">Password disimpan langsung sesuai pengaturan sistem (plain text).</div>
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-primary fw-semibold">Tambahkan Admin</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white fw-bold py-3">
        <i class="bi bi-people me-1"></i>Daftar Guru / Admin Terdaftar
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Nama</th>
              <th>Password</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($a = mysqli_fetch_assoc($admins)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td class="fw-bold text-primary"><?= e($a['username']) ?></td>
              <td><?= e($a['nama']) ?></td>
              <td><code><?= e($a['password']) ?></code></td>
              <td class="text-center">
                <?php if ((int)$a['id'] !== 1 && (int)$a['id'] !== (int)$_SESSION['admin_id']): ?>
                  <a href="admin_kelola.php?hapus=<?= (int)$a['id'] ?>" class="btn btn-sm btn-danger btn-hapus" data-nama="<?= e($a['nama']) ?>">
                    <i class="bi bi-trash"></i>
                  </a>
                <?php else: ?>
                  <span class="badge bg-secondary">Aktif / Utama</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once 'footer_admin.php'; ?>
