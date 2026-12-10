</main>
<footer class="footer-albahjah py-4 mt-5">
  <div class="container">
    <div class="row align-items-center gy-3">
      <div class="col-md-8">
        <h6 class="fw-bold text-warning mb-1"><?= e($sekolah['nama_sekolah']) ?></h6>
        <p class="mb-0 small text-light"><i class="bi bi-geo-alt-fill text-warning me-1"></i><?= e($sekolah['alamat_sekolah']) ?></p>
      </div>
      <div class="col-md-4 text-md-end small">
        <span class="badge bg-success mb-1">Kurikulum Matematika SMP</span>
        <div class="text-white-50">&copy; <?= date('Y') ?> <?= e($sekolah['nama_sekolah']) ?></div>
      </div>
    </div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
