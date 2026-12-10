<?php
$query = mysqli_query($koneksi, "SELECT * FROM tb_pengumuman");
$announcements = [];
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $announcements[] = $row;
    }
}
$totalPengumuman = count($announcements);
$isAdminRole = (($_SESSION["role"] ?? "") === "admin");
?>
<section class="section">
    <div class="siakad-announcement-card">
        <div class="siakad-announcement-header">
            <h4 class="siakad-announcement-title">Pengumuman Sekolah</h4>
            <?php if ($isAdminRole) { ?>
                <a href="?pages=pengumuman" class="siakad-stat-link">Kelola Pengumuman</a>
            <?php } ?>
        </div>
        <div class="siakad-announcement-body">
            <?php if ($totalPengumuman === 0) { ?>
                <div class="siakad-empty-state">
                    <p>Belum ada pengumuman sekolah yang dipublikasikan.</p>
                    <?php if ($isAdminRole) { ?>
                        <a href="?pages=pengumuman&act=tambah-pengumuman" class="btn btn-primary">Tambah Pengumuman</a>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                    <?php if ($totalPengumuman > 1) { ?>
                        <div class="carousel-indicators">
                            <?php foreach ($announcements as $idx => $item) : ?>
                                <button
                                    type="button"
                                    data-bs-target="#carouselExampleCaptions"
                                    data-bs-slide-to="<?= $idx ?>"
                                    <?= ($idx === 0) ? 'class="active" aria-current="true"' : '' ?>
                                    aria-label="Pengumuman <?= ($idx + 1) ?>"></button>
                            <?php endforeach; ?>
                        </div>
                    <?php } ?>
                    <div class="carousel-inner">
                        <?php foreach ($announcements as $idx => $pengumuman) :
                            $judul = htmlspecialchars($pengumuman['nama_pengumuman'] ?? 'Pengumuman Sekolah', ENT_QUOTES, 'UTF-8');
                            $gambar = htmlspecialchars($pengumuman['gambar'] ?? '', ENT_QUOTES, 'UTF-8');
                        ?>
                            <div class="carousel-item<?= ($idx === 0) ? ' active' : '' ?>">
                                <img src="files/gambar-pengumuman/<?= $gambar ?>" class="siakad-carousel-img" alt="<?= $judul ?>">
                                <div class="siakad-carousel-caption">
                                    <h5><?= $judul ?></h5>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($totalPengumuman > 1) { ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Sebelumnya</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Berikutnya</span>
                        </button>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php
// Tutup koneksi setelah selesai menggunakan database
mysqli_close($koneksi);
?>
