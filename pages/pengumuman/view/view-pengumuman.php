<div class="page-heading">
    <h3>Pengumuman</h3>
</div>
<?php
include_once "env/page-session-admin.php";
if (isset($_GET["pesan"])) { ?>
    <?php if ($_GET["pesan"] == "berhasil") { ?>
        <div class="alert alert-success" role="alert">
            Proses berhasil...
        </div>
    <?php } else if ($_GET["pesan"] == "gagal") { ?>
        <div class="alert alert-danger" role="alert">
            Proses Gagal...
        </div>
    <?php } ?>
<?php
} ?>
<section class="section">
    <div class="card shadow">
        <div class="card-header">
            <a class="btn btn-success" href="?pages=pengumuman&act=tambah-pengumuman">Tambah Pengumuman</a>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengumuman</th>
                        <th>Gambar Pengumuman</th>
                        <th>Status Pengumuman</th>
                        <th>Aksi</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $GetPengumuman = query("SELECT * FROM tb_pengumuman");
                    foreach ($GetPengumuman as $pengumuman) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $pengumuman["nama_pengumuman"]; ?></td>
                            <td><img style="width: 150px;" src="files/gambar-pengumuman/<?= $pengumuman["gambar"]; ?>" alt=""></td>
                            <td><?= $pengumuman["status"]; ?></td>
                            <td>
                                <a href="?pages=pengumuman&act=hapus-pengumuman&id_pengumuman=<?= $pengumuman["id"]; ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>