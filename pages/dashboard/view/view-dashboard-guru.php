<?php
$namaGuru = htmlspecialchars($GetUser['nama'] ?? 'Guru', ENT_QUOTES, 'UTF-8');
?>
<section class="siakad-welcome">
    <div>
        <h3 class="siakad-welcome-title">Selamat datang, <?= $namaGuru; ?></h3>
        <p class="siakad-welcome-sub">Kelola jadwal mengajar, input penilaian siswa, dan dokumen akademik sekolah.</p>
    </div>
    <div class="siakad-welcome-actions">
        <a href="?pages=penilaian-guru" class="btn btn-primary">Input Penilaian</a>
        <a href="?pages=jadwal-pelajaran-guru" class="siakad-stat-link">Jadwal Mengajar</a>
    </div>
</section>

<section class="siakad-shortcuts-grid" aria-label="Akses cepat guru">
    <a href="?pages=jadwal-pelajaran-guru" class="siakad-shortcut-card">
        <h4 class="siakad-shortcut-title"><i class="bi bi-calendar2-week-fill" aria-hidden="true"></i> Jadwal Pelajaran</h4>
        <p class="siakad-shortcut-desc">Lihat daftar kelas dan jam mengajar sesuai tahun akademik.</p>
    </a>
    <a href="?pages=penilaian-guru" class="siakad-shortcut-card">
        <h4 class="siakad-shortcut-title"><i class="bi bi-clipboard-check-fill" aria-hidden="true"></i> Penilaian Siswa</h4>
        <p class="siakad-shortcut-desc">Input dan perbarui nilai tugas, ulangan, UTS, dan UAS siswa.</p>
    </a>
    <a href="?pages=dokumen-guru" class="siakad-shortcut-card">
        <h4 class="siakad-shortcut-title"><i class="bi bi-file-earmark-medical" aria-hidden="true"></i> Dokumen Akademik</h4>
        <p class="siakad-shortcut-desc">Akses dokumen resmi yang dibagikan oleh administrasi sekolah.</p>
    </a>
</section>
