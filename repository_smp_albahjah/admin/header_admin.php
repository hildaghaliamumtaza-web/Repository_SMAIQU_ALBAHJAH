<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Guru/Admin - <?= e($sekolah['nama_sekolah']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <script>
    window.MathJax = {
      tex: {
        inlineMath: [['$', '$'], ['\\(', '\\)']],
        displayMath: [['$$', '$$'], ['\\[', '\\]']]
      }
    };
  </script>
  <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-albahjah sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
      <img src="../assets/uploads/logo/<?= e($sekolah['logo']) ?>" alt="Logo" class="logo-sekolah">
      <span>Panel Guru & Admin</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navAdmin">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link text-white" href="index.php"><i class="bi bi-journal-text me-1"></i>Kelola Materi</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="materi_tambah.php"><i class="bi bi-plus-circle me-1"></i>Tambah Materi</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="admin_kelola.php"><i class="bi bi-people-fill me-1"></i>Kelola Admin</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="pengaturan.php"><i class="bi bi-gear-fill me-1"></i>Logo & Sekolah</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-warning text-dark"><i class="bi bi-person-circle me-1"></i><?= e($_SESSION['admin_nama']) ?></span>
        <a href="../index.php" class="btn btn-outline-light btn-sm" target="_blank">Lihat Web</a>
        <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
  </div>
</nav>
<main class="container my-4">
