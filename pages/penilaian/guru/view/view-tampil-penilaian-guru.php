<?php
$id_tahun_akademik = $_GET["id_tahun_akademik"];
$GetTahunAkademik = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'")[0];

$id_kelas = $_GET["id_kelas"];
$GetKelas = query("SELECT * FROM tb_kelas WHERE id='$id_kelas'")[0];

$GetTahun = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'")[0];


?>
<div class="page-heading">
    <h3>Penilaian Siswa</h3>
</div>
<section class="section">
    <div class="card shadow">
        <div class="card-header">
            <form action="" method="get">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <?= $GetTahunAkademik["nama_tahun"]; ?> - <?= $GetKelas["nama_kelas"]; ?>
                        </div>

                        <div class="col-md-auto">
                            <input type="text" name="pages" value="penilaian-guru" hidden>
                            <input type="text" name="act" value="tampil-penilaian-guru" hidden>
                            <select name="id_tahun_akademik" class="form-select form-select-sm" aria-label="Default select example" required>
                                <option value="">Pilih Tahun Akademik</option>
                                <?php
                                $no = 1;
                                $GetTahunAkademik = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'");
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
                                $GetKelas = query("SELECT * FROM tb_kelas WHERE id='$id_kelas'");
                                foreach ($GetKelas as $kelas) {
                                    $jurusan = $kelas["jurusan"];
                                    $GetJurusan = query("SELECT * FROM tb_jurusan WHERE id='$jurusan'")[0];
                                ?>
                                    <option value="<?= $kelas["id"]; ?>" <?php if ($kelas["id"] == "$id_kelas") { ?> selected <?php } else { ?> <?php } ?>><?= $kelas["nama_kelas"]; ?> - <?= $GetJurusan["nama_jurusan"]; ?></option>
                                <?php } ?>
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
        <?php
        $GetEmptyNilai = query("SELECT * FROM tb_nilai WHERE id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik'");
        if (!empty($GetEmptyNilai)) {
        ?>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>Tugas</th>
                            <th>Ulangan Harian</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Grade</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $no = 1;
                        $GetDataNilai = query("SELECT * FROM tb_nilai WHERE id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik'");
                        foreach ($GetDataNilai as $data_nilai) {
                            $id_siswa = $data_nilai["id_siswa"];
                            $GetSiswa = query("SELECT * FROM tb_user WHERE id='$id_siswa'")[0];
                        ?>
                            <tr>

                                <td><?= $no++; ?></td>
                                <td><?= $GetSiswa["nama"]; ?></td>
                                <td><?= $data_nilai["tugas"]; ?></td>
                                <td><?= $data_nilai["ulangan_harian"]; ?></td>
                                <td><?= $data_nilai["uts"]; ?></td>
                                <td><?= $data_nilai["uas"]; ?></td>
                                <td><?= $data_nilai["grade"]; ?></td>
                                <td><?= $data_nilai["keterangan"]; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                </form>
            </div>
        <?php } else { ?>
            <div class="card-body">
                <form action="?pages=penilaian-guru&act=proses-tambah-penilaian-guru" method="post">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Siswa</th>
                                <th>Tugas</th>
                                <th>Ulangan Harian</th>
                                <th>UTS</th>
                                <th>UAS</th>
                                <th>Grade</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            $no = 1;
                            $GetData = query("SELECT * FROM tb_data WHERE id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik'");
                            foreach ($GetData as $data_siswa) {
                                $id_siswa = $data_siswa["id_siswa"];
                                $GetSiswa = query("SELECT * FROM tb_user WHERE id='$id_siswa'")[0];
                            ?>
                                <tr>

                                    <td><?= $no++; ?></td>
                                    <td>
                                        <input style="width: 100%;" type="text" value="<?= $GetSiswa["nama"]; ?>" disabled>
                                        <input type="hidden" name="id_siswa[]" value="<?= $GetSiswa["id"]; ?>">
                                        <input type="hidden" name="id_tahun_akademik[]" value="<?= $id_tahun_akademik ?>">
                                        <input type="hidden" name="id_kelas[]" value="<?= $id_kelas ?>">
                                    </td>
                                    <td> <input type="number" name="tugas[]" id="tugas-<?= $GetSiswa["id"]; ?>" style="width: 100%;" onchange="hitungGrade('<?= $GetSiswa["id"]; ?>')"> </td>
                                    <td> <input type="number" name="ulangan_harian[]" id="ulangan-harian-<?= $GetSiswa["id"]; ?>" style="width: 100%;" onchange="hitungGrade('<?= $GetSiswa["id"]; ?>')"> </td>
                                    <td> <input type="number" name="uts[]" id="uts-<?= $GetSiswa["id"]; ?>" style="width: 100%;" onchange="hitungGrade('<?= $GetSiswa["id"]; ?>')"> </td>
                                    <td> <input type="number" name="uas[]" id="uas-<?= $GetSiswa["id"]; ?>" style="width: 100%;" onchange="hitungGrade('<?= $GetSiswa["id"]; ?>')"> </td>
                                    <td> <input name="grade[]" id="grade-<?= $GetSiswa["id"]; ?>" style="width: 100%;" readonly> </td>
                                    <td> <input name="keterangan[]" id="keterangan-<?= $GetSiswa["id"]; ?>" style="width: 100%;" readonly> </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php
                    $GetEmptyData = query("SELECT * FROM tb_data WHERE id_kelas='$id_kelas' AND id_tahun_akademik='$id_tahun_akademik'");
                    if (!empty($GetEmptyData)) {
                    ?>
                        <button type="submit" name="submit" class="btn btn-primary">Tambah Nilai</button>
                    <?php } else { ?>
                    <?php } ?>

                </form>
            </div>
        <?php } ?>
    </div>
</section>