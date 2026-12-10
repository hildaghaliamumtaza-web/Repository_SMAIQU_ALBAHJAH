document.addEventListener('DOMContentLoaded', function () {
  // Konfirmasi hapus data pada halaman admin
  const deleteButtons = document.querySelectorAll('.btn-hapus');
  deleteButtons.forEach(btn => {
    btn.addEventListener('click', function (e) {
      const itemName = this.getAttribute('data-nama') || 'data ini';
      if (!confirm(`Apakah Anda yakin ingin menghapus "${itemName}"? Tindakan ini tidak dapat dibatalkan.`)) {
        e.preventDefault();
      }
    });
  });

  // Preview logo sebelum diunggah
  const logoInput = document.getElementById('inputLogo');
  const logoPreview = document.getElementById('previewLogo');
  if (logoInput && logoPreview) {
    logoInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          logoPreview.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
  }
});
