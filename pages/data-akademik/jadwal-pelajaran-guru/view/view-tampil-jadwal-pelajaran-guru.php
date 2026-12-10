<?php
$id_tahun_akademik = $_GET["id_tahun_akademik"];
$GetTahunAkademik = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'")[0];

// $get_id_kelas = $_GET["id_kelas"];
// $GetKelas = query("SELECT * FROM tb_kelas WHERE id='$get_id_kelas'")[0];

// $GetTahun = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'")[0];


// $GetDataSiswa = query("SELECT * FROM tb_data WHERE id_siswa='$id_user'")[0];
// $id_tahun_akademik = $GetDataSiswa["id_tahun_akademik"];
// $id_kelas = $GetDataSiswa["id_kelas"];


// $lama = 1; // lama data yang tersimpan di database dan akan otomatis terhapus setelah 1 hari

// // proses untuk melakukan penghapusan data

// $query = "DELETE FROM tb_transaksi_pembayaran WHERE transaction_status IN ('1', '2')";
// $hasil = mysqli_query($koneksi, $query);
// var_dump($hasil);
// die;
?>
<div class="page-heading">
    <h3>Pembayaran</h3>
</div>
<section class="section">
    <div class="card shadow">
        <div class="card-header">
            <form action="" method="get">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <?= $GetTahunAkademik["nama_tahun"]; ?>
                        </div>

                        <div class="col-md-auto">
                            <input type="text" name="pages" value="jadwal-pelajaran-guru" hidden>
                            <input type="text" name="act" value="tampil-jadwal-pelajaran-guru" hidden>
                            <select name="id_tahun_akademik" class="form-select form-select-sm" aria-label="Default select example" required>
                                <option value="">Pilih Tahun Akademik</option>
                                <?php
                                $no = 1;
                                $GettTahunAkademik = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'");
                                foreach ($GettTahunAkademik as $tahun_akademik) {
                                ?>
                                    <option value="<?= $tahun_akademik["id"]; ?>" <?php if ($tahun_akademik["id"] == "$id_tahun_akademik") { ?> selected <?php } else { ?> <?php } ?>><?= $tahun_akademik["nama_tahun"]; ?></option>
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
        <div class="card-header">
            <a class="btn btn-success" href="?pages=kartu-ujian-siswa">Kembali</a>
            <button class="btn btn-secondary" onclick="printTableToPDF()">Cetak</button>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="cetak">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Hari</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $no = 1;
                    $GetJadwal = query("SELECT * FROM tb_jadwal_pelajaran_2 WHERE tahun_akademik='$id_tahun_akademik'");
                    foreach ($GetJadwal as $jadwal) {
                        $id_mapel = $jadwal["mata_pelajaran"];
                        $GetMapel = query("SELECT * FROM tb_mata_pelajaran_2 WHERE id='$id_mapel'")[0];

                        $id_tahun_akademik = $jadwal["tahun_akademik"];
                        $GetTahunAkademik = query("SELECT * FROM tb_tahun_akademik WHERE id='$id_tahun_akademik'")[0];

                        $id_kelas = $jadwal["kelas"];
                        $GetNamaKelas = query("SELECT * FROM tb_kelas WHERE id='$id_kelas'")[0];

                    ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $jadwal["hari"]; ?></td>
                            <td><?= $GetNamaKelas["nama_kelas"]; ?></td>
                            <td><?= $GetMapel["nama_mata_pelajaran"]; ?></td>
                            <td><?= $jadwal["jam_mulai"]; ?></td>
                            <td><?= $jadwal["jam_selesai"]; ?></td>
                        <?php } ?>
                        </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    function printTableToPDF() {
        var element = document.getElementById("cetak");

        var id_tahun_akademik = <?php echo json_encode($GetTahunAkademik["nama_tahun"]); ?>; // Ambil nilai $id_tahun_akademik dari lingkungan PHP


        var timestamp = Date.now();
        var filename = 'jadwal_pelajaran_guru' + id_tahun_akademik + '_' + timestamp + '.pdf';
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