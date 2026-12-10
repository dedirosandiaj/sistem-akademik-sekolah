<?php
$sqlSiswa = "SELECT COUNT(*) AS jumlah_siswa FROM tb_user WHERE role = 'siswa'";
$resultSiswa = mysqli_query($koneksi, $sqlSiswa);
$rowSiswa = $resultSiswa ? mysqli_fetch_assoc($resultSiswa) : null;
$jumlahSiswa = $rowSiswa['jumlah_siswa'] ?? 0;

$sqlGuru = "SELECT COUNT(*) AS jumlah_guru FROM tb_user WHERE role = 'guru'";
$resultGuru = mysqli_query($koneksi, $sqlGuru);
$rowGuru = $resultGuru ? mysqli_fetch_assoc($resultGuru) : null;
$jumlahGuru = $rowGuru['jumlah_guru'] ?? 0;

$namaAdmin = htmlspecialchars($GetUser['nama'] ?? 'Administrator', ENT_QUOTES, 'UTF-8');
?>
<section class="siakad-welcome">
    <div>
        <h3 class="siakad-welcome-title">Selamat datang, <?= $namaAdmin; ?></h3>
        <p class="siakad-welcome-sub">Ringkasan data pengguna terdaftar dan pengumuman SMK Informatika Ciputat.</p>
    </div>
    <div class="siakad-welcome-actions">
        <a href="?pages=siswa&act=tambah-siswa" class="btn btn-primary">Tambah Siswa</a>
        <a href="?pages=pembayaran" class="siakad-stat-link">Kelola Pembayaran</a>
    </div>
</section>

<section class="siakad-stats-grid" aria-label="Ringkasan jumlah pengguna">
    <div class="siakad-stat-card">
        <div>
            <p class="siakad-stat-label">Siswa Terdaftar</p>
            <p class="siakad-stat-value"><?= htmlspecialchars((string) $jumlahSiswa, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <a href="?pages=siswa" class="siakad-stat-link">Lihat Siswa</a>
    </div>
    <div class="siakad-stat-card">
        <div>
            <p class="siakad-stat-label">Guru Terdaftar</p>
            <p class="siakad-stat-value"><?= htmlspecialchars((string) $jumlahGuru, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <a href="?pages=guru" class="siakad-stat-link">Lihat Guru</a>
    </div>
</section>

<?php include __DIR__ . "/_announcements.php"; ?>
