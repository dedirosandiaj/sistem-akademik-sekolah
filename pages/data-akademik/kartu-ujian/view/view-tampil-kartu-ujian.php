<?php
$id_tahun_akademik = $_GET["id_tahun_akademik"];
$kartu = $_GET["kartu"];
$GetTahunAkademik = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'")[0];

$id_kelas = $_GET["id_kelas"];
$GetKelas = query("SELECT * FROM tb_kelas WHERE id='$id_kelas'")[0];

$GetTahun = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'")[0];
?>
<div class="page-heading">
    <h3>Kartu Ujian</h3>
</div>
<section class="section">
    <div class="card shadow">
        <div class="card-header">
            <form action="" method="get">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            Pilih Fiter
                        </div>

                        <div class="col-md-auto">
                            <input type="text" name="pages" value="kartu-ujian" hidden>
                            <input type="text" name="act" value="tampil-kartu-ujian" hidden>
                            <select name="id_tahun_akademik" class="form-select form-select-sm" aria-label="Default select example" required>
                                <option value="">Pilih Tahun Akademik</option>
                                <?php
                                $no = 1;
                                $GetTahunAkademik = query("SELECT * FROM tb_tahun_akademik");
                                foreach ($GetTahunAkademik as $tahun_akademik) {
                                ?>
                                    <option value="<?= $tahun_akademik["id"]; ?>" <?php if ($tahun_akademik["id"] == "$id_tahun_akademik") { ?> selected <?php } else { ?> <?php } ?>><?= $tahun_akademik["nama_tahun"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-3">
                            <select name="id_kelas" class="form-select form-select-sm" aria-label="Default select example" required>
                                <option value="">Pilih Kelas</option>
                                <?php

                                $no = 1;
                                $GetKelas = query("SELECT * FROM tb_kelas");
                                foreach ($GetKelas as $kelas) {
                                    $jurusan = $kelas["jurusan"];
                                    $GetJurusan = query("SELECT * FROM tb_jurusan WHERE id='$jurusan'")[0];
                                ?>
                                    <option value="<?= $kelas["id"]; ?>" <?php if ($kelas["id"] == "$id_kelas") { ?> selected <?php } else { ?> <?php } ?>><?= $kelas["nama_kelas"]; ?> - <?= $GetJurusan["nama_jurusan"]; ?></option>
                                <?php } ?>
                            </select>

                        </div>

                        <div class="col-2">
                            <select name="kartu" class="form-select form-select-sm" aria-label="Default select example" required>
                                <option selected value="">Jenis Kartu</option>
                                <option value="UTS">UTS</option>
                                <option value="UAS">UAS</option>
                            </select>

                        </div>
                        <div class="col-1">
                            <button type="submit" class="btn btn-sm btn-success">Lihat</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<section class="section">
    <div class="card shadow">
        <div class="card-header">
            <a class="btn btn-success" href="?pages=kartu-ujian&act=tambah-kartu-ujian&id_tahun_akademik=<?= $id_tahun_akademik ?>&id_kelas=<?= $id_kelas ?>">Tambah Kartu Ujian</a>
            <?php
            $GetEmptyData = query("SELECT * FROM tb_kartu_ujian WHERE id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik' AND kartu='$kartu'");
            if (!empty($GetEmptyData)) {
            ?>
                <button class="btn btn-secondary" onclick="printTableToPDF()">Cetak</button>
            <?php } else { ?>
            <?php } ?>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="cetak">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kelas</th>
                        <th>Jenis Ujian</th>
                        <th>Tahun Akademik</th>
                        <th>Mata Pelajaran</th>
                        <th>Hari</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $no = 1;
                    $GetKartuUjian = query("SELECT * FROM tb_kartu_ujian WHERE id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik' AND kartu='$kartu'");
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
                            <td><?= $GetNamaMataPelajaran["nama_mata_pelajaran"]; ?></td>
                            <td><?= $kartu_ujian["hari"]; ?></td>
                            <td><?= $kartu_ujian["jam_mulai"]; ?></td>
                            <td><?= $kartu_ujian["jam_selesai"]; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    function printTableToPDF() {
        var element = document.getElementById("cetak");

        var id_tahun_akademik = <?php echo json_encode($GetTahunAkademik["nama_tahun"]); ?>; // Ambil nilai $id_tahun_akademik dari lingkungan PHP
        var id_kelas = <?php echo json_encode($GetNamaKelas["nama_kelas"]); ?>; // Ambil nilai $id_kelas dari lingkungan PHP


        var timestamp = Date.now();
        var filename = 'kartu_ujian_' + id_kelas + '_' + id_tahun_akademik + '_' + timestamp + '.pdf';
        // var filename = 'kartu_ujian_' + $id_kelas + timestamp + '.pdf';

        var opt = {
            margin: 1,
            filename: filename,
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2
            },
            jsPDF: {
                unit: 'in',
                format: 'letter',
                orientation: 'landscape'
            }
        };

        html2pdf().set(opt).from(element).save();
    }
</script>