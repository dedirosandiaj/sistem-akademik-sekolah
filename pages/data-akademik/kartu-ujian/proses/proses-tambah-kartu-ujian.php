<?php
$id_tahun_akademik = $_POST["id_tahun_akademik"];
$id_kelas = $_POST["id_kelas"];
$id_mata_pelajaran = $_POST["id_mata_pelajaran"];
$kartu = $_POST["kartu"];
$jam_mulai = $_POST["jam_mulai"];
$jam_selesai = $_POST["jam_selesai"];
$hari = $_POST["hari"];

// var_dump($id_ketahlas);

$total = count($id_mata_pelajaran);


for ($i = 0; $i < $total; $i++) {
    $id_mata_pelajaran[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $id_mata_pelajaran[$i]));
    $jam_mulai[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $jam_mulai[$i]));
    $jam_selesai[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $jam_selesai[$i]));
    $hari[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $hari[$i]));

    $insert = mysqli_query($koneksi, "INSERT INTO tb_kartu_ujian VALUES ('', '$id_kelas', '$id_tahun_akademik', '$id_mata_pelajaran[$i]', '$kartu', '$hari[$i]', '$jam_mulai[$i]', '$jam_selesai[$i]')");
}

if ($insert) {
    echo "<script>
            document.location.href='" . app_url("/?pages=kartu-ujian&act=tampil-kartu-ujian&id_tahun_akademik=$id_tahun_akademik&id_kelas=$id_kelas&pesan=berhasil") . "';
        </script>";
} else {
    echo "<script>
            document.location.href='" . app_url("/?pages=kartu-ujian&act=tampil-kartu-ujian&id_tahun_akademik=$id_tahun_akademik&id_kelas=$id_kelas&pesan=gagal") . "';
        </script>";
}
