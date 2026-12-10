<?php
$id_siswa = $_POST["id_siswa"];
$id_tahun_akademik = $_POST["id_tahun_akademik"];
$id_kelas = $_POST["id_kelas"];
$tugas = $_POST["tugas"];
$ulangan_harian = $_POST["ulangan_harian"];
$uts = $_POST["uts"];
$uas = $_POST["uas"];
$grade = $_POST["grade"];
$keterangan = $_POST["keterangan"];

$total = count($id_siswa);

for ($i = 0; $i < $total; $i++) {
    $id_siswa[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $id_siswa[$i]));
    $id_tahun_akademik[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $id_tahun_akademik[$i]));
    $id_kelas[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $id_kelas[$i]));
    $tugas[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $tugas[$i]));
    $ulangan_harian[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $ulangan_harian[$i]));
    $uts[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $uts[$i]));
    $uas[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $uas[$i]));
    $grade[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $grade[$i]));
    $keterangan[$i] = htmlspecialchars(mysqli_real_escape_string($koneksi, $keterangan[$i]));

    $insert = mysqli_query($koneksi, "INSERT INTO tb_nilai (id_siswa, id_tahun_akademik, id_kelas, tugas, ulangan_harian, uts, uas, grade, keterangan) VALUES ('$id_siswa[$i]', '$id_tahun_akademik[$i]', '$id_kelas[$i]', '$tugas[$i]', '$ulangan_harian[$i]', '$uts[$i]', '$uas[$i]', '$grade[$i]', '$keterangan[$i]')");
}

if ($insert) {
    echo "<script>
            document.location.href='" . app_url("/?pages=penilaian-guru&act=tampil-penilaian-guru&id_tahun_akademik=$id_tahun_akademik[0]&id_kelas=$id_kelas[0]&pesan=berhasil") . "';
        </script>";
} else {
    echo "<script>
            document.location.href='" . app_url("/?pages=penilaian-guru&act=tampil-penilaian-guru&id_tahun_akademik=$id_tahun_akademik[0]&id_kelas=$id_kelas[0]&pesan=gagal") . "';
        </script>";
}
