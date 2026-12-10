<?php
$id_pengumuman = $_GET["id_pengumuman"];

$GetPengumuman = query("SELECT * FROM tb_pengumuman WHERE id='$id_pengumuman'")[0];

$delete = mysqli_query($koneksi, "DELETE FROM tb_pengumuman WHERE id = '$id_pengumuman'");
unlink("files/gambar-pengumuman/" . $GetPengumuman["gambar"]);

if ($delete) {
    echo "  <script>
             document.location.href='" . app_url('/?pages=pengumuman') . "';
             </script>";
} else {
    echo "  <script>
             document.location.href='" . app_url('/?pages=pengumuman') . "';
             </script>";
}
