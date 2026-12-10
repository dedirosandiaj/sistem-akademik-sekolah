<?php
$nama_pengumuman = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST["nama_pengumuman"]));
$status = htmlspecialchars(mysqli_real_escape_string($koneksi, $_POST["status"]));


$rand = rand();
$filename = $_FILES['gambar']['name'];
$foto = $rand . '_' . $filename;
move_uploaded_file($_FILES['gambar']['tmp_name'], 'files/gambar-pengumuman/' . $rand . '_' . $filename);
$insert = mysqli_query($koneksi, "INSERT INTO tb_pengumuman VALUES ('', '$nama_pengumuman', '$foto','$status')");
if ($insert) {
    echo "  <script>
    		    document.location.href='" . app_url('/?pages=pengumuman') . "';
    	    </script>";
} else {
    echo "  <script>
    		    document.location.href='" . app_url('/?pages=pengumuman') . "';
    	    </script>";
}
