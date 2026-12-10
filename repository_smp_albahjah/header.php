<?php require_once __DIR__ . '/config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? e($page_title) . ' - ' : '' ?><?= e($sekolah['nama_sekolah']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <!-- Konfigurasi & CDN MathJax v3 untuk Notasi Matematika -->
  <script>
    window.MathJax = {
      tex: {
        inlineMath: [['$', '$'], ['\\(', '\\)']],
        displayMath: [['$$', '$$'], ['\\[', '\\]']]
      },
      svg: { fontCache: 'global' }
    };
  </script>
  <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-albahjah sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
      <img src="assets/uploads/logo/<?= e($sekolah['logo']) ?>" alt="Logo Sekolah" class="logo-sekolah">
      <div>
        <div class="fs-6 lh-sm"><?= e($sekolah['nama_sekolah']) ?></div>
        <small class="text-warning fw-normal" style="font-size: 0.75rem;">Repositori Matematika SMP</small>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPublic">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navPublic">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">
        <li class="nav-item"><a class="nav-link text-white" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="index.php?kelas=7">Kelas 7</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="index.php?kelas=8">Kelas 8</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="index.php?kelas=9">Kelas 9</a></li>
        <li class="nav-item ms-lg-2">
          <?php if (isset($_SESSION['admin_id'])): ?>
            <a href="admin/index.php" class="btn btn-warning btn-sm fw-semibold text-dark">
              <i class="bi bi-speedometer2 me-1"></i>Dashboard Guru
            </a>
          <?php else: ?>
            <a href="login.php" class="btn btn-warning btn-sm fw-semibold text-dark">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login Guru / Admin
            </a>
          <?php endif; ?>
        </li>
      </ul>
    </div>
  </div>
</nav>
<main>
