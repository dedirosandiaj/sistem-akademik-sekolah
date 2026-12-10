<div class="page-heading">
    <h3>Kartu Ujian</h3>
</div>
<?php
$GetDataSiswa = query("SELECT * FROM tb_data WHERE id_siswa='$id_user'")[0];
$id_tahun_akademik = $GetDataSiswa["id_tahun_akademik"];
$id_kelas = $GetDataSiswa["id_kelas"];
include_once "env/page-session-siswa.php";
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
        <div class="card-body">
            <table class="table table-striped" id="cetak-kartu">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kelas</th>
                        <th>Jenis Kartu</th>
                        <th>Tahun Akademik</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $no = 1;
                    $GetKartuUjian = query("SELECT * FROM tb_kartu_ujian WHERE id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik' GROUP BY kartu");
                    foreach ($GetKartuUjian as $kartu_ujian) {
                        $id_kelas = $kartu_ujian["id_kelas"];
                        $GetNamaKelas = query("SELECT * FROM tb_kelas WHERE id='$id_kelas'")[0];

                        $id_mata_pelajaran = $kartu_ujian["id_mata_pelajaran"];
                        $GetNamaMataPelajaran = query("SELECT * FROM tb_mata_pelajaran_2 WHERE id='$id_mata_pelajaran'")[0];

                        $tahun_akademik = $kartu_ujian["id_tahun_akademik"];
                        $GetTahunAkademik = query("SELECT * FROM tb_tahun_akademik WHERE id='$tahun_akademik'")[0];
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $GetNamaKelas["nama_kelas"]; ?></td>
                            <td><?= $kartu_ujian["kartu"]; ?></td>
                            <td><?= $GetTahunAkademik["nama_tahun"]; ?></td>
                            <td><a href="?pages=kartu-ujian-siswa&act=detail-kartu-ujian-siswa&id_kelas=<?= $id_kelas ?>&id_tahun_akademik=<?= $id_tahun_akademik ?>&kartu=<?= $kartu_ujian["kartu"]; ?>">Lihat</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>