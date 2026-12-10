-- Database: db_repo_mtk_albahjah
CREATE DATABASE IF NOT EXISTS `db_repo_mtk_albahjah` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_repo_mtk_albahjah`;

-- Tabel Pengaturan Sekolah
DROP TABLE IF EXISTS `pengaturan`;
CREATE TABLE `pengaturan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_sekolah` VARCHAR(255) NOT NULL,
  `alamat_sekolah` TEXT NOT NULL,
  `deskripsi_singkat` TEXT,
  `logo` VARCHAR(255) DEFAULT 'default_logo.svg',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pengaturan` (`id`, `nama_sekolah`, `alamat_sekolah`, `deskripsi_singkat`, `logo`) VALUES
(1, 'SMP Islam Qurani Al-Bahjah', 'Jl. Pangeran Cakrabuana No. 179, Blok Gudang Air, Desa Sendang, Kecamatan Sumber, Kabupaten Cirebon, Jawa Barat 45611', 'Repositori Digital Materi Pembelajaran Matematika Kelas 7, 8, dan 9 — Terstruktur, Interaktif, dan Mudah Diakses.', 'default_logo.svg');

-- Tabel Admin / Guru (Password disimpan plain text tanpa enkripsi sesuai spesifikasi)
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `nama` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admin` (`username`, `nama`, `password`) VALUES
('hilda', 'Ustadzah Hilda', 'hilda123');

-- Tabel Materi Matematika
DROP TABLE IF EXISTS `materi`;
CREATE TABLE `materi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kelas` ENUM('7','8','9') NOT NULL,
  `bab` VARCHAR(150) NOT NULL,
  `judul` VARCHAR(255) NOT NULL,
  `ringkasan` TEXT NOT NULL,
  `isi_materi` LONGTEXT NOT NULL,
  `file_lampiran` VARCHAR(255) DEFAULT NULL,
  `penulis` VARCHAR(150) DEFAULT 'Ustadzah Hilda',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data Lengkap Materi Matematika Kelas 7, 8, dan 9 dengan Notasi LaTeX/MathJax
INSERT INTO `materi` (`kelas`, `bab`, `judul`, `ringkasan`, `isi_materi`, `penulis`) VALUES
-- KELAS 7
('7', 'Bab 1 - Bilangan', 'Bilangan Bulat & Pecahan',
'Operasi hitung campuran, KPK dan FPB, bilangan berpangkat bulat positif, perbandingan senilai & berbalik nilai, serta aritmetika sosial.',
'<h4>1. Operasi Bilangan Bulat & Pecahan</h4>
<p>Bilangan bulat terdiri atas bilangan bulat negatif, nol, dan bilangan bulat positif: $\mathbb{Z} = \{\dots, -3, -2, -1, 0, 1, 2, 3, \dots\}$.</p>
<p>Operasi penjumlahan dan pengurangan pecahan dengan penyebut berbeda dilakukan dengan menyamakan penyebut (menggunakan KPK):</p>
$$\frac{a}{b} + \frac{c}{d} = \frac{ad + bc}{bd}, \quad \frac{a}{b} \times \frac{c}{d} = \frac{ac}{bd}, \quad \frac{a}{b} \div \frac{c}{d} = \frac{a}{b} \times \frac{d}{c}$$
<h4>2. KPK & FPB serta Perpangkatan</h4>
<p>Bilangan berpangkat bulat positif didefinisikan sebagai perkalian berulang: $a^n = \underbrace{a \times a \times \dots \times a}_{n \text{ faktor}}$.</p>
<h4>3. Perbandingan & Aritmetika Sosial</h4>
<ul>
<li><strong>Perbandingan Senilai:</strong> $\frac{a_1}{b_1} = \frac{a_2}{b_2}$</li>
<li><strong>Perbandingan Berbalik Nilai:</strong> $a_1 \times b_1 = a_2 \times b_2$</li>
<li><strong>Untung & Rugi:</strong> $\text{Persentase Untung} = \frac{\text{Untung}}{\text{Harga Beli}} \times 100\%$</li>
<li><strong>Bunga Tunggal:</strong> $B = M \times \frac{p}{100} \times \frac{t}{12}$ (untuk $t$ dalam bulan)</li>
</ul>', 'Ustadzah Hilda'),

('7', 'Bab 2 - Aljabar', 'Bentuk Aljabar',
'Memahami variabel, konstanta, koefisien, suku sejenis, serta operasi penjumlahan, pengurangan, perkalian, dan pembagian bentuk aljabar.',
'<h4>1. Unsur-Unsur Bentuk Aljabar</h4>
<p>Pada bentuk aljabar $5x^2 - 3y + 8$, diketahui:</p>
<ul>
<li><strong>Variabel:</strong> $x^2$ dan $y$</li>
<li><strong>Koefisien:</strong> $5$ (koefisien $x^2$) dan $-3$ (koefisien $y$)</li>
<li><strong>Konstanta:</strong> $8$</li>
</ul>
<h4>2. Operasi Bentuk Aljabar</h4>
<p>Penjumlahan dan pengurangan hanya dapat dilakukan pada <strong>suku-suku sejenis</strong>. Sedangkan perkalian menggunakan sifat distributif:</p>
$$a(b + c) = ab + ac$$
$$(x + a)(x + b) = x^2 + (a + b)x + ab$$
$$(a + b)^2 = a^2 + 2ab + b^2, \quad (a - b)^2 = a^2 - 2ab + b^2, \quad (a + b)(a - b) = a^2 - b^2$$', 'Ustadzah Hilda'),

('7', 'Bab 3 - Persamaan Linear', 'Persamaan & Pertidaksamaan Linear Satu Variabel (PLSV & PtLSV)',
'Penyelesaian persamaan dan pertidaksamaan linear satu variabel serta penerapannya dalam soal cerita sehari-hari.',
'<h4>1. Persamaan Linear Satu Variabel (PLSV)</h4>
<p>Bentuk umum PLSV adalah $ax + b = 0$ dengan $a \neq 0$, dimana $x$ adalah variabel berpangkat satu.</p>
<p><strong>Penyelesaian:</strong> $x = -\frac{b}{a}$</p>
<h4>2. Pertidaksamaan Linear Satu Variabel (PtLSV)</h4>
<p>Menggunakan tanda ketidaksamaan ($<, >, \le, \ge$). Catatan penting: <strong>jika kedua ruas dikali atau dibagi dengan bilangan negatif, maka tanda pertidaksamaan harus dibalik</strong>.</p>
$$-2x > 6 \iff x < \frac{6}{-2} \iff x < -3$$', 'Ustadzah Hilda'),

('7', 'Bab 4 - Geometri Dasar', 'Garis & Sudut',
'Kedudukan dua garis, jenis-jenis sudut, hubungan sudut berpenyiku, berpelurus, bertolak belakang, sehadap, berseberangan, dan pelukisan sudut.',
'<h4>1. Hubungan Antar Sudut</h4>
<ul>
<li><strong>Sudut Berpenyiku (Komplemen):</strong> $\angle A + \angle B = 90^\circ$</li>
<li><strong>Sudut Berpelurus (Suplemen):</strong> $\angle A + \angle B = 180^\circ$</li>
<li><strong>Sudut Bertolak Belakang:</strong> Memiliki besar sudut yang sama ($\angle A_1 = \angle A_3$).</li>
</ul>
<h4>2. Dua Garis Sejajar Dipotong Garis Transversal</h4>
<ul>
<li>Sudut sehadap sama besar.</li>
<li>Sudut dalam berseberangan & luar berseberangan sama besar.</li>
<li>Sudut dalam sepihak & luar sepihak berjumlah $180^\circ$.</li>
</ul>', 'Ustadzah Hilda'),

('7', 'Bab 5 - Bangun Datar', 'Bangun Datar: Segitiga & Segi Empat',
'Sifat-sifat, keliling, dan luas persegi, persegi panjang, jajargenjang, trapesium, belah ketupat, layang-layang, serta segitiga.',
'<h4>Rumus Keliling & Luas Bangun Datar</h4>
<ul>
<li><strong>Persegi:</strong> $K = 4s$, $L = s^2$</li>
<li><strong>Persegi Panjang:</strong> $K = 2(p + l)$, $L = p \times l$</li>
<li><strong>Segitiga:</strong> $K = a + b + c$, $L = \frac{1}{2} \times a \times t$</li>
<li><strong>Jajargenjang:</strong> $L = a \times t$</li>
<li><strong>Trapesium:</strong> $L = \frac{1}{2} \times (a + b) \times t$</li>
<li><strong>Belah Ketupat & Layang-layang:</strong> $L = \frac{1}{2} \times d_1 \times d_2$</li>
</ul>', 'Ustadzah Hilda'),

('7', 'Bab 6 - Statistika Dasar', 'Penyajian Data',
'Mengumpulkan, mengolah, dan menyajikan data dalam bentuk tabel frekuensi, diagram batang, diagram garis, dan diagram lingkaran.',
'<h4>Penyajian Diagram Lingkaran</h4>
<p>Untuk mengubah frekuensi data ($f_i$) dari total data ($N$) ke dalam diagram lingkaran:</p>
<ul>
<li><strong>Dalam Derajat ($^\circ$):</strong> $\text{Sudut Pusat} = \frac{f_i}{N} \times 360^\circ$</li>
<li><strong>Dalam Persen ($\%$):</strong> $\text{Persentase} = \frac{f_i}{N} \times 100\%$</li>
</ul>', 'Ustadzah Hilda'),

-- KELAS 8
('8', 'Bab 1 - Pola Bilangan', 'Pola Bilangan & Barisan',
'Menentukan pola pada konfigurasi objek, barisan aritmetika, barisan geometri, dan deret sederhana.',
'<h4>1. Barisan & Deret Aritmetika</h4>
<p>Memiliki beda ($b = U_n - U_{n-1}$) yang tetap:</p>
$$U_n = a + (n - 1)b$$
$$S_n = \frac{n}{2}(2a + (n - 1)b) = \frac{n}{2}(a + U_n)$$
<h4>2. Barisan & Deret Geometri</h4>
<p>Memiliki rasio ($r = \frac{U_n}{U_{n-1}}$) yang tetap:</p>
$$U_n = a \cdot r^{n-1}$$
$$S_n = \frac{a(r^n - 1)}{r - 1} \text{ untuk } r > 1, \quad S_n = \frac{a(1 - r^n)}{1 - r} \text{ untuk } r < 1$$', 'Ustadzah Hilda'),

('8', 'Bab 2 - Koordinat', 'Koordinat Kartesius',
'Posisi titik terhadap sumbu X dan sumbu Y, pembagian kuadran, serta posisi garis sejajar, tegak lurus, dan berpotongan.',
'<h4>1. Posisi Titik $P(x, y)$</h4>
<ul>
<li>$x$ disebut <strong>absis</strong> (jarak terhadap sumbu $Y$ adalah $|x|$).</li>
<li>$y$ disebut <strong>ordinat</strong> (jarak terhadap sumbu $X$ adalah $|y|$).</li>
</ul>
<h4>2. Pembagian Kuadran</h4>
<p>Kuadran I: $(+, +)$, Kuadran II: $(-, +)$, Kuadran III: $(-, -)$, Kuadran IV: $(+, -)$.</p>', 'Ustadzah Hilda'),

('8', 'Bab 3 - Relasi & Fungsi', 'Relasi & Fungsi',
'Penyajian relasi dan fungsi (diagram panah, himpunan pasangan berurutan, grafik), domain/kodomain/range, nilai fungsi, dan korespondensi satu-satu.',
'<h4>1. Notasi & Nilai Fungsi</h4>
<p>Suatu fungsi $f$ memetakan $x \in A$ (Domain) ke $y \in B$ (Kodomain) ditulis $f: x \to ax + b$ atau $f(x) = ax + b$.</p>
<h4>2. Banyak Pemetaan & Korespondensi Satu-Satu</h4>
<p>Jika $n(A) = a$ dan $n(B) = b$:</p>
<ul>
<li>Banyak fungsi dari $A$ ke $B$ $= b^a$</li>
<li>Banyak fungsi dari $B$ ke $A$ $= a^b$</li>
<li>Jika $n(A) = n(B) = n$, banyak <strong>korespondensi satu-satu</strong> $= n! = n \times (n-1) \times \dots \times 1$</li>
</ul>', 'Ustadzah Hilda'),

('8', 'Bab 4 - Persamaan Garis', 'Persamaan Garis Lurus (PGL)',
'Gradien (kemiringan garis), persamaan garis melalui satu atau dua titik, serta hubungan gradien garis sejajar dan tegak lurus.',
'<h4>1. Menentukan Gradien ($m$)</h4>
<ul>
<li>Dari persamaan $y = mx + c$, gradiennya adalah $m$.</li>
<li>Dari persamaan $ax + by + c = 0$, gradiennya $m = -\frac{a}{b}$.</li>
<li>Melalui titik $(x_1, y_1)$ dan $(x_2, y_2)$: $m = \frac{y_2 - y_1}{x_2 - x_1}$.</li>
</ul>
<h4>2. Persamaan Garis & Hubungan Gradien</h4>
<p>Melalui $(x_1, y_1)$ dengan gradien $m$: $y - y_1 = m(x - x_1)$.</p>
<ul>
<li><strong>Dua garis sejajar:</strong> $m_1 = m_2$</li>
<li><strong>Dua garis tegak lurus:</strong> $m_1 \times m_2 = -1$</li>
</ul>', 'Ustadzah Hilda'),

('8', 'Bab 5 - SPLDV', 'Sistem Persamaan Linear Dua Variabel (SPLDV)',
'Penyelesaian SPLDV dengan metode grafik, substitusi, eliminasi, dan campuran.',
'<h4>Bentuk Umum SPLDV</h4>
$$\begin{cases} a_1x + b_1y = c_1 \\ a_2x + b_2y = c_2 \end{cases}$$
<p>Dapat diselesaikan menggunakan 4 metode utama:</p>
<ol>
<li><strong>Metode Grafik:</strong> Mencari titik potong kedua garis pada bidang Kartesius.</li>
<li><strong>Metode Substitusi:</strong> Mengganti satu variabel dengan bentuk persamaan dari persamaan lainnya.</li>
<li><strong>Metode Eliminasi:</strong> Menghilangkan salah satu variabel dengan menyamakan koefisiennya.</li>
<li><strong>Metode Campuran:</strong> Menggabungkan eliminasi untuk mencari variabel pertama lalu substitusi untuk variabel kedua.</li>
</ol>', 'Ustadzah Hilda'),

('8', 'Bab 6 - Pythagoras', 'Teorema Pythagoras',
'Hubungan panjang sisi pada segitiga siku-siku, tripel Pythagoras, perbandingan sisi segitiga siku-siku khusus (30°, 45°, 60°), dan penerapannya.',
'<h4>1. Rumus Dasar Teorema Pythagoras</h4>
<p>Pada segitiga siku-siku dengan sisi miring (hipotenusa) $c$ serta sisi siku-siku $a$ dan $b$, berlaku:</p>
$$c^2 = a^2 + b^2 \iff c = \sqrt{a^2 + b^2}$$
<h4>2. Perbandingan Segitiga Siku-Siku Khusus</h4>
<ul>
<li><strong>Sudut $45^\circ - 45^\circ - 90^\circ$:</strong> Perbandingan sisi $= 1 : 1 : \sqrt{2}$</li>
<li><strong>Sudut $30^\circ - 60^\circ - 90^\circ$:</strong> Perbandingan sisi $= 1 : \sqrt{3} : 2$</li>
</ul>', 'Ustadzah Hilda'),

('8', 'Bab 7 - Lingkaran', 'Lingkaran & Garis Singgung',
'Unsur-unsur lingkaran, keliling dan luas lingkaran, panjang busur, luas juring, sudut pusat dan sudut keliling, serta garis singgung lingkaran.',
'<h4>1. Keliling, Luas, Busur, dan Juring</h4>
$$K = 2\pi r = \pi d, \quad L = \pi r^2$$
$$\text{Panjang Busur} = \frac{\alpha}{360^\circ} \times 2\pi r, \quad \text{Luas Juring} = \frac{\alpha}{360^\circ} \times \pi r^2$$
<h4>2. Sudut Pusat & Garis Singgung</h4>
<ul>
<li>$\text{Sudut Pusat} = 2 \times \text{Sudut Keliling}$ (menghadap busur yang sama).</li>
<li><strong>Garis Singgung Persekutuan Luar (GSPL):</strong> $l = \sqrt{p^2 - (R - r)^2}$</li>
<li><strong>Garis Singgung Persekutuan Dalam (GSPD):</strong> $d = \sqrt{p^2 - (R + r)^2}$</li>
</ul>', 'Ustadzah Hilda'),

('8', 'Bab 8 - Bangun Ruang Sisi Datar', 'Bangun Ruang Sisi Datar (BRSD)',
'Kubus, balok, prisma, dan limas meliputi unsur-unsur, jaring-jaring, luas permukaan, dan volume.',
'<h4>Rumus Luas Permukaan & Volume BRSD</h4>
<ul>
<li><strong>Kubus:</strong> $L_p = 6s^2$, $V = s^3$, Diagonal ruang $= s\sqrt{3}$</li>
<li><strong>Balok:</strong> $L_p = 2(pl + pt + lt)$, $V = p \times l \times t$</li>
<li><strong>Prisma:</strong> $L_p = (2 \times L_{\text{alas}}) + (K_{\text{alas}} \times t)$, $V = L_{\text{alas}} \times t$</li>
<li><strong>Limas:</strong> $L_p = L_{\text{alas}} + \sum L_{\text{sisi tegak}}$, $V = \frac{1}{3} \times L_{\text{alas}} \times t$</li>
</ul>', 'Ustadzah Hilda'),

('8', 'Bab 9 - Statistika & Peluang', 'Statistika & Peluang',
'Mean, median, modus, jangkauan, kuartil, serta ruang sampel, kejadian, dan peluang empirik maupun teoretik.',
'<h4>1. Ukuran Pemusatan & Penyebaran Data</h4>
<ul>
<li><strong>Mean (Rata-rata):</strong> $\bar{x} = \frac{\sum x_i}{n}$ atau $\bar{x} = \frac{\sum (f_i \cdot x_i)}{\sum f_i}$</li>
<li><strong>Jangkauan:</strong> $J = x_{\max} - x_{\min}$</li>
<li><strong>Jangkauan Interkuartil:</strong> $H = Q_3 - Q_1$</li>
</ul>
<h4>2. Peluang Kejadian</h4>
$$P(A) = \frac{n(A)}{n(S)}, \quad 0 \le P(A) \le 1, \quad P(A^c) = 1 - P(A)$$', 'Ustadzah Hilda'),

-- KELAS 9
('9', 'Bab 1 - Eksponen & Akar', 'Bilangan Berpangkat & Bentuk Akar',
'Sifat-sifat eksponen, bilangan berpangkat nol dan negatif, notasi ilmiah (bentuk baku), serta operasi dan penyederhanaan bentuk akar.',
'<h4>1. Sifat-Sifat Bilangan Berpangkat</h4>
$$a^m \times a^n = a^{m+n}, \quad \frac{a^m}{a^n} = a^{m-n}, \quad (a^m)^n = a^{m \cdot n}$$
$$a^0 = 1 \ (a \neq 0), \quad a^{-n} = \frac{1}{a^n}, \quad a^{\frac{m}{n}} = \sqrt[n]{a^m}$$
<h4>2. Merasionalkan Penyebut Bentuk Akar</h4>
$$\frac{a}{\sqrt{b}} = \frac{a\sqrt{b}}{b}, \quad \frac{c}{a + \sqrt{b}} = \frac{c(a - \sqrt{b})}{a^2 - b}$$', 'Ustadzah Hilda'),

('9', 'Bab 2 - Persamaan & Fungsi Kuadrat', 'Persamaan & Fungsi Kuadrat',
'Bentuk umum persamaan kuadrat, mencari akar (pemfaktoran, melengkapkan kuadrat sempurna, rumus ABC), diskriminan, serta grafik dan sifat fungsi kuadrat.',
'<h4>1. Persamaan Kuadrat $ax^2 + bx + c = 0$</h4>
<p><strong>Rumus Kuadratik (ABC) & Diskriminan:</strong></p>
$$x_{1,2} = \frac{-b \pm \sqrt{b^2 - 4ac}}{2a}, \quad D = b^2 - 4ac$$
<p>Jumlah & hasil kali akar: $x_1 + x_2 = -\frac{b}{a}$ dan $x_1 \cdot x_2 = \frac{c}{a}$.</p>
<h4>2. Grafik Fungsi Kuadrat $f(x) = ax^2 + bx + c$</h4>
<ul>
<li><strong>Sumbu Simetri:</strong> $x_p = -\frac{b}{2a}$</li>
<li><strong>Nilai Optimum:</strong> $y_p = -\frac{D}{4a}$</li>
<li>Titik Puncak (Ekstrem): $P\left(-\frac{b}{2a}, -\frac{D}{4a}\right)$</li>
</ul>', 'Ustadzah Hilda'),

('9', 'Bab 3 - Transformasi', 'Transformasi Geometri',
'Translasi (pergeseran), refleksi (pencerminan), rotasi (perputaran), dan dilatasi (perkalian/pembesaran) pada bidang koordinat.',
'<h4>Ringkasan Rumus Transformasi Titik $A(x, y)$</h4>
<ul>
<li><strong>Translasi oleh $T\begin{pmatrix} a \\ b \end{pmatrix}$:</strong> $A'(x + a, y + b)$</li>
<li><strong>Refleksi Sumbu $X$:</strong> $A'(x, -y)$ | <strong>Sumbu $Y$:</strong> $A'(-x, y)$</li>
<li><strong>Refleksi Garis $y = x$:</strong> $A'(y, x)$ | <strong>Garis $y = -x$:</strong> $A'(-y, -x)$</li>
<li><strong>Rotasi $90^\circ$ berlawanan jarum jam pusat $O(0,0)$:</strong> $A'(-y, x)$</li>
<li><strong>Rotasi $180^\circ$ pusat $O(0,0)$:</strong> $A'(-x, -y)$</li>
<li><strong>Dilatasi pusat $O(0,0)$ faktor skala $k$:</strong> $A'(kx, ky)$</li>
</ul>', 'Ustadzah Hilda'),

('9', 'Bab 4 - Kekongruenan & Kesebangunan', 'Kekongruenan & Kesebangunan',
'Syarat dua bangun datar kongruen atau sebangun, kekongruenan dan kesebangunan pada segitiga, serta penerapannya pada masalah sehari-hari.',
'<h4>1. Perbedaan Kongruen ($\cong$) dan Sebangun ($\sim$)</h4>
<ul>
<li><strong>Kongruen:</strong> Bentuk dan ukuran sama persis (sisi bersesuaian sama panjang, sudut bersesuaian sama besar).</li>
<li><strong>Sebangun:</strong> Bentuk sama, ukuran sebanding (perbandingan sisi bersesuaian senilai dan sudut bersesuaian sama besar).</li>
</ul>
<h4>2. Kesebangunan pada Segitiga Siku-Siku</h4>
<p>Jika garis tinggi $AD$ ditarik ke sisi miring $BC$ pada $\triangle ABC$ siku-siku di $A$:</p>
$$AD^2 = BD \times CD, \quad AB^2 = BD \times BC, \quad AC^2 = CD \times BC$$', 'Ustadzah Hilda'),

('9', 'Bab 5 - Bangun Ruang Sisi Lengkung', 'Bangun Ruang Sisi Lengkung (BRSL)',
'Tabung, kerucut, dan bola meliputi unsur-unsur, luas permukaan, volume, serta gabungan bangun ruang.',
'<h4>Rumus Luas Permukaan & Volume BRSL</h4>
<ul>
<li><strong>Tabung:</strong> $L_{\text{selimut}} = 2\pi r t$, $L_p = 2\pi r(r + t)$, $V = \pi r^2 t$</li>
<li><strong>Kerucut:</strong> Garis pelukis $s = \sqrt{r^2 + t^2}$, $L_{\text{selimut}} = \pi r s$, $L_p = \pi r(r + s)$, $V = \frac{1}{3}\pi r^2 t$</li>
<li><strong>Bola:</strong> $L_p = 4\pi r^2$, $V = \frac{4}{3}\pi r^3$</li>
</ul>', 'Ustadzah Hilda');
