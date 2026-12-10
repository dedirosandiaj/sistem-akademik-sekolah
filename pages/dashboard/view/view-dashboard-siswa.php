<?php
$namaSiswa = htmlspecialchars($GetUser['nama'] ?? 'Siswa', ENT_QUOTES, 'UTF-8');
?>
<section class="siakad-welcome">
    <div>
        <h3 class="siakad-welcome-title">Selamat datang, <?= $namaSiswa; ?></h3>
        <p class="siakad-welcome-sub">Akses jadwal pelajaran, nilai akademik, kartu ujian, dan pembayaran SPP Anda.</p>
    </div>
    <div class="siakad-welcome-actions">
        <a href="?pages=pembayaran" class="btn btn-primary">Pembayaran SPP</a>
        <a href="?pages=jadwal-pelajaran-siswa" class="siakad-stat-link">Jadwal Pelajaran</a>
    </div>
</section>

<section class="siakad-shortcuts-grid" aria-label="Akses cepat siswa">
    <a href="?pages=nilai-siswa" class="siakad-shortcut-card">
        <h4 class="siakad-shortcut-title"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i> Nilai Akademik</h4>
        <p class="siakad-shortcut-desc">Lihat hasil tugas, ulangan harian, UTS, dan UAS.</p>
    </a>
    <a href="?pages=kartu-ujian-siswa" class="siakad-shortcut-card">
        <h4 class="siakad-shortcut-title"><i class="bi bi-card-text" aria-hidden="true"></i> Kartu Ujian</h4>
        <p class="siakad-shortcut-desc">Periksa jadwal ujian UTS dan UAS sesuai kelas Anda.</p>
    </a>
    <a href="?pages=dokumen-surat" class="siakad-shortcut-card">
        <h4 class="siakad-shortcut-title"><i class="bi bi-file-pdf-fill" aria-hidden="true"></i> Dokumen Surat</h4>
        <p class="siakad-shortcut-desc">Unduh dokumen dan surat pengumuman resmi sekolah.</p>
    </a>
</section>

<?php include __DIR__ . "/_announcements.php"; ?>
