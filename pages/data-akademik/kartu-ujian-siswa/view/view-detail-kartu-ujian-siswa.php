<div class="page-heading">
    <h3>Detail Kartu Ujian</h3>
</div>
<?php
$id_tahun_akademik = $_GET["id_tahun_akademik"];
$kartu = $_GET["kartu"];
$id_kelas = $_GET["id_kelas"];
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
        <div class="card-header">
            <a class="btn btn-success" href="?pages=kartu-ujian-siswa">Kembali</a>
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