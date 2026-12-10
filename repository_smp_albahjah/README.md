# Repositori Materi Matematika - SMP Islam Qurani Al-Bahjah

Aplikasi web repositori materi Matematika SMP Kelas 7, 8, dan 9 berbasis **PHP, MySQL, CSS, JavaScript, Bootstrap 5, dan MathJax v3 (CDN)**.

## Identitas Sekolah
- **Nama Sekolah:** SMP Islam Qurani Al-Bahjah
- **Alamat:** Jl. Pangeran Cakrabuana No. 179, Blok Gudang Air, Desa Sendang, Kecamatan Sumber, Kabupaten Cirebon, Jawa Barat 45611

## Akun Login Guru / Admin Default
- **Username:** `hilda`
- **Password:** `hilda123`

## Cara Instalasi di Server Lokal (XAMPP / Laragon)
1. Ekstrak folder `repo_matematika_albahjah` ke direktori `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Buat database baru bernama `db_repo_mtk_albahjah` atau langsung impor file `database.sql` yang sudah tersedia di dalam folder proyek.
4. Sesuaikan konfigurasi koneksi database pada `config/koneksi.php` jika username/password MySQL lokal Anda berbeda.
5. Akses aplikasi melalui browser di `http://localhost/repo_matematika_albahjah/`.
